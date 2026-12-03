<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => substr(ucwords(fake()->words(3, true)), 0, 100),
            'description' => fake()->optional(0.8)->sentence(12),
            'price' => fake()->randomFloat(2, 1500, 250000),
            'stock' => fake()->numberBetween(1, 150),
        ];
    }

    /**
     * Indicate that the product has zero stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }
}
