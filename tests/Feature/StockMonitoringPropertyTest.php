<?php

use App\Models\Product;
use App\Models\StockBatch;
use App\Services\StockMonitoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

uses(RefreshDatabase::class);

/**
 * **Feature: real-time-stock-monitoring, Property 1: Stock categorization correctness**
 * 
 * For any product with stock level and threshold, the categorization should be:
 * "habis" if stock is 0, "kritis" if stock is between 1 and threshold, "ready" if stock is above threshold
 */
test('stock categorization correctness property', function () {
    // Run property test with 100 iterations as specified in design
    for ($i = 0; $i < 100; $i++) {
        // Generate random test data
        $stockLevel = fake()->numberBetween(0, 200);
        $threshold = fake()->numberBetween(5, 50);
        
        // Create product with random threshold
        $product = Product::factory()->create([
            'stock_threshold' => $threshold,
            'is_active' => true,
        ]);
        
        // Create stock batch with random quantity
        if ($stockLevel > 0) {
            StockBatch::create([
                'product_id' => $product->id,
                'quantity' => $stockLevel,
                'entry_date' => now(),
                'package_size' => '20kg',
            ]);
        }
        
        // Test the categorization property
        $actualStatus = $product->fresh()->stock_status;
        
        if ($stockLevel <= 0) {
            expect($actualStatus)->toBe('habis', 
                "Stock level {$stockLevel} should be categorized as 'habis'");
        } elseif ($stockLevel <= $threshold) {
            expect($actualStatus)->toBe('kritis', 
                "Stock level {$stockLevel} with threshold {$threshold} should be categorized as 'kritis'");
        } else {
            expect($actualStatus)->toBe('ready', 
                "Stock level {$stockLevel} with threshold {$threshold} should be categorized as 'ready'");
        }
        
        // Clean up for next iteration
        $product->stockBatches()->delete();
        $product->delete();
    }
});

/**
 * **Feature: real-time-stock-monitoring, Property 2: Threshold configuration respect**
 * 
 * For any product with a configured threshold, the categorization should use that specific threshold value rather than the default
 */
test('threshold configuration respect property', function () {
    $defaultThreshold = (int)config('stock.default_threshold', 10);
    
    // Run property test with 100 iterations
    for ($i = 0; $i < 100; $i++) {
        // Generate random custom threshold different from default
        $customThreshold = fake()->numberBetween(15, 100);
        while ($customThreshold === $defaultThreshold) {
            $customThreshold = fake()->numberBetween(15, 100);
        }
        
        // Generate stock level that would be categorized differently with custom vs default threshold
        $stockLevel = fake()->numberBetween($defaultThreshold + 1, $customThreshold);
        
        // Create product with custom threshold
        $productWithCustom = Product::factory()->create([
            'stock_threshold' => $customThreshold,
            'is_active' => true,
        ]);
        
        // Create product without threshold (should use default)
        $productWithDefault = Product::factory()->create([
            'stock_threshold' => null,
            'is_active' => true,
        ]);
        
        // Add same stock level to both products
        StockBatch::create([
            'product_id' => $productWithCustom->id,
            'quantity' => $stockLevel,
            'entry_date' => now(),
            'package_size' => '20kg',
        ]);
        
        StockBatch::create([
            'product_id' => $productWithDefault->id,
            'quantity' => $stockLevel,
            'entry_date' => now(),
            'package_size' => '20kg',
        ]);
        
        // Test that custom threshold is respected
        $customStatus = $productWithCustom->fresh()->stock_status;
        $defaultStatus = $productWithDefault->fresh()->stock_status;
        
        // With our test data, custom threshold product should be 'kritis' 
        // and default threshold product should be 'ready'
        expect($customStatus)->toBe('kritis', 
            "Product with custom threshold {$customThreshold} and stock {$stockLevel} should be 'kritis'");
        expect($defaultStatus)->toBe('ready', 
            "Product with default threshold {$defaultThreshold} and stock {$stockLevel} should be 'ready'");
        
        // Verify threshold values are correct
        expect($productWithCustom->fresh()->stock_threshold_value)->toBe($customThreshold);
        expect($productWithDefault->fresh()->stock_threshold_value)->toBe($defaultThreshold);
        
        // Clean up
        $productWithCustom->stockBatches()->delete();
        $productWithDefault->stockBatches()->delete();
        $productWithCustom->delete();
        $productWithDefault->delete();
    }
});

/**
 * Edge case: Products with zero stock should always be categorized as 'habis'
 */
test('zero stock always categorized as habis', function () {
    for ($i = 0; $i < 20; $i++) {
        $threshold = fake()->numberBetween(1, 100);
        
        $product = Product::factory()->create([
            'stock_threshold' => $threshold,
            'is_active' => true,
        ]);
        
        // No stock batches created, so stock should be 0
        expect($product->fresh()->stock_status)->toBe('habis');
        
        $product->delete();
    }
});

/**
 * Edge case: Products with stock exactly equal to threshold should be 'kritis'
 */
test('stock equal to threshold is kritis', function () {
    for ($i = 0; $i < 20; $i++) {
        $threshold = fake()->numberBetween(5, 50);
        
        $product = Product::factory()->create([
            'stock_threshold' => $threshold,
            'is_active' => true,
        ]);
        
        StockBatch::create([
            'product_id' => $product->id,
            'quantity' => $threshold, // Exactly equal to threshold
            'entry_date' => now(),
            'package_size' => '20kg',
        ]);
        
        expect($product->fresh()->stock_status)->toBe('kritis');
        
        $product->stockBatches()->delete();
        $product->delete();
    }
});

/**
 * Edge case: Products with stock one unit above threshold should be 'ready'
 */
test('stock one above threshold is ready', function () {
    for ($i = 0; $i < 20; $i++) {
        $threshold = fake()->numberBetween(5, 50);
        
        $product = Product::factory()->create([
            'stock_threshold' => $threshold,
            'is_active' => true,
        ]);
        
        StockBatch::create([
            'product_id' => $product->id,
            'quantity' => $threshold + 1, // One above threshold
            'entry_date' => now(),
            'package_size' => '20kg',
        ]);
        
        expect($product->fresh()->stock_status)->toBe('ready');
        
        $product->stockBatches()->delete();
        $product->delete();
    }
});