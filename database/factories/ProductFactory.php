<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // Match the enum values from the migration
        $categories = ['silase', 'konsentrat', 'fermentasi', 'suplemen', 'probiotik', 'molases'];
        
        return [
            'code' => strtoupper($this->faker->unique()->lexify('???-??')),
            'name' => $this->faker->words(3, true),
            'feed_type' => $this->faker->sentence(4),
            'crude_protein' => $this->faker->numberBetween(10, 20) . '–' . $this->faker->numberBetween(10, 20) . '%',
            'target_livestock' => $this->faker->randomElement(['Ruminansia', 'Ruminansia Pedaging', 'Ruminansia Perah/Susu', 'Semua ternak']),
            'form' => $this->faker->randomElement(['Serbuk kering', 'Serbuk lembab', 'Serat hijauan', 'Cairan']),
            'price' => $this->faker->randomFloat(2, 2000, 6000),
            'description' => $this->faker->sentence(),
            'category' => $this->faker->randomElement($categories),
            'is_active' => true,
        ];
    }
}
