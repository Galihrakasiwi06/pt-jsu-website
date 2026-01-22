<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'customer_address' => fake()->address(),
            'total_amount' => fake()->numberBetween(10000, 500000),
            'payment_method' => fake()->randomElement(['qris', 'cash', 'transfer', 'other']),
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_PENDING,
            'is_manual_entry' => false,
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the order is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Order::PAYMENT_PAID,
            'order_status' => Order::STATUS_COMPLETED,
            'paid_at' => now(),
            'payment_confirmed_at' => now(),
        ]);
    }

    /**
     * Indicate that the order has failed payment.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Order::PAYMENT_FAILED,
            'order_status' => Order::STATUS_CANCELLED,
        ]);
    }

    /**
     * Indicate that the order is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_PENDING,
        ]);
    }

    /**
     * Indicate that the order uses QRIS payment.
     */
    public function qris(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'qris',
            'qris_merchant_name' => config('app.company_name', 'PT Jaya Satwa Unggul'),
            'qris_nmid' => 'ID1234567890123',
            'snap_token' => 'test-snap-token-' . fake()->uuid(),
        ]);
    }

    /**
     * Indicate that the order uses cash payment.
     */
    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'cash',
        ]);
    }

    /**
     * Indicate that the order uses transfer payment.
     */
    public function transfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'transfer',
            'snap_token' => 'test-snap-token-' . fake()->uuid(),
        ]);
    }
}