<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\StockBatch;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

uses(RefreshDatabase::class);

/**
 * @property Product $product1
 * @property Product $product2
 * @property CartService $cartService
 */
beforeEach(function () {
    // Create test products with stock
    $this->product1 = Product::factory()->create([
        'name' => 'Test Product 1',
        'code' => 'TP001',
        'price' => 10000,
    ]);

    $this->product2 = Product::factory()->create([
        'name' => 'Test Product 2',
        'code' => 'TP002',
        'price' => 20000,
    ]);

    // Add stock for products
    StockBatch::create([
        'product_id' => $this->product1->id,
        'quantity' => 100,
        'entry_date' => now(),
        'expiry_date' => now()->addMonths(6),
        'package_size' => '20kg',
    ]);

    StockBatch::create([
        'product_id' => $this->product2->id,
        'quantity' => 50,
        'entry_date' => now(),
        'expiry_date' => now()->addMonths(3),
        'package_size' => '20kg',
    ]);

    // Initialize cart service
    $this->cartService = app(CartService::class);
});

test('checkout page displays cart items correctly', function () {
    // Add items to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');
    $this->cartService->addToCart($this->product2->id, 3, '20kg');

    $response = $this->get(route('checkout.index'));

    $response->assertStatus(200);
    $response->assertSee('Test Product 1');
    $response->assertSee('Test Product 2');
    $response->assertSee('TP001');
    $response->assertSee('TP002');
});

test('checkout page redirects when cart is empty', function () {
    $response = $this->get(route('checkout.index'));

    $response->assertRedirect(route('cart.index'));
    $response->assertSessionHas('error', 'Keranjang belanja Anda kosong!');
});

test('checkout requires payment method', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
    ]);

    $response->assertSessionHasErrors('payment_method');
});

test('checkout validates payment method values', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'invalid_method',
    ]);

    $response->assertSessionHasErrors('payment_method');
});

test('checkout creates order with qris payment method', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $response->assertRedirect();
    
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('qris');
    expect($order->qris_merchant_name)->not->toBeNull();
    expect($order->qris_nmid)->not->toBeNull();
    expect($order->customer_name)->toBe('John Doe');
});

test('checkout creates order with bank transfer payment method', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'Jane Smith',
        'customer_phone' => '081234567891',
        'customer_address' => 'Test Address 456',
        'payment_method' => 'transfer',
    ]);

    $response->assertRedirect();
    
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('transfer');
    expect($order->qris_merchant_name)->toBeNull();
    expect($order->qris_nmid)->toBeNull();
});

test('checkout creates order with cod payment method', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'Bob Johnson',
        'customer_phone' => '081234567892',
        'customer_address' => 'Test Address 789',
        'payment_method' => 'cash',
    ]);

    $response->assertRedirect();
    
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('cash');
});

test('checkout calculates cart total correctly', function () {
    // Add items to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');  // 5 * 10000 = 50000
    $this->cartService->addToCart($this->product2->id, 3, '20kg');  // 3 * 20000 = 60000
    // Total should be 110000

    $response = $this->get(route('checkout.index'));

    $response->assertStatus(200);
    $response->assertSee('110.000'); // Indonesian number format
});

test('checkout reserves stock after order creation', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $initialStock = StockBatch::where('product_id', $this->product1->id)->sum('quantity');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    // Stock should NOT be deducted immediately, only reserved
    $finalStock = StockBatch::where('product_id', $this->product1->id)->sum('quantity');
    expect($finalStock)->toBe($initialStock); // Stock unchanged
    
    // But stock should be reserved
    $reservedStock = DB::table('stock_reservations')
        ->where('product_id', $this->product1->id)
        ->where('expires_at', '>', now())
        ->sum('reserved_quantity');
    expect($reservedStock)->toBe(5);
});

test('checkout clears cart after successful order', function () {
    // Add items to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');
    $this->cartService->addToCart($this->product2->id, 3, '20kg');

    expect($this->cartService->isEmpty())->toBeFalse();

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    expect($this->cartService->isEmpty())->toBeTrue();
});

test('checkout fails when stock is insufficient', function () {
    // Add more items than available stock
    $this->cartService->addToCart($this->product1->id, 150, '20kg'); // Only 100 available

    $response = $this->get(route('checkout.index'));

    $response->assertRedirect(route('cart.index'));
    $response->assertSessionHas('error');
});

test('checkout requires customer name', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $response->assertSessionHasErrors('customer_name');
});

test('checkout requires customer phone', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $response->assertSessionHasErrors('customer_phone');
});

test('checkout requires customer address', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'payment_method' => 'qris',
    ]);

    $response->assertSessionHasErrors('customer_address');
});

test('checkout creates order items correctly', function () {
    // Add items to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');
    $this->cartService->addToCart($this->product2->id, 3, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $order = Order::latest()->first();
    
    expect($order->orderItems)->toHaveCount(2);
    
    $item1 = $order->orderItems->where('product_id', $this->product1->id)->first();
    expect($item1->quantity)->toBe(5);
    expect((float)$item1->unit_price)->toBe(10000.0);
    expect((float)$item1->subtotal)->toBe(50000.0);
    
    $item2 = $order->orderItems->where('product_id', $this->product2->id)->first();
    expect($item2->quantity)->toBe(3);
    expect((float)$item2->unit_price)->toBe(20000.0);
    expect((float)$item2->subtotal)->toBe(60000.0);
});

test('confirmation page displays order details', function () {
    // Create an order
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $order = Order::latest()->first();
    
    $response = $this->get(route('checkout.confirmation', $order));

    $response->assertStatus(200);
    $response->assertSee($order->order_number);
    $response->assertSee('John Doe');
    $response->assertSee('081234567890');
    $response->assertSee('Test Address 123');
});

test('confirmation page shows qris info only for qris payment', function () {
    // Create QRIS order
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $order = Order::latest()->first();
    
    $response = $this->get(route('checkout.confirmation', $order));

    $response->assertSee('QRIS');
    $response->assertSee('Scan QR Code');
});

test('confirmation page does not show qris info for non-qris payment', function () {
    // Create COD order
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'cash',
    ]);

    $order = Order::latest()->first();
    
    $response = $this->get(route('checkout.confirmation', $order));

    $response->assertDontSee('Scan QR Code');
    $response->assertSee('Cash on Delivery');
});

// Integration Tests

test('integration: complete checkout flow with QRIS payment and product photos', function () {
    // Create product with photo
    $product = Product::factory()->create([
        'name' => 'Product with Photo',
        'code' => 'PWP001',
        'price' => 15000,
    ]);
    
    StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 50,
        'entry_date' => now(),
        'expiry_date' => now()->addMonths(6),
        'package_size' => '20kg',
    ]);
    
    // Create product photo
    $photo = \App\Models\ProductPhoto::create([
        'product_id' => $product->id,
        'filename' => 'test-photo.jpg',
        'is_primary' => true,
        'original_path' => "products/{$product->id}/original/test-photo.jpg",
        'medium_path' => "products/{$product->id}/medium/test-photo.jpg",
        'thumbnail_path' => "products/{$product->id}/thumbnail/test-photo.jpg",
    ]);
    
    // Add to cart
    $this->cartService->addToCart($product->id, 5, '20kg');
    
    // View checkout page - should display product with photo
    $checkoutResponse = $this->get(route('checkout.index'));
    $checkoutResponse->assertStatus(200);
    $checkoutResponse->assertSee('Product with Photo');
    $checkoutResponse->assertSee($photo->thumbnail_url, false);
    
    // Submit checkout with QRIS
    $processResponse = $this->post(route('checkout.process'), [
        'customer_name' => 'Integration Test User',
        'customer_phone' => '081234567890',
        'customer_address' => 'Integration Test Address',
        'payment_method' => 'qris',
    ]);
    
    // Should redirect to confirmation
    $processResponse->assertRedirect();
    
    // Verify order was created
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('qris');
    expect($order->qris_merchant_name)->not->toBeNull();
    
    // View confirmation page - should show QRIS info
    $confirmationResponse = $this->get(route('checkout.confirmation', $order));
    $confirmationResponse->assertStatus(200);
    $confirmationResponse->assertSee('QRIS');
    $confirmationResponse->assertSee('Scan QR Code');
    $confirmationResponse->assertSee($order->qris_merchant_name);
    
    // Verify cart was cleared
    expect($this->cartService->isEmpty())->toBeTrue();
    
    // Verify stock was reserved (not deducted yet)
    $finalStock = StockBatch::where('product_id', $product->id)->sum('quantity');
    expect($finalStock)->toBe(50); // Stock unchanged until payment
    
    // Verify stock reservation exists
    $reservedStock = DB::table('stock_reservations')
        ->where('product_id', $product->id)
        ->where('expires_at', '>', now())
        ->sum('reserved_quantity');
    expect($reservedStock)->toBe(5);
});

test('integration: complete checkout flow with bank transfer and products without photos', function () {
    // Create product without photo
    $product = Product::factory()->create([
        'name' => 'Product without Photo',
        'code' => 'PWOP001',
        'price' => 25000,
    ]);
    
    StockBatch::create([
        'product_id' => $product->id,
        'quantity' => 30,
        'entry_date' => now(),
        'expiry_date' => now()->addMonths(6),
        'package_size' => '20kg',
    ]);
    
    // Add to cart
    $this->cartService->addToCart($product->id, 3, '20kg');
    
    // View checkout page - should display product with placeholder
    $checkoutResponse = $this->get(route('checkout.index'));
    $checkoutResponse->assertStatus(200);
    $checkoutResponse->assertSee('Product without Photo');
    $checkoutResponse->assertSee('PWOP001'); // Product code should be in placeholder
    
    // Submit checkout with bank transfer
    $processResponse = $this->post(route('checkout.process'), [
        'customer_name' => 'Bank Transfer User',
        'customer_phone' => '081234567891',
        'customer_address' => 'Bank Transfer Address',
        'payment_method' => 'transfer',
    ]);
    
    // Should redirect to confirmation
    $processResponse->assertRedirect();
    
    // Verify order was created
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('transfer');
    expect($order->qris_merchant_name)->toBeNull(); // No QRIS info for bank transfer
    
    // View confirmation page - should show bank transfer info
    $confirmationResponse = $this->get(route('checkout.confirmation', $order));
    $confirmationResponse->assertStatus(200);
    $confirmationResponse->assertSee('Transfer Bank');
    $confirmationResponse->assertSee('BCA'); // Bank name
    $confirmationResponse->assertDontSee('Scan QR Code'); // No QRIS QR code
    
    // Verify cart was cleared
    expect($this->cartService->isEmpty())->toBeTrue();
    
    // Verify stock was reserved (not deducted yet)
    $finalStock = StockBatch::where('product_id', $product->id)->sum('quantity');
    expect($finalStock)->toBe(30); // Stock unchanged until payment
    
    // Verify stock reservation exists
    $reservedStock = DB::table('stock_reservations')
        ->where('product_id', $product->id)
        ->where('expires_at', '>', now())
        ->sum('reserved_quantity');
    expect($reservedStock)->toBe(3);
});

test('integration: complete checkout flow with COD payment', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 2, '20kg');
    
    // View checkout page
    $checkoutResponse = $this->get(route('checkout.index'));
    $checkoutResponse->assertStatus(200);
    
    // Submit checkout with COD
    $processResponse = $this->post(route('checkout.process'), [
        'customer_name' => 'COD User',
        'customer_phone' => '081234567892',
        'customer_address' => 'COD Address',
        'payment_method' => 'cash',
    ]);
    
    // Should redirect to confirmation
    $processResponse->assertRedirect();
    
    // Verify order was created
    $order = Order::latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('cash');
    
    // View confirmation page - should show COD info
    $confirmationResponse = $this->get(route('checkout.confirmation', $order));
    $confirmationResponse->assertStatus(200);
    $confirmationResponse->assertSee('Cash on Delivery');
    $confirmationResponse->assertSee('COD');
    $confirmationResponse->assertDontSee('Scan QR Code'); // No QRIS QR code
    
    // Verify cart was cleared
    expect($this->cartService->isEmpty())->toBeTrue();
});
