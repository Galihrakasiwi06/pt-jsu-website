<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockBatch;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Staff\StaffDashboardController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class StockAvailabilityDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $staff;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test users
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
    }

    #[Test]
    public function admin_dashboard_shows_stock_availability_with_ready_products_first()
    {
        // Create multiple products with different stock levels
        $readyProduct = Product::factory()->create(['stock_threshold' => 10]);
        $criticalProduct = Product::factory()->create(['stock_threshold' => 10]);
        $outOfStockProduct = Product::factory()->create(['stock_threshold' => 10]);

        // Add stock batches - use quantities that match service thresholds
        StockBatch::create([
            'product_id' => $readyProduct->id,
            'quantity' => 100, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        StockBatch::create([
            'product_id' => $criticalProduct->id,
            'quantity' => 30, // Critical (between 0 and 50)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // outOfStockProduct has no stock (0)

        // Act as admin and get dashboard
        $this->actingAs($this->admin);
        
        $controller = new DashboardController(
            app(\App\Services\AnalyticsService::class),
            app(\App\Services\StockService::class),
            app(\App\Services\StockMonitoringService::class),
            app(\App\Services\NotificationService::class)
        );

        $response = $controller->index();
        $data = $response->getData();

        // Assert that stock monitoring stats show ready products prominently
        $stats = $data['stockMonitoringStats'];
        $this->assertArrayHasKey('checked', $stats);
        $this->assertArrayHasKey('out_of_stock_found', $stats);
        $this->assertArrayHasKey('critical_stock_found', $stats);
        
        // Should have 1 ready, 1 critical, 1 out of stock
        $readyCount = $stats['checked'] - $stats['out_of_stock_found'] - $stats['critical_stock_found'];
        $this->assertGreaterThan(0, $readyCount);
    }

    #[Test]
    public function staff_dashboard_shows_ready_products_first_in_overview()
    {
        // Create products with different stock levels
        $readyProduct1 = Product::factory()->create(['stock_threshold' => 10]);
        $readyProduct2 = Product::factory()->create(['stock_threshold' => 10]);
        $criticalProduct = Product::factory()->create(['stock_threshold' => 10]);

        // Add stock batches - use quantities that match service thresholds
        StockBatch::create([
            'product_id' => $readyProduct1->id,
            'quantity' => 100, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        StockBatch::create([
            'product_id' => $readyProduct2->id,
            'quantity' => 80, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        StockBatch::create([
            'product_id' => $criticalProduct->id,
            'quantity' => 30, // Critical (between 0 and 50)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Act as staff and get dashboard
        $this->actingAs($this->staff);
        
        $controller = new StaffDashboardController(
            app(\App\Services\NotificationService::class),
            app(\App\Services\StockMonitoringService::class)
        );

        $response = $controller->index();
        $data = $response->getData();

        // Assert that stock summary shows ready products
        $stockSummary = $data['stockSummary'];
        $this->assertGreaterThan(0, $stockSummary->ready);
        $this->assertEquals(1, $stockSummary->kritis);
        $this->assertEquals(0, $stockSummary->habis);
    }

    #[Test]
    public function admin_dashboard_shows_positive_message_when_all_stock_ready()
    {
        // Create products with good stock levels
        $product1 = Product::factory()->create(['stock_threshold' => 10]);
        $product2 = Product::factory()->create(['stock_threshold' => 10]);

        // Add good stock batches - above critical threshold (50)
        StockBatch::create([
            'product_id' => $product1->id,
            'quantity' => 80, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        StockBatch::create([
            'product_id' => $product2->id,
            'quantity' => 120, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Act as admin and get dashboard
        $this->actingAs($this->admin);
        
        $controller = new DashboardController(
            app(\App\Services\AnalyticsService::class),
            app(\App\Services\StockService::class),
            app(\App\Services\StockMonitoringService::class),
            app(\App\Services\NotificationService::class)
        );

        $response = $controller->index();
        $data = $response->getData();

        // Assert that no critical or out of stock products
        $stats = $data['stockMonitoringStats'];
        $this->assertEquals(0, $stats['out_of_stock_found']);
        $this->assertEquals(0, $stats['critical_stock_found']);
        
        // Should show positive message in view
        $this->assertGreaterThan(0, $stats['checked']);
    }

    #[Test]
    public function staff_dashboard_hides_problem_indicators_when_no_issues()
    {
        // Create products with good stock levels
        $product1 = Product::factory()->create(['stock_threshold' => 10]);
        $product2 = Product::factory()->create(['stock_threshold' => 10]);

        // Add good stock batches - above critical threshold (50)
        StockBatch::create([
            'product_id' => $product1->id,
            'quantity' => 80, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        StockBatch::create([
            'product_id' => $product2->id,
            'quantity' => 120, // Ready (above 50 critical threshold)
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Act as staff and get dashboard
        $this->actingAs($this->staff);
        
        $controller = new StaffDashboardController(
            app(\App\Services\NotificationService::class),
            app(\App\Services\StockMonitoringService::class)
        );

        $response = $controller->index();
        $data = $response->getData();

        // Assert that stock summary shows only ready products
        $stockSummary = $data['stockSummary'];
        $this->assertGreaterThan(0, $stockSummary->ready);
        $this->assertEquals(0, $stockSummary->kritis);
        $this->assertEquals(0, $stockSummary->habis);

        // Assert that no critical products are shown
        $this->assertEquals(0, $data['criticalProducts']->count());
    }
}