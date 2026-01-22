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

class AutomaticDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $staff;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test users
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        
        // Create test product with custom threshold
        $this->product = Product::factory()->create([
            'name' => 'Test Product',
            'stock_threshold' => 10,
        ]);
    }
    #[Test]
    public function admin_dashboard_shows_staff_pending_reports_for_low_stock_products()
    {
        // Create stock batch with low stock (below threshold)
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 5, // Below threshold of 10
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Act as admin and get dashboard
        $this->actingAs($this->admin);
        
        // Create a staff report (not automatic system report)
        \App\Models\StockReport::create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id, // Staff user, not system
            'report_type' => 'low_stock',
            'message' => 'Staff report: Product menipis',
            'current_stock' => 5,
            'status' => 'pending'
        ]);
        
        $controller = new DashboardController(
            app(\App\Services\AnalyticsService::class),
            app(\App\Services\StockService::class),
            app(\App\Services\StockMonitoringService::class),
            app(\App\Services\NotificationService::class)
        );

        $response = $controller->index();
        $data = $response->getData();

        // Assert that pending stock reports contain the low stock product
        $this->assertGreaterThan(0, $data['pendingStockReports']->count());
        
        $report = $data['pendingStockReports']->first();
        $this->assertEquals($this->product->id, $report->product->id);
        $this->assertEquals('low_stock', $report->report_type);
        $this->assertFalse($report->is_automatic); // Should be staff report, not automatic
        $this->assertEquals(5, $report->current_stock);
    }
    #[Test]
    public function admin_dashboard_does_not_show_reports_for_ready_stock_products()
    {
        // Create stock batch with good stock (above threshold)
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Above threshold of 10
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

        // Assert that no pending stock reports are shown
        $this->assertEquals(0, $data['pendingStockReports']->count());
    }
    #[Test]
    public function staff_dashboard_shows_critical_products_automatically()
    {
        // Create stock batch with critical stock
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 3, // Below threshold of 10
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

        // Assert that critical products contain the low stock product
        $this->assertGreaterThan(0, $data['criticalProducts']->count());
        
        $criticalProduct = $data['criticalProducts']->first();
        $this->assertEquals($this->product->id, $criticalProduct['product']->id);
        $this->assertEquals(3, $criticalProduct['current_stock']);
        $this->assertEquals('kritis', $criticalProduct['status']);
    }
    #[Test]
    public function staff_dashboard_does_not_show_ready_products()
    {
        // Create stock batch with good stock
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 100, // Above threshold of 10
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

        // Assert that no critical products are shown
        $this->assertEquals(0, $data['criticalProducts']->count());
    }
    #[Test]
    public function dashboard_updates_when_stock_changes_and_reports_filtered()
    {
        // Start with low stock
        $batch = StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 5, // Below threshold
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Act as admin and verify low stock shows up
        $this->actingAs($this->admin);
        
        // Create a staff report for low stock
        \App\Models\StockReport::create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id, // Staff user, not system
            'report_type' => 'low_stock',
            'message' => 'Staff report: Product menipis',
            'current_stock' => 5,
            'status' => 'pending'
        ]);
        
        $controller = new DashboardController(
            app(\App\Services\AnalyticsService::class),
            app(\App\Services\StockService::class),
            app(\App\Services\StockMonitoringService::class),
            app(\App\Services\NotificationService::class)
        );

        $response = $controller->index();
        $data = $response->getData();
        $this->assertGreaterThan(0, $data['pendingStockReports']->count());

        // Update stock to be ready
        $batch->update(['quantity' => 50]); // Above threshold

        // Clear cache to force recalculation
        \Illuminate\Support\Facades\Cache::flush();

        // Check dashboard again - report should be filtered out because stock is now above threshold
        $response = $controller->index();
        $data = $response->getData();
        
        // Assert that no pending reports are shown now (filtered by current stock level)
        $this->assertEquals(0, $data['pendingStockReports']->count());
    }
}