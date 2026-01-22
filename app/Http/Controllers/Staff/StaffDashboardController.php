<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\Notification;
use App\Services\NotificationService;
use App\Services\StockMonitoringService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class StaffDashboardController extends Controller
{
    protected $notificationService;
    protected $stockMonitoringService;

    public function __construct(NotificationService $notificationService, StockMonitoringService $stockMonitoringService)
    {
        $this->notificationService = $notificationService;
        $this->stockMonitoringService = $stockMonitoringService;
    }

    /**
     * Get cache key for staff report count.
     */
    private function getReportCountCacheKey(int $staffId): string
    {
        return "staff_dashboard_report_count_{$staffId}";
    }

    /**
     * Get cache key for staff recent reports.
     */
    private function getRecentReportsCacheKey(int $staffId): string
    {
        return "staff_dashboard_recent_reports_{$staffId}";
    }

    /**
     * Clear all dashboard cache for a staff member.
     */
    public function clearDashboardCache(int $staffId): void
    {
        Cache::forget($this->getReportCountCacheKey($staffId));
        Cache::forget($this->getRecentReportsCacheKey($staffId));
        
        Log::info('Staff dashboard cache cleared', [
            'staff_id' => $staffId,
            'cleared_keys' => [
                $this->getReportCountCacheKey($staffId),
                $this->getRecentReportsCacheKey($staffId)
            ]
        ]);
    }

    /**
     * Display staff dashboard.
     */
    public function index()
    {
        try {
            $user = Auth::user();

            // Get notifications for staff (without aggressive cleanup)
            $notifications = $this->notificationService->getUnreadNotifications($user);
            $notificationCount = $this->notificationService->getUnreadCount($user);

            // Get products with low/critical stock for staff awareness (automatic filtering)
            $criticalProducts = $this->getAutomaticCriticalProducts();

            // Get staff's recent reports (5 most recent)
            $myReports = StockReport::with('product')
                ->where('reported_by', $user->id)
                ->latest()
                ->take(5)
                ->get();

            // Get total count of all reports by this staff
            $totalMyReports = StockReport::where('reported_by', $user->id)->count();

            // Get overall stock statistics for awareness
            $stockSummary = $this->stockMonitoringService->calculateStockStatus();

            return view('staff.dashboard', compact(
                'notifications',
                'notificationCount',
                'criticalProducts',
                'myReports',
                'totalMyReports',
                'stockSummary'
            ));
            
        } catch (\Exception $e) {
            Log::error('Staff dashboard failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            // Return dashboard with minimal data if there's an error
            $notifications = collect();
            $notificationCount = 0;
            $criticalProducts = collect();
            $myReports = collect();
            $totalMyReports = 0;
            $stockSummary = [
                'ready' => 0,
                'kritis' => 0,
                'habis' => 0,
                'total' => 0
            ];

            return view('staff.dashboard', compact(
                'notifications',
                'notificationCount',
                'criticalProducts',
                'myReports',
                'totalMyReports',
                'stockSummary'
            ))->with('error', 'Terjadi kesalahan saat memuat dashboard. Beberapa data mungkin tidak tersedia.');
        }
    }

    /**
     * Get real-time report data for AJAX requests.
     */
    public function getMyReports()
    {
        try {
            $user = Auth::user();
            
            // Get fresh data without caching for real-time updates
            $totalReports = StockReport::where('reported_by', $user->id)->count();
            
            $recentReports = StockReport::with('product')
                ->where('reported_by', $user->id)
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($report) {
                    return [
                        'id' => $report->id,
                        'product' => [
                            'id' => $report->product->id,
                            'name' => $report->product->name,
                            'code' => $report->product->code,
                        ],
                        'report_type' => $report->report_type,
                        'report_type_label' => $this->getReportTypeLabel($report->report_type),
                        'status' => $report->status,
                        'status_label' => ucfirst($report->status),
                        'created_at' => $report->created_at->toISOString(),
                        'time_ago' => $report->created_at->diffForHumans(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'total_reports' => $totalReports,
                    'recent_reports' => $recentReports,
                    'last_updated' => now()->toISOString()
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get staff reports failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat laporan staff',
                'data' => [
                    'total_reports' => 0,
                    'recent_reports' => [],
                    'last_updated' => now()->toISOString()
                ]
            ], 500);
        }
    }

    /**
     * Get report type label.
     */
    private function getReportTypeLabel(string $reportType): string
    {
        return match($reportType) {
            'out_of_stock' => 'Stok Habis',
            'low_stock' => 'Stok Menipis',
            'expired_stock' => 'Stok Kadaluarsa',
            default => 'Laporan Stok'
        };
    }

    /**
     * Clean up outdated stock notifications for all users.
     */
    private function cleanupOutdatedNotifications(): void
    {
        // Get all stock-related notifications
        $stockNotifications = Notification::whereIn('type', ['stock_alert', 'staff_report'])
            ->unread()
            ->get();

        $cleanedCount = 0;
        foreach ($stockNotifications as $notification) {
            $productId = $notification->data['product_id'] ?? null;
            if ($productId) {
                $product = Product::find($productId);
                if ($product) {
                    $currentStock = $product->total_stock;
                    $threshold = $product->stock_threshold_value;
                    
                    // If stock is now ready, delete the notification
                    if ($currentStock > $threshold) {
                        $notification->delete();
                        $cleanedCount++;
                    }
                }
            }
        }

        if ($cleanedCount > 0) {
            Log::info('Cleaned up outdated stock notifications on staff dashboard load', [
                'notifications_cleaned' => $cleanedCount,
                'staff_id' => Auth::id(),
            ]);
        }
    }

    /**
     * Get automatic critical products based on current stock status.
     */
    private function getAutomaticCriticalProducts(): \Illuminate\Support\Collection
    {
        // Don't cache this to ensure real-time updates
        return Product::with('stockBatches')
            ->where('is_active', true)
            ->get()
            ->filter(function ($product) {
                $stock = $product->total_stock;
                $threshold = $product->stock_threshold_value;
                // Only show products that are actually low/critical
                return $stock <= $threshold;
            })
            ->map(function ($product) {
                return [
                    'product' => $product,
                    'current_stock' => $product->total_stock,
                    'threshold' => $product->stock_threshold_value,
                    'status' => $product->stock_status,
                ];
            })
            ->sortBy('current_stock')
            ->take(10);
    }
}