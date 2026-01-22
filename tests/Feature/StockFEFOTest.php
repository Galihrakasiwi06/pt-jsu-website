<?php

use App\Models\Product;
use App\Models\StockBatch;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

uses(RefreshDatabase::class);

// Feature: jsu-website, Property 25: FEFO deduction priority
// Validates: Requirements 8.4

test('FEFO deduction priority - nearest expiry date is consumed first', function () {
    $stockService = new StockService();
    
    // Create a product
    $product = Product::factory()->create();
    
    // Create multiple stock batches with different expiry dates
    $batch1 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 100,
        'entry_date' => Carbon::now()->subDays(10),
        'expiry_date' => Carbon::now()->addDays(30), // Expires soonest
        'package_size' => '20kg',
    ]);
    
    $batch2 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 150,
        'entry_date' => Carbon::now()->subDays(5),
        'expiry_date' => Carbon::now()->addDays(60), // Expires later
        'package_size' => '20kg',
    ]);
    
    $batch3 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 200,
        'entry_date' => Carbon::now()->subDays(2),
        'expiry_date' => Carbon::now()->addDays(90), // Expires latest
        'package_size' => '20kg',
    ]);
    
    // Deduct 120 units using FEFO
    $result = $stockService->deductStockFEFO($product->id, 120);
    
    // Assert deduction was successful
    expect($result)->toBeTrue();
    
    // Refresh batches from database
    $batch1->refresh();
    $batch2->refresh();
    $batch3->refresh();
    
    // Assert: Batch 1 (nearest expiry) should be fully consumed (100 units)
    expect($batch1->quantity)->toBe(0);
    
    // Assert: Batch 2 should have 20 units deducted (150 - 20 = 130)
    expect($batch2->quantity)->toBe(130);
    
    // Assert: Batch 3 (latest expiry) should remain untouched
    expect($batch3->quantity)->toBe(200);
});

test('FEFO falls back to FIFO for batches without expiry date', function () {
    $stockService = new StockService();
    
    $product = Product::factory()->create();
    
    // Create batches with expiry dates
    $batch1 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 50,
        'entry_date' => Carbon::now()->subDays(10),
        'expiry_date' => Carbon::now()->addDays(30),
        'package_size' => '20kg',
    ]);
    
    // Create batches without expiry dates (different entry dates)
    $batch2 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 100,
        'entry_date' => Carbon::now()->subDays(8),
        'expiry_date' => null,
        'package_size' => '20kg',
    ]);
    
    $batch3 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 150,
        'entry_date' => Carbon::now()->subDays(3),
        'expiry_date' => null,
        'package_size' => '20kg',
    ]);
    
    // Deduct 180 units using FEFO
    $result = $stockService->deductStockFEFO($product->id, 180);
    
    expect($result)->toBeTrue();
    
    $batch1->refresh();
    $batch2->refresh();
    $batch3->refresh();
    
    // Batch 1 (with expiry) should be consumed first (50 units)
    expect($batch1->quantity)->toBe(0);
    
    // Remaining 130 units should use FIFO from batches without expiry
    // Batch 2 (older entry date) should be fully consumed (100 units)
    expect($batch2->quantity)->toBe(0);
    
    // Batch 3 should have 30 units deducted (150 - 30 = 120)
    expect($batch3->quantity)->toBe(120);
});

test('FEFO prioritizes expiry date over entry date', function () {
    $stockService = new StockService();
    
    $product = Product::factory()->create();
    
    // Create batch with newer entry date but earlier expiry
    $batch1 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 100,
        'entry_date' => Carbon::now()->subDays(2), // Newer entry
        'expiry_date' => Carbon::now()->addDays(15), // Earlier expiry
        'package_size' => '20kg',
    ]);
    
    // Create batch with older entry date but later expiry
    $batch2 = StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 150,
        'entry_date' => Carbon::now()->subDays(10), // Older entry
        'expiry_date' => Carbon::now()->addDays(45), // Later expiry
        'package_size' => '20kg',
    ]);
    
    // Deduct 80 units using FEFO
    $result = $stockService->deductStockFEFO($product->id, 80);
    
    expect($result)->toBeTrue();
    
    $batch1->refresh();
    $batch2->refresh();
    
    // Batch 1 should be consumed first despite newer entry date
    // because it has earlier expiry date
    expect($batch1->quantity)->toBe(20);
    
    // Batch 2 should remain untouched
    expect($batch2->quantity)->toBe(150);
});

test('FEFO deduction with all batches having expiry dates', function () {
    $stockService = new StockService();
    
    $product = Product::factory()->create();
    
    // Create multiple batches all with expiry dates, store original quantities
    $batchData = [];
    for ($i = 0; $i < 4; $i++) {
        $qty = rand(50, 100);
        $batch = StockBatch::create([
            'product_id' => $product->id,
            'quantity' => $qty,
            'entry_date' => Carbon::now()->subDays(rand(1, 20)),
            'expiry_date' => Carbon::now()->addDays(10 + ($i * 15)),
            'package_size' => '20kg',
        ]);
        
        $batchData[] = [
            'batch' => $batch,
            'original_qty' => $qty,
        ];
    }
    
    // Sort by expiry date to match FEFO order
    usort($batchData, fn($a, $b) => $a['batch']->expiry_date <=> $b['batch']->expiry_date);
    
    // Deduct some quantity
    $deductAmount = 120;
    $result = $stockService->deductStockFEFO($product->id, $deductAmount);
    
    expect($result)->toBeTrue();
    
    // Verify batches were consumed in expiry date order
    $remaining = $deductAmount;
    foreach ($batchData as $data) {
        $data['batch']->refresh();
        $originalQty = $data['original_qty'];
        
        if ($remaining > 0) {
            $expectedDeduction = min($originalQty, $remaining);
            $expectedRemaining = $originalQty - $expectedDeduction;
            
            expect($data['batch']->quantity)->toBe($expectedRemaining);
            $remaining -= $expectedDeduction;
        } else {
            // Batches after deduction should be untouched
            expect($data['batch']->quantity)->toBe($originalQty);
        }
    }
});
