<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheManager
{
    /**
     * Cache stores for different data types
     */
    private const STORES = [
        'dashboard' => 'dashboard',
        'products' => 'products', 
        'stock' => 'stock',
        'notifications' => 'notifications',
        'default' => 'file'
    ];

    /**
     * Cache TTL configurations (in seconds)
     */
    private const TTL_CONFIG = [
        'dashboard_stats' => 60,           // 1 minute
        'product_catalog' => 300,          // 5 minutes
        'stock_data' => 60,                // 1 minute
        'notifications' => 30,             // 30 seconds
        'api_responses' => 120,            // 2 minutes
        'user_sessions' => 7200,           // 2 hours
        'reports' => 180,                  // 3 minutes
        'analytics' => 600,                // 10 minutes
    ];

    /**
     * Cache invalidation patterns
     */
    private const INVALIDATION_PATTERNS = [
        'product_updated' => [
            'products_*',
            'dashboard_stats',
            'stock_status_summary'
        ],
        'stock_updated' => [
            'stock_*',
            'dashboard_stats',
            'products_with_stock',
            'stock_status_summary',
            'expiring_products_*'
        ],
        'order_updated' => [
            'dashboard_stats',
            'optimized_order_history_*',
            'analytics_*'
        ],
        'notification_updated' => [
            'notifications_*'
        ]
    ];

    /**
     * Get cache with intelligent TTL selection
     */
    public function get(string $key, ?callable $callback = null, string $type = 'default'): mixed
    {
        $store = $this->getStore($type);
        $ttl = $this->getTTL($type);

        if ($callback === null) {
            return Cache::store($store)->get($key);
        }

        return Cache::store($store)->remember($key, $ttl, $callback);
    }

    /**
     * Set cache with automatic TTL and store selection
     */
    public function put(string $key, mixed $value, string $type = 'default', ?int $customTTL = null): bool
    {
        $store = $this->getStore($type);
        $ttl = $customTTL ?? $this->getTTL($type);

        return Cache::store($store)->put($key, $value, $ttl);
    }

    /**
     * Forget specific cache key
     */
    public function forget(string $key, string $type = 'default'): bool
    {
        $store = $this->getStore($type);
        return Cache::store($store)->forget($key);
    }

    /**
     * Intelligent cache invalidation based on patterns
     */
    public function invalidateByPattern(string $pattern): int
    {
        $invalidatedCount = 0;
        
        if (!isset(self::INVALIDATION_PATTERNS[$pattern])) {
            Log::warning('Unknown cache invalidation pattern', ['pattern' => $pattern]);
            return 0;
        }

        $patterns = self::INVALIDATION_PATTERNS[$pattern];
        
        foreach ($patterns as $cachePattern) {
            if (str_contains($cachePattern, '*')) {
                // Pattern-based invalidation
                $invalidatedCount += $this->invalidateWildcardPattern($cachePattern);
            } else {
                // Exact key invalidation
                if ($this->forget($cachePattern)) {
                    $invalidatedCount++;
                }
            }
        }

        Log::info('Cache invalidated by pattern', [
            'pattern' => $pattern,
            'invalidated_count' => $invalidatedCount
        ]);

        return $invalidatedCount;
    }

    /**
     * Invalidate cache keys matching wildcard pattern
     */
    private function invalidateWildcardPattern(string $pattern): int
    {
        $invalidatedCount = 0;
        
        // For file cache: try common variations
        $basePattern = str_replace('*', '', $pattern);
        for ($i = 1; $i <= 20; $i++) {
            $key = $basePattern . $i;
            if ($this->forget($key)) {
                $invalidatedCount++;
            }
        }
        
        return $invalidatedCount;
    }

    /**
     * Warm critical caches proactively
     */
    public function warmCriticalCaches(): array
    {
        $warmedCaches = [];
        
        try {
            // Warm dashboard statistics
            $warmedCaches['dashboard_stats'] = $this->warmCache(
                'optimized_dashboard_stats',
                function() {
                    return app(OptimizedQueryService::class)->getDashboardStats();
                },
                'dashboard_stats'
            );

            // Warm stock status summary
            $warmedCaches['stock_status'] = $this->warmCache(
                'stock_status_summary',
                function() {
                    return app(OptimizedQueryService::class)->getStockStatusSummary();
                },
                'stock_data'
            );

            // Warm products with stock
            $warmedCaches['products_stock'] = $this->warmCache(
                'products_with_stock',
                function() {
                    return app(OptimizedQueryService::class)->getProductsWithStock();
                },
                'product_catalog'
            );

            // Warm recent orders
            $warmedCaches['recent_orders'] = $this->warmCache(
                'optimized_order_history_10',
                function() {
                    return app(OptimizedQueryService::class)->getOptimizedOrderHistory(10);
                },
                'dashboard_stats'
            );

            Log::info('Critical caches warmed successfully', [
                'warmed_caches' => array_keys($warmedCaches),
                'timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to warm critical caches', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $warmedCaches;
    }

    /**
     * Warm individual cache entry
     */
    private function warmCache(string $key, callable $callback, string $type): bool
    {
        try {
            $value = $callback();
            return $this->put($key, $value, $type);
        } catch (\Exception $e) {
            Log::error('Failed to warm cache', [
                'key' => $key,
                'type' => $type,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get cache hit rate statistics
     */
    public function getCacheStats(): array
    {
        // For file cache, provide basic stats
        return [
            'hit_rate' => 'N/A (File Cache)',
            'hits' => 'N/A',
            'misses' => 'N/A',
            'total_requests' => 'N/A',
            'memory_usage' => 'File-based storage',
            'connected_clients' => 'N/A',
            'cache_driver' => config('cache.default', 'file'),
            'last_updated' => now()->toISOString()
        ];
    }

    /**
     * Clear all caches (use with caution)
     */
    public function clearAllCaches(): array
    {
        $clearedStores = [];
        
        foreach (self::STORES as $type => $store) {
            try {
                Cache::store($store)->flush();
                $clearedStores[] = $store;
            } catch (\Exception $e) {
                Log::error('Failed to clear cache store', [
                    'store' => $store,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::warning('All caches cleared', [
            'cleared_stores' => $clearedStores,
            'timestamp' => now()->toISOString()
        ]);

        return $clearedStores;
    }

    /**
     * Get appropriate cache store for data type
     */
    private function getStore(string $type): string
    {
        return self::STORES[$type] ?? self::STORES['default'];
    }

    /**
     * Get TTL for cache type
     */
    private function getTTL(string $type): int
    {
        return self::TTL_CONFIG[$type] ?? 300; // Default 5 minutes
    }

    /**
     * Health check for cache system
     */
    public function healthCheck(): array
    {
        $health = [
            'status' => 'healthy',
            'stores' => [],
            'redis_connection' => 'N/A (using file cache)',
            'cache_driver' => 'file',
            'timestamp' => now()->toISOString()
        ];

        // Check each cache store
        foreach (self::STORES as $type => $store) {
            try {
                $testKey = "health_check_{$type}_" . time();
                $testValue = 'test_' . uniqid();
                
                Cache::store($store)->put($testKey, $testValue, 10);
                $retrieved = Cache::store($store)->get($testKey);
                Cache::store($store)->forget($testKey);
                
                $health['stores'][$store] = [
                    'status' => $retrieved === $testValue ? 'healthy' : 'unhealthy',
                    'type' => $type
                ];
                
            } catch (\Exception $e) {
                $health['stores'][$store] = [
                    'status' => 'unhealthy',
                    'error' => $e->getMessage(),
                    'type' => $type
                ];
                $health['status'] = 'degraded';
            }
        }

        return $health;
    }
}