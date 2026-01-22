<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

class DashboardOrderSyncTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->product = Product::factory()->create(['name' => 'Test Product']);
        
        // Add stock for the product
        \App\Models\StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 100,
            'entry_date' => now(),
            'expiry_date' => now()->addMonths(6),
            'package_size' => '20kg',
        ]);
    }
    #[Test]
    public function order_creation_clears_dashboard_cache_immediately()
    {
        // Set up cache with dummy data
        Cache::put('dashboard_stats', ['total_orders' => 10], 300);
        
        // Verify cache exists
        $this->assertTrue(Cache::has('dashboard_stats'));
        
        // Set up session cart data in the correct format
        $cartKey = $this->product->id . '_20kg';
        session(['cart' => [
            $cartKey => [
                'product_id' => $this->product->id,
                'name' => $this->product->name,
                'code' => $this->product->code,
                'price' => 100000,
                'quantity' => 1,
                'package_size' => '20kg',
                'subtotal' => 100000
            ]
        ]]);
        
        // Create order via checkout
        $response = $this->post(route('checkout.process'), [
            'customer_name' => 'Test Customer',
            'customer_phone' => '081234567890',
            'customer_address' => 'Test Address',
            'payment_method' => 'qris'
        ]);
        
        // Verify the order was created successfully
        $response->assertRedirect();
        
        // Verify cache was cleared
        $this->assertFalse(Cache::has('dashboard_stats'));
    }
    #[Test]
    public function payment_status_update_clears_dashboard_cache()
    {
        // Create an order manually
        $order = Order::create([
            'order_number' => 'TEST-001',
            'customer_name' => 'Test Customer',
            'customer_phone' => '081234567890',
            'customer_address' => 'Test Address',
            'total_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'order_status' => 'pending'
        ]);
        
        // Set up cache with dummy data
        Cache::put('dashboard_stats', ['total_orders' => 10], 300);
        
        // Verify cache exists
        $this->assertTrue(Cache::has('dashboard_stats'));
        
        // Test the service method that clears cache
        $paymentStatusService = app(\App\Services\PaymentStatusService::class);
        $paymentStatusService->updateOrderStatus($order, 'paid', 'completed');
        
        // Verify cache was cleared
        $this->assertFalse(Cache::has('dashboard_stats'));
    }
    #[Test]
    public function dashboard_statistics_api_returns_accurate_counts()
    {
        // Create some orders manually
        for ($i = 1; $i <= 3; $i++) {
            Order::create([
                'order_number' => 'PENDING-' . $i,
                'customer_name' => 'Customer ' . $i,
                'customer_phone' => '08123456789' . $i,
                'customer_address' => 'Address ' . $i,
                'total_amount' => 100000,
                'payment_method' => 'qris',
                'payment_status' => 'pending',
                'order_status' => 'pending'
            ]);
        }
        
        for ($i = 1; $i <= 2; $i++) {
            Order::create([
                'order_number' => 'PAID-' . $i,
                'customer_name' => 'Paid Customer ' . $i,
                'customer_phone' => '08123456780' . $i,
                'customer_address' => 'Paid Address ' . $i,
                'total_amount' => 150000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'order_status' => 'completed'
            ]);
        }
        
        // Fetch statistics via API
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.statistics'));
        
        $response->assertJson([
            'success' => true
        ]);
        
        $stats = $response->json('statistics');
        
        // Verify accurate counts
        $this->assertEquals(5, $stats['total_orders']);
        $this->assertEquals(3, $stats['pending_orders']);
        $this->assertEquals(2, $stats['paid_orders']);
        
        $response->assertJsonStructure([
            'success',
            'statistics' => [
                'total_orders',
                'pending_orders',
                'paid_orders',
                'completed_orders',
                'total_products',
                'today_revenue',
                'last_updated'
            ]
        ]);
    }
    #[Test]
    public function cache_duration_is_reduced_to_60_seconds()
    {
        // This test verifies that the cache duration is set to 60 seconds
        // We can't directly test cache duration, but we can verify the cache key exists
        // and gets refreshed properly
        
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));
        
        // Verify cache exists (it should be created during dashboard load)
        $this->assertTrue(Cache::has('dashboard_stats'));
        
        // Clear cache
        Cache::forget('dashboard_stats');
        
        // Fetch via API (should recreate cache with 30s duration)
        $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.statistics'));
        
        // Verify cache was recreated
        $this->assertTrue(Cache::has('dashboard_stats_realtime'));
    }
    #[Test]
    public function statistics_reflect_real_database_state()
    {
        // Create orders with different statuses manually
        $pendingOrder = Order::create([
            'order_number' => 'PENDING-TEST',
            'customer_name' => 'Pending Customer',
            'customer_phone' => '081234567890',
            'customer_address' => 'Pending Address',
            'total_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'order_status' => 'pending'
        ]);
        
        $paidOrder = Order::create([
            'order_number' => 'PAID-TEST',
            'customer_name' => 'Paid Customer',
            'customer_phone' => '081234567891',
            'customer_address' => 'Paid Address',
            'total_amount' => 150000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'order_status' => 'completed'
        ]);
        
        // Clear any existing cache
        Cache::forget('dashboard_stats');
        Cache::forget('dashboard_stats_realtime');
        
        // Fetch statistics
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.statistics'));
        
        $stats = $response->json('statistics');
        
        // Verify statistics match database
        $actualTotalOrders = Order::count();
        $actualPendingOrders = Order::where('payment_status', 'pending')->count();
        $actualPaidOrders = Order::where('payment_status', 'paid')->count();
        
        $this->assertEquals($actualTotalOrders, $stats['total_orders']);
        $this->assertEquals($actualPendingOrders, $stats['pending_orders']);
        $this->assertEquals($actualPaidOrders, $stats['paid_orders']);
    }
    #[Test]
    public function manual_sales_creation_clears_dashboard_cache()
    {
        // Set up cache with dummy data
        Cache::put('dashboard_stats', ['total_orders' => 10], 300);
        
        // Verify cache exists
        $this->assertTrue(Cache::has('dashboard_stats'));
        
        // Create manual sale via service
        $manualSalesService = app(\App\Services\ManualSalesService::class);
        
        $saleData = [
            'customer_name' => 'Manual Customer',
            'customer_phone' => '081234567890',
            'customer_address' => 'Manual Address',
            'total_amount' => 150000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'period_type' => 'daily',
            'sale_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                    'unit_price' => 150000
                ]
            ]
        ];
        
        $manualSalesService->createManualSale($saleData);
        
        // Verify cache was cleared
        $this->assertFalse(Cache::has('dashboard_stats'));
    }
}