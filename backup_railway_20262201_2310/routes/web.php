<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\ManualSalesController;
use App\Http\Controllers\Admin\ProductPhotoController;

// Custom storage route to handle file serving - MUST BE FIRST
Route::get('/file-storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    
    if (file_exists($filePath) && is_file($filePath)) {
        return response()->file($filePath);
    }
    
    abort(404);
})->where('path', '.*')->name('file.storage');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cartKey}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartKey}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/checkout/payment-failed/{order}', [CheckoutController::class, 'paymentFailed'])->name('checkout.payment-failed');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
Route::post('/checkout/{order}/update-payment-status', [CheckoutController::class, 'updatePaymentStatus'])->name('checkout.update-payment-status');

// Midtrans Webhook
Route::post('/midtrans/notification', [\App\Http\Controllers\MidtransWebhookController::class, 'notification'])->name('midtrans.notification');
Route::post('/midtrans/webhook', [\App\Http\Controllers\MidtransWebhookController::class, 'notification'])->name('midtrans.webhook');

// Payment Status Check Routes
Route::get('/payment/check/{orderNumber}', [\App\Http\Controllers\PaymentStatusController::class, 'checkStatus'])->name('payment.check');
Route::get('/payment/check-all-pending', [\App\Http\Controllers\PaymentStatusController::class, 'checkAllPending'])->name('payment.checkAllPending');

// Real-Time Payment Routes
Route::get('/payment/stream-updates', [\App\Http\Controllers\RealTimePaymentController::class, 'streamPaymentUpdates'])->name('payment.stream');
Route::get('/payment/instant-check/{orderNumber}', [\App\Http\Controllers\RealTimePaymentController::class, 'instantCheck'])->name('payment.instant');

// Staff Routes
Route::prefix('staff')->name('staff.')->group(function () {
    Route::middleware(['auth', 'staff'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Staff\StaffDashboardController::class, 'index'])->name('dashboard');
        
        // Dashboard API endpoints with rate limiting
        Route::middleware('throttle:60,1')->group(function () {
            Route::get('/dashboard/my-reports', [\App\Http\Controllers\Staff\StaffDashboardController::class, 'getMyReports'])->name('dashboard.my-reports');
        });
        Route::get('/orders', [\App\Http\Controllers\Staff\OrderController::class, 'index'])->name('orders');
        Route::get('/products', [\App\Http\Controllers\Staff\ProductController::class, 'index'])->name('products');
        Route::get('/profile', [\App\Http\Controllers\Staff\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Staff\ProfileController::class, 'update'])->name('profile.update');
        
        // Stock Reports
        Route::get('/stock-reports', [\App\Http\Controllers\Staff\StockReportController::class, 'index'])->name('stock-reports.index');
        Route::get('/stock-reports/create', [\App\Http\Controllers\Staff\StockReportController::class, 'create'])->name('stock-reports.create');
        Route::post('/stock-reports', [\App\Http\Controllers\Staff\StockReportController::class, 'store'])->name('stock-reports.store');
        Route::post('/stock-reports/quick-report', [\App\Http\Controllers\Staff\StockReportController::class, 'quickReport'])->name('stock-reports.quick-report');
        
        // Notifications
        Route::middleware('notification.rate.limit')->group(function () {
            Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'getUnread'])->name('notifications.unread');
            Route::get('/notifications/count', [\App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.count');
            Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        });
    });
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    // Protected routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/pending-reports', [DashboardController::class, 'getPendingReports'])->name('dashboard.pending-reports');
        Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics'])->name('dashboard.statistics');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        // Profile Management
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::delete('/profile/avatar', [\App\Http\Controllers\Admin\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
        
        // Product Management
        Route::resource('products', AdminProductController::class)->except(['show']);
        
        // Product Photo Management
        Route::post('/products/{product}/photos', [ProductPhotoController::class, 'store'])->name('products.photos.store');
        Route::delete('/products/{product}/photos/{photo}', [ProductPhotoController::class, 'destroy'])->name('products.photos.destroy');
        Route::post('/products/{product}/photos/{photo}/set-primary', [ProductPhotoController::class, 'setPrimary'])->name('products.photos.setPrimary');
        Route::post('/products/{product}/photos/reorder', [ProductPhotoController::class, 'reorder'])->name('products.photos.reorder');
        
        // Stock Management
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::post('/stock/add', [StockController::class, 'addStock'])->name('stock.add');
        Route::patch('/stock/{id}/adjust', [StockController::class, 'adjustStock'])->name('stock.adjust');
        Route::patch('/stock/{productId}/update-manual', [StockController::class, 'updateManual'])->name('stock.updateManual');
        Route::get('/stock/low', [StockController::class, 'lowStock'])->name('stock.low');
        
        // Transaction Management
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{order}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::post('/transactions/{order}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
        
        // Analytics
        Route::get('/analytics/sales', [AnalyticsController::class, 'sales'])->name('analytics.sales');
        Route::get('/analytics/stock', [AnalyticsController::class, 'stock'])->name('analytics.stock');
        Route::get('/analytics/fifo-fefo', [AnalyticsController::class, 'fifoFefo'])->name('analytics.fifoFefo');
        
        // Sales Reports
        Route::get('/reports', [SalesReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/total-revenue', [SalesReportController::class, 'getTotalRevenue'])->name('reports.total-revenue');
        Route::get('/reports/yearly', [SalesReportController::class, 'getYearlySales'])->name('reports.yearly');
        Route::get('/reports/monthly', [SalesReportController::class, 'getMonthlySales'])->name('reports.monthly');
        Route::get('/reports/weekly', [SalesReportController::class, 'getWeeklySales'])->name('reports.weekly');
        Route::get('/reports/daily', [SalesReportController::class, 'getDailySales'])->name('reports.daily');
        Route::post('/reports/export', [SalesReportController::class, 'exportReport'])->name('reports.export');
        
        // Manual Sales Entry
        Route::resource('manual-sales', ManualSalesController::class);
        Route::get('/manual-sales/stock/check', [ManualSalesController::class, 'getAvailableStock'])->name('manual-sales.stock.check');
        
        // Stock Reports Management
        Route::get('/stock-reports', [\App\Http\Controllers\Admin\StockReportController::class, 'index'])->name('stock-reports.index');
        Route::get('/stock-reports/{stockReport}', [\App\Http\Controllers\Admin\StockReportController::class, 'show'])->name('stock-reports.show');
        Route::post('/stock-reports/{stockReport}/acknowledge', [\App\Http\Controllers\Admin\StockReportController::class, 'acknowledge'])->name('stock-reports.acknowledge');
        Route::post('/stock-reports/{stockReport}/resolve', [\App\Http\Controllers\Admin\StockReportController::class, 'resolve'])->name('stock-reports.resolve');
        Route::post('/stock-reports/bulk-update', [\App\Http\Controllers\Admin\StockReportController::class, 'bulkUpdate'])->name('stock-reports.bulk-update');
        
        // Notifications
        Route::middleware('notification.rate.limit')->group(function () {
            Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'getUnread'])->name('notifications.unread');
            Route::get('/notifications/count', [\App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.count');
            Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        });
    });
});
// Static files route for JS, CSS, etc - MUST BE LAST
Route::get('/js/{path}', function ($path) {
    $filePath = public_path('js/' . $path);
    
    if (file_exists($filePath) && is_file($filePath)) {
        return response()->file($filePath);
    }
    
    abort(404);
})->where('path', '.*')->name('static.js');

Route::get('/css/{path}', function ($path) {
    $filePath = public_path('css/' . $path);
    
    if (file_exists($filePath) && is_file($filePath)) {
        return response()->file($filePath);
    }
    
    abort(404);
})->where('path', '.*')->name('static.css');

Route::get('/images/{path}', function ($path) {
    $filePath = public_path('images/' . $path);
    
    if (file_exists($filePath) && is_file($filePath)) {
        return response()->file($filePath);
    }
    
    abort(404);
})->where('path', '.*')->name('static.images');

Route::get('/fonts/{path}', function ($path) {
    $filePath = public_path('fonts/' . $path);
    
    if (file_exists($filePath) && is_file($filePath)) {
        return response()->file($filePath);
    }
    
    abort(404);
})->where('path', '.*')->name('static.fonts');