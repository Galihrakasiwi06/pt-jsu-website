<?php

namespace App\Services;

use App\Events\StockUpdateEvent;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockMonitoringService implements StockMonitoringServiceInterface
{
    const LOW_STOCK_THRESHOLD = 100; // kg
    const CRITICAL_STOCK_THRESHOLD = 50; // kg
    const OUT_OF_STOCK_THRESHOLD = 0; // kg

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Check all products for low stock and create automatic reports.
     */
    public function checkAllProductsStock(): array
    {
        $results = [
            'checked' => 0,
            'low_stock_found' => 0,
            'critical_stock_found' => 0,
            'out_of_stock_found' => 0,
            'reports_created' => 0,
        ];

        $products = Product::with('stockBatches')->where('is_active', true)->get();
        $systemUser = $this->getSystemUser();

        foreach ($products as $product) {
            $results['checked']++;
            $currentStock = $product->stockBatches->sum('quantity');
            
            // Check if we need to create automatic reports
            $reportCreated = $this->checkProductStock($product, $currentStock, $systemUser);
            
            if ($reportCreated) {
                $results['reports_created']++;
            }

            // Count stock levels for statistics
            if ($currentStock <= self::OUT_OF_STOCK_THRESHOLD) {
                $results['out_of_stock_found']++;
            } elseif ($currentStock <= self::CRITICAL_STOCK_THRESHOLD) {
                $results['critical_stock_found']++;
            } elseif ($currentStock <= self::LOW_STOCK_THRESHOLD) {
                $results['low_stock_found']++;
            }
        }

        // Cache the results for dashboard
        Cache::put('stock_monitoring_results', $results, 300); // 5 minutes

        Log::info('Stock monitoring completed', $results);

        return $results;
    }

    /**
     * Check individual product stock and create report if needed.
     */
    private function checkProductStock(Product $product, int $currentStock, User $systemUser): bool
    {
        // Don't create duplicate reports if there's already a pending one
        $existingReport = StockReport::where('product_id', $product->id)
            ->whereIn('status', ['pending', 'acknowledged'])
            ->where('created_at', '>=', now()->subHours(24)) // Only check last 24 hours
            ->first();

        if ($existingReport) {
            return false; // Report already exists
        }

        $reportType = null;
        $message = null;
        $notificationStatus = null;

        if ($currentStock <= self::OUT_OF_STOCK_THRESHOLD) {
            $reportType = 'out_of_stock';
            $message = "SISTEM OTOMATIS: Stok produk {$product->name} telah habis (0 kg). Perlu segera direstok.";
            $notificationStatus = 'habis';
        } elseif ($currentStock <= self::CRITICAL_STOCK_THRESHOLD) {
            $reportType = 'low_stock';
            $message = "SISTEM OTOMATIS: Stok produk {$product->name} sangat menipis ({$currentStock} kg). Perlu segera diperhatikan.";
            $notificationStatus = 'kritis';
        } elseif ($currentStock <= self::LOW_STOCK_THRESHOLD) {
            $reportType = 'low_stock';
            $message = "SISTEM OTOMATIS: Stok produk {$product->name} mulai menipis ({$currentStock} kg). Pertimbangkan untuk restok.";
            $notificationStatus = 'menipis';
        }

        if ($reportType) {
            // Create stock report
            StockReport::create([
                'product_id' => $product->id,
                'reported_by' => $systemUser->id,
                'report_type' => $reportType,
                'message' => $message,
                'current_stock' => $currentStock,
                'requested_quantity' => $this->calculateRecommendedQuantity($currentStock),
            ]);

            // Clear dashboard cache immediately for real-time updates
            Cache::forget('dashboard_staff_pending_reports');

            // Create notifications for staff when stock is low/empty
            if ($notificationStatus) {
                $this->notificationService->createStockAlertForStaff($product, $notificationStatus);
            }

            // Create notification for admin about system detection
            $this->notificationService->createStaffReportNotificationForAdmin(
                $systemUser,
                $product,
                $reportType
            );

            Log::info("Automatic stock report and notifications created", [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'current_stock' => $currentStock,
                'report_type' => $reportType,
                'notification_status' => $notificationStatus,
            ]);

            return true;
        }

        return false;
    }

    /**
     * Calculate recommended quantity based on current stock.
     */
    private function calculateRecommendedQuantity(int $currentStock): int
    {
        if ($currentStock <= self::OUT_OF_STOCK_THRESHOLD) {
            return 200; // Recommend 200kg for out of stock
        } elseif ($currentStock <= self::CRITICAL_STOCK_THRESHOLD) {
            return 150; // Recommend 150kg for critical stock
        } else {
            return 100; // Recommend 100kg for low stock
        }
    }

    /**
     * Get or create system user for automatic reports.
     */
    private function getSystemUser(): User
    {
        $systemUser = User::where('email', 'system@jayasatwaunggul.com')->first();

        if (!$systemUser) {
            $systemUser = User::create([
                'name' => 'Sistem Otomatis',
                'email' => 'system@jayasatwaunggul.com',
                'password' => bcrypt('system123'),
                'role' => 'staff',
            ]);
        }

        return $systemUser;
    }

    /**
     * Get stock monitoring statistics.
     */
    public function getStockStatistics(): array
    {
        try {
            // Use the new stock status summary system
            $summary = $this->getCachedStockStatus();
            
            // Convert to the format expected by the dashboard
            // Include low_stock_found for products that are "menipis" (between critical and low threshold)
            return [
                'checked' => $summary->total,
                'low_stock_found' => $this->getLowStockCount(), // Products between critical and low threshold
                'critical_stock_found' => $summary->kritis,
                'out_of_stock_found' => $summary->habis,
                'reports_created' => 0, // Not relevant for this method
            ];
        } catch (\Exception $e) {
            Log::error('Get stock statistics failed', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'checked' => 0,
                'low_stock_found' => 0,
                'critical_stock_found' => 0,
                'out_of_stock_found' => 0,
                'reports_created' => 0,
            ];
        }
    }

    /**
     * Check if automatic monitoring should run.
     */
    public function shouldRunMonitoring(): bool
    {
        $lastRun = Cache::get('last_stock_monitoring_run');
        
        if (!$lastRun) {
            return true;
        }

        // Run every 2 hours
        return now()->diffInHours($lastRun) >= 2;
    }

    /**
     * Mark monitoring as completed.
     */
    public function markMonitoringCompleted(): void
    {
        Cache::put('last_stock_monitoring_run', now(), 86400); // 24 hours
    }

    /**
     * Calculate current stock status summary.
     */
    public function calculateStockStatus(): StockStatusSummary
    {
        // Use corrected SQL query - calculate status per product first, then count
        // Updated to use the same thresholds as the monitoring system
        $results = DB::select("
            SELECT 
                status,
                COUNT(*) as count
            FROM (
                SELECT 
                    p.id,
                    CASE 
                        WHEN COALESCE(SUM(sb.quantity), 0) <= 0 THEN 'habis'
                        WHEN COALESCE(SUM(sb.quantity), 0) <= ? THEN 'kritis'
                        ELSE 'ready'
                    END as status
                FROM products p
                LEFT JOIN stock_batches sb ON p.id = sb.product_id
                WHERE p.is_active = 1
                GROUP BY p.id, p.stock_threshold
            ) as product_status
            GROUP BY status
        ", [self::CRITICAL_STOCK_THRESHOLD]);

        $summary = new StockStatusSummary();
        
        foreach ($results as $result) {
            switch ($result->status) {
                case 'habis':
                    $summary->habis = $result->count;
                    break;
                case 'kritis':
                    $summary->kritis = $result->count;
                    break;
                case 'ready':
                    $summary->ready = $result->count;
                    break;
            }
        }
        
        // Calculate total
        $summary->total = $summary->habis + $summary->kritis + $summary->ready;

        // Cache the result for 5 minutes
        Cache::put('stock_status_summary', $summary, 300);

        return $summary;
    }

    /**
     * Get products filtered by stock status.
     */
    public function getProductsByStatus(string $status): Collection
    {
        $query = Product::with('stockBatches')->where('is_active', true);

        switch ($status) {
            case 'habis':
                $query->whereRaw('(
                    SELECT COALESCE(SUM(quantity), 0) 
                    FROM stock_batches 
                    WHERE product_id = products.id
                ) <= 0');
                break;

            case 'kritis':
                $query->whereRaw('(
                    SELECT COALESCE(SUM(quantity), 0) 
                    FROM stock_batches 
                    WHERE product_id = products.id
                ) > 0 AND (
                    SELECT COALESCE(SUM(quantity), 0) 
                    FROM stock_batches 
                    WHERE product_id = products.id
                ) <= COALESCE(products.stock_threshold, 10)');
                break;

            case 'ready':
                $query->whereRaw('(
                    SELECT COALESCE(SUM(quantity), 0) 
                    FROM stock_batches 
                    WHERE product_id = products.id
                ) > COALESCE(products.stock_threshold, 10)');
                break;
        }

        return $query->get();
    }

    /**
     * Update stock threshold for a product.
     */
    public function updateStockThreshold(int $productId, int $threshold): bool
    {
        try {
            $product = Product::findOrFail($productId);
            $oldThreshold = $product->stock_threshold;
            
            $product->update(['stock_threshold' => $threshold]);
            
            // Clear cache to force recalculation
            Cache::forget('stock_status_summary');
            
            Log::info('Stock threshold updated', [
                'product_id' => $productId,
                'old_threshold' => $oldThreshold,
                'new_threshold' => $threshold,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update stock threshold', [
                'product_id' => $productId,
                'threshold' => $threshold,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Broadcast stock update event.
     */
    public function broadcastStockUpdate(StockUpdateEvent $event): void
    {
        try {
            // Clear cache to force recalculation
            Cache::forget('stock_status_summary');
            
            // Recalculate and cache new summary
            $this->calculateStockStatus();
            
            // The event will be automatically broadcast via Laravel's event system
            Log::info('Stock update event processed', [
                'product_id' => $event->productId,
                'old_stock' => $event->oldStock,
                'new_stock' => $event->newStock,
                'updated_by' => $event->updatedBy,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to process stock update event', [
                'product_id' => $event->productId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get cached stock status summary or calculate if not cached.
     */
    public function getCachedStockStatus(): StockStatusSummary
    {
        return Cache::remember('stock_status_summary', 300, function () {
            return $this->calculateStockStatus();
        });
    }

    /**
     * Force recalculation of stock status (clears cache).
     */
    public function forceRecalculation(): StockStatusSummary
    {
        Cache::forget('stock_status_summary');
        return $this->calculateStockStatus();
    }

    /**
     * Get count of products with low stock (between critical and low threshold).
     */
    private function getLowStockCount(): int
    {
        return Cache::remember('low_stock_count', 300, function () {
            // Count products that have stock between critical threshold (50kg) and low threshold (100kg)
            $result = DB::select("
                SELECT COUNT(*) as count
                FROM (
                    SELECT 
                        p.id,
                        COALESCE(SUM(sb.quantity), 0) as current_stock
                    FROM products p
                    LEFT JOIN stock_batches sb ON p.id = sb.product_id
                    WHERE p.is_active = 1
                    GROUP BY p.id
                    HAVING current_stock > ? AND current_stock <= ?
                ) as low_stock_products
            ", [self::CRITICAL_STOCK_THRESHOLD, self::LOW_STOCK_THRESHOLD]);

            return $result[0]->count ?? 0;
        });
    }
}