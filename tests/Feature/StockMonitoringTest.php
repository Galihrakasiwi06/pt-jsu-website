<?php

namespace Tests\Feature;

use App\Events\StockUpdateEvent;
use App\Listeners\StockUpdateListener;
use App\Models\Product;
use App\Models\StockBatch;
use App\Services\StockMonitoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StockMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected $stockMonitoringService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stockMonitoringService = app(StockMonitoringService::class);
    }

    #[Test]
    public function it_correctly_categorizes_stock_levels()
    {
        // Create products with different stock levels
        $productHabis = Product::factory()->create(['name' => 'Product Habis']);
        $productKritis = Product::factory()->create(['name' => 'Product Kritis']);
        $productMenipis = Product::factory()->create(['name' => 'Product Menipis']);
        $productReady = Product::factory()->create(['name' => 'Product Ready']);

        // Create stock batches
        // Habis: 0 kg
        // (no stock batch for habis product)

        // Kritis: 30 kg (≤ 50kg)
        StockBatch::factory()->create([
            'product_id' => $productKritis->id,
            'quantity' => 30,
        ]);

        // Menipis: 80 kg (51-100kg)
        StockBatch::factory()->create([
            'product_id' => $productMenipis->id,
            'quantity' => 80,
        ]);

        // Ready: 150 kg (> 100kg)
        StockBatch::factory()->create([
            'product_id' => $productReady->id,
            'quantity' => 150,
        ]);

        // Get stock statistics
        $stats = $this->stockMonitoringService->getStockStatistics();

        // Assert correct categorization
        $this->assertEquals(1, $stats['out_of_stock_found'], 'Should have 1 out of stock product');
        $this->assertEquals(1, $stats['critical_stock_found'], 'Should have 1 critical stock product');
        $this->assertEquals(1, $stats['low_stock_found'], 'Should have 1 low stock product');
        $this->assertEquals(4, $stats['checked'], 'Should have checked 4 products total');
    }

    #[Test]
    public function it_updates_cache_when_stock_changes()
    {
        Event::fake();

        $product = Product::factory()->create();
        
        // Initial stock: 30kg (critical)
        StockBatch::factory()->create([
            'product_id' => $product->id,
            'quantity' => 30,
        ]);

        // Get initial stats
        $initialStats = $this->stockMonitoringService->getStockStatistics();
        $this->assertEquals(1, $initialStats['critical_stock_found']);
        $this->assertEquals(0, $initialStats['low_stock_found']);

        // Update stock to 80kg (low stock)
        $stockBatch = $product->stockBatches->first();
        $stockBatch->update(['quantity' => 80]);

        // Dispatch stock update event
        $event = new StockUpdateEvent(
            $product->id,
            30, // old stock
            80, // new stock
            'Test User'
        );

        // Handle the event
        $listener = new StockUpdateListener($this->stockMonitoringService);
        $listener->handle($event);

        // Get updated stats
        $updatedStats = $this->stockMonitoringService->getStockStatistics();
        $this->assertEquals(0, $updatedStats['critical_stock_found']);
        $this->assertEquals(1, $updatedStats['low_stock_found']);
    }

    #[Test]
    public function it_clears_cache_when_handling_stock_update_event()
    {
        $product = Product::factory()->create();
        
        // Set some cache values
        Cache::put('low_stock_count', 5);
        Cache::put('dashboard_stats', ['test' => 'data']);
        Cache::put('stock_status_summary', ['test' => 'summary']);

        // Create and handle stock update event
        $event = new StockUpdateEvent(
            $product->id,
            50, // old stock
            100, // new stock
            'Test User'
        );

        $listener = new StockUpdateListener($this->stockMonitoringService);
        $listener->handle($event);

        // Assert caches are cleared
        $this->assertNull(Cache::get('low_stock_count'));
        $this->assertNull(Cache::get('dashboard_stats'));
        $this->assertNull(Cache::get('dashboard_low_stock'));
        $this->assertNull(Cache::get('dashboard_automatic_pending_reports'));
    }

    #[Test]
    public function dashboard_shows_correct_stock_alerts()
    {
        $this->actingAs(\App\Models\User::factory()->create(['role' => 'admin']));

        // Create products with different stock levels
        $productHabis = Product::factory()->create(['name' => 'Product Habis']);
        $productKritis = Product::factory()->create(['name' => 'Product Kritis']);
        $productMenipis = Product::factory()->create(['name' => 'Product Menipis']);
        $productReady = Product::factory()->create(['name' => 'Product Ready']);

        // Create stock batches
        StockBatch::factory()->create(['product_id' => $productKritis->id, 'quantity' => 30]);
        StockBatch::factory()->create(['product_id' => $productMenipis->id, 'quantity' => 80]);
        StockBatch::factory()->create(['product_id' => $productReady->id, 'quantity' => 150]);

        // Visit dashboard
        $response = $this->get(route('admin.dashboard'));

        $response->assertStatus(200);
        
        // Check that stock monitoring stats are passed to view
        $response->assertViewHas('stockMonitoringStats');
        
        $stockStats = $response->viewData('stockMonitoringStats');
        
        // Assert correct counts
        $this->assertEquals(1, $stockStats['out_of_stock_found']);
        $this->assertEquals(1, $stockStats['critical_stock_found']);
        $this->assertEquals(1, $stockStats['low_stock_found']);
        $this->assertEquals(4, $stockStats['checked']);
    }
}