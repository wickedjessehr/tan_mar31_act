<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            Inventory::create([
                'product_id' => $product->id,
                'quantity' => rand(20, 200),
                'location' => ['Warehouse A', 'Warehouse B', 'Store Front'][rand(0,2)],
                'reorder_level' => rand(5, 30),
            ]);
        }
    }
}

