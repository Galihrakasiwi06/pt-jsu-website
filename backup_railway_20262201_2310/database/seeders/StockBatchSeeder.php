<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockBatch;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $packageSizes = ['7kg', '20kg', '40kg', '50kg'];

        foreach ($products as $product) {
            // Create 2-3 stock batches per product with different entry dates
            for ($i = 0; $i < rand(2, 3); $i++) {
                $entryDate = Carbon::now()->subDays(rand(1, 60));
                $expiryDate = null;

                // Add expiry date for fermented products and some others
                if (in_array($product->category, ['fermentasi', 'konsentrat'])) {
                    $expiryDate = $entryDate->copy()->addMonths(rand(3, 12));
                }

                StockBatch::create([
                    'product_id' => $product->id,
                    'quantity' => rand(50, 500),
                    'entry_date' => $entryDate,
                    'expiry_date' => $expiryDate,
                    'package_size' => $packageSizes[array_rand($packageSizes)],
                ]);
            }
        }
    }
}
