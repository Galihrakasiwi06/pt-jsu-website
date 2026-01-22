<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockReport>
 */
class StockReportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StockReport::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'reported_by' => User::factory(),
            'report_type' => $this->faker->randomElement(['out_of_stock', 'low_stock', 'expired_stock']),
            'message' => $this->faker->sentence(),
            'current_stock' => $this->faker->numberBetween(0, 100),
            'requested_quantity' => $this->faker->numberBetween(50, 200),
            'status' => $this->faker->randomElement(['pending', 'acknowledged', 'resolved']),
        ];
    }

    /**
     * Indicate that the stock report is for out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'report_type' => 'out_of_stock',
            'current_stock' => 0,
        ]);
    }

    /**
     * Indicate that the stock report is for low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'report_type' => 'low_stock',
            'current_stock' => $this->faker->numberBetween(1, 50),
        ]);
    }

    /**
     * Indicate that the stock report is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indicate that the stock report is resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resolved',
        ]);
    }

    /**
     * Indicate that the stock report is from system user.
     */
    public function fromSystem(): static
    {
        return $this->state(fn (array $attributes) => [
            'reported_by' => User::factory()->create([
                'name' => 'Sistem Otomatis',
                'email' => 'system@jayasatwaunggul.com',
                'role' => 'staff'
            ])->id,
        ]);
    }
}