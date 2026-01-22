<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\StockBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

class StaffDashboardReportSyncTest extends TestCase
{
    use RefreshDatabase;

    protected $staff;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create staff user
        $this->staff = User::factory()->create([
            'role' => 'staff',
            'name' => 'Test Staff',
            'email' => 'staff@test.com'
        ]);
        
        // Create product
        $this->product = Product::factory()->create([
            'name' => 'Test Product',
            'code' => 'TEST001',
            'is_active' => true
        ]);
    }
    #[Test]
    public function staff_can_get_my_reports_via_api()
    {
        // Create some reports for the staff
        StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'report_type' => 'out_of_stock',
            'status' => 'pending'
        ]);

        StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'report_type' => 'low_stock',
            'status' => 'acknowledged'
        ]);

        // Act as staff and call API
        $response = $this->actingAs($this->staff)
            ->getJson('/staff/dashboard/my-reports');

        // Assert response structure
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_reports',
                    'recent_reports' => [
                        '*' => [
                            'id',
                            'product' => ['id', 'name', 'code'],
                            'report_type',
                            'report_type_label',
                            'status',
                            'status_label',
                            'created_at',
                            'time_ago'
                        ]
                    ],
                    'last_updated'
                ]
            ]);

        // Assert correct data
        $data = $response->json('data');
        $this->assertEquals(2, $data['total_reports']);
        $this->assertCount(2, $data['recent_reports']);
    }
    #[Test]
    public function staff_only_sees_their_own_reports()
    {
        // Create another staff user
        $otherStaff = User::factory()->create([
            'role' => 'staff',
            'name' => 'Other Staff',
            'email' => 'other@test.com'
        ]);

        // Create reports for both staff
        StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'report_type' => 'out_of_stock'
        ]);

        StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $otherStaff->id,
            'report_type' => 'low_stock'
        ]);

        // Act as first staff
        $response = $this->actingAs($this->staff)
            ->getJson('/staff/dashboard/my-reports');

        // Should only see own report
        $data = $response->json('data');
        $this->assertEquals(1, $data['total_reports']);
        $this->assertCount(1, $data['recent_reports']);
    }
    #[Test]
    public function report_creation_clears_staff_dashboard_cache()
    {
        // Set some cache data
        Cache::put("staff_dashboard_report_count_{$this->staff->id}", 5, 3600);
        Cache::put("staff_dashboard_recent_reports_{$this->staff->id}", [], 3600);

        // Verify cache exists
        $this->assertTrue(Cache::has("staff_dashboard_report_count_{$this->staff->id}"));
        $this->assertTrue(Cache::has("staff_dashboard_recent_reports_{$this->staff->id}"));

        // Create a report
        $this->actingAs($this->staff)
            ->postJson('/staff/stock-reports', [
                'product_id' => $this->product->id,
                'report_type' => 'out_of_stock',
                'message' => 'Test report'
            ]);

        // Verify cache is cleared
        $this->assertFalse(Cache::has("staff_dashboard_report_count_{$this->staff->id}"));
        $this->assertFalse(Cache::has("staff_dashboard_recent_reports_{$this->staff->id}"));
    }
    #[Test]
    public function quick_report_creation_clears_staff_dashboard_cache()
    {
        // Set some cache data
        Cache::put("staff_dashboard_report_count_{$this->staff->id}", 5, 3600);
        Cache::put("staff_dashboard_recent_reports_{$this->staff->id}", [], 3600);

        // Verify cache exists
        $this->assertTrue(Cache::has("staff_dashboard_report_count_{$this->staff->id}"));
        $this->assertTrue(Cache::has("staff_dashboard_recent_reports_{$this->staff->id}"));

        // Create a quick report
        $this->actingAs($this->staff)
            ->postJson('/staff/stock-reports/quick-report', [
                'product_id' => $this->product->id,
                'report_type' => 'out_of_stock'
            ]);

        // Verify cache is cleared
        $this->assertFalse(Cache::has("staff_dashboard_report_count_{$this->staff->id}"));
        $this->assertFalse(Cache::has("staff_dashboard_recent_reports_{$this->staff->id}"));
    }
    #[Test]
    public function api_endpoint_has_rate_limiting()
    {
        // Make multiple requests quickly
        for ($i = 0; $i < 65; $i++) {
            $response = $this->actingAs($this->staff)
                ->getJson('/staff/dashboard/my-reports');
            
            if ($i < 60) {
                $response->assertStatus(200);
            } else {
                // Should be rate limited after 60 requests per minute
                $response->assertStatus(429);
                break;
            }
        }
    }
    #[Test]
    public function api_returns_fresh_data_without_caching()
    {
        // First call
        $response1 = $this->actingAs($this->staff)
            ->getJson('/staff/dashboard/my-reports');
        
        $data1 = $response1->json('data');
        $this->assertEquals(0, $data1['total_reports']);

        // Create a report
        StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'report_type' => 'out_of_stock'
        ]);

        // Second call should immediately show the new report
        $response2 = $this->actingAs($this->staff)
            ->getJson('/staff/dashboard/my-reports');
        
        $data2 = $response2->json('data');
        $this->assertEquals(1, $data2['total_reports']);
        $this->assertCount(1, $data2['recent_reports']);
    }
    #[Test]
    public function dashboard_shows_correct_total_report_count()
    {
        // Create multiple reports (more than 5 to test total vs recent)
        for ($i = 0; $i < 7; $i++) {
            StockReport::factory()->create([
                'product_id' => $this->product->id,
                'reported_by' => $this->staff->id,
                'report_type' => 'out_of_stock'
            ]);
        }

        // Check dashboard view
        $response = $this->actingAs($this->staff)
            ->get('/staff/dashboard');

        $response->assertStatus(200);
        
        // Check that totalMyReports is passed to view
        $response->assertViewHas('totalMyReports', 7);
        $response->assertViewHas('myReports');
        
        // Check that myReports only contains 5 items (recent)
        $myReports = $response->viewData('myReports');
        $this->assertCount(5, $myReports);
        
        // But totalMyReports should be 7
        $totalMyReports = $response->viewData('totalMyReports');
        $this->assertEquals(7, $totalMyReports);
    }
    #[Test]
    public function api_shows_total_count_vs_recent_count_correctly()
    {
        // Create 8 reports
        for ($i = 0; $i < 8; $i++) {
            StockReport::factory()->create([
                'product_id' => $this->product->id,
                'reported_by' => $this->staff->id,
                'report_type' => 'low_stock'
            ]);
        }

        // API should return total count = 8, but recent reports = 5
        $response = $this->actingAs($this->staff)
            ->getJson('/staff/dashboard/my-reports');

        $data = $response->json('data');
        $this->assertEquals(8, $data['total_reports']); // Total count
        $this->assertCount(5, $data['recent_reports']); // Only 5 recent reports
    }
}