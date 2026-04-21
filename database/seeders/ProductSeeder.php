<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\category;
use App\Models\color;
use App\Models\colors;
use App\Models\Product;
use App\Models\ProductColorSize;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\Tag;
use Directory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // إنشاء بيانات أساسية لو مش موجودة
        if (Category::count() == 0)
            Category::factory(5)->create();
        if (Tag::count() == 0)
            Tag::factory(5)->create();
        if (Color::count() == 0)
            Color::factory(5)->create();
        if (Size::count() == 0)
            Size::factory(5)->create();
        if (Brand::count() == 0)
            Brand::factory(5)->create();

        $brands = Brand::all();
        $sizes = Size::all();
        $tags = Tag::all();
        $categories = Category::all();
        $colors = Color::all();

        Product::factory(150)->create()->each(function ($product) use ($brands, $sizes, $tags, $categories, $colors) {
            if ($brands->count() > 0) {
                $product->brands()->attach(
                    $brands->random(rand(1, min(3, $brands->count())))->pluck('id')->toArray()
                );
            }

            if ($tags->count() > 0) {
                $product->tags()->attach(
                    $tags->random(rand(1, min(3, $tags->count())))->pluck('id')->toArray()
                );
            }

            if ($categories->count() > 0) {
                $product->categories()->attach(
                    $categories->random(rand(1, min(3, $categories->count())))->pluck('id')->toArray()
                );
            }

            // ✅ توليد تركيبات color + size + quantity
            if ($colors->count() > 0 && $sizes->count() > 0) {
                for ($i = 0; $i < rand(1, 4); $i++) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color_id' => $colors->random()->id,
                        'size_id' => $sizes->random()->id,
                        'quantity' => rand(1, 30),
                    ]);
                }
            }
            $allImages = Storage::disk('public')->files('products');

            if (empty($allImages)) {
                Log::warning('مفيش صور في فولدر storage/app/public/products!');
            } else {
                // 2. اختار 4 صور عشوائية للمنتج الحالي
                // استخدمنا shuffle و take عشان نضمن التنوع
                $selectedImages = collect($allImages)->shuffle()->take(4);

                foreach ($selectedImages as $img) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        // هنا بنخزن المسار اللي الـ asset() بتعرف تقرأه
                        // النتيجة هتكون: categorySvg/filename.png
                        'image' => $img,
                    ]);
                }
            }
        });


        // خليه لكل منتج موجود

    }
}
