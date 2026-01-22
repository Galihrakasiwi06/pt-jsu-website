<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['stock_alert', 'staff_report', 'system_alert'];
        $type = $this->faker->randomElement($types);
        
        return [
            'type' => $type,
            'title' => $this->faker->sentence(3),
            'message' => $this->faker->sentence(10),
            'data' => [
                'product_id' => $this->faker->numberBetween(1, 100),
                'product_name' => $this->faker->words(2, true),
                'status' => $this->faker->randomElement(['habis', 'kritis', 'menipis']),
                'current_stock' => $this->faker->numberBetween(0, 100),
            ],
            'user_id' => \App\Models\User::factory(),
            'is_read' => false,
            'read_at' => null,
        ];
    }

    /**
     * Indicate that the notification is read.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Indicate that the notification is a stock alert.
     */
    public function stockAlert(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'stock_alert',
            'title' => '⚠️ Stok Menipis!',
            'message' => 'Produk ' . $this->faker->words(2, true) . ' stok menipis.',
        ]);
    }

    /**
     * Indicate that the notification is a staff report.
     */
    public function staffReport(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'staff_report',
            'title' => '📋 Laporan Staff',
            'message' => 'Staff melaporkan masalah stok produk.',
        ]);
    }
}
