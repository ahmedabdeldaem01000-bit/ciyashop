<?php

namespace Database\Seeders;

use App\Models\category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $category = ['Nike', 'Adidas', 'Puma', 'Lacoste', 'Zara', 'Apple', 'Samsung'];

        foreach ($category as $brand) {
            category::create([
                'name' => $brand,
            ]);
        }
    }
}
