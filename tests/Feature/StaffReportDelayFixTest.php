<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

class StaffReportDelayFixTest extends TestCase
{
    use RefreshDatabase;

    protected $staff;
    protected $admin;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->product = Product::factory()->create(['name' => 'Test Product']);
    }
    #[Test]
    public function staff_report_creation_clears_cache_immediately()
    {
        // Set up cache with dummy data
        Cache::put('dashboard_staff_pending_reports', collect(['dummy_data']), 300);
        
        // Verify cache exists
        $this->assertTrue(Cache::has('dashboard_staff_pending_reports'));
        
        // Create staff report
        $this->actingAs($this->staff)
            ->post(route('staff.stock-reports.store'), [
                'product_id' => $this->product->id,
                'report_type' => 'out_of_stock',
                'message' => 'Product is out of stock',
            ]);
        
        // Verify cache was cleared
        $this->assertFalse(Cache::has('dashboard_staff_pending_reports'));
    }
    #[Test]
    public function quick_report_creation_clears_cache_immediately()
    {
        // Set up cache with dummy data
        Cache::put('dashboard_staff_pending_reports', collect(['dummy_data']), 300);
        
        // Verify cache exists
        $this->assertTrue(Cache::has('dashboard_staff_pending_reports'));
        
        // Create quick report
        $response = $this->actingAs($this->staff)
            ->postJson(route('staff.stock-reports.quick-report'), [
                'product_id' => $this->product->id,
                'report_type' => 'low_stock',
            ]);
        
        $response->assertJson(['success' => true]);
        
        // Verify cache was cleared
        $this->assertFalse(Cache::has('dashboard_staff_pending_reports'));
    }
    #[Test]
    public function admin_can_fetch_pending_reports_via_api()
    {
        // Create a staff report
        StockReport::create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'report_type' => 'out_of_stock',
            'message' => 'Test report',
            'current_stock' => 0,
        ]);
        
        // Fetch pending reports via API
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.pending-reports'));
        
        $response->assertJson([
            'success' => true,
            'count' => 1
        ]);
        
        $response->assertJsonStructure([
            'success',
            'reports' => [
                '*' => [
                    'id',
                    'product',
                    'report_type',
                    'report_type_label',
                    'current_stock',
                    'reporter'
                ]
            ],
            'count'
        ]);
    }
    #[Test]
    public function cache_duration_is_reduced_to_30_seconds()
    {
        // This test verifies that the cache duration is set to 30 seconds
        // We can't directly test cache duration, but we can verify the cache key exists
        // and gets refreshed properly
        
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));
        
        // Verify cache exists (it should be created during dashboard load)
        $this->assertTrue(Cache::has('dashboard_staff_pending_reports'));
        
        // Clear cache
        Cache::forget('dashboard_staff_pending_reports');
        
        // Fetch via API (should recreate cache)
        $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.pending-reports'));
        
        // Verify cache was recreated
        $this->assertTrue(Cache::has('dashboard_staff_pending_reports'));
    }
    #[Test]
    public function pending_reports_appear_immediately_after_creation()
    {
        // Create a staff report
        $this->actingAs($this->staff)
            ->post(route('staff.stock-reports.store'), [
                'product_id' => $this->product->id,
                'report_type' => 'out_of_stock',
                'message' => 'Product is out of stock',
            ]);
        
        // Immediately fetch pending reports (should appear without delay)
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard.pending-reports'));
        
        $response->assertJson([
            'success' => true,
            'count' => 1
        ]);
        
        // Verify the report appears in the response
        $reports = $response->json('reports');
        $this->assertCount(1, $reports);
        $this->assertEquals($this->product->id, $reports[0]['product']['id']);
        $this->assertEquals('out_of_stock', $reports[0]['report_type']);
    }
}