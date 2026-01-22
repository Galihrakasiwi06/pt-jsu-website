<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use App\Models\StockBatch;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class StockReportAutoResolutionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $admin;
    protected $staff;
    protected $product;
    protected $stockService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->product = Product::factory()->create([
            'stock_threshold' => 100
        ]);
        $this->stockService = app(StockService::class);
    }

    /** @test */
    public function out_of_stock_reports_are_auto_resolved_when_stock_added()
    {
        // Create an out of stock report
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'out_of_stock',
            'current_stock' => 0,
        ]);

        $this->assertEquals('pending', $stockReport->status);

        // Admin adds stock via StockController
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock.add'), [
                'product_id' => $this->product->id,
                'quantity' => 50,
                'package_size' => '20kg',
                'entry_date' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check that the report was auto-resolved
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertEquals($this->admin->id, $stockReport->acknowledged_by);
        $this->assertStringContainsString('Stok telah diperbarui otomatis oleh admin', $stockReport->admin_notes);
        $this->assertNotNull($stockReport->acknowledged_at);
    }

    /** @test */
    public function low_stock_reports_are_auto_resolved_when_stock_above_threshold()
    {
        // Create existing stock below threshold
        StockBatch::factory()->create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Below threshold of 100
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Create a low stock report
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'low_stock',
            'current_stock' => 50,
        ]);

        $this->assertEquals('pending', $stockReport->status);

        // Admin adds more stock to bring it above threshold
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock.add'), [
                'product_id' => $this->product->id,
                'quantity' => 100, // Total will be 150, above threshold
                'package_size' => '50kg',
                'entry_date' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect();

        // Check that the report was auto-resolved
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertStringContainsString('di atas threshold', $stockReport->admin_notes);
    }

    /** @test */
    public function expired_stock_reports_are_auto_resolved_when_stock_updated()
    {
        // Create an expired stock report
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'expired_stock',
        ]);

        $this->assertEquals('pending', $stockReport->status);

        // Admin updates stock (simulating handling of expired stock)
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock.add'), [
                'product_id' => $this->product->id,
                'quantity' => 30,
                'package_size' => '20kg',
                'entry_date' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect();

        // Check that the expired stock report was auto-resolved
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertStringContainsString('Batch kadaluarsa telah ditangani', $stockReport->admin_notes);
    }

    /** @test */
    public function multiple_reports_for_same_product_are_auto_resolved()
    {
        // Create multiple reports for the same product
        $outOfStockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'out_of_stock',
        ]);

        $expiredStockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'acknowledged',
            'report_type' => 'expired_stock',
        ]);

        // Admin adds stock
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock.add'), [
                'product_id' => $this->product->id,
                'quantity' => 150,
                'package_size' => '50kg',
                'entry_date' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect();

        // Check that both reports were auto-resolved
        $outOfStockReport->refresh();
        $expiredStockReport->refresh();
        
        $this->assertEquals('resolved', $outOfStockReport->status);
        $this->assertEquals('resolved', $expiredStockReport->status);
    }

    /** @test */
    public function manual_stock_update_also_triggers_auto_resolution()
    {
        // Create a low stock report
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'low_stock',
        ]);

        // Admin manually updates stock to above threshold
        $response = $this->actingAs($this->admin)
            ->patch(route('admin.stock.updateManual', $this->product->id), [
                'new_stock' => 200,
                'adjustment_note' => 'Manual stock correction',
            ]);

        $response->assertRedirect();

        // Check that the report was auto-resolved
        $stockReport->refresh();
        $this->assertEquals('resolved', $stockReport->status);
        $this->assertStringContainsString('Stok telah diperbarui otomatis oleh admin', $stockReport->admin_notes);
    }

    /** @test */
    public function reports_not_resolved_if_stock_still_insufficient()
    {
        // Create a low stock report with threshold 100
        $stockReport = StockReport::factory()->create([
            'product_id' => $this->product->id,
            'reported_by' => $this->staff->id,
            'status' => 'pending',
            'report_type' => 'low_stock',
        ]);

        // Admin adds stock but still below threshold
        $response = $this->actingAs($this->admin)
            ->post(route('admin.stock.add'), [
                'product_id' => $this->product->id,
                'quantity' => 50, // Still below threshold of 100
                'package_size' => '20kg',
                'entry_date' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect();

        // Check that the report is still pending
        $stockReport->refresh();
        $this->assertEquals('pending', $stockReport->status);
    }
}