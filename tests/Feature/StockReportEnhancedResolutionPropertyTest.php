<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;

class StockReportEnhancedResolutionPropertyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * **Feature: stock-report-resolution-fix, Property 4: Notification cleanup on resolution**
     * For any stock report that is resolved, all related stock notifications should be cleaned up if stock is now ready
     * **Validates: Requirements 1.4**
     */
    public function test_notification_cleanup_on_resolution_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create([
                    'stock_threshold' => $this->faker->numberBetween(50, 200)
                ]);
                
                // Create stock report
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock']),
                ]);
                
                // Create related notifications
                $staffNotification = Notification::create([
                    'type' => 'stock_alert',
                    'title' => 'Stok Menipis',
                    'message' => "Produk {$product->name} stok menipis",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'status' => 'kritis',
                    ],
                    'user_id' => $staff->id,
                    'is_read' => false,
                ]);
                
                $adminNotification = Notification::create([
                    'type' => 'staff_report',
                    'title' => 'Laporan Stok',
                    'message' => "Staff melaporkan stok menipis",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'staff_id' => $staff->id,
                    ],
                    'user_id' => $admin->id,
                    'is_read' => false,
                ]);
                
                // Add sufficient stock to make product ready
                $product->stockBatches()->create([
                    'quantity' => $product->stock_threshold + 50,
                    'package_size' => '50kg',
                    'entry_date' => now(),
                ]);
                
                // Resolve the report
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $this->faker->sentence()
                    ]);
                
                // Verify notifications are cleaned up when stock is ready
                $remainingStaffNotifications = Notification::where('id', $staffNotification->id)->count();
                $remainingAdminNotifications = Notification::where('id', $adminNotification->id)->count();
                
                // Since stock is now ready, notifications should be cleaned up
                $this->assertEquals(0, $remainingStaffNotifications, 
                    "Staff stock alert notification should be cleaned up when stock is ready in iteration {$i}");
                $this->assertEquals(0, $remainingAdminNotifications, 
                    "Admin staff report notification should be cleaned up when stock is ready in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 5: Admin notes persistence**
     * For any stock report that is resolved with admin notes, the notes should be persisted and retrievable
     * **Validates: Requirements 1.5**
     */
    public function test_admin_notes_persistence_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create();
                
                // Create stock report
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                ]);
                
                // Generate random admin notes
                $adminNotes = $this->faker->paragraph();
                
                // Resolve the report with admin notes
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $adminNotes
                    ]);
                
                // Verify admin notes persistence across different query methods
                $stockReport->refresh();
                $this->assertEquals($adminNotes, $stockReport->admin_notes, 
                    "Admin notes should be persisted after resolution in iteration {$i}");
                
                // Test persistence via direct database query
                $dbReport = StockReport::find($stockReport->id);
                $this->assertEquals($adminNotes, $dbReport->admin_notes, 
                    "Admin notes should be consistent in direct DB query in iteration {$i}");
                
                // Test persistence via relationship query
                $productReports = $product->stockReports()->where('id', $stockReport->id)->first();
                $this->assertEquals($adminNotes, $productReports->admin_notes, 
                    "Admin notes should be consistent in relationship query in iteration {$i}");
                
                // Test persistence via admin relationship
                $adminReports = $admin->acknowledgedReports()->where('id', $stockReport->id)->first();
                $this->assertEquals($adminNotes, $adminReports->admin_notes, 
                    "Admin notes should be consistent in admin relationship query in iteration {$i}");
                
                // Test that notes are not truncated or corrupted
                $this->assertGreaterThan(10, strlen($stockReport->admin_notes), 
                    "Admin notes should not be truncated in iteration {$i}");
                $this->assertStringContainsString(substr($adminNotes, 0, 20), $stockReport->admin_notes, 
                    "Admin notes should contain original content in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 6: Auto-resolution for out of stock**
     * When stock is added to an out-of-stock product, all out-of-stock reports should be auto-resolved
     * **Validates: Requirements 2.1**
     */
    public function test_auto_resolution_out_of_stock_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create();
                
                // Create multiple out-of-stock reports
                $reportCount = $this->faker->numberBetween(1, 5);
                $reports = [];
                
                for ($j = 0; $j < $reportCount; $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $staff->id,
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => 'out_of_stock',
                        'current_stock' => 0,
                    ]);
                }
                
                // Add stock to the product
                $stockQuantity = $this->faker->numberBetween(10, 200);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify all out-of-stock reports are auto-resolved
                foreach ($reports as $report) {
                    $report->refresh();
                    $this->assertEquals('resolved', $report->status, 
                        "Out-of-stock report {$report->id} should be auto-resolved in iteration {$i}");
                    $this->assertEquals($admin->id, $report->acknowledged_by, 
                        "Out-of-stock report {$report->id} should be acknowledged by admin in iteration {$i}");
                    $this->assertStringContainsString('otomatis', $report->admin_notes, 
                        "Out-of-stock report {$report->id} should have auto-resolution note in iteration {$i}");
                    $this->assertNotNull($report->acknowledged_at, 
                        "Out-of-stock report {$report->id} should have acknowledged_at timestamp in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 7: Auto-resolution for low stock**
     * When stock is added above threshold for a low-stock product, all low-stock reports should be auto-resolved
     * **Validates: Requirements 2.2**
     */
    public function test_auto_resolution_low_stock_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $threshold = $this->faker->numberBetween(50, 150);
                $product = Product::factory()->create([
                    'stock_threshold' => $threshold
                ]);
                
                // Add initial stock below threshold
                $initialStock = $this->faker->numberBetween(10, $threshold - 10);
                $product->stockBatches()->create([
                    'quantity' => $initialStock,
                    'package_size' => '20kg',
                    'entry_date' => now(),
                ]);
                
                // Create multiple low-stock reports
                $reportCount = $this->faker->numberBetween(1, 3);
                $reports = [];
                
                for ($j = 0; $j < $reportCount; $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $staff->id,
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => 'low_stock',
                        'current_stock' => $initialStock,
                    ]);
                }
                
                // Add stock to bring it above threshold
                $additionalStock = $threshold - $initialStock + $this->faker->numberBetween(10, 50);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $additionalStock,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify all low-stock reports are auto-resolved
                foreach ($reports as $report) {
                    $report->refresh();
                    $this->assertEquals('resolved', $report->status, 
                        "Low-stock report {$report->id} should be auto-resolved in iteration {$i}");
                    $this->assertEquals($admin->id, $report->acknowledged_by, 
                        "Low-stock report {$report->id} should be acknowledged by admin in iteration {$i}");
                    $this->assertStringContainsString('threshold', $report->admin_notes, 
                        "Low-stock report {$report->id} should mention threshold in auto-resolution note in iteration {$i}");
                    $this->assertNotNull($report->acknowledged_at, 
                        "Low-stock report {$report->id} should have acknowledged_at timestamp in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 8: Auto-resolution notes generation**
     * For any auto-resolved report, appropriate auto-generated notes should be created with context
     * **Validates: Requirements 2.3**
     */
    public function test_auto_resolution_notes_generation_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $product = Product::factory()->create([
                    'stock_threshold' => $this->faker->numberBetween(50, 150)
                ]);
                
                // Create different types of reports
                $reportTypes = ['out_of_stock', 'low_stock', 'expired_stock'];
                $reportType = $this->faker->randomElement($reportTypes);
                
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $reportType,
                ]);
                
                // Add stock to trigger auto-resolution
                $stockQuantity = $this->faker->numberBetween(100, 300);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify auto-resolution notes are generated appropriately
                $stockReport->refresh();
                
                if ($stockReport->status === 'resolved') {
                    $this->assertNotNull($stockReport->admin_notes, 
                        "Auto-resolved report should have admin notes in iteration {$i}");
                    
                    // Check that notes contain appropriate context based on report type
                    switch ($reportType) {
                        case 'out_of_stock':
                            $this->assertStringContainsString('otomatis', $stockReport->admin_notes, 
                                "Out-of-stock auto-resolution note should mention 'otomatis' in iteration {$i}");
                            $this->assertStringContainsString('Stok saat ini', $stockReport->admin_notes, 
                                "Out-of-stock auto-resolution note should mention current stock in iteration {$i}");
                            break;
                            
                        case 'low_stock':
                            $this->assertStringContainsString('threshold', $stockReport->admin_notes, 
                                "Low-stock auto-resolution note should mention threshold in iteration {$i}");
                            $this->assertStringContainsString('di atas', $stockReport->admin_notes, 
                                "Low-stock auto-resolution note should mention 'di atas' in iteration {$i}");
                            break;
                            
                        case 'expired_stock':
                            $this->assertStringContainsString('kadaluarsa', $stockReport->admin_notes, 
                                "Expired-stock auto-resolution note should mention 'kadaluarsa' in iteration {$i}");
                            $this->assertStringContainsString('ditangani', $stockReport->admin_notes, 
                                "Expired-stock auto-resolution note should mention 'ditangani' in iteration {$i}");
                            break;
                    }
                    
                    // Verify notes are informative and not empty
                    $this->assertGreaterThan(20, strlen($stockReport->admin_notes), 
                        "Auto-resolution notes should be informative in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }
}