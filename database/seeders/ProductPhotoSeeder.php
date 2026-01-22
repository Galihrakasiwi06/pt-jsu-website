<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Support\Facades\Storage;

class ProductPhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create placeholder photos for existing products
        $products = Product::all();
        
        foreach ($products as $product) {
            // Create a placeholder photo record for each product
            ProductPhoto::create([
                'product_id' => $product->id,
                'filename' => 'placeholder.jpg',
                'original_path' => 'products/placeholder.jpg',
                'medium_path' => 'products/placeholder.jpg',
                'thumbnail_path' => 'products/placeholder.jpg',
                'is_primary' => true,
                'sort_order' => 1,
                'file_size' => 1024,
                'mime_type' => 'image/jpeg'
            ]);
        }
        
        $this->command->info('Created placeholder photos for ' . $products->count() . ' products');
    }
}