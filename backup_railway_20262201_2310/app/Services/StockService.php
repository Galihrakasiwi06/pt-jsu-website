<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockBatch;
use App\Events\StockUpdateEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    protected $auditLogService;

    public function __construct(AuditLogService $auditLogService = null)
    {
        $this->auditLogService = $auditLogService;
    }

    /**
     * Dispatch stock update event when stock changes.
     */
    private function dispatchStockUpdateEvent(int $productId, int $oldStock, int $newStock, string $reason = null): void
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

        \Log::info('Stock update event dispatched from StockService', [
            'product_id' => $productId,
            'old_stock' => $oldStock,
            'new_stock' => $newStock,
            'updated_by' => $updatedBy,
            'reason' => $reason,
        ]);
    }

    /**
     * Deduct stock with audit logging
     */
    public function deductStockWithAudit(int $productId, int $quantity, ?int $orderId = null, string $method = 'fefo'): bool
    {
        $success = $this->deductStock($productId, $quantity, $method);
        
        if ($success && $this->auditLogService) {
            $this->auditLogService->logStockMovement(
                $productId,
                $quantity,
                'deduction',
                $orderId,
                null, // batch_id determined by FEFO logic
                "Stock deducted using {$method} method"
            );
        }
        
        return $success;
    }

    /**
     * Release reserved stock with audit logging
     */
    public function releaseReservedStockWithAudit(int $productId, int $quantity, ?int $orderId = null): bool
    {
        $success = $this->releaseReservedStock($productId, $quantity);
        
        if ($success && $this->auditLogService) {
            $this->auditLogService->logStockMovement(
                $productId,
                $quantity,
                'release',
                $orderId,
                null,
                'Reserved stock released'
            );
        }
        
        return $success;
    }
    /**
     * Deduct stock using FIFO (First In First Out) logic.
     * Deducts from earliest entry_date batches first.
     */
    public function deductStockFIFO(int $productId, int $quantity): bool
    {
        $batches = StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->orderBy('entry_date', 'asc')
            ->get();

        $remaining = $quantity;

        foreach ($batches as $batch) {
            if ($remaining <= 0) break;

            $deduct = min($batch->quantity, $remaining);
            $batch->quantity -= $deduct;
            $batch->save();

            $remaining -= $deduct;
        }

        return $remaining == 0;
    }

    /**
     * Deduct stock using FEFO (First Expired First Out) logic.
     * Deducts from nearest expiry_date batches first.
     */
    public function deductStockFEFO(int $productId, int $quantity): bool
    {
        // First, try to deduct from batches with expiry dates
        $batchesWithExpiry = StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $remaining = $quantity;

        foreach ($batchesWithExpiry as $batch) {
            if ($remaining <= 0) break;

            $deduct = min($batch->quantity, $remaining);
            $batch->quantity -= $deduct;
            $batch->save();

            $remaining -= $deduct;
        }

        // If still remaining, use FIFO for batches without expiry
        if ($remaining > 0) {
            return $this->deductStockFIFO($productId, $remaining);
        }

        return true;
    }

    /**
     * Add stock with entry and expiry date recording.
     */
    public function addStock(
        int $productId,
        int $quantity,
        string $packageSize,
        ?Carbon $entryDate = null,
        ?Carbon $expiryDate = null
    ): StockBatch {
        // Get old stock before addition
        $oldStock = $this->getTotalStock($productId);
        
        $stockBatch = StockBatch::create([
            'product_id' => $productId,
            'quantity' => $quantity,
            'entry_date' => $entryDate ?? now(),
            'expiry_date' => $expiryDate,
            'package_size' => $packageSize,
        ]);
        
        // Get new stock after addition
        $newStock = $this->getTotalStock($productId);
        
        // Dispatch stock update event
        $this->dispatchStockUpdateEvent(
            $productId, 
            $oldStock, 
            $newStock, 
            "Stock added via batch creation"
        );
        
        return $stockBatch;
    }

    /**
     * Get next batch to be consumed based on FIFO or FEFO.
     */
    public function getNextBatch(int $productId, string $method = 'FEFO'): ?StockBatch
    {
        if ($method === 'FEFO') {
            // Check batches with expiry date first
            $batch = StockBatch::where('product_id', $productId)
                ->where('quantity', '>', 0)
                ->whereNotNull('expiry_date')
                ->orderBy('expiry_date', 'asc')
                ->first();

            if ($batch) {
                return $batch;
            }
        }

        // Fall back to FIFO
        return StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->orderBy('entry_date', 'asc')
            ->first();
    }

    /**
     * Check products with low stock below threshold (optimized).
     */
    public function checkLowStock(int $threshold = 100): array
    {
        // Use raw SQL for better performance
        $lowStockProducts = DB::select("
            SELECT p.id, p.name, p.code, COALESCE(SUM(sb.quantity), 0) as current_stock
            FROM products p
            LEFT JOIN stock_batches sb ON p.id = sb.product_id
            WHERE p.is_active = 1
            GROUP BY p.id, p.name, p.code
            HAVING current_stock < ?
            ORDER BY current_stock ASC
            LIMIT 20
        ", [$threshold]);

        return array_map(function($item) use ($threshold) {
            return [
                'product' => (object)[
                    'id' => $item->id,
                    'name' => $item->name,
                    'code' => $item->code
                ],
                'current_stock' => $item->current_stock,
                'threshold' => $threshold,
                'deficit' => $threshold - $item->current_stock,
            ];
        }, $lowStockProducts);
    }

    /**
     * Get total available stock for a product.
     */
    public function getTotalStock(int $productId): int
    {
        return StockBatch::where('product_id', $productId)
            ->sum('quantity');
    }

    /**
     * Check if product has sufficient stock.
     */
    public function hasSufficientStock(int $productId, int $requiredQuantity): bool
    {
        $totalStock = $this->getTotalStock($productId);
        return $totalStock >= $requiredQuantity;
    }

    /**
     * Get expiring products within specified days.
     */
    public function getExpiringProducts(int $days = 30): array
    {
        $expiryThreshold = now()->addDays($days);

        $batches = StockBatch::with('product')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $expiryThreshold)
            ->where('expiry_date', '>=', now())
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->get();

        return $batches->toArray();
    }

    /**
     * Get all stock batches sorted by FIFO.
     */
    public function getBatchesFIFO(int $productId): array
    {
        return StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->orderBy('entry_date', 'asc')
            ->get()
            ->toArray();
    }

    /**
     * Get all stock batches sorted by FEFO.
     */
    public function getBatchesFEFO(int $productId): array
    {
        return StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->toArray();
    }

    /**
     * Get available stock for a product (alias for getTotalStock).
     */
    public function getAvailableStock(int $productId): int
    {
        return $this->getTotalStock($productId);
    }

    /**
     * Deduct stock using specified method (FIFO or FEFO).
     */
    public function deductStock(int $productId, int $quantity, string $method = 'fefo'): bool
    {
        // Get old stock before deduction
        $oldStock = $this->getTotalStock($productId);
        
        $method = strtolower($method);
        
        $success = false;
        if ($method === 'fifo') {
            $success = $this->deductStockFIFO($productId, $quantity);
        } else {
            $success = $this->deductStockFEFO($productId, $quantity);
        }
        
        if ($success) {
            // Get new stock after deduction
            $newStock = $this->getTotalStock($productId);
            
            // Dispatch stock update event
            $this->dispatchStockUpdateEvent(
                $productId, 
                $oldStock, 
                $newStock, 
                "Stock deducted via {$method} method"
            );
        }
        
        return $success;
    }

    /**
     * Reserve stock for pending orders (temporary hold).
     * This creates a temporary record to prevent overselling.
     */
    public function reserveStock(int $productId, int $quantity): bool
    {
        try {
            DB::beginTransaction();
            
            // Check if sufficient stock is available
            if (!$this->hasSufficientStock($productId, $quantity)) {
                DB::rollBack();
                return false;
            }
            
            // Create or update stock reservation record
            $existingReservation = DB::table('stock_reservations')
                ->where('product_id', $productId)
                ->where('expires_at', '>', now())
                ->first();
            
            if ($existingReservation) {
                // Update existing reservation
                DB::table('stock_reservations')
                    ->where('id', $existingReservation->id)
                    ->update([
                        'reserved_quantity' => $existingReservation->reserved_quantity + $quantity,
                        'updated_at' => now()
                    ]);
            } else {
                // Create new reservation
                DB::table('stock_reservations')->insert([
                    'product_id' => $productId,
                    'reserved_quantity' => $quantity,
                    'expires_at' => now()->addHours(24), // 24 hour expiration
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            DB::commit();
            
            // Log stock reservation
            if ($this->auditLogService) {
                $this->auditLogService->logStockMovement(
                    $productId,
                    $quantity,
                    'reservation',
                    null,
                    null,
                    'Stock reserved for pending order'
                );
            }
            
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Stock reservation failed', [
                'product_id' => $productId,
                'quantity' => $quantity,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Release reserved stock (when order is cancelled or expired).
     */
    public function releaseReservedStock(int $productId, int $quantity): bool
    {
        try {
            DB::beginTransaction();
            
            // Find and reduce reservation
            $reservation = DB::table('stock_reservations')
                ->where('product_id', $productId)
                ->where('reserved_quantity', '>=', $quantity)
                ->where('expires_at', '>', now())
                ->first();
            
            if ($reservation) {
                $newQuantity = $reservation->reserved_quantity - $quantity;
                
                if ($newQuantity <= 0) {
                    // Remove reservation completely
                    DB::table('stock_reservations')
                        ->where('id', $reservation->id)
                        ->delete();
                } else {
                    // Update reservation quantity
                    DB::table('stock_reservations')
                        ->where('id', $reservation->id)
                        ->update([
                            'reserved_quantity' => $newQuantity,
                            'updated_at' => now()
                        ]);
                }
            }
            
            DB::commit();
            
            // Log stock release
            if ($this->auditLogService) {
                $this->auditLogService->logStockMovement(
                    $productId,
                    $quantity,
                    'release',
                    null,
                    null,
                    'Reserved stock released'
                );
            }
            
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Stock release failed', [
                'product_id' => $productId,
                'quantity' => $quantity,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get available stock considering reservations.
     */
    public function getAvailableStockWithReservations(int $productId): int
    {
        $totalStock = $this->getTotalStock($productId);
        
        // Get total reserved stock that hasn't expired
        $reservedStock = DB::table('stock_reservations')
            ->where('product_id', $productId)
            ->where('expires_at', '>', now())
            ->sum('reserved_quantity');
        
        return max(0, $totalStock - $reservedStock);
    }

    /**
     * Clean up expired stock reservations.
     */
    public function cleanupExpiredReservations(): int
    {
        $deletedCount = DB::table('stock_reservations')
            ->where('expires_at', '<=', now())
            ->delete();
        
        if ($deletedCount > 0) {
            \Log::info('Cleaned up expired stock reservations', [
                'deleted_count' => $deletedCount
            ]);
        }
        
        return $deletedCount;
    }
}

