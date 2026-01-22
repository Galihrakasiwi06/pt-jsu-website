<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class StockReportResolutionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $admin;
    protected $staff;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->product = Product::factory()->create();
    }

    /** @test */
    public function admin_can_resolve_stock_report_via_post_request()
    {
        // Create a pending stock report
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'out_of_stock',
        ]);

        // Act as admin and resolve the report
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock-reports.resolve', $stockReport), [
                'admin_notes' => 'Stok telah diperbarui'
            ]);

        // Assert the response is successful
        $response->assertStatus(302); // Redirect back
        $response->assertSessionHas('success');

        // Assert the report status is updated
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertEquals($this->admin->id, $stockReport->acknowledged_by);
        $this->assertEquals('Stok telah diperbarui', $stockReport->admin_notes);
        $this->assertNotNull($stockReport->acknowledged_at);
    }

    /** @test */
    public function resolve_route_returns_404_for_nonexistent_report()
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/stock-reports/999/resolve', [
                'admin_notes' => 'Test notes'
            ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function resolve_route_works_with_ajax_request()
    {
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'low_stock',
        ]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.stock-reports.resolve', $stockReport), [
                'admin_notes' => 'Resolved via AJAX'
            ]);

        $response->assertStatus(200); // JSON response for AJAX
        $response->assertJson([
            'success' => true,
            'message' => 'Laporan stok telah diselesaikan.'
        ]);
        
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertEquals('Resolved via AJAX', $stockReport->admin_notes);
    }

    /** @test */
    public function unauthenticated_user_cannot_resolve_report()
    {
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
        ]);

        $response = $this->post(route('admin.stock-reports.resolve', $stockReport));
        
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function staff_cannot_resolve_report()
    {
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->staff)
            ->post(route('admin.stock-reports.resolve', $stockReport));
        
        // Should be forbidden or redirected
        $this->assertTrue(in_array($response->getStatusCode(), [403, 302]));
    }

    /** @test */
    public function resolve_method_handles_validation_errors()
    {
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
        ]);

        // Send invalid data (admin_notes too long)
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock-reports.resolve', $stockReport), [
                'admin_notes' => str_repeat('a', 1001) // Exceeds 1000 char limit
            ]);

        $response->assertSessionHasErrors('admin_notes');
        
        // Report should still be pending
        $stockReport->refresh();
        $this->assertEquals('pending', $stockReport->status);
    }
}