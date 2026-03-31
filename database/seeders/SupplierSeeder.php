<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'name' => 'Kapehan Sa Lamay',
            'contact_person' => 'Jemuel Abella',
            'phone' => '09123456789',
            'address' => 'Potohan',
        ]);

        Supplier::create([
            'name' => 'Kapehan tag 10 Co.',
            'contact_person' => 'Jems Abellanas',
            'phone' => '09123456789',
            'address' => 'Centro, Ingod',
        ]);

        Supplier::create([
            'name' => 'Mr. Beans',
            'contact_person' => 'Jemy Gwapo',
            'phone' => '09123456789',
            'address' => 'California, Ingod',
        ]);
    }
}

