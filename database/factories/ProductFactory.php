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
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'features' => [fake()->sentence(3), fake()->sentence(3)],
            'status' => 'private_demo',
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
