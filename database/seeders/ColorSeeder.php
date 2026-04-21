<?php

namespace Database\Seeders;

use App\Models\color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $brands = ['Nike', 'Adidas', 'Puma', 'Lacoste', 'Zara', 'Apple', 'Samsung'];

        foreach ($brands as $brand) {
            color::create([
                'name' => $brand,
                'name2' => $brand,
            ]);
        }
    }
}
