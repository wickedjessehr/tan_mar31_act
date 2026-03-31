<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::all();

        Product::create([
            'supplier_id' => $suppliers[0]->id,
            'name' => 'Premium Espresso Blend',
            'price' => 12.99,
            'sku' => 'COF-ESP1',
        ]);

        Product::create([
            'supplier_id' => $suppliers[0]->id,
            'name' => 'Arabica Single Origin',
            'price' => 15.50,
            'sku' => 'COF-ARA1',
        ]);

        Product::create([
            'supplier_id' => $suppliers[1]->id,
            'name' => 'Dark Roast Classic',
            'price' => 11.75,
            'sku' => 'COF-DRK1',
        ]);

        Product::create([
            'supplier_id' => $suppliers[1]->id,
            'name' => 'French Roast',
            'price' => 13.25,
            'sku' => 'COF-FR1',
        ]);

        Product::create([
            'supplier_id' => $suppliers[2]->id,
            'name' => 'Organic Medium Roast',
            'price' => 14.00,
            'sku' => 'COF-ORG1',
        ]);

        Product::create([
            'supplier_id' => $suppliers[2]->id,
            'name' => 'Decaf House Blend',
            'price' => 10.99,
            'sku' => 'COF-DEC1',
        ]);
    }
}

