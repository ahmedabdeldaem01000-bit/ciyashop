<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;
use Log;
use Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function priceRange()
    {
        $minPrice = Product::min('price') ?? 0;
        $maxPrice = Product::max('price') ?? 1000;

        return response()->json([
            'minPrice' => (float) $minPrice,
            'maxPrice' => (float) $maxPrice,
        ]);
    }
    public function index()
    {

        $products = Product::with(['categories.children', 'images', 'tags', 'sizes.color'])->paginate(12);
  return ProductResource::collection($products)->response();
    }

    /**
     * Store a newly created resource in storage.
     */

 
public function store(Request $request)
{
    DB::beginTransaction();

    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku|max:50',
            'has_discount' => 'required|boolean',
            'discount.type' => 'required_if:has_discount,true|in:percent,fixed',
            'discount.value' => 'required_if:has_discount,true|numeric|min:0',
            'discount.start_at' => 'nullable|date',
            'discount.end_at' => 'nullable|date|after_or_equal:discount.start_at',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
   
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'brand_ids' => 'nullable|array',
            'brand_ids.*' => 'exists:brands,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_ids' => 'required|array|min:1',
'category_ids.*' => 'exists:categories,id',
            'variants' => 'nullable|array|min:1',
           'variants.*.color_id' => 'nullable|exists:colors,id',
'variants.*.size_id' => 'nullable|exists:sizes,id',

            'variants.*.quantity' => 'required|integer|min:0',
        ]);

        // ✅ حساب السعر بعد الخصم
        $price = $validated['price'];
        $finalPrice = $price;

        if ($validated['has_discount'] && isset($validated['discount'])) {
            $discount = $validated['discount'];
            if ($discount['type'] === 'percent') {
                $finalPrice = $price - ($price * $discount['value'] / 100);
            } elseif ($discount['type'] === 'fixed') {
                $finalPrice = max(0, $price - $discount['value']);
            }
        }

        // ✅ حساب الكمية
        $quantity = array_sum(array_column($validated['variants'], 'quantity'));

        // ✅ تحديد نوع الـ purchase_action
        $hasOptions = collect($validated['variants'])->contains(function ($variant) {
            return $variant['color_id'] || $variant['size_id'];
        });

        $purchaseAction = 'add_to_cart';
        if ($quantity == 0) {
            $purchaseAction = 'out_of_stock';
        } elseif ($hasOptions) {
            $purchaseAction = 'select_option';
        }

        // ✅ إنشاء المنتج
        $product = Product::create([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price' => $price,
            'final_price' => $finalPrice,
            'quantity' => $quantity,
            'purchase_action' => $purchaseAction,
        ]);

        if ($validated['has_discount']) {
            $product->discount()->create([
                'type' => $validated['discount']['type'],
                'value' => $validated['discount']['value'],
                'start_at' => $validated['discount']['start_at'] ?? null,
                'end_at' => $validated['discount']['end_at'] ?? null,
            ]);
        }

$product->categories()->sync($validated['category_ids']);
        $product->tags()->sync($validated['tag_ids'] ?? []);
        $product->brands()->sync($validated['brand_ids'] ?? []);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image' => $path]);
            }
        }

        $product->variants()->createMany($validated['variants']);

        DB::commit();

        return response()->json([
            'message' => '✅ Product created successfully',
            'data' => $product->load(['categories', 'tags', 'brands', 'images', 'variants']),
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("❌ Product creation failed: " . $e->getMessage());
        return response()->json(['error' => 'Failed to create product.'], 500);
    }
}



    /**
     * Display the specified resource.
     */
public function show($id)
{
    try {
        $product = Product::with([
            'categories.children',
            'tags',
            'sizes',
            'brands',
            'colors',
            'variants',
            'discount'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    } catch (\Throwable $e) {
        \Log::error("❌ Failed to fetch product $id: " . $e->getMessage());
        return response()->json(['message' => 'خطأ في تحميل المنتج'], 500);
    }
}


    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Product $product)
{
    DB::beginTransaction();

    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'has_discount' => 'required|boolean',
            'discount.type' => 'required_if:has_discount,true|in:percent,fixed',
            'discount.value' => 'required_if:has_discount,true|numeric|min:0',
            'discount.start_at' => 'nullable|date',
            'discount.end_at' => 'nullable|date|after_or_equal:discount.start_at',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',

            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',

            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',

            'brand_ids' => 'nullable|array',
            'brand_ids.*' => 'exists:brands,id',

            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',

            'variants' => 'nullable|array',
            'variants.*.color_id' => 'nullable|exists:colors,id',
            'variants.*.size_id' => 'nullable|exists:sizes,id',
            'variants.*.quantity' => 'required|integer|min:0',
        ]);

        $variants = $validated['variants'] ?? [];

        $quantity = array_sum(array_column($variants, 'quantity'));

        $hasOptions = collect($variants)->contains(function ($variant) {
            return $variant['color_id'] || $variant['size_id'];
        });

        $price = $validated['price'];
        $finalPrice = $price;

        if ($validated['has_discount'] && isset($validated['discount'])) {
            $discount = $validated['discount'];
            if ($discount['type'] === 'percent') {
                $finalPrice = $price - ($price * $discount['value'] / 100);
            } elseif ($discount['type'] === 'fixed') {
                $finalPrice = max(0, $price - $discount['value']);
            }
        }

        $purchaseAction = 'add_to_cart';
        if ($quantity == 0) {
            $purchaseAction = 'out_of_stock';
        } elseif ($hasOptions) {
            $purchaseAction = 'select_option';
        }

        $product->update([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price' => $price,
            'final_price' => $finalPrice,
            'quantity' => $quantity,
            'purchase_action' => $purchaseAction,
        ]);

        if ($validated['has_discount']) {
            $product->discount()->updateOrCreate([], [
                'type' => $validated['discount']['type'],
                'value' => $validated['discount']['value'],
                'start_at' => $validated['discount']['start_at'] ?? null,
                'end_at' => $validated['discount']['end_at'] ?? null,
            ]);
        } else {
            $product->discount()->delete();
        }

        $product->categories()->sync($validated['category_ids'] ?? []);
        $product->tags()->sync($validated['tag_ids'] ?? []);
        $product->brands()->sync($validated['brand_ids'] ?? []);

        if ($request->hasFile('images')) {
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image);
                $oldImage->delete();
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image' => $path]);
            }
        }

        $product->variants()->delete();
        if (!empty($variants)) {
            $product->variants()->createMany($variants);
        }

        DB::commit();

        return response()->json([
            'message' => '✅ Product updated successfully',
            'data' => $product->load(['categories', 'tags', 'brands', 'images', 'variants', 'discount']),
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error("❌ Product update failed: " . $e->getMessage());
        return response()->json(['error' => 'فشل في تحديث المنتج'], 500);
    }
}




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            // احذف الصور من الستوريج
            foreach ($product->images as $image) {
                // تأكد من وجود الصورة ثم احذفها
                if (Storage::disk('public')->exists($image->image)) {
                    Storage::disk('public')->delete($image->image);
                }
            }

            // احذف الصور من قاعدة البيانات (اختياري لو عندك علاقة)
            $product->images()->delete();

            // احذف المنتج
            $product->delete();

            return response()->json([
                'message' => 'تم حذف المنتج بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء الحذف',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
