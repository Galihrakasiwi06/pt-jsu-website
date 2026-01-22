<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\StockBatch;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class StockReportDataConsistencyPropertyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * **Feature: stock-report-resolution-fix, Property 14: Admin note accessibility**
     * Admin notes should be accessible to staff who created the reports and remain consistent across queries
     * **Validates: Requirements 3.4**
     */
    public function test_admin_note_accessibility_property()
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
                
                // Generate comprehensive admin notes
                $adminNotes = $this->faker->paragraphs(2, true);
                
                // Resolve the report with admin notes
                $response = $this->actingAs($admin)
                    ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                        'admin_notes' => $adminNotes
                    ]);
                
                // Verify admin notes are accessible via staff queries
                $stockReport->refresh();
                
                // Direct access by staff
                $staffReport = $staff->stockReports()->where('id', $stockReport->id)->first();
                $this->assertNotNull($staffReport, 
                    "Staff should be able to access their own report in iteration {$i}");
                $this->assertEquals($adminNotes, $staffReport->admin_notes, 
                    "Admin notes should be accessible via staff relationship in iteration {$i}");
                
                // Access via product relationship
                $productReport = $product->stockReports()
                    ->where('reported_by', $staff->id)
                    ->where('id', $stockReport->id)
                    ->first();
                $this->assertNotNull($productReport, 
                    "Report should be accessible via product relationship in iteration {$i}");
                $this->assertEquals($adminNotes, $productReport->admin_notes, 
                    "Admin notes should be accessible via product relationship in iteration {$i}");
                
                // Access via resolved scope
                $resolvedReport = StockReport::resolved()
                    ->where('reported_by', $staff->id)
                    ->where('id', $stockReport->id)
                    ->first();
                $this->assertNotNull($resolvedReport, 
                    "Report should be accessible via resolved scope in iteration {$i}");
                $this->assertEquals($adminNotes, $resolvedReport->admin_notes, 
                    "Admin notes should be accessible via resolved scope in iteration {$i}");
                
                // Verify notes are not corrupted or truncated
                $this->assertGreaterThan(50, strlen($stockReport->admin_notes), 
                    "Admin notes should not be truncated in iteration {$i}");
                $this->assertStringContainsString(substr($adminNotes, 0, 30), $stockReport->admin_notes, 
                    "Admin notes should contain original content in iteration {$i}");
                
                // Verify notes are readable and properly formatted
                $this->assertNotEmpty(trim($stockReport->admin_notes), 
                    "Admin notes should not be empty or whitespace-only in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 15: Stock-based notification removal**
     * Notifications should be removed based on current stock status, not just report resolution
     * **Validates: Requirements 3.5**
     */
    public function test_stock_based_notification_removal_property()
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
                
                // Create initial low stock
                $initialStock = $this->faker->numberBetween(10, $threshold - 10);
                $product->stockBatches()->create([
                    'quantity' => $initialStock,
                    'package_size' => '20kg',
                    'entry_date' => now(),
                ]);
                
                // Create stock reports
                $outOfStockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => 'pending',
                    'report_type' => 'out_of_stock',
                ]);
                
                $lowStockReport = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => 'pending',
                    'report_type' => 'low_stock',
                ]);
                
                // Create notifications based on stock status
                $stockAlertNotification = Notification::create([
                    'type' => 'stock_alert',
                    'title' => 'Stok Kritis',
                    'message' => "Produk {$product->name} stok menipis",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'status' => 'kritis',
                        'current_stock' => $initialStock,
                        'threshold' => $threshold,
                    ],
                    'user_id' => $staff->id,
                    'is_read' => false,
                ]);
                
                $staffReportNotification = Notification::create([
                    'type' => 'staff_report',
                    'title' => 'Laporan Staff',
                    'message' => "Staff melaporkan stok menipis",
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'staff_id' => $staff->id,
                    ],
                    'user_id' => $admin->id,
                    'is_read' => false,
                ]);
                
                // Test different stock update scenarios
                $scenarios = [
                    'sufficient_stock' => $threshold + $this->faker->numberBetween(20, 100),
                    'barely_sufficient' => $threshold + $this->faker->numberBetween(1, 10),
                    'still_insufficient' => $this->faker->numberBetween(max(1, $threshold - 20), $threshold - 1),
                ];
                
                $scenario = $this->faker->randomElement(array_keys($scenarios));
                $newStockQuantity = $scenarios[$scenario];
                
                // Calculate stock to add (ensure it's positive)
                $stockToAdd = max(1, $newStockQuantity - $initialStock);
                
                // Update stock to new level
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockToAdd,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Recalculate actual final stock after addition
                $actualFinalStock = $initialStock + $stockToAdd;
                
                // Verify notification removal based on stock status
                $remainingStockAlerts = Notification::where('id', $stockAlertNotification->id)->count();
                $remainingStaffReports = Notification::where('id', $staffReportNotification->id)->count();
                
                if ($actualFinalStock > $threshold) {
                    // Stock is now sufficient - notifications should be removed
                    $this->assertEquals(0, $remainingStockAlerts, 
                        "Stock alert notifications should be removed when stock is sufficient in scenario '{$scenario}' iteration {$i}");
                    $this->assertEquals(0, $remainingStaffReports, 
                        "Staff report notifications should be removed when stock is sufficient in scenario '{$scenario}' iteration {$i}");
                } else {
                    // Stock is still insufficient - notifications should remain
                    $this->assertEquals(1, $remainingStockAlerts, 
                        "Stock alert notifications should remain when stock is still insufficient in scenario '{$scenario}' iteration {$i}");
                    $this->assertEquals(1, $remainingStaffReports, 
                        "Staff report notifications should remain when stock is still insufficient in scenario '{$scenario}' iteration {$i}");
                }
                
                // Verify reports are resolved appropriately
                $outOfStockReport->refresh();
                $lowStockReport->refresh();
                
                // Out of stock reports should always be resolved when stock > 0
                if ($actualFinalStock > 0) {
                    $this->assertEquals('resolved', $outOfStockReport->status, 
                        "Out-of-stock report should be resolved when stock > 0 in scenario '{$scenario}' iteration {$i}");
                }
                
                // Low stock reports should be resolved only when above threshold
                if ($actualFinalStock > $threshold) {
                    $this->assertEquals('resolved', $lowStockReport->status, 
                        "Low-stock report should be resolved when stock > threshold in scenario '{$scenario}' iteration {$i}");
                } else {
                    $this->assertEquals('pending', $lowStockReport->status, 
                        "Low-stock report should remain pending when stock <= threshold in scenario '{$scenario}' iteration {$i}");
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 16: Pending report examination**
     * When stock is updated, all pending reports for the product should be examined for auto-resolution
     * **Validates: Requirements 4.1**
     */
    public function test_pending_report_examination_property()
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
                
                // Create multiple pending reports with different statuses and types
                $reports = [];
                
                // Pending reports
                for ($j = 0; $j < $this->faker->numberBetween(2, 4); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => 'pending',
                        'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                    ]);
                }
                
                // Acknowledged reports
                for ($j = 0; $j < $this->faker->numberBetween(1, 2); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => 'acknowledged',
                        'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                        'acknowledged_by' => $admin->id,
                        'acknowledged_at' => now()->subHours($this->faker->numberBetween(1, 24)),
                    ]);
                }
                
                // Already resolved reports (should not be affected)
                for ($j = 0; $j < $this->faker->numberBetween(0, 2); $j++) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $this->faker->randomElement([$staff1->id, $staff2->id]),
                        'status' => 'resolved',
                        'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                        'acknowledged_by' => $admin->id,
                        'acknowledged_at' => now()->subHours($this->faker->numberBetween(1, 48)),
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
                
                // Update stock to trigger examination
                $stockQuantity = $threshold + $this->faker->numberBetween(50, 150);
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockQuantity,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify all pending and acknowledged reports were examined
                $examinedCount = 0;
                $unchangedCount = 0;
                
                foreach ($reports as $report) {
                    $report->refresh();
                    $initialState = $initialStates[$report->id];
                    
                    if ($initialState['status'] === 'resolved') {
                        // Already resolved reports should remain unchanged
                        $this->assertEquals($initialState['status'], $report->status, 
                            "Already resolved report {$report->id} should remain unchanged in iteration {$i}");
                        $unchangedCount++;
                    } else {
                        // Pending and acknowledged reports should be examined for auto-resolution
                        $shouldBeResolved = match($report->report_type) {
                            'out_of_stock' => $stockQuantity > 0,
                            'low_stock' => $stockQuantity >= $threshold,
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
                            $examinedCount++;
                        } else {
                            // Report should remain in its current state if conditions not met
                            $this->assertEquals($initialState['status'], $report->status, 
                                "Report {$report->id} should remain in current state if conditions not met in iteration {$i}");
                        }
                    }
                }
                
                // Verify that examination occurred (at least some reports were processed)
                $this->assertGreaterThan(0, $examinedCount + $unchangedCount, 
                    "At least some reports should have been examined in iteration {$i}");
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 17: Sufficient stock auto-resolution**
     * When stock reaches sufficient levels, appropriate reports should be auto-resolved with correct logic
     * **Validates: Requirements 4.2**
     */
    public function test_sufficient_stock_auto_resolution_property()
    {
        // Run property test with 100 iterations
        for ($i = 0; $i < 100; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate random test data
                $admin = User::factory()->create(['role' => 'admin']);
                $staff = User::factory()->create(['role' => 'staff']);
                $threshold = $this->faker->numberBetween(100, 200);
                $product = Product::factory()->create([
                    'stock_threshold' => $threshold
                ]);
                
                // Create different stock scenarios
                $scenarios = [
                    'zero_to_sufficient' => [
                        'initial' => 0,
                        'final' => $threshold + $this->faker->numberBetween(50, 100)
                    ],
                    'low_to_sufficient' => [
                        'initial' => $this->faker->numberBetween(10, $threshold - 10),
                        'final' => $threshold + $this->faker->numberBetween(20, 80)
                    ],
                    'low_to_barely_sufficient' => [
                        'initial' => $this->faker->numberBetween(10, $threshold - 10),
                        'final' => $threshold + $this->faker->numberBetween(1, 10)
                    ],
                ];
                
                $scenario = $this->faker->randomElement(array_keys($scenarios));
                $stockLevels = $scenarios[$scenario];
                
                // Set initial stock
                if ($stockLevels['initial'] > 0) {
                    $product->stockBatches()->create([
                        'quantity' => $stockLevels['initial'],
                        'package_size' => '20kg',
                        'entry_date' => now(),
                    ]);
                }
                
                // Create reports based on initial stock level
                $reports = [];
                
                if ($stockLevels['initial'] <= 0) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $staff->id,
                        'status' => 'pending',
                        'report_type' => 'out_of_stock',
                        'current_stock' => $stockLevels['initial'],
                    ]);
                }
                
                if ($stockLevels['initial'] <= $threshold) {
                    $reports[] = StockReport::factory()->create([
                        'product_id' => $product->id,
                        'reported_by' => $staff->id,
                        'status' => 'pending',
                        'report_type' => 'low_stock',
                        'current_stock' => $stockLevels['initial'],
                    ]);
                }
                
                // Always add an expired stock report
                $reports[] = StockReport::factory()->create([
                    'product_id' => $product->id,
                    'reported_by' => $staff->id,
                    'status' => 'pending',
                    'report_type' => 'expired_stock',
                ]);
                
                // Update stock to final level
                $stockToAdd = $stockLevels['final'] - $stockLevels['initial'];
                $response = $this->actingAs($admin)
                    ->post(route('admin.stock.add'), [
                        'product_id' => $product->id,
                        'quantity' => $stockToAdd,
                        'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                        'entry_date' => now()->format('Y-m-d'),
                    ]);
                
                // Verify auto-resolution logic
                foreach ($reports as $report) {
                    $report->refresh();
                    
                    $shouldBeResolved = match($report->report_type) {
                        'out_of_stock' => $stockLevels['final'] > 0,
                        'low_stock' => $stockLevels['final'] >= $threshold,
                        'expired_stock' => true, // Always resolved when stock updated
                        default => false
                    };
                    
                    if ($shouldBeResolved) {
                        $this->assertEquals('resolved', $report->status, 
                            "Report {$report->id} of type {$report->report_type} should be auto-resolved in scenario '{$scenario}' iteration {$i}");
                        
                        // Verify resolution details
                        $this->assertEquals($admin->id, $report->acknowledged_by, 
                            "Report {$report->id} should be acknowledged by admin in iteration {$i}");
                        $this->assertNotNull($report->acknowledged_at, 
                            "Report {$report->id} should have acknowledged_at timestamp in iteration {$i}");
                        $this->assertNotNull($report->admin_notes, 
                            "Report {$report->id} should have auto-generated admin notes in iteration {$i}");
                        
                        // Verify notes contain appropriate information
                        $this->assertStringContainsString('otomatis', $report->admin_notes, 
                            "Report {$report->id} notes should indicate automatic resolution in iteration {$i}");
                        
                        // Type-specific note verification
                        switch ($report->report_type) {
                            case 'out_of_stock':
                                $this->assertStringContainsString('Stok saat ini', $report->admin_notes, 
                                    "Out-of-stock report notes should mention current stock in iteration {$i}");
                                break;
                                
                            case 'low_stock':
                                $this->assertStringContainsString('threshold', $report->admin_notes, 
                                    "Low-stock report notes should mention threshold in iteration {$i}");
                                $this->assertStringContainsString((string)$threshold, $report->admin_notes, 
                                    "Low-stock report notes should mention threshold value in iteration {$i}");
                                break;
                                
                            case 'expired_stock':
                                $this->assertStringContainsString('kadaluarsa', $report->admin_notes, 
                                    "Expired-stock report notes should mention expiry handling in iteration {$i}");
                                break;
                        }
                    } else {
                        $this->assertEquals('pending', $report->status, 
                            "Report {$report->id} of type {$report->report_type} should remain pending in scenario '{$scenario}' iteration {$i}");
                    }
                }
                
            } finally {
                DB::rollBack();
            }
        }
    }

    /**
     * **Feature: stock-report-resolution-fix, Property 18: Cache invalidation on resolution**
     * When reports are resolved, relevant caches should be invalidated to ensure fresh data
     * **Validates: Requirements 4.3**
     */
    public function test_cache_invalidation_on_resolution_property()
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
                    'status' => 'pending',
                    'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
                ]);
                
                // Set up cache entries that should be invalidated
                $cacheKeys = [
                    'dashboard_resolved_stock_reports',
                    'dashboard_staff_pending_reports',
                ];
                
                // Populate cache with dummy data
                foreach ($cacheKeys as $key) {
                    Cache::put($key, ['dummy_data' => 'test_value_' . $i], 3600);
                }
                
                // Verify cache is populated before resolution
                foreach ($cacheKeys as $key) {
                    $this->assertTrue(Cache::has($key), 
                        "Cache key '{$key}' should exist before resolution in iteration {$i}");
                }
                
                // Resolve the report (either manually or via auto-resolution)
                if ($this->faker->boolean()) {
                    // Manual resolution
                    $response = $this->actingAs($admin)
                        ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                            'admin_notes' => $this->faker->sentence()
                        ]);
                } else {
                    // Auto-resolution via stock update
                    $response = $this->actingAs($admin)
                        ->post(route('admin.stock.add'), [
                            'product_id' => $product->id,
                            'quantity' => $this->faker->numberBetween(50, 200),
                            'package_size' => $this->faker->randomElement(['20kg', '50kg']),
                            'entry_date' => now()->format('Y-m-d'),
                        ]);
                }
                
                // Verify cache invalidation occurred
                foreach ($cacheKeys as $key) {
                    $this->assertFalse(Cache::has($key), 
                        "Cache key '{$key}' should be invalidated after resolution in iteration {$i}");
                }
                
                // Verify report was resolved
                $stockReport->refresh();
                $this->assertEquals('resolved', $stockReport->status, 
                    "Report should be resolved in iteration {$i}");
                
                // Test cache repopulation works correctly
                Cache::put('dashboard_resolved_stock_reports', ['new_data' => 'after_resolution'], 3600);
                $this->assertTrue(Cache::has('dashboard_resolved_stock_reports'), 
                    "Cache should be repopulatable after invalidation in iteration {$i}");
                
                $cachedData = Cache::get('dashboard_resolved_stock_reports');
                $this->assertEquals(['new_data' => 'after_resolution'], $cachedData, 
                    "Cache should contain new data after repopulation in iteration {$i}");
                
            } finally {
                DB::rollBack();
                // Clean up cache
                Cache::flush();
            }
        }
    }
}