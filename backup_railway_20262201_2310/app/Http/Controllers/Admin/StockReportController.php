<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockReport;
use App\Models\Product;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class StockReportController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Display a listing of stock reports.
     */
    public function index(Request $request)
    {
        $query = StockReport::with(['product.stockBatches', 'reporter', 'acknowledger']);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by report type
        if ($request->filled('report_type')) {
            $query->where('report_type', $request->report_type);
        }
        
        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        
        // Search by product name or reporter name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            })->orWhereHas('reporter', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        
        $reports = $query->latest('created_at')->paginate(15);
        
        // Get products for filter dropdown
        $products = Product::where('is_active', true)->orderBy('name')->get();
        
        // Get statistics
        $stats = [
            'total' => StockReport::count(),
            'pending' => StockReport::where('status', 'pending')->count(),
            'acknowledged' => StockReport::where('status', 'acknowledged')->count(),
            'resolved' => StockReport::where('status', 'resolved')->count(),
        ];
        
        return view('admin.stock-reports.index', compact('reports', 'products', 'stats'));
    }

    /**
     * Display the specified stock report.
     */
    public function show(StockReport $stockReport)
    {
        $stockReport->load(['product.stockBatches', 'reporter', 'acknowledger']);
        
        // Get current stock
        $currentStock = $stockReport->product->stockBatches->sum('quantity');
        
        return view('admin.stock-reports.show', compact('stockReport', 'currentStock'));
    }

    /**
     * Acknowledge a stock report.
     */
    public function acknowledge(Request $request, StockReport $stockReport)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        try {
            $stockReport->update([
                'status' => 'acknowledged',
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);
            
            // Clear dashboard cache to show updates immediately
            Cache::forget('dashboard_staff_pending_reports');
            
            Log::info('Stock report acknowledged successfully', [
                'report_id' => $stockReport->id,
                'product_id' => $stockReport->product_id,
                'admin_id' => Auth::id(),
                'admin_notes' => $request->admin_notes,
            ]);
            
            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan stok telah diakui.',
                    'report' => [
                        'id' => $stockReport->id,
                        'status' => $stockReport->status,
                        'status_label' => $stockReport->status_label,
                        'acknowledged_at' => $stockReport->acknowledged_at?->format('Y-m-d H:i:s'),
                        'admin_notes' => $stockReport->admin_notes,
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'Laporan stok telah diakui.');
            
        } catch (\Exception $e) {
            Log::error('Failed to acknowledge stock report', [
                'report_id' => $stockReport->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'admin_id' => Auth::id(),
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengakui laporan: ' . $e->getMessage(),
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal mengakui laporan: ' . $e->getMessage());
        }
    }

    /**
     * Resolve a stock report.
     */
    public function resolve(Request $request, StockReport $stockReport)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        try {
            $stockReport->update([
                'status' => 'resolved',
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => $stockReport->acknowledged_at ?? now(),
                'admin_notes' => $request->admin_notes,
            ]);

            // Check if product stock is now ready and remove notifications if needed
            $this->checkAndRemoveNotifications($stockReport->product);
            
            // Clear dashboard cache to show resolved reports immediately
            Cache::forget('dashboard_resolved_stock_reports');
            Cache::forget('dashboard_staff_pending_reports');
            
            Log::info('Stock report resolved successfully', [
                'report_id' => $stockReport->id,
                'product_id' => $stockReport->product_id,
                'admin_id' => Auth::id(),
                'admin_notes' => $request->admin_notes,
            ]);
            
            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan stok telah diselesaikan.',
                    'report' => [
                        'id' => $stockReport->id,
                        'status' => $stockReport->status,
                        'status_label' => $stockReport->status_label,
                        'acknowledged_at' => $stockReport->acknowledged_at?->format('Y-m-d H:i:s'),
                        'admin_notes' => $stockReport->admin_notes,
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'Laporan stok telah diselesaikan.');
            
        } catch (\Exception $e) {
            Log::error('Failed to resolve stock report', [
                'report_id' => $stockReport->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'admin_id' => Auth::id(),
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyelesaikan laporan: ' . $e->getMessage(),
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal menyelesaikan laporan: ' . $e->getMessage());
        }
    }

    /**
     * Bulk update stock reports.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'report_ids' => 'required|array',
            'report_ids.*' => 'exists:stock_reports,id',
            'action' => 'required|in:acknowledge,resolve',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        $updateData = [
            'acknowledged_by' => Auth::id(),
            'admin_notes' => $request->admin_notes,
        ];
        
        if ($request->action === 'acknowledge') {
            $updateData['status'] = 'acknowledged';
            $updateData['acknowledged_at'] = now();
        } else {
            $updateData['status'] = 'resolved';
            // Use a subquery to handle COALESCE for different databases
            $updateData['acknowledged_at'] = now(); // Set to current time if not already set
        }
        
        // Handle acknowledged_at for reports that might already have it
        $updated = 0;
        foreach ($request->report_ids as $reportId) {
            $report = StockReport::where('id', $reportId)
                ->where('status', '!=', 'resolved')
                ->first();
                
            if ($report) {
                $report->update([
                    'acknowledged_by' => Auth::id(),
                    'admin_notes' => $request->admin_notes,
                    'status' => $updateData['status'],
                    'acknowledged_at' => $report->acknowledged_at ?? now(),
                ]);
                $updated++;
            }
        }
        
        $actionText = $request->action === 'acknowledge' ? 'diakui' : 'diselesaikan';
        
        // If resolving reports, check and remove notifications for affected products
        if ($request->action === 'resolve') {
            $resolvedReports = StockReport::whereIn('id', $request->report_ids)->get();
            $productIds = $resolvedReports->pluck('product_id')->unique();
            
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                if ($product) {
                    $this->checkAndRemoveNotifications($product);
                }
            }
        }
        
        // Clear dashboard cache to show updates immediately
        Cache::forget('dashboard_resolved_stock_reports');
        Cache::forget('dashboard_staff_pending_reports');
        
        return redirect()->back()->with('success', "{$updated} laporan stok telah {$actionText}.");
    }

    /**
     * Check product stock status and remove notifications if stock is ready.
     */
    private function checkAndRemoveNotifications(Product $product)
    {
        // Use the notification service method to check and remove notifications
        $this->notificationService->checkAndRemoveNotificationsBasedOnStock($product);
        
        Log::info('Checked and processed notifications after report resolution', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'admin_id' => Auth::id(),
        ]);
    }
}