<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;

class StockReportResolutionPropertyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * **Feature: stock-report-resolution-fix, Property 1: Route accessibility**
     * For any valid stock report ID and authenticated admin, accessing the resolve endpoint should return HTTP 200, not 404
     * **Validates: Requirements 1.1**
     */
    public function test_route_accessibility_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            // Use database transactions for each iteration
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create();
                
                // Create a random stock report
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                ]);
                
                // Test that the resolve route is accessible
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $this->faker->optional()->sentence()
                    ]);
                
                // Should not return 404
                $this->assertNotEquals(404, $response->getStatusCode(), 
                    "Route should be accessible for report ID {$stockReport->id} in iteration {$i}");
                
                // Should return either 200 (JSON) or 302 (redirect)
                $this->assertContains($response->getStatusCode(), [200, 302], 
                    "Route should return valid response code for report ID {$stockReport->id} in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 2: Status update consistency**
     * For any stock report that is resolved, the status field should change to "resolved" and remain consistent across all database queries
     * **Validates: Requirements 1.2**
     */
    public function test_status_update_consistency_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create();
                
                // Create a random stock report with non-resolved status
                $initialStatus = $this->faker->randomElement(['pending', 'acknowledged']);
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $initialStatus,
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                ]);
                
                // Resolve the report
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $this->faker->optional()->sentence()
                    ]);
                
                // Verify status consistency across different query methods
                $stockReport->refresh();
                $this->assertEquals('resolved', $stockReport->status, 
                    "Status should be 'resolved' after resolution in iteration {$i}");
                
                // Test consistency via direct database query
                $dbReport = StockReport::find($stockReport->id);
                $this->assertEquals('resolved', $dbReport->status, 
                    "Status should be consistent in direct DB query in iteration {$i}");
                
                // Test consistency via relationship query
                $productReports = $product->stockReports()->where('id', $stockReport->id)->first();
                $this->assertEquals('resolved', $productReports->status, 
                    "Status should be consistent in relationship query in iteration {$i}");
                
                // Test consistency via scope query
                $resolvedReports = StockReport::resolved()->where('id', $stockReport->id)->first();
                $this->assertNotNull($resolvedReports, 
                    "Report should be found in resolved scope in iteration {$i}");
                $this->assertEquals('resolved', $resolvedReports->status, 
                    "Status should be consistent in scope query in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 3: Admin tracking completeness**
     * For any resolved stock report, the acknowledged_by field should contain the admin ID and acknowledged_at should contain a valid timestamp
     * **Validates: Requirements 1.3**
     */
    public function test_admin_tracking_completeness_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create();
                
                // Create a random stock report
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                    'acknowledged_by' => null, // Ensure it starts as null
                    'acknowledged_at' => null, // Ensure it starts as null
                ]);
                
                $beforeTime = now();
                
                // Resolve the report
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $this->faker->optional()->sentence()
                    ]);
                
                $afterTime = now();
                
                // Verify admin tracking fields are properly set
                $stockReport->refresh();
                
                $this->assertEquals($admin->id, $stockReport->acknowledged_by, 
                    "acknowledged_by should contain admin ID in iteration {$i}");
                
                $this->assertNotNull($stockReport->acknowledged_at, 
                    "acknowledged_at should not be null in iteration {$i}");
                
                // Verify timestamp is within reasonable range (with some tolerance)
                $acknowledgedAt = $stockReport->acknowledged_at;
                $this->assertTrue($acknowledgedAt >= $beforeTime->subSeconds(5) && $acknowledgedAt <= $afterTime->addSeconds(5), 
                    "acknowledged_at should be within resolution timeframe in iteration {$i}. Expected between {$beforeTime} and {$afterTime}, got {$acknowledgedAt}");
                
                // Verify the admin relationship works
                $this->assertNotNull($stockReport->acknowledger, 
                    "acknowledger relationship should work in iteration {$i}");
                $this->assertEquals($admin->id, $stockReport->acknowledger->id, 
                    "acknowledger should be the correct admin in iteration {$i}");
                
                // Verify admin can be found via relationship
                $adminReports = $admin->acknowledgedReports()->where('id', $stockReport->id)->first();
                $this->assertNotNull($adminReports, 
                    "Report should be found via admin relationship in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }
}