<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Dashboard Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Configure cache TTL (Time To Live) for different dashboard components
    | to balance between performance and real-time data accuracy.
    |
    */

    'cache' => [
        // Main dashboard statistics cache (in seconds)
        'stats_ttl' => env('DASHBOARD_STATS_TTL', 60), // 1 minute default
        
        // Real-time statistics for AJAX updates (in seconds)
        'realtime_stats_ttl' => env('DASHBOARD_REALTIME_TTL', 30), // 30 seconds default
        
        // Recent orders cache (in seconds)
        'recent_orders_ttl' => env('DASHBOARD_ORDERS_TTL', 300), // 5 minutes default
        
        // Expiring products cache (in seconds)
        'expiring_products_ttl' => env('DASHBOARD_EXPIRING_TTL', 1800), // 30 minutes default
        
        // Stock reports cache (in seconds)
        'stock_reports_ttl' => env('DASHBOARD_REPORTS_TTL', 30), // 30 seconds default
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-refresh Configuration
    |--------------------------------------------------------------------------
    |
    | Configure automatic refresh intervals for dashboard components
    |
    */

    'refresh' => [
        // Statistics refresh interval (in milliseconds)
        'stats_interval' => env('DASHBOARD_REFRESH_STATS', 30000), // 30 seconds
        
        // Pending reports refresh interval (in milliseconds)
        'reports_interval' => env('DASHBOARD_REFRESH_REPORTS', 60000), // 1 minute
        
        // Enable/disable auto-refresh
        'enabled' => env('DASHBOARD_AUTO_REFRESH', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    |
    | Configure performance-related settings for dashboard
    |
    */

    'performance' => [
        // Maximum number of recent orders to display
        'max_recent_orders' => env('DASHBOARD_MAX_ORDERS', 5),
        
        // Maximum number of expiring products to display
        'max_expiring_products' => env('DASHBOARD_MAX_EXPIRING', 10),
        
        // Maximum number of pending reports to display
        'max_pending_reports' => env('DASHBOARD_MAX_REPORTS', 5),
        
        // Enable query optimization
        'optimize_queries' => env('DASHBOARD_OPTIMIZE_QUERIES', true),
    ],
];