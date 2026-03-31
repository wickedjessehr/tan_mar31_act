<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'name' => $this->faker->words(3, true) . ' Coffee',
            'price' => $this->faker->randomFloat(2, 5, 50),
            'sku' => 'COF-' . strtoupper($this->faker->regexify('[A-Z]{4}[0-9]{3}')),
        ];
    }
}

