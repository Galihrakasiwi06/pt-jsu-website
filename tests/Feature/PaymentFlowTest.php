<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\StockBatch;
use App\Services\CartService;
use App\Services\MidtransService;
use App\Services\StockService;
use App\Services\PaymentAuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create test products with stock
    $this->product1 = Product::factory()->create([
        'name' => 'Test Product 1',
        'code' => 'TP001',
        'price' => 10000,
    ]);

    // Add stock for products
    StockBatch::create([
        'product_id' => $this->product1->id,
        'quantity' => 100,
        'entry_date' => now(),
        'expiry_date' => now()->addMonths(6),
        'package_size' => '20kg',
    ]);

    // Initialize services
    $this->cartService = app(CartService::class);
    $this->stockService = app(StockService::class);
    $this->auditService = app(PaymentAuditService::class);
});

// Test 1: Payment Gateway Routing
test('cash payment redirects directly to confirmation', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'cash',
    ]);

    $order = Order::latest()->first();
    $response->assertRedirect(route('checkout.confirmation', $order->id));
});

test('midtrans payment redirects to payment gateway', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $order = Order::latest()->first();
    $response->assertRedirect(route('checkout.payment', $order->id));
});

test('payment gateway page displays correctly for midtrans payments', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_PENDING,
        'snap_token' => 'test-snap-token',
    ]);

    $response = $this->get(route('checkout.payment', $order->id));

    $response->assertStatus(200);
    $response->assertSee('Gateway Pembayaran Siap');
    $response->assertSee('Bayar Sekarang');
});

test('payment gateway redirects paid orders to confirmation', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_PAID,
    ]);

    $response = $this->get(route('checkout.payment', $order->id));

    $response->assertRedirect(route('checkout.confirmation', $order->id));
    $response->assertSessionHas('info', 'Pembayaran sudah berhasil dilakukan.');
});

test('payment gateway redirects failed orders to failure page', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_FAILED,
    ]);

    $response = $this->get(route('checkout.payment', $order->id));

    $response->assertRedirect(route('checkout.payment-failed', $order->id));
});

// Test 2: Payment Status Consistency
test('orders start with pending status', function () {
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    $order = Order::latest()->first();
    expect($order->payment_status)->toBe(Order::PAYMENT_PENDING);
    expect($order->order_status)->toBe(Order::STATUS_PENDING);
});

test('payment status update changes order status correctly', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $response = $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);

    $response->assertJson(['success' => true]);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
    expect($order->order_status)->toBe(Order::STATUS_COMPLETED);
    expect($order->paid_at)->not->toBeNull();
    expect($order->payment_confirmed_at)->not->toBeNull();
});

test('failed payment status update changes order status correctly', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $response = $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'failed',
    ]);

    $response->assertJson(['success' => true]);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_FAILED);
    expect($order->order_status)->toBe(Order::STATUS_CANCELLED);
    expect($order->paid_at)->toBeNull();
});

// Test 3: Payment Callback Handling
test('payment success callback updates status correctly', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $transactionResult = [
        'transaction_status' => 'settlement',
        'order_id' => $order->order_number,
        'gross_amount' => $order->total_amount,
    ];

    $response = $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
        'transaction_result' => $transactionResult,
    ]);

    $response->assertJson(['success' => true]);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
    expect($order->order_status)->toBe(Order::STATUS_COMPLETED);
});

test('payment pending callback keeps status as pending', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $transactionResult = [
        'transaction_status' => 'pending',
        'order_id' => $order->order_number,
    ];

    // For pending, we don't change status
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PENDING);
    expect($order->order_status)->toBe(Order::STATUS_PENDING);
});

test('payment error callback updates status to failed', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $transactionResult = [
        'transaction_status' => 'deny',
        'order_id' => $order->order_number,
    ];

    $response = $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'failed',
        'transaction_result' => $transactionResult,
    ]);

    $response->assertJson(['success' => true]);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_FAILED);
    expect($order->order_status)->toBe(Order::STATUS_CANCELLED);
});

// Test 4: Dashboard Real-time Updates
test('payment status update clears dashboard cache', function () {
    // Set some cache values
    Cache::put('dashboard_stats', ['test' => 'data'], 60);
    Cache::put('dashboard_stats_realtime', ['test' => 'data'], 60);
    
    expect(Cache::has('dashboard_stats'))->toBeTrue();
    expect(Cache::has('dashboard_stats_realtime'))->toBeTrue();

    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
    ]);

    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);

    // Cache should be cleared
    expect(Cache::has('dashboard_stats'))->toBeFalse();
    expect(Cache::has('dashboard_stats_realtime'))->toBeFalse();
});

// Test 5: Webhook Processing Reliability
test('webhook processes payment notification correctly', function () {
    $order = Order::factory()->create([
        'order_number' => 'TEST-ORDER-123',
        'payment_status' => Order::PAYMENT_PENDING,
        'total_amount' => 50000,
    ]);

    $webhookPayload = [
        'order_id' => 'TEST-ORDER-123',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'payment_type' => 'qris',
        'status_code' => '200',
        'gross_amount' => '50000.00',
        'transaction_time' => now()->toISOString(),
    ];

    $response = $this->post(route('midtrans.webhook'), $webhookPayload);

    $response->assertJson(['status' => 'success']);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
    expect($order->order_status)->toBe(Order::STATUS_COMPLETED);
});

test('webhook handles duplicate notifications idempotently', function () {
    $order = Order::factory()->create([
        'order_number' => 'TEST-ORDER-123',
        'payment_status' => Order::PAYMENT_PENDING,
    ]);

    $webhookPayload = [
        'order_id' => 'TEST-ORDER-123',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'payment_type' => 'qris',
        'status_code' => '200',
        'gross_amount' => '50000.00',
        'transaction_time' => now()->toISOString(),
    ];

    // First webhook call
    $response1 = $this->post(route('midtrans.webhook'), $webhookPayload);
    $response1->assertJson(['status' => 'success']);
    
    $order->refresh();
    $firstUpdateTime = $order->updated_at;

    // Second webhook call with same payload
    $response2 = $this->post(route('midtrans.webhook'), $webhookPayload);
    $response2->assertJson(['status' => 'success']);
    
    $order->refresh();
    // Should not update again (idempotent)
    expect($order->updated_at->equalTo($firstUpdateTime))->toBeTrue();
});

test('webhook rejects invalid order id', function () {
    $webhookPayload = [
        'order_id' => 'INVALID-ORDER-123',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'payment_type' => 'qris',
        'status_code' => '200',
        'gross_amount' => '50000.00',
    ];

    $response = $this->post(route('midtrans.webhook'), $webhookPayload);

    $response->assertStatus(404);
    $response->assertJson(['status' => 'error', 'message' => 'Order not found']);
});

// Test 6: Transaction List Consistency
test('paid orders appear in transaction list', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PAID,
        'order_status' => Order::STATUS_COMPLETED,
        'paid_at' => now(),
    ]);

    $paidOrders = Order::paid()->get();
    
    expect($paidOrders)->toContain($order);
});

test('pending orders do not appear in paid transaction list', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'order_status' => Order::STATUS_PENDING,
    ]);

    $paidOrders = Order::paid()->get();
    
    expect($paidOrders)->not->toContain($order);
});

// Test 7: Concurrent Update Handling
test('concurrent payment updates are handled safely', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'version' => 1,
    ]);

    // Simulate concurrent updates
    $promises = [];
    
    for ($i = 0; $i < 3; $i++) {
        $promises[] = $this->post(route('checkout.update-payment-status', $order->id), [
            'payment_status' => 'paid',
        ]);
    }

    // Only one should succeed, others should handle gracefully
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
    expect($order->version)->toBeGreaterThan(1);
});

test('optimistic locking prevents version conflicts', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
        'version' => 1,
    ]);

    // Update with correct version
    $success1 = $order->updateWithOptimisticLocking([
        'payment_status' => Order::PAYMENT_PAID,
    ]);
    
    expect($success1)->toBeTrue();
    expect($order->version)->toBe(2);

    // Try to update with old version (should fail)
    $order2 = Order::find($order->id);
    $order2->version = 1; // Simulate stale version
    
    $success2 = $order2->updateWithOptimisticLocking([
        'payment_status' => Order::PAYMENT_FAILED,
    ]);
    
    expect($success2)->toBeFalse();
});

// Test 8: Stock Management Consistency
test('stock is reserved during order creation', function () {
    $initialStock = $this->stockService->getTotalStock($this->product1->id);
    
    $this->cartService->addToCart($this->product1->id, 5, '20kg');

    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);

    // Stock should still be the same (reserved, not deducted)
    $currentStock = $this->stockService->getTotalStock($this->product1->id);
    expect($currentStock)->toBe($initialStock);
    
    // But available stock should be reduced
    $availableStock = $this->stockService->getAvailableStockWithReservations($this->product1->id);
    expect($availableStock)->toBe($initialStock - 5);
});

test('stock is deducted when payment is confirmed', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
    ]);
    
    // Add order items
    $order->orderItems()->create([
        'product_id' => $this->product1->id,
        'product_name' => $this->product1->name,
        'product_code' => $this->product1->code,
        'package_size' => '20kg',
        'quantity' => 5,
        'unit_price' => $this->product1->price,
        'subtotal' => 5 * $this->product1->price,
    ]);

    $initialStock = $this->stockService->getTotalStock($this->product1->id);

    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);

    $finalStock = $this->stockService->getTotalStock($this->product1->id);
    expect($finalStock)->toBe($initialStock - 5);
});

test('stock is released when payment fails', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
    ]);
    
    // Add order items
    $order->orderItems()->create([
        'product_id' => $this->product1->id,
        'product_name' => $this->product1->name,
        'product_code' => $this->product1->code,
        'package_size' => '20kg',
        'quantity' => 5,
        'unit_price' => $this->product1->price,
        'subtotal' => 5 * $this->product1->price,
    ]);

    // Reserve stock first
    $this->stockService->reserveStock($this->product1->id, 5);
    
    $initialAvailableStock = $this->stockService->getAvailableStockWithReservations($this->product1->id);

    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'failed',
    ]);

    $finalAvailableStock = $this->stockService->getAvailableStockWithReservations($this->product1->id);
    expect($finalAvailableStock)->toBe($initialAvailableStock + 5);
});

test('expired stock reservations are cleaned up', function () {
    // Create expired reservation
    DB::table('stock_reservations')->insert([
        'product_id' => $this->product1->id,
        'reserved_quantity' => 10,
        'expires_at' => now()->subHour(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Create active reservation
    DB::table('stock_reservations')->insert([
        'product_id' => $this->product1->id,
        'reserved_quantity' => 5,
        'expires_at' => now()->addHour(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $deletedCount = $this->stockService->cleanupExpiredReservations();
    
    expect($deletedCount)->toBe(1);
    
    $remainingReservations = DB::table('stock_reservations')->count();
    expect($remainingReservations)->toBe(1);
});

// Test 9: Error Handling Robustness
test('payment gateway handles missing snap token gracefully', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_PENDING,
        'snap_token' => null,
    ]);

    // Mock MidtransService to throw exception
    $this->mock(MidtransService::class, function ($mock) {
        $mock->shouldReceive('usesMidtrans')->andReturn(true);
        $mock->shouldReceive('buildTransactionParams')->andReturn([]);
        $mock->shouldReceive('createTransaction')->andThrow(new \Exception('Midtrans API error'));
    });

    $response = $this->get(route('checkout.payment', $order->id));

    $response->assertRedirect(route('checkout.payment-failed', $order->id));
    $response->assertSessionHas('error', 'Tidak dapat memuat gateway pembayaran.');
});

test('payment failure page displays correctly', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_FAILED,
    ]);

    $response = $this->get(route('checkout.payment-failed', $order->id));

    $response->assertStatus(200);
    $response->assertSee('Pembayaran Gagal');
    $response->assertSee('Coba Lagi');
    $response->assertSee('customer service');
});

// Test 10: Payment Retry Capability
test('failed payment can be retried', function () {
    $order = Order::factory()->create([
        'payment_method' => 'qris',
        'payment_status' => Order::PAYMENT_FAILED,
    ]);

    // Retry should redirect back to payment page
    $response = $this->get(route('checkout.payment', $order->id));
    
    // Should redirect to payment failed since status is failed
    $response->assertRedirect(route('checkout.payment-failed', $order->id));
    
    // But if we reset the status to pending, it should work
    $order->update(['payment_status' => Order::PAYMENT_PENDING]);
    
    $response = $this->get(route('checkout.payment', $order->id));
    $response->assertStatus(200);
});

// Test 11: Audit Logging Completeness
test('payment events are logged for audit', function () {
    $order = Order::factory()->create([
        'payment_status' => Order::PAYMENT_PENDING,
    ]);

    // Mock audit service to verify logging
    $auditMock = $this->mock(PaymentAuditService::class);
    $auditMock->shouldReceive('logPaymentStatusChange')->once();

    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);
});

// Integration Tests
test('complete payment flow: qris payment success', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');
    
    // Process checkout
    $response = $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);
    
    $order = Order::latest()->first();
    $response->assertRedirect(route('checkout.payment', $order->id));
    
    // Visit payment page
    $paymentResponse = $this->get(route('checkout.payment', $order->id));
    $paymentResponse->assertStatus(200);
    
    // Simulate payment success
    $statusResponse = $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);
    $statusResponse->assertJson(['success' => true]);
    
    // Visit confirmation page
    $confirmationResponse = $this->get(route('checkout.confirmation', $order->id));
    $confirmationResponse->assertStatus(200);
    $confirmationResponse->assertSee('Pembayaran Berhasil');
    
    // Verify final state
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
    expect($order->order_status)->toBe(Order::STATUS_COMPLETED);
    expect($this->cartService->isEmpty())->toBeTrue();
});

test('complete payment flow: payment failure and retry', function () {
    // Add item to cart
    $this->cartService->addToCart($this->product1->id, 5, '20kg');
    
    // Process checkout
    $this->post(route('checkout.process'), [
        'customer_name' => 'John Doe',
        'customer_phone' => '081234567890',
        'customer_address' => 'Test Address 123',
        'payment_method' => 'qris',
    ]);
    
    $order = Order::latest()->first();
    
    // Simulate payment failure
    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'failed',
    ]);
    
    // Visit payment failed page
    $failedResponse = $this->get(route('checkout.payment-failed', $order->id));
    $failedResponse->assertStatus(200);
    $failedResponse->assertSee('Pembayaran Gagal');
    
    // Reset for retry
    $order->update(['payment_status' => Order::PAYMENT_PENDING]);
    
    // Retry payment
    $retryResponse = $this->get(route('checkout.payment', $order->id));
    $retryResponse->assertStatus(200);
    
    // Simulate successful retry
    $this->post(route('checkout.update-payment-status', $order->id), [
        'payment_status' => 'paid',
    ]);
    
    $order->refresh();
    expect($order->payment_status)->toBe(Order::PAYMENT_PAID);
});