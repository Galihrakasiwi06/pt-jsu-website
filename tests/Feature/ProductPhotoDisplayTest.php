<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductPhotoDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_products_with_photos()
    {
        // Create a product with photo
        $product = Product::factory()->create([
            'name' => 'Test Product',
            'is_active' => true,
        ]);

        $photo = ProductPhoto::create([
            'product_id' => $product->id,
            'filename' => 'test-photo.jpg',
            'original_path' => 'products/1/original/test-photo.jpg',
            'medium_path' => 'products/1/medium/test-photo.jpg',
            'thumbnail_path' => 'products/1/thumbnail/test-photo.jpg',
            'is_primary' => true,
            'sort_order' => 1,
            'file_size' => 1024,
            'mime_type' => 'image/jpeg',
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Test Product');
        // Homepage uses thumbnail_url for featured products
        $response->assertSee('storage/products/1/thumbnail/test-photo.jpg');
    }

    public function test_homepage_displays_products_without_photos_with_code()
    {
        // Create a product without photo
        $product = Product::factory()->create([
            'name' => 'Test Product No Photo',
            'code' => 'TEST-001',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Test Product No Photo');
        $response->assertSee('TEST-001'); // Should show code when no photo
    }

    public function test_products_page_displays_products_with_photos()
    {
        // Create a product with photo
        $product = Product::factory()->create([
            'name' => 'Test Product Page',
            'is_active' => true,
        ]);

        $photo = ProductPhoto::create([
            'product_id' => $product->id,
            'filename' => 'test-photo.jpg',
            'original_path' => 'products/1/original/test-photo.jpg',
            'medium_path' => 'products/1/medium/test-photo.jpg',
            'thumbnail_path' => 'products/1/thumbnail/test-photo.jpg',
            'is_primary' => true,
            'sort_order' => 1,
            'file_size' => 1024,
            'mime_type' => 'image/jpeg',
        ]);

        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('Test Product Page');
        $response->assertSee('storage/products/1/thumbnail/test-photo.jpg');
    }

    public function test_product_photo_urls_are_generated_correctly()
    {
        $product = Product::factory()->create();
        
        $photo = ProductPhoto::create([
            'product_id' => $product->id,
            'filename' => 'test.jpg',
            'original_path' => 'products/1/original/test.jpg',
            'medium_path' => 'products/1/medium/test.jpg',
            'thumbnail_path' => 'products/1/thumbnail/test.jpg',
            'is_primary' => true,
            'sort_order' => 1,
            'file_size' => 1024,
            'mime_type' => 'image/jpeg',
        ]);

        $this->assertStringContainsString('storage/products/1/original/test.jpg', $photo->original_url);
        $this->assertStringContainsString('storage/products/1/medium/test.jpg', $photo->medium_url);
        $this->assertStringContainsString('storage/products/1/thumbnail/test.jpg', $photo->thumbnail_url);
    }
}