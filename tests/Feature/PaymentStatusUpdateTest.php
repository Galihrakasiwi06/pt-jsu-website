<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentStatusUpdateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);
    }

    /** @test */
    public function it_can_update_payment_status_via_frontend_callback()
    {
        // Create a test product
        $product = Product::create([
            'name' => 'Test Product',
            'code' => 'TEST001',
            'feed_type' => 'pakan_ayam',
            'crude_protein' => '20%',
            'target_livestock' => 'ayam',
            'form' => 'pellet',
            'price' => 100000,
            'category' => 'konsentrat',
            'description' => 'Test product',
            'is_active' => true,
            'stock_threshold' => 10,
        ]);

        // Create a test order
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => 'Test Customer',
            'customer_phone' => '08123456789',
            'customer_address' => 'Test Address',
            'total_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_PENDING,
        ]);

        // Create order items
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_code' => $product->code,
            'package_size' => '1kg',
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
        ]);

        // Simulate frontend payment success callback
        $response = $this->postJson("/checkout/{$order->id}/update-payment-status", [
            'payment_status' => 'paid',
            'transaction_result' => [
                'transaction_id' => 'test-transaction-123',
                'payment_type' => 'qris'
            ]
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diperbarui.'
                ]);

        // Verify order status was updated
        $order->refresh();
        $this->assertEquals(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertEquals(Order::STATUS_COMPLETED, $order->order_status);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->payment_confirmed_at);
    }

    /** @test */
    public function it_can_handle_midtrans_webhook_notification()
    {
        // Create a test product
        $product = Product::create([
            'name' => 'Test Product 2',
            'code' => 'TEST002',
            'feed_type' => 'pakan_ayam',
            'crude_protein' => '20%',
            'target_livestock' => 'ayam',
            'form' => 'pellet',
            'price' => 100000,
            'category' => 'konsentrat',
            'description' => 'Test product 2',
            'is_active' => true,
            'stock_threshold' => 10,
        ]);

        // Create a test order
        $order = Order::create([
            'order_number' => 'JSU-20241220-TEST123',
            'customer_name' => 'Test Customer',
            'customer_phone' => '08123456789',
            'customer_address' => 'Test Address',
            'total_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_PENDING,
        ]);

        // Create order items
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_code' => $product->code,
            'package_size' => '1kg',
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
        ]);

        // Simulate Midtrans webhook notification
        $webhookData = [
            'order_id' => $order->order_number,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'test-transaction-123',
            'gross_amount' => '100000.00',
            'transaction_time' => now()->toISOString(),
        ];

        $response = $this->postJson('/midtrans/notification', $webhookData);

        $response->assertStatus(200)
                ->assertJson([
                    'status' => 'success'
                ]);

        // Verify order status was updated
        $order->refresh();
        $this->assertEquals(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertEquals(Order::STATUS_COMPLETED, $order->order_status);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->payment_confirmed_at);
    }
}