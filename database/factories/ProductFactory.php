<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'product_name' => fake()->unique()->words(2, true),
            'product_description' => fake()->paragraph(2),
            'product_price' => fake()->randomFloat(2, 10, 1000),
            'product_stock' => fake()->numberBetween(0, 1000),
            'product_status' => fake()->boolean(80)
        ];
    }
}
