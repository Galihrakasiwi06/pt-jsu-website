<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Stock Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the stock monitoring system.
    |
    */

    'default_threshold' => env('STOCK_DEFAULT_THRESHOLD', 10),

    'monitoring' => [
        'enabled' => env('STOCK_MONITORING_ENABLED', true),
        'cache_ttl' => env('STOCK_MONITORING_CACHE_TTL', 300), // 5 minutes
        'broadcast_channel' => env('STOCK_BROADCAST_CHANNEL', 'stock-monitoring'),
    ],

    'thresholds' => [
        'low_stock' => env('STOCK_LOW_THRESHOLD', 100),
        'critical_stock' => env('STOCK_CRITICAL_THRESHOLD', 50),
        'out_of_stock' => env('STOCK_OUT_OF_STOCK_THRESHOLD', 0),
    ],
];