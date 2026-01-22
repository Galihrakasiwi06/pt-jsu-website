<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\Notification;
use App\Services\AnalyticsService;
use App\Services\StockService;
use App\Services\StockMonitoringService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $analyticsService;
    protected $stockService;
    protected $stockMonitoringService;
    protected $notificationService;

    public function __construct(
        AnalyticsService $analyticsService, 
        StockService $stockService, 
        StockMonitoringService $stockMonitoringService,
        NotificationService $notificationService
    ) {
        $this->analyticsService = $analyticsService;
        $this->stockService = $stockService;
        $this->stockMonitoringService = $stockMonitoringService;
        $this->notificationService = $notificationService;
    }

    /**
     * Get pending reports for real-time updates (AJAX endpoint).
     */
    public function getPendingReports()
    {
        try {
            $pendingStockReports = $this->getAutomaticPendingStockReports();
            
            // Format reports with time_ago for display
            $formattedReports = $pendingStockReports->map(function ($report) {
                $reportArray = (array) $report;
                $reportArray['time_ago'] = $report->created_at->diffForHumans();
                return $reportArray;
            });
            
            return response()->json([
                'success' => true,
                'reports' => $formattedReports,
                'count' => $pendingStockReports->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get pending reports failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat laporan pending',
                'reports' => [],
                'count' => 0
            ], 500);
        }
    }

    /**
     * Get real-time dashboard statistics (AJAX endpoint).
     */
    public function getStatistics()
    {
        try {
            // Get real-time statistics with configurable caching
            $cacheTTL = config('dashboard.cache.realtime_stats_ttl', 30);
            $stats = Cache::remember('dashboard_stats_realtime', $cacheTTL, function () {
                // Get detailed order statistics
                $totalOrders = DB::table('orders')->count();
                $pendingOrders = DB::table('orders')->where('payment_status', 'pending')->count();
                $paidOrders = DB::table('orders')->where('payment_status', 'paid')->count();
                $completedOrders = DB::table('orders')->where('order_status', 'completed')->count();
                
                // Get product statistics
                $totalProducts = DB::table('products')->where('is_active', true)->count();
                
                // Get today's revenue
                $todayRevenue = DB::table('orders')
                    ->where('payment_status', 'paid')
                    ->whereDate('paid_at', today())
                    ->sum('total_amount');
                
                return [
                    'total_orders' => $totalOrders,
                    'pending_orders' => $pendingOrders,
                    'paid_orders' => $paidOrders,
                    'completed_orders' => $completedOrders,
                    'total_products' => $totalProducts,
                    'today_revenue' => $todayRevenue,
                    'last_updated' => now()->toISOString()
                ];
            });
            
            return response()->json([
                'success' => true,
                'statistics' => $stats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get dashboard statistics failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat statistik dashboard',
                'statistics' => [
                    'total_orders' => 0,
                    'pending_orders' => 0,
                    'paid_orders' => 0,
                    'completed_orders' => 0,
                    'total_products' => 0,
                    'today_revenue' => 0,
                    'last_updated' => now()->toISOString()
                ]
            ], 500);
        }
    }

    /**
     * Display admin dashboard.
     */
    public function index()
    {
        try {
            // Optimized dashboard statistics with caching
            $stats = $this->getOptimizedStats();

            // Get recent orders with configurable caching - only pending orders
            $ordersCacheTTL = config('dashboard.cache.recent_orders_ttl', 300);
            $maxOrders = config('dashboard.performance.max_recent_orders', 5);
            
            $recentOrders = Cache::remember('dashboard_recent_orders', $ordersCacheTTL, function () use ($maxOrders) {
                return Order::select('id', 'order_number', 'customer_name', 'total_amount', 'payment_status', 'order_status', 'created_at')
                    ->where('payment_status', 'pending')
                    ->latest('created_at')
                    ->take($maxOrders)
                    ->get();
            });

            // Get expiring products with configurable caching - limited results
            $expiringCacheTTL = config('dashboard.cache.expiring_products_ttl', 1800);
            $expiringProducts = Cache::remember('dashboard_expiring_products', $expiringCacheTTL, function () {
                return $this->getOptimizedExpiringProducts();
            });

            // Get automatic pending stock reports based on current stock status
            $pendingStockReports = $this->getAutomaticPendingStockReports();

            // Get recently resolved stock reports (last 24 hours) - No cache for real-time updates
            $recentlyResolvedReports = StockReport::with(['product.stockBatches', 'reporter', 'acknowledger'])
                ->where('status', 'resolved')
                ->where('updated_at', '>=', now()->subDay())
                ->latest('updated_at')
                ->take(3)
                ->get();

            // Force recalculation of stock monitoring if needed
            if ($this->stockMonitoringService->shouldRunMonitoring()) {
                $this->stockMonitoringService->forceRecalculation();
                $this->stockMonitoringService->markMonitoringCompleted();
                
                // Clear cache to get fresh data after monitoring
                Cache::forget('dashboard_pending_stock_reports');
            }

            // Get stock monitoring statistics (real-time stock status)
            $stockMonitoringStats = $this->stockMonitoringService->getStockStatistics();

            // Get notifications for current user (without aggressive cleanup)
            $user = Auth::user();
            
            $notifications = $this->notificationService->getUnreadNotifications($user);
            $notificationCount = $this->notificationService->getUnreadCount($user);

            return view('admin.dashboard', compact(
                'stats',
                'recentOrders',
                'expiringProducts',
                'pendingStockReports',
                'recentlyResolvedReports',
                'stockMonitoringStats',
                'notifications',
                'notificationCount'
            ));
            
        } catch (\Exception $e) {
            Log::error('Admin dashboard failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            // Return dashboard with minimal data if there's an error
            $stats = [
                'total_products' => 0,
                'total_orders' => 0,
                'low_stock_count' => 0,
            ];
            
            $recentOrders = collect();
            $expiringProducts = [];
            $pendingStockReports = collect();
            $recentlyResolvedReports = collect();
            $stockMonitoringStats = [
                'ready' => 0,
                'kritis' => 0,
                'habis' => 0,
                'total' => 0
            ];
            $notifications = collect();
            $notificationCount = 0;

            return view('admin.dashboard', compact(
                'stats',
                'recentOrders',
                'expiringProducts',
                'pendingStockReports',
                'recentlyResolvedReports',
                'stockMonitoringStats',
                'notifications',
                'notificationCount'
            ))->with('error', 'Terjadi kesalahan saat memuat dashboard. Beberapa data mungkin tidak tersedia.');
        }
    }

    /**
     * Get optimized dashboard statistics with configurable caching for real-time updates
     */
    private function getOptimizedStats(): array
    {
        // Use configurable cache TTL - shorter for payment-related stats
        $cacheTTL = config('dashboard.cache.stats_ttl', 60); // Default 1 minute
        
        return Cache::remember('dashboard_stats', $cacheTTL, function () {
            // Use simple, fast queries - removed total_revenue as it's moved to sales reports
            $totalProducts = DB::table('products')->where('is_active', true)->count();
            $totalOrders = DB::table('orders')->count();
            
            // Add payment-related statistics for real-time monitoring
            $pendingPayments = DB::table('orders')->where('payment_status', 'pending')->count();
            $paidToday = DB::table('orders')
                ->where('payment_status', 'paid')
                ->whereDate('paid_at', today())
                ->count();
            
            // Simplified low stock count - just count products with low total stock
            $lowStockCount = DB::select("
                SELECT COUNT(*) as count 
                FROM products p 
                LEFT JOIN (
                    SELECT product_id, SUM(quantity) as total_stock 
                    FROM stock_batches 
                    GROUP BY product_id
                ) sb ON p.id = sb.product_id 
                WHERE p.is_active = 1 
                AND (sb.total_stock IS NULL OR sb.total_stock < 100)
            ")[0]->count ?? 0;

            return [
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'pending_payments' => $pendingPayments,
                'paid_today' => $paidToday,
                'low_stock_count' => $lowStockCount,
                'last_updated' => now()->toISOString()
            ];
        });
    }

    /**
     * Clear specific dashboard caches for selective invalidation
     */
    public function clearDashboardCache(string $cacheKey = null): void
    {
        if ($cacheKey) {
            // Clear specific cache
            Cache::forget($cacheKey);
            Log::info('Dashboard cache cleared', ['cache_key' => $cacheKey]);
        } else {
            // Clear all dashboard-related caches
            $cacheKeys = [
                'dashboard_stats',
                'dashboard_stats_realtime', 
                'dashboard_recent_orders',
                'dashboard_expiring_products',
                'dashboard_staff_pending_reports'
            ];
            
            foreach ($cacheKeys as $key) {
                Cache::forget($key);
            }
            
            Log::info('All dashboard caches cleared');
        }
    }

    /**
     * Force refresh dashboard data (for webhook updates)
     */
    public function forceRefreshDashboard(): array
    {
        // Clear all dashboard caches
        $this->clearDashboardCache();
        
        // Get fresh statistics
        $stats = $this->getOptimizedStats();
        
        Log::info('Dashboard data force refreshed', [
            'stats' => $stats,
            'timestamp' => now()->toISOString()
        ]);
        
        return $stats;
    }



    /**
     * Get optimized expiring products
     */
    private function getOptimizedExpiringProducts(): array
    {
        $maxProducts = config('dashboard.performance.max_expiring_products', 10);
        
        // Use Laravel query builder for better database compatibility
        $expiringProducts = \DB::table('stock_batches as sb')
            ->join('products as p', 'sb.product_id', '=', 'p.id')
            ->select([
                'sb.id', 'sb.quantity', 'sb.expiry_date', 'sb.package_size',
                'p.id as product_id', 'p.name as product_name', 'p.code as product_code'
            ])
            ->whereNotNull('sb.expiry_date')
            ->whereBetween('sb.expiry_date', [now(), now()->addDays(30)])
            ->where('sb.quantity', '>', 0)
            ->where('p.is_active', 1)
            ->orderBy('sb.expiry_date', 'ASC')
            ->limit($maxProducts)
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
    }

    /**
     * Get pending stock reports from staff only (not automatic system reports).
     */
    private function getAutomaticPendingStockReports(): \Illuminate\Support\Collection
    {
        // Use configurable cache TTL for real-time updates
        $cacheTTL = config('dashboard.cache.stock_reports_ttl', 30);
        $maxReports = config('dashboard.performance.max_pending_reports', 5);
        
        return Cache::remember('dashboard_staff_pending_reports', $cacheTTL, function () use ($maxReports) {
            // Optimized query: Get actual stock reports created by staff (not system), only for habis and menipis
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
                // Only show staff reports, exclude system reports
                ->where('users.email', '!=', 'system@jayasatwaunggul.com')
                ->whereIn('stock_reports.report_type', ['out_of_stock', 'low_stock']) // Only habis and menipis
                ->latest('stock_reports.created_at')
                ->limit($maxReports)
                ->get()
                ->map(function ($report) {
                    // Get current stock with optimized query
                    $currentStock = DB::table('stock_batches')
                        ->where('product_id', $report->product_id)
                        ->sum('quantity');
                    
                    // Create a consistent object structure
                    $reportObject = (object)[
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
                        'is_automatic' => false, // All reports are from staff now
                        'reporter' => (object)[
                            'name' => $report->reporter_name,
                            'email' => $report->reporter_email
                        ],
                        'message' => $report->message
                    ];
                    
                    return $reportObject;
                })
                ->filter(function ($report) {
                    // Only show reports where the current stock is still below threshold
                    $threshold = $report->threshold ?? 10;
                    return $report->current_stock <= $threshold;
                });
        });
    }


}
