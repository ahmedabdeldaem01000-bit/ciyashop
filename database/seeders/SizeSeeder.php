<?php

namespace Database\Seeders;

use App\Models\Size;
 use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
              $brands = ['Nike', 'Adidas', 'Puma', 'Lacoste', 'Zara', 'Apple', 'Samsung'];

        foreach ($brands as $brand) {
            Size::create([
                'name' => $brand,
            ]);
        }
    }
}
