<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\StockReport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OptimizedQueryService
{
    private CacheManager $cacheManager;

    public function __construct(CacheManager $cacheManager)
    {
        $this->cacheManager = $cacheManager;
    }
    /**
     * Get optimized dashboard statistics with single query approach
     */
    public function getDashboardStats(): array
    {
        $result = $this->cacheManager->get('optimized_dashboard_stats', function () {
            // Single query for order statistics
            $orderStats = DB::table('orders')
                ->selectRaw('
                    COUNT(*) as total_orders,
                    SUM(CASE WHEN payment_status = "pending" THEN 1 ELSE 0 END) as pending_payments,
                    SUM(CASE WHEN payment_status = "paid" AND DATE(paid_at) = CURDATE() THEN 1 ELSE 0 END) as paid_today,
                    SUM(CASE WHEN payment_status = "paid" AND DATE(paid_at) = CURDATE() THEN total_amount ELSE 0 END) as today_revenue
                ')
                ->first();

            // Single query for product statistics
            $productStats = DB::table('products')
                ->selectRaw('COUNT(*) as total_products')
                ->where('is_active', true)
                ->first();

            // Optimized low stock count with single query
            $lowStockCount = DB::table('products as p')
                ->leftJoin(DB::raw('(SELECT product_id, SUM(quantity) as total_stock FROM stock_batches GROUP BY product_id) as sb'), 'p.id', '=', 'sb.product_id')
                ->where('p.is_active', true)
                ->where(function($query) {
                    $query->whereNull('sb.total_stock')
                          ->orWhere('sb.total_stock', '<', 100);
                })
                ->count();

            return [
                'total_products' => $productStats->total_products,
                'total_orders' => $orderStats->total_orders,
                'pending_payments' => $orderStats->pending_payments,
                'paid_today' => $orderStats->paid_today,
                'today_revenue' => (float) $orderStats->today_revenue,
                'low_stock_count' => $lowStockCount,
                'last_updated' => now()->toISOString()
            ];
        }, 'dashboard_stats');
        
        // Ensure we always return an array
        return is_array($result) ? $result : [
            'total_products' => 0,
            'total_orders' => 0,
            'pending_payments' => 0,
            'paid_today' => 0,
            'today_revenue' => 0.0,
            'low_stock_count' => 0,
            'last_updated' => now()->toISOString()
        ];
    }

    /**
     * Get products with stock using optimized eager loading
     */
    public function getProductsWithStock(): Collection
    {
        return $this->cacheManager->get('products_with_stock', function () {
            return Product::select([
                    'id', 'code', 'name', 'category', 'price', 'is_active', 'stock_threshold'
                ])
                ->with(['stockBatches' => function ($query) {
                    $query->select('product_id', 'quantity', 'expiry_date', 'package_size')
                          ->where('quantity', '>', 0);
                }])
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(function ($product) {
                    $product->total_stock = $product->stockBatches->sum('quantity');
                    $product->stock_status = $this->calculateStockStatus($product->total_stock, $product->stock_threshold ?? 10);
                    return $product;
                });
        }, 'product_catalog');
    }

    /**
     * Get optimized stock status summary
     */
    public function getStockStatusSummary(): array
    {
        $result = $this->cacheManager->get('stock_status_summary', function () {
            $results = DB::select("
                SELECT 
                    status,
                    COUNT(*) as count
                FROM (
                    SELECT 
                        p.id,
                        CASE 
                            WHEN COALESCE(SUM(sb.quantity), 0) <= 0 THEN 'habis'
                            WHEN COALESCE(SUM(sb.quantity), 0) <= 50 THEN 'kritis'
                            ELSE 'ready'
                        END as status
                    FROM products p
                    LEFT JOIN stock_batches sb ON p.id = sb.product_id
                    WHERE p.is_active = 1
                    GROUP BY p.id
                ) as product_status
                GROUP BY status
            ");

            $summary = ['ready' => 0, 'kritis' => 0, 'habis' => 0, 'total' => 0];
            
            foreach ($results as $result) {
                $summary[$result->status] = $result->count;
                $summary['total'] += $result->count;
            }

            return $summary;
        }, 'stock_data');
        
        // Ensure we always return an array
        return is_array($result) ? $result : ['ready' => 0, 'kritis' => 0, 'habis' => 0, 'total' => 0];
    }

    /**
     * Get optimized order history with minimal data
     */
    public function getOptimizedOrderHistory(int $limit = 10): Collection
    {
        return $this->cacheManager->get("optimized_order_history_{$limit}", function () use ($limit) {
            return Order::select([
                    'id', 'order_number', 'customer_name', 'total_amount', 
                    'payment_status', 'order_status', 'created_at'
                ])
                ->where('payment_status', 'pending')
                ->latest('created_at')
                ->limit($limit)
                ->get();
        }, 'dashboard_stats');
    }

    /**
     * Get expiring products with optimized query
     */
    public function getExpiringProducts(int $days = 30, int $limit = 10): array
    {
        $result = $this->cacheManager->get("expiring_products_{$days}_{$limit}", function () use ($days, $limit) {
            $expiringProducts = DB::table('stock_batches as sb')
                ->join('products as p', 'sb.product_id', '=', 'p.id')
                ->select([
                    'sb.id', 'sb.quantity', 'sb.expiry_date', 'sb.package_size',
                    'p.id as product_id', 'p.name as product_name', 'p.code as product_code'
                ])
                ->whereNotNull('sb.expiry_date')
                ->whereBetween('sb.expiry_date', [now(), now()->addDays($days)])
                ->where('sb.quantity', '>', 0)
                ->where('p.is_active', 1)
                ->orderBy('sb.expiry_date', 'ASC')
                ->limit($limit)
                ->get();

            return $expiringProducts->map(function($item) {
                $expiryDate = \Carbon\Carbon::parse($item->expiry_date);
                $daysUntilExpiry = $expiryDate->diffInDays(now());
                
                $urgency = 'normal';
                if ($daysUntilExpiry <= 7) {
                    $urgency = 'critical';
                } elseif ($daysUntilExpiry <= 14) {
                    $urgency = 'warning';
                }

                return [
                    'batch' => (object)[
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'expiry_date' => $expiryDate,
                        'package_size' => $item->package_size
                    ],
                    'product' => (object)[
                        'id' => $item->product_id,
                        'name' => $item->product_name,
                        'code' => $item->product_code
                    ],
                    'days_until_expiry' => $daysUntilExpiry,
                    'urgency' => $urgency,
                ];
            })->toArray();
        }, 'stock_data');
        
        // Ensure we always return an array
        return is_array($result) ? $result : [];
    }

    /**
     * Get pending stock reports with optimized query
     */
    public function getPendingStockReports(int $limit = 5): Collection
    {
        return $this->cacheManager->get("pending_stock_reports_{$limit}", function () use ($limit) {
            return StockReport::select([
                    'stock_reports.id',
                    'stock_reports.product_id', 
                    'stock_reports.report_type',
                    'stock_reports.message',
                    'stock_reports.current_stock',
                    'stock_reports.created_at',
                    'products.name as product_name',
                    'products.code as product_code',
                    'products.stock_threshold',
                    'users.name as reporter_name',
                    'users.email as reporter_email'
                ])
                ->join('products', 'stock_reports.product_id', '=', 'products.id')
                ->join('users', 'stock_reports.reported_by', '=', 'users.id')
                ->where('stock_reports.status', 'pending')
                ->where('users.email', '!=', 'system@jayasatwaunggul.com')
                ->whereIn('stock_reports.report_type', ['out_of_stock', 'low_stock'])
                ->latest('stock_reports.created_at')
                ->limit($limit)
                ->get()
                ->map(function ($report) {
                    // Get current stock with optimized query
                    $currentStock = DB::table('stock_batches')
                        ->where('product_id', $report->product_id)
                        ->sum('quantity');
                    
                    return (object)[
                        'id' => $report->id,
                        'product' => (object)[
                            'id' => $report->product_id,
                            'name' => $report->product_name,
                            'code' => $report->product_code
                        ],
                        'report_type' => $report->report_type,
                        'report_type_label' => $report->report_type == 'out_of_stock' ? 'Stok Habis' : 'Stok Menipis',
                        'current_stock' => $currentStock,
                        'threshold' => $report->stock_threshold ?? 10,
                        'status' => $currentStock <= 0 ? 'habis' : ($currentStock <= 50 ? 'kritis' : 'menipis'),
                        'created_at' => $report->created_at,
                        'is_automatic' => false,
                        'reporter' => (object)[
                            'name' => $report->reporter_name,
                            'email' => $report->reporter_email
                        ],
                        'message' => $report->message
                    ];
                })
                ->filter(function ($report) {
                    $threshold = $report->threshold ?? 10;
                    return $report->current_stock <= $threshold;
                });
        }, 'reports');
    }

    /**
     * Calculate stock status efficiently
     */
    private function calculateStockStatus(int $currentStock, int $threshold): string
    {
        if ($currentStock <= 0) {
            return 'habis';
        }
        
        if ($currentStock <= $threshold) {
            return 'kritis';
        }
        
        return 'ready';
    }

    /**
     * Clear all optimization caches
     */
    public function clearOptimizationCaches(): void
    {
        // Use CacheManager for intelligent cache clearing
        $this->cacheManager->invalidateByPattern('product_updated');
        $this->cacheManager->invalidateByPattern('stock_updated');
        $this->cacheManager->invalidateByPattern('order_updated');
    }

    /**
     * Force refresh of stock-related caches
     */
    public function forceRefreshStockCaches(): void
    {
        // Clear all stock-related caches immediately
        $this->cacheManager->forget('optimized_dashboard_stats', 'dashboard_stats');
        $this->cacheManager->forget('stock_status_summary', 'stock_data');
        $this->cacheManager->forget('products_with_stock', 'product_catalog');
        
        // Clear expiring products cache
        for ($i = 1; $i <= 50; $i++) {
            $this->cacheManager->forget("expiring_products_30_{$i}", 'stock_data');
        }
        
        // Clear pending reports cache
        for ($i = 1; $i <= 20; $i++) {
            $this->cacheManager->forget("pending_stock_reports_{$i}", 'reports');
        }
        
        Log::info('Stock-related caches force refreshed');
    }

    /**
     * Warm up critical caches
     */
    public function warmCriticalCaches(): void
    {
        // Use CacheManager for intelligent cache warming
        $this->cacheManager->warmCriticalCaches();
    }
}