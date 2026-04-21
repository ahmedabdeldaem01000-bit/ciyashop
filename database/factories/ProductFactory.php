<?php

namespace Database\Factories;

use App\Models\Categories;
use App\Models\category;
 use App\Models\color;
 use App\Models\Colors;
use App\Models\Size;
 
use App\Models\Tag;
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
            'name' => $this->faker->words(2, true),
            'sku' => strtoupper($this->faker->bothify('SKU###')),
            'description' => $this->faker->sentence(10),
            'price' => $this->faker->randomFloat(2, 50, 500),
            'final_price' => $this->faker->randomFloat(2, 50, 100),
            'quantity' => $this->faker->numberBetween(1, 100),
         
      
        ];
    }
}
