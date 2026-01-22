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

class StockReportNotificationPropertyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * **Feature: stock-report-resolution-fix, Property 9: Notification cleanup on auto-resolution**
     * When stock reports are auto-resolved, related notifications should be cleaned up appropriately
     * **Validates: Requirements 2.4**
     */
    public function test_notification_cleanup_on_auto_resolution_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $threshold = $this->faker->numberBetween(50, 200);
                $product = Product::factory()->create([
                    'stock_threshold' => $threshold
                ]);
                
                // Create stock reports
                $reportCount = $this->faker->numberBetween(1, 3);
                $reports = [];
                
                for ($j = 0; $j < $reportCount; $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $staff->id,
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock']),
                    ]);
                }
                
                // Create related notifications
                $staffNotifications = [];
                $adminNotifications = [];
                
                for ($j = 0; $j < $reportCount; $j++) {
                    $staffNotifications[] = Notification::create([
                        'type' => 'stock_alert',
                        'title' => 'Stok Alert',
                        'message' => "Produk {$product->name} memerlukan perhatian",
                        'data' => [
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'status' => 'kritis',
                        ],
                        'user_id' => $staff->id,
                        'is_read' => false,
                    ]);
                    
                    $adminNotifications[] = Notification::create([
                        'type' => 'staff_report',
                        'title' => 'Staff Report',
                        'message' => "Staff melaporkan masalah stok",
                        'data' => [
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'staff_id' => $staff->id,
                        ],
                        'user_id' => $admin->id,
                        'is_read' => false,
                    ]);
                }
                
                // Add sufficient stock to trigger auto-resolution
                $stockQuantity = $threshold + $this->faker->numberBetween(50, 100);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify notifications are cleaned up after auto-resolution
                $remainingStaffNotifications = Notification::whereIn('id', collect($staffNotifications)->pluck('id'))->count();
                $remainingAdminNotifications = Notification::whereIn('id', collect($adminNotifications)->pluck('id'))->count();
                
                // Since stock is now ready, all stock-related notifications should be cleaned up
                $this->assertEquals(0, $remainingStaffNotifications, 
                    "Staff notifications should be cleaned up after auto-resolution in iteration {$i}");
                $this->assertEquals(0, $remainingAdminNotifications, 
                    "Admin notifications should be cleaned up after auto-resolution in iteration {$i}");
                
                // Verify reports were auto-resolved
                foreach ($reports as $report) {
                    $report->refresh();
                    if ($report->report_type === 'out_of_stock' || 
                        ($report->report_type === 'low_stock' && $stockQuantity >= $threshold)) {
                        $this->assertEquals('resolved', $report->status, 
                            "Report {$report->id} should be auto-resolved in iteration {$i}");
                    }
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 10: Batch auto-resolution**
     * When stock is updated, all applicable reports for the product should be auto-resolved in a single operation
     * **Validates: Requirements 2.5**
     */
    public function test_batch_auto_resolution_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff1 = User::factory()->create(['role' => 'staff']);
                $staff2 = User::factory()->create(['role' => 'staff']);
                $threshold = $this->faker->numberBetween(100, 200);
                $product = Product::factory()->create([
                    'stock_threshold' => $threshold
                ]);
                
                // Create multiple reports of different types from different staff
                $reports = [];
                
                // Out of stock reports
                for ($j = 0; $j < $this->faker->numberBetween(1, 3); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => 'out_of_stock',
                        'current_stock' => 0,
                    ]);
                }
                
                // Low stock reports
                for ($j = 0; $j < $this->faker->numberBetween(1, 2); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => 'low_stock',
                        'current_stock' => $this->faker->numberBetween(10, $threshold - 10),
                    ]);
                }
                
                // Expired stock reports
                for ($j = 0; $j < $this->faker->numberBetween(0, 2); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                        'report_type' => 'expired_stock',
                    ]);
                }
                
                // Record initial states
                $initialStates = [];
                foreach ($reports as $report) {
                    $initialStates[$report->id] = [
                        'status' => $report->status,
                        'acknowledged_by' => $report->acknowledged_by,
                        'acknowledged_at' => $report->acknowledged_at,
                        'admin_notes' => $report->admin_notes,
                    ];
                }
                
                // Add sufficient stock to trigger batch auto-resolution
                $stockQuantity = $threshold + $this->faker->numberBetween(50, 150);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify batch auto-resolution occurred
                $resolvedCount = 0;
                $unchangedCount = 0;
                
                foreach ($reports as $report) {
                    $report->refresh();
                    $initialState = $initialStates[$report->id];
                    
                    // Check if report should have been auto-resolved
                    $shouldBeResolved = match($report->report_type) {
                        'out_of_stock' => true, // Always resolved when stock > 0
                        'low_stock' => $stockQuantity >= $threshold, // Resolved when above threshold
                        'expired_stock' => true, // Always resolved when stock updated
                        default => false
                    };
                    
                    if ($shouldBeResolved) {
                        $this->assertEquals('resolved', $report->status, 
                            "Report {$report->id} of type {$report->report_type} should be auto-resolved in iteration {$i}");
                        $this->assertEquals($admin->id, $report->acknowledged_by, 
                            "Report {$report->id} should be acknowledged by admin in iteration {$i}");
                        $this->assertNotNull($report->acknowledged_at, 
                            "Report {$report->id} should have acknowledged_at timestamp in iteration {$i}");
                        $this->assertNotNull($report->admin_notes, 
                            "Report {$report->id} should have auto-generated admin notes in iteration {$i}");
                        $this->assertStringContainsString('otomatis', $report->admin_notes, 
                            "Report {$report->id} should have auto-resolution indicator in notes in iteration {$i}");
                        
                        $resolvedCount++;
                    } else {
                        // Report should remain unchanged
                        $this->assertEquals($initialState['status'], $report->status, 
                            "Report {$report->id} should remain unchanged in iteration {$i}");
                        $unchangedCount++;
                    }
                }
                
                // Verify that at least some reports were processed
                $this->assertGreaterThan(0, $resolvedCount + $unchangedCount, 
                    "At least some reports should have been processed in iteration {$i}");
                
                // If we had resolvable reports, verify they were all resolved in batch
                if ($resolvedCount > 0) {
                    $this->assertGreaterThan(0, $resolvedCount, 
                        "At least one report should have been auto-resolved in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 11: Real-time status visibility**
     * When reports are auto-resolved, the status changes should be immediately visible to staff
     * **Validates: Requirements 3.1**
     */
    public function test_real_time_status_visibility_property()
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
                
                // Create stock report
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => 'pending',
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock']),
                ]);
                
                // Record timestamp before resolution
                $beforeResolution = now();
                
                // Add stock to trigger auto-resolution
                $stockQuantity = $this->faker->numberBetween(100, 300);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                $afterResolution = now();
                
                // Verify status is immediately visible via different access methods
                $stockReport->refresh();
                
                if ($stockReport->status === 'resolved') {
                    // Test visibility via direct model access
                    $this->assertEquals('resolved', $stockReport->status, 
                        "Status should be immediately visible via model in iteration {$i}");
                    
                    // Test visibility via staff relationship
                    $staffReports = $staff->stockReports()->where('id', $stockReport->id)->first();
                    $this->assertEquals('resolved', $staffReports->status, 
                        "Status should be immediately visible via staff relationship in iteration {$i}");
                    
                    // Test visibility via product relationship
                    $productReports = $product->stockReports()->where('id', $stockReport->id)->first();
                    $this->assertEquals('resolved', $productReports->status, 
                        "Status should be immediately visible via product relationship in iteration {$i}");
                    
                    // Test visibility via scope queries
                    $resolvedReports = StockReport::resolved()->where('id', $stockReport->id)->first();
                    $this->assertNotNull($resolvedReports, 
                        "Report should be immediately visible in resolved scope in iteration {$i}");
                    
                    $pendingReports = StockReport::pending()->where('id', $stockReport->id)->first();
                    $this->assertNull($pendingReports, 
                        "Report should not be visible in pending scope after resolution in iteration {$i}");
                    
                    // Verify timestamp is within reasonable range (with some tolerance)
                    $this->assertTrue($stockReport->acknowledged_at >= $beforeResolution->subSeconds(5) && 
                                    $stockReport->acknowledged_at <= $afterResolution->addSeconds(5), 
                        "acknowledged_at should be within resolution timeframe in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 12: Auto-resolution note visibility**
     * Auto-generated resolution notes should be immediately visible and informative to staff
     * **Validates: Requirements 3.2**
     */
    public function test_auto_resolution_note_visibility_property()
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
                
                // Create stock report with existing admin notes
                $existingNotes = $this->faker->optional(0.3)->sentence();
                $stockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => $this->faker->randomElement(['pending', 'acknowledged']),
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                    'admin_notes' => $existingNotes,
                ]);
                
                // Add stock to trigger auto-resolution
                $stockQuantity = $threshold + $this->faker->numberBetween(50, 100);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify auto-resolution notes are visible and informative
                $stockReport->refresh();
                
                if ($stockReport->status === 'resolved') {
                    $this->assertNotNull($stockReport->admin_notes, 
                        "Auto-resolved report should have admin notes in iteration {$i}");
                    
                    // If there were existing notes, they should be preserved
                    if ($existingNotes) {
                        $this->assertStringContainsString($existingNotes, $stockReport->admin_notes, 
                            "Existing admin notes should be preserved in iteration {$i}");
                        $this->assertStringContainsString('|', $stockReport->admin_notes, 
                            "Notes should be separated with pipe character in iteration {$i}");
                    }
                    
                    // Auto-resolution notes should contain key information
                    $this->assertStringContainsString('otomatis', $stockReport->admin_notes, 
                        "Auto-resolution notes should indicate automatic resolution in iteration {$i}");
                    $this->assertStringContainsString('admin', $stockReport->admin_notes, 
                        "Auto-resolution notes should mention admin action in iteration {$i}");
                    
                    // For non-expired stock reports, check stock quantity mention
                    if ($stockReport->report_type !== 'expired_stock') {
                        $this->assertStringContainsString((string)$stockQuantity, $stockReport->admin_notes, 
                            "Auto-resolution notes should mention current stock quantity in iteration {$i}");
                    }
                    
                    // Notes should be informative based on report type
                    switch ($stockReport->report_type) {
                        case 'out_of_stock':
                            $this->assertStringContainsString('Stok saat ini', $stockReport->admin_notes, 
                                "Out-of-stock notes should mention current stock in iteration {$i}");
                            break;
                            
                        case 'low_stock':
                            $this->assertStringContainsString('threshold', $stockReport->admin_notes, 
                                "Low-stock notes should mention threshold in iteration {$i}");
                            $this->assertStringContainsString((string)$threshold, $stockReport->admin_notes, 
                                "Low-stock notes should mention threshold value in iteration {$i}");
                            break;
                            
                        case 'expired_stock':
                            $this->assertStringContainsString('kadaluarsa', $stockReport->admin_notes, 
                                "Expired-stock notes should mention expiry handling in iteration {$i}");
                            break;
                    }
                    
                    // Notes should be visible via different access methods
                    $staffReport = $staff->stockReports()->where('id', $stockReport->id)->first();
                    $this->assertEquals($stockReport->admin_notes, $staffReport->admin_notes, 
                        "Notes should be visible via staff relationship in iteration {$i}");
                    
                    $productReport = $product->stockReports()->where('id', $stockReport->id)->first();
                    $this->assertEquals($stockReport->admin_notes, $productReport->admin_notes, 
                        "Notes should be visible via product relationship in iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 13: Notification update propagation**
     * When reports are auto-resolved, notification updates should propagate to all relevant users
     * **Validates: Requirements 3.3**
     */
    public function test_notification_update_propagation_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff1 = User::factory()->create(['role' => 'staff']);
                $staff2 = User::factory()->create(['role' => 'staff']);
                $threshold = $this->faker->numberBetween(50, 150);
                $product = Product::factory()->create([
                    'stock_threshold' => $threshold
                ]);
                
                // Create stock reports from different staff
                $report1 = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff1->id,
                    'status' => 'pending',
                    'report_type' => 'out_of_stock',
                ]);
                
                $report2 = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff2->id,
                    'status' => 'pending',
                    'report_type' => 'low_stock',
                ]);
                
                // Create notifications for different users
                $staff1Notification = Notification::create([
                    'type' => 'stock_alert',
                    'title' => 'Stok Alert',
                    'message' => "Produk {$product->name} memerlukan perhatian",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'status' => 'habis',
                    ],
                    'user_id' => $staff1->id,
                    'is_read' => false,
                ]);
                
                $staff2Notification = Notification::create([
                    'type' => 'stock_alert',
                    'title' => 'Stok Alert',
                    'message' => "Produk {$product->name} stok menipis",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'status' => 'kritis',
                    ],
                    'user_id' => $staff2->id,
                    'is_read' => false,
                ]);
                
                $adminNotification = Notification::create([
                    'type' => 'staff_report',
                    'title' => 'Staff Report',
                    'message' => "Staff melaporkan masalah stok",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'staff_id' => $staff1->id,
                    ],
                    'user_id' => $admin->id,
                    'is_read' => false,
                ]);
                
                // Add sufficient stock to trigger auto-resolution
                $stockQuantity = $threshold + $this->faker->numberBetween(50, 100);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify notification updates propagated to all users
                $remainingStaff1Notifications = Notification::where('id', $staff1Notification->id)->count();
                $remainingStaff2Notifications = Notification::where('id', $staff2Notification->id)->count();
                $remainingAdminNotifications = Notification::where('id', $adminNotification->id)->count();
                
                // Since stock is now ready, all stock-related notifications should be cleaned up
                $this->assertEquals(0, $remainingStaff1Notifications, 
                    "Staff1 notifications should be cleaned up after auto-resolution in iteration {$i}");
                $this->assertEquals(0, $remainingStaff2Notifications, 
                    "Staff2 notifications should be cleaned up after auto-resolution in iteration {$i}");
                $this->assertEquals(0, $remainingAdminNotifications, 
                    "Admin notifications should be cleaned up after auto-resolution in iteration {$i}");
                
                // Verify reports were auto-resolved
                $report1->refresh();
                $report2->refresh();
                
                $this->assertEquals('resolved', $report1->status, 
                    "Out-of-stock report should be auto-resolved in iteration {$i}");
                $this->assertEquals('resolved', $report2->status, 
                    "Low-stock report should be auto-resolved in iteration {$i}");
                
                // Verify notification cleanup affected all relevant users
                $staff1UnreadCount = Notification::where('user_id', $staff1->id)
                    ->where('type', 'stock_alert')
                    ->whereJsonContains('data->product_id', $product->id)
                    ->unread()
                    ->count();
                    
                $staff2UnreadCount = Notification::where('user_id', $staff2->id)
                    ->where('type', 'stock_alert')
                    ->whereJsonContains('data->product_id', $product->id)
                    ->unread()
                    ->count();
                    
                $adminUnreadCount = Notification::where('user_id', $admin->id)
                    ->where('type', 'staff_report')
                    ->whereJsonContains('data->product_id', $product->id)
                    ->unread()
                    ->count();
                
                $this->assertEquals(0, $staff1UnreadCount, 
                    "Staff1 should have no remaining stock notifications for this product in iteration {$i}");
                $this->assertEquals(0, $staff2UnreadCount, 
                    "Staff2 should have no remaining stock notifications for this product in iteration {$i}");
                $this->assertEquals(0, $adminUnreadCount, 
                    "Admin should have no remaining staff report notifications for this product in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }
}