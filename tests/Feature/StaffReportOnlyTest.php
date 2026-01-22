<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockBatch;
use App\Models\StockReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StaffReportOnlyTest extends TestCase
{
    use RefreshDatabase;
    #[Test]
    public function dashboard_only_shows_staff_reports_not_system_reports()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff', 'name' => 'John Staff']);
        
        // Create system user (should be excluded)
        $systemUser = User::factory()->create([
            'name' => 'Sistem Otomatis',
            'email' => 'system@jayasatwaunggul.com',
            'role' => 'staff'
        ]);

        $this->actingAs($admin);

        $product1 = Product::factory()->create(['name' => 'Product 1']);
        $product2 = Product::factory()->create(['name' => 'Product 2']);
        $product3 = Product::factory()->create(['name' => 'Product 3']);

        // Create stock reports from staff (should appear)
        $staffReport1 = StockReport::factory()->create([
            'product_id' => $product1->id,
            'reported_by' => $staff->id,
            'report_type' => 'out_of_stock',
            'status' => 'pending',
            'message' => 'Staff report: Product habis'
        ]);

        $staffReport2 = StockReport::factory()->create([
            'product_id' => $product2->id,
            'reported_by' => $staff->id,
            'report_type' => 'low_stock',
            'status' => 'pending',
            'message' => 'Staff report: Product menipis'
        ]);

        // Create system report (should NOT appear)
        $systemReport = StockReport::factory()->create([
            'product_id' => $product3->id,
            'reported_by' => $systemUser->id,
            'report_type' => 'out_of_stock',
            'status' => 'pending',
            'message' => 'System report: Auto generated'
        ]);

        Cache::flush();

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $pendingReports = $response->viewData('pendingStockReports');

        // Should only show 2 staff reports, not the system report
        $this->assertCount(2, $pendingReports, 'Should only show staff reports');
        
        // Check that staff reports are included
        $reportIds = $pendingReports->pluck('id')->toArray();
        $this->assertContains($staffReport1->id, $reportIds);
        $this->assertContains($staffReport2->id, $reportIds);
        
        // Check that system report is excluded
        $this->assertNotContains($systemReport->id, $reportIds);
        
        // Verify reporter information
        foreach ($pendingReports as $report) {
            $this->assertFalse($report->is_automatic, 'All reports should be marked as non-automatic');
            $this->assertEquals('John Staff', $report->reporter->name);
            $this->assertNotEquals('system@jayasatwaunggul.com', $report->reporter->email);
        }
    }
    #[Test]
    public function dashboard_only_shows_habis_and_menipis_reports_from_staff()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff', 'name' => 'Jane Staff']);
        $this->actingAs($admin);

        $product1 = Product::factory()->create(['name' => 'Product Habis']);
        $product2 = Product::factory()->create(['name' => 'Product Menipis']);
        $product3 = Product::factory()->create(['name' => 'Product Other']);

        // Create reports for different types
        $habisReport = StockReport::factory()->create([
            'product_id' => $product1->id,
            'reported_by' => $staff->id,
            'report_type' => 'out_of_stock', // habis
            'status' => 'pending'
        ]);

        $menipisReport = StockReport::factory()->create([
            'product_id' => $product2->id,
            'reported_by' => $staff->id,
            'report_type' => 'low_stock', // menipis
            'status' => 'pending'
        ]);

        // Create report with different type (should be excluded if exists)
        $otherReport = StockReport::factory()->create([
            'product_id' => $product3->id,
            'reported_by' => $staff->id,
            'report_type' => 'expired_stock', // not habis or menipis
            'status' => 'pending'
        ]);

        Cache::flush();

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $pendingReports = $response->viewData('pendingStockReports');

        // Should only show habis and menipis reports
        $this->assertCount(2, $pendingReports, 'Should only show habis and menipis reports');
        
        $reportTypes = $pendingReports->pluck('report_type')->toArray();
        $this->assertContains('out_of_stock', $reportTypes);
        $this->assertContains('low_stock', $reportTypes);
        $this->assertNotContains('expired_stock', $reportTypes);
    }
    #[Test]
    public function dashboard_shows_empty_state_when_no_staff_reports()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create system user
        $systemUser = User::factory()->create([
            'email' => 'system@jayasatwaunggul.com'
        ]);

        $product = Product::factory()->create();

        // Create only system reports (should not appear)
        StockReport::factory()->create([
            'product_id' => $product->id,
            'reported_by' => $systemUser->id,
            'report_type' => 'out_of_stock',
            'status' => 'pending'
        ]);

        Cache::flush();

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $pendingReports = $response->viewData('pendingStockReports');
        
        $this->assertCount(0, $pendingReports, 'Should show no reports when only system reports exist');
        
        // Check that empty state message is appropriate
        $response->assertSee('Tidak ada laporan pending dari staff');
        $response->assertSee('Laporan stok habis dan menipis dari staff akan muncul di sini');
    }
    #[Test]
    public function dashboard_excludes_resolved_staff_reports()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($admin);

        $product1 = Product::factory()->create(['name' => 'Product Pending']);
        $product2 = Product::factory()->create(['name' => 'Product Resolved']);

        // Create pending report (should appear)
        $pendingReport = StockReport::factory()->create([
            'product_id' => $product1->id,
            'reported_by' => $staff->id,
            'report_type' => 'out_of_stock',
            'status' => 'pending'
        ]);

        // Create resolved report (should NOT appear)
        $resolvedReport = StockReport::factory()->create([
            'product_id' => $product2->id,
            'reported_by' => $staff->id,
            'report_type' => 'out_of_stock',
            'status' => 'resolved'
        ]);

        Cache::flush();

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $pendingReports = $response->viewData('pendingStockReports');
        
        $this->assertCount(1, $pendingReports, 'Should only show pending reports');
        $this->assertEquals($pendingReport->id, $pendingReports->first()->id);
    }
}