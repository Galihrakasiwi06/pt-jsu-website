<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockBatch;
use App\Models\StockReport;
use App\Services\StockService;
use App\Services\StockMonitoringService;
use App\Services\NotificationService;
use App\Events\StockUpdateEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class StockController extends Controller
{
    protected $stockService;
    protected $stockMonitoringService;
    protected $notificationService;

    public function __construct(
        StockService $stockService, 
        StockMonitoringService $stockMonitoringService,
        NotificationService $notificationService
    ) {
        $this->stockService = $stockService;
        $this->stockMonitoringService = $stockMonitoringService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display stock overview.
     * Shows all products with their current stock levels.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'all');
        
        $products = Product::with(['stockBatches' => function ($query) {
            $query->where('quantity', '>', 0)->orderBy('entry_date', 'asc');
        }])->get();

        // Calculate total stock for each product
        $stockOverview = $products->map(function ($product) {
            $totalStock = $product->stockBatches->sum('quantity');
            
            return [
                'product' => $product,
                'total_stock' => $totalStock,
                'batches' => $product->stockBatches,
            ];
        });

        // Apply filter if requested
        if ($filter === 'ready') {
            // Show only products with stock >= 50 kg
            $stockOverview = $stockOverview->filter(function ($item) {
                return $item['total_stock'] >= 50;
            })->sortByDesc(function ($item) {
                return $item['total_stock'];
            });
        } else {
            // Default: show low stock first
            $stockOverview = $stockOverview->sortBy(function ($item) {
                return $item['total_stock'];
            });
        }

        return view('admin.stock.index', compact('stockOverview', 'filter'));
    }

    /**
     * Add new stock batch.
     * Creates a new stock batch with entry and expiry dates.
     */
    public function addStock(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'package_size' => 'required|in:7kg,20kg,40kg,50kg',
            'entry_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:entry_date',
        ]);

        $entryDate = Carbon::parse($validated['entry_date']);
        $expiryDate = isset($validated['expiry_date']) ? Carbon::parse($validated['expiry_date']) : null;

        // Get old stock before adding
        $product = Product::findOrFail($validated['product_id']);
        $oldStock = $product->stockBatches->sum('quantity');

        $this->stockService->addStock(
            $validated['product_id'],
            $validated['quantity'],
            $validated['package_size'],
            $entryDate,
            $expiryDate
        );

        // Get new stock after adding
        $newStock = $product->fresh()->stockBatches->sum('quantity');

        // Dispatch stock update event
        $this->dispatchStockUpdateEvent($validated['product_id'], $oldStock, $newStock, 'Stock batch added');

        // Auto-resolve pending stock reports for this product
        $this->autoResolveStockReports($validated['product_id']);

        return redirect()->route('admin.stock.index')
            ->with('success', 'Stock batch added successfully.');
    }

    /**
     * Manually adjust stock quantity.
     * Allows direct adjustment of stock batch quantities.
     */
    public function adjustStock(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:0',
            ]);

            $batch = StockBatch::findOrFail($id);
            $product = $batch->product;
            $oldStock = $product->stockBatches->sum('quantity');
            
            $batch->quantity = $validated['quantity'];
            $batch->save();

            $newStock = $product->fresh()->stockBatches->sum('quantity');

            // Dispatch stock update event
            $this->dispatchStockUpdateEvent($product->id, $oldStock, $newStock, 'Stock batch adjusted');

            return redirect()->route('admin.stock.index')
                ->with('success', 'Stock quantity adjusted successfully.');
                
        } catch (\Exception $e) {
            Log::error('Stock adjustment failed', [
                'batch_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return redirect()->route('admin.stock.index')
                ->with('error', 'Gagal mengubah stok: ' . $e->getMessage());
        }
    }

    /**
     * Show products with low stock below threshold.
     * Displays products that need restocking.
     */
    public function lowStock(Request $request)
    {
        $threshold = $request->input('threshold', 100);
        
        $lowStockData = $this->stockService->checkLowStock($threshold);
        
        // Transform data to match view expectations
        $lowStockProducts = collect($lowStockData)->map(function ($item) {
            return [
                'product' => $item['product'],
                'total_stock' => $item['current_stock'],
                'threshold' => $item['threshold'],
                'deficit' => $item['deficit'],
            ];
        });

        return view('admin.stock.low', compact('lowStockProducts', 'threshold'));
    }

    /**
     * Update stock manually by admin.
     * Adjusts total stock for a product by creating/updating batches.
     */
    public function updateManual(Request $request, $productId)
    {
        $validated = $request->validate([
            'new_stock' => 'required|integer|min:0',
            'adjustment_note' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($productId);
        $currentStock = $product->stockBatches->sum('quantity');
        $newStock = $validated['new_stock'];
        $difference = $newStock - $currentStock;

        if ($difference > 0) {
            // Add stock - create new batch
            $this->stockService->addStock(
                $productId,
                $difference,
                '20kg', // Default package size
                now(),
                null
            );
            
            $message = "Stok berhasil ditambahkan. Penambahan: {$difference} kg";
        } elseif ($difference < 0) {
            // Reduce stock - deduct from existing batches using FIFO
            $reduction = abs($difference);
            $success = $this->stockService->deductStockFIFO($productId, $reduction);
            
            if (!$success) {
                return redirect()->route('admin.stock.index')
                    ->with('error', 'Gagal mengurangi stok. Stok tidak mencukupi.');
            }
            
            $message = "Stok berhasil dikurangi. Pengurangan: {$reduction} kg";
        } else {
            $message = "Tidak ada perubahan stok.";
        }

        // Log the adjustment if note is provided
        if (!empty($validated['adjustment_note'])) {
            $user = Auth::check() ? Auth::user() : null;
            Log::info("Stock adjustment for product {$product->name} (ID: {$productId})", [
                'old_stock' => $currentStock,
                'new_stock' => $newStock,
                'difference' => $difference,
                'note' => $validated['adjustment_note'],
                'admin_id' => $user ? $user->id : null,
            ]);
        }

        // Dispatch stock update event
        $this->dispatchStockUpdateEvent($productId, $currentStock, $newStock, 'Manual stock update');

        // Auto-resolve pending stock reports for this product
        $this->autoResolveStockReports($productId);

        return redirect()->route('admin.stock.index')
            ->with('success', $message);
    }

    /**
     * Auto-resolve pending stock reports when stock is updated.
     */
    private function autoResolveStockReports($productId)
    {
        $product = Product::findOrFail($productId);
        $currentStock = $product->stockBatches->sum('quantity');
        
        // Get pending stock reports for this product
        $pendingReports = StockReport::where('product_id', $productId)
            ->whereIn('status', ['pending', 'acknowledged'])
            ->get();
        
        $resolvedCount = 0;
        
        foreach ($pendingReports as $report) {
            $shouldResolve = false;
            $autoNote = '';
            
            // Check if the stock issue has been resolved
            switch ($report->report_type) {
                case 'out_of_stock':
                    if ($currentStock > 0) {
                        $shouldResolve = true;
                        $autoNote = "Stok telah diperbarui otomatis oleh admin. Stok saat ini: {$currentStock} kg.";
                    }
                    break;
                    
                case 'low_stock':
                    $threshold = $product->stock_threshold_value ?? 100;
                    if ($currentStock >= $threshold) {
                        $shouldResolve = true;
                        $autoNote = "Stok telah diperbarui otomatis oleh admin. Stok saat ini: {$currentStock} kg (di atas threshold {$threshold} kg).";
                    }
                    break;
                    
                case 'expired_stock':
                    // For expired stock, we assume admin handled it when updating stock
                    $shouldResolve = true;
                    $autoNote = "Stok telah diperbarui otomatis oleh admin. Batch kadaluarsa telah ditangani.";
                    break;
            }
            
            if ($shouldResolve) {
                $report->update([
                    'status' => 'resolved',
                    'acknowledged_by' => Auth::id(),
                    'acknowledged_at' => $report->acknowledged_at ?? now(),
                    'admin_notes' => $report->admin_notes 
                        ? $report->admin_notes . ' | ' . $autoNote 
                        : $autoNote,
                ]);
                
                $resolvedCount++;
                
                Log::info("Auto-resolved stock report", [
                    'report_id' => $report->id,
                    'product_id' => $productId,
                    'product_name' => $product->name,
                    'report_type' => $report->report_type,
                    'current_stock' => $currentStock,
                    'threshold' => $product->stock_threshold_value ?? 100,
                    'admin_id' => Auth::id(),
                    'auto_note' => $autoNote,
                ]);
            }
        }
        
        // Clear dashboard cache if any reports were auto-resolved
        if ($resolvedCount > 0) {
            Cache::forget('dashboard_resolved_stock_reports');
            Cache::forget('dashboard_staff_pending_reports');
            
            Log::info("Auto-resolved {$resolvedCount} stock reports for product {$product->name}", [
                'product_id' => $productId,
                'resolved_count' => $resolvedCount,
                'current_stock' => $currentStock,
                'admin_id' => Auth::id(),
            ]);
        }
        
        // Also check and remove notifications based on current stock
        $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
    }

    /**
     * Dispatch stock update event for real-time monitoring.
     */
    private function dispatchStockUpdateEvent($productId, $oldStock, $newStock, $reason = null)
    {
        $user = Auth::user();
        $updatedBy = $user ? $user->name : 'System';

        $event = new StockUpdateEvent(
            $productId,
            $oldStock,
            $newStock,
            $updatedBy,
            $reason
        );

        // Broadcast the event
        event($event);

        // Update monitoring service
        $this->stockMonitoringService->broadcastStockUpdate($event);

        // Handle notifications for stock changes
        $this->handleStockChangeNotifications($productId, $oldStock, $newStock);

        Log::info('Stock update event dispatched', [
            'product_id' => $productId,
            'old_stock' => $oldStock,
            'new_stock' => $newStock,
            'updated_by' => $updatedBy,
            'reason' => $reason,
        ]);
    }

    /**
     * Handle notifications when stock changes.
     */
    private function handleStockChangeNotifications($productId, $oldStock, $newStock)
    {
        $product = Product::find($productId);
        if (!$product) return;

        $oldStatus = $this->getStockStatus($oldStock, $product->stock_threshold_value);
        $newStatus = $this->getStockStatus($newStock, $product->stock_threshold_value);

        // If status changed to habis or kritis, notify staff
        if ($newStatus !== $oldStatus && in_array($newStatus, ['habis', 'kritis'])) {
            $this->notificationService->createStockAlertForStaff($product, $newStatus);
        }

        // If status changed from habis/kritis to ready, remove all stock-related notifications
        if ($oldStatus !== $newStatus && $newStatus === 'ready' && in_array($oldStatus, ['habis', 'kritis'])) {
            $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
        }
        
        // Also check and remove notifications even if status didn't change but stock increased significantly
        elseif ($newStock > $oldStock) {
            $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
        }
    }

    /**
     * Get stock status based on stock level and threshold.
     */
    private function getStockStatus($stock, $threshold): string
    {
        if ($stock <= 0) return 'habis';
        if ($stock <= $threshold) return 'kritis';
        return 'ready';
    }
}
