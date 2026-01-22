<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Services\SalesReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

class SalesReportRevenueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }
    #[Test]
    public function sales_report_displays_total_revenue_prominently()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create some paid orders
        Order::create([
            'order_number' => 'ORD001',
            'customer_name' => 'Customer 1',
            'customer_phone' => '081234567890',
            'customer_address' => 'Test Address 1',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'total_amount' => 500000,
            'created_at' => now()
        ]);

        Order::create([
            'order_number' => 'ORD002',
            'customer_name' => 'Customer 2',
            'customer_phone' => '081234567891',
            'customer_address' => 'Test Address 2',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'total_amount' => 750000,
            'created_at' => now()
        ]);

        // Visit sales reports page
        $response = $this->actingAs($admin)->get('/admin/reports');

        $response->assertStatus(200);
        
        // Assert that total revenue is prominently displayed
        $response->assertSee('Total Pendapatan');
        $response->assertSee('1.250.000'); // Total of both orders (without Rp prefix in HTML)
        $response->assertSee('pesanan');
        
        // Assert that average order value is displayed
        $response->assertSee('Rata-rata Nilai Pesanan');
    }
    #[Test]
    public function sales_report_service_calculates_total_revenue_correctly()
    {
        // Create test orders
        Order::create([
            'order_number' => 'ORD001',
            'customer_name' => 'Customer 1',
            'customer_phone' => '081234567890',
            'customer_address' => 'Test Address 1',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'total_amount' => 100000,
            'created_at' => now()->subDays(30)
        ]);

        Order::create([
            'order_number' => 'ORD002',
            'customer_name' => 'Customer 2',
            'customer_phone' => '081234567891',
            'customer_address' => 'Test Address 2',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'total_amount' => 200000,
            'created_at' => now()
        ]);

        // Create unpaid order (should not be included)
        Order::create([
            'order_number' => 'ORD003',
            'customer_name' => 'Customer 3',
            'customer_phone' => '081234567892',
            'customer_address' => 'Test Address 3',
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'total_amount' => 300000,
            'created_at' => now()
        ]);

        $service = new SalesReportService();
        $stats = $service->getTotalRevenue();

        $this->assertEquals(300000, $stats['total_revenue']); // Only paid orders
        $this->assertEquals(2, $stats['total_orders']);
        $this->assertEquals(150000, $stats['average_order_value']); // 300000 / 2
    }
    #[Test]
    public function total_revenue_api_endpoint_returns_correct_data()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create test order
        Order::create([
            'order_number' => 'ORD001',
            'customer_name' => 'Customer 1',
            'customer_phone' => '081234567890',
            'customer_address' => 'Test Address 1',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'total_amount' => 500000,
            'created_at' => now()
        ]);

        // Call API endpoint
        $response = $this->actingAs($admin)->get('/admin/reports/total-revenue');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'total_revenue' => 500000,
                'total_orders' => 1,
                'average_order_value' => 500000,
            ]
        ]);
    }
    #[Test]
    public function sales_report_shows_period_specific_revenue_highlight()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Visit sales reports page
        $response = $this->actingAs($admin)->get('/admin/reports');

        $response->assertStatus(200);
        
        // Assert that period-specific revenue highlight section exists
        $response->assertSee('totalRevenueHighlight');
        $response->assertSee('totalRevenueAmount');
        $response->assertSee('revenuePeriod');
        $response->assertSee('revenueGrowth');
    }
    #[Test]
    public function sales_report_shows_enhanced_summary_cards()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Visit sales reports page
        $response = $this->actingAs($admin)->get('/admin/reports');

        $response->assertStatus(200);
        
        // Assert that enhanced summary cards are present
        $response->assertSee('Total Pesanan');
        $response->assertSee('Rata-rata Nilai Pesanan');
        $response->assertSee('Penjualan Manual');
        $response->assertSee('Penjualan Online');
        
        // Assert that cards have proper styling
        $response->assertSee('border-l-4 border-blue-500');
        $response->assertSee('border-l-4 border-green-500');
        $response->assertSee('border-l-4 border-purple-500');
        $response->assertSee('border-l-4 border-yellow-500');
    }
}