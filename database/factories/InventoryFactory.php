<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'quantity' => $this->faker->numberBetween(10, 500),
            'location' => $this->faker->randomElement(['Warehouse A', 'Warehouse B', 'Store Front']),
            'reorder_level' => $this->faker->numberBetween(5, 50),
        ];
    }
}

