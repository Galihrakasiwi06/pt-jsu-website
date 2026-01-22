<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CacheWarmingService
{
    private CacheManager $cacheManager;
    private OptimizedQueryService $optimizedQueryService;

    public function __construct(CacheManager $cacheManager, OptimizedQueryService $optimizedQueryService)
    {
        $this->cacheManager = $cacheManager;
        $this->optimizedQueryService = $optimizedQueryService;
    }

    /**
     * Warm all critical caches for optimal performance
     */
    public function warmAllCriticalCaches(): array
    {
        $startTime = microtime(true);
        $results = [
            'started_at' => now()->toISOString(),
            'caches_warmed' => [],
            'failed_caches' => [],
            'total_time' => 0,
            'success_count' => 0,
            'failure_count' => 0
        ];

        Log::info('Starting critical cache warming process');

        // Define critical caches to warm
        $criticalCaches = [
            'dashboard_stats' => [
                'key' => 'optimized_dashboard_stats',
                'callback' => fn() => $this->optimizedQueryService->getDashboardStats(),
                'type' => 'dashboard_stats',
                'priority' => 1
            ],
            'stock_status_summary' => [
                'key' => 'stock_status_summary', 
                'callback' => fn() => $this->optimizedQueryService->getStockStatusSummary(),
                'type' => 'stock_data',
                'priority' => 1
            ],
            'products_with_stock' => [
                'key' => 'products_with_stock',
                'callback' => fn() => $this->optimizedQueryService->getProductsWithStock(),
                'type' => 'product_catalog',
                'priority' => 2
            ],
            'recent_orders' => [
                'key' => 'optimized_order_history_10',
                'callback' => fn() => $this->optimizedQueryService->getOptimizedOrderHistory(10),
                'type' => 'dashboard_stats',
                'priority' => 2
            ],
            'expiring_products' => [
                'key' => 'expiring_products_30_10',
                'callback' => fn() => $this->optimizedQueryService->getExpiringProducts(30, 10),
                'type' => 'stock_data',
                'priority' => 3
            ],
            'pending_reports' => [
                'key' => 'pending_stock_reports_5',
                'callback' => fn() => $this->optimizedQueryService->getPendingStockReports(5),
                'type' => 'reports',
                'priority' => 3
            ]
        ];

        // Sort by priority (lower number = higher priority)
        uasort($criticalCaches, fn($a, $b) => $a['priority'] <=> $b['priority']);

        // Warm each cache
        foreach ($criticalCaches as $cacheName => $config) {
            $cacheStartTime = microtime(true);
            
            try {
                $value = $config['callback']();
                $success = $this->cacheManager->put($config['key'], $value, $config['type']);
                
                $cacheTime = round((microtime(true) - $cacheStartTime) * 1000, 2);
                
                if ($success) {
                    $results['caches_warmed'][$cacheName] = [
                        'key' => $config['key'],
                        'type' => $config['type'],
                        'priority' => $config['priority'],
                        'time_ms' => $cacheTime,
                        'data_size' => $this->getDataSize($value)
                    ];
                    $results['success_count']++;
                } else {
                    throw new \Exception('Failed to store cache value');
                }
                
            } catch (\Exception $e) {
                $cacheTime = round((microtime(true) - $cacheStartTime) * 1000, 2);
                
                $results['failed_caches'][$cacheName] = [
                    'key' => $config['key'],
                    'error' => $e->getMessage(),
                    'time_ms' => $cacheTime
                ];
                $results['failure_count']++;
                
                Log::error('Failed to warm cache', [
                    'cache_name' => $cacheName,
                    'key' => $config['key'],
                    'error' => $e->getMessage()
                ]);
            }
        }

        $results['total_time'] = round((microtime(true) - $startTime) * 1000, 2);
        $results['completed_at'] = now()->toISOString();

        Log::info('Cache warming completed', [
            'success_count' => $results['success_count'],
            'failure_count' => $results['failure_count'],
            'total_time_ms' => $results['total_time']
        ]);

        return $results;
    }

    /**
     * Warm dashboard-specific caches
     */
    public function warmDashboardCaches(): array
    {
        $results = [
            'started_at' => now()->toISOString(),
            'caches_warmed' => [],
            'failed_caches' => []
        ];

        $dashboardCaches = [
            'dashboard_stats' => fn() => $this->optimizedQueryService->getDashboardStats(),
            'recent_orders' => fn() => $this->optimizedQueryService->getOptimizedOrderHistory(5),
            'pending_reports' => fn() => $this->optimizedQueryService->getPendingStockReports(5)
        ];

        foreach ($dashboardCaches as $cacheName => $callback) {
            try {
                $value = $callback();
                $key = $cacheName === 'dashboard_stats' ? 'optimized_dashboard_stats' : 
                       ($cacheName === 'recent_orders' ? 'optimized_order_history_5' : 'pending_stock_reports_5');
                
                $this->cacheManager->put($key, $value, 'dashboard_stats');
                $results['caches_warmed'][] = $cacheName;
                
            } catch (\Exception $e) {
                $results['failed_caches'][$cacheName] = $e->getMessage();
                Log::error('Failed to warm dashboard cache', [
                    'cache' => $cacheName,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $results['completed_at'] = now()->toISOString();
        return $results;
    }

    /**
     * Warm stock-related caches
     */
    public function warmStockCaches(): array
    {
        $results = [
            'started_at' => now()->toISOString(),
            'caches_warmed' => [],
            'failed_caches' => []
        ];

        $stockCaches = [
            'stock_status_summary' => fn() => $this->optimizedQueryService->getStockStatusSummary(),
            'products_with_stock' => fn() => $this->optimizedQueryService->getProductsWithStock(),
            'expiring_products' => fn() => $this->optimizedQueryService->getExpiringProducts(30, 10)
        ];

        foreach ($stockCaches as $cacheName => $callback) {
            try {
                $value = $callback();
                $key = $cacheName === 'expiring_products' ? 'expiring_products_30_10' : $cacheName;
                
                $this->cacheManager->put($key, $value, 'stock_data');
                $results['caches_warmed'][] = $cacheName;
                
            } catch (\Exception $e) {
                $results['failed_caches'][$cacheName] = $e->getMessage();
                Log::error('Failed to warm stock cache', [
                    'cache' => $cacheName,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $results['completed_at'] = now()->toISOString();
        return $results;
    }

    /**
     * Scheduled cache warming (called by Laravel scheduler)
     */
    public function scheduledWarmup(): void
    {
        Log::info('Starting scheduled cache warmup');
        
        try {
            $results = $this->warmAllCriticalCaches();
            
            // Log summary
            Log::info('Scheduled cache warmup completed', [
                'success_count' => $results['success_count'],
                'failure_count' => $results['failure_count'],
                'total_time_ms' => $results['total_time']
            ]);
            
            // Alert if too many failures
            if ($results['failure_count'] > 2) {
                Log::warning('High cache warming failure rate', [
                    'failure_count' => $results['failure_count'],
                    'failed_caches' => array_keys($results['failed_caches'])
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Scheduled cache warmup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Warm caches after data updates
     */
    public function warmAfterUpdate(string $updateType): array
    {
        $results = ['warmed_caches' => [], 'update_type' => $updateType];
        
        switch ($updateType) {
            case 'product_updated':
                $results = array_merge($results, $this->warmStockCaches());
                // Also warm dashboard stats as product changes affect totals
                $this->cacheManager->put(
                    'optimized_dashboard_stats',
                    $this->optimizedQueryService->getDashboardStats(),
                    'dashboard_stats'
                );
                break;
                
            case 'stock_updated':
                $results = array_merge($results, $this->warmStockCaches());
                $results = array_merge($results, $this->warmDashboardCaches());
                break;
                
            case 'order_updated':
                $results = array_merge($results, $this->warmDashboardCaches());
                break;
                
            default:
                Log::warning('Unknown update type for cache warming', ['type' => $updateType]);
        }
        
        return $results;
    }

    /**
     * Get cache warming schedule recommendations
     */
    public function getWarmingSchedule(): array
    {
        return [
            'critical_caches' => [
                'frequency' => 'every 5 minutes',
                'caches' => ['dashboard_stats', 'stock_status_summary'],
                'reason' => 'High-frequency access, real-time requirements'
            ],
            'important_caches' => [
                'frequency' => 'every 15 minutes', 
                'caches' => ['products_with_stock', 'recent_orders'],
                'reason' => 'Moderate access frequency, user-facing data'
            ],
            'background_caches' => [
                'frequency' => 'every 30 minutes',
                'caches' => ['expiring_products', 'pending_reports'],
                'reason' => 'Lower access frequency, background processes'
            ],
            'full_warmup' => [
                'frequency' => 'every hour',
                'description' => 'Complete cache refresh for all critical data'
            ]
        ];
    }

    /**
     * Get estimated data size for logging
     */
    private function getDataSize($data): string
    {
        try {
            $serialized = serialize($data);
            $bytes = strlen($serialized);
            
            if ($bytes < 1024) {
                return $bytes . ' B';
            } elseif ($bytes < 1048576) {
                return round($bytes / 1024, 2) . ' KB';
            } else {
                return round($bytes / 1048576, 2) . ' MB';
            }
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Monitor cache warming performance
     */
    public function getWarmingStats(): array
    {
        // This would typically pull from a monitoring system
        // For now, return basic cache stats
        return $this->cacheManager->getCacheStats();
    }
}