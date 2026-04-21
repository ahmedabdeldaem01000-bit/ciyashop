<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;

class ProductWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // ✅ الفلاتر
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('categoryId')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->categoryId);
            });
        }

        if ($request->filled('priceMin') && $request->filled('priceMax')) {
            $query->whereBetween('price', [$request->priceMin, $request->priceMax]);
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        if ($request->filled('color')) {
            $query->whereHas('variants', fn($q) => $q->where('color_id', $request->color));
        }

        if ($request->filled('brand')) {
            $query->whereHas('brands', fn($q) => $q->where('brands.id', $request->brand));
        }

        if ($request->filled('size')) {
            $sizes = is_array($request->size) ? $request->size : [$request->size];
            $query->whereHas('sizes', function ($q) use ($sizes) {
                $q->whereIn('sizes.id', $sizes);
            });
        }

        $perPage = $request->get('per_page', 12);

        // ✅ Get filtered product IDs
        $availableProductIds = $query->pluck('id');

        // ✅ Get color counts
        $colorCounts = DB::table('product_variants')
            ->select('color_id', DB::raw('COUNT(DISTINCT product_id) as count'))
            ->whereIn('product_id', $availableProductIds)
            ->groupBy('color_id')
            ->pluck('count', 'color_id'); // [color_id => count]

        // ✅ Get colors with counts
        $color = DB::table('colors')
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($c) use ($colorCounts) {
                $c->count = $colorCounts[$c->id] ?? 0;
                return $c;
            });

        // ✅ Get sizes (ممكن تضيف نفس فكرة الـ count هنا كمان)
        $size = DB::table('sizes')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $products = $query
            ->with([
                'categories',
                'images',
                'tags',
                'sizes',
                'brands',
                'variants.color',
                'variants.size',
            ])
            ->paginate($perPage);

        return response()->json([
            'data' => $products,
            'colors' => $color,
            'sizes' => $size
        ]);
    }



    public function getRatings()
    {
        $ratings = Product::select('rating')
            ->distinct()
            ->whereNotNull('rating')
            ->orderByDesc('rating')
            ->pluck('rating')
            ->map(function ($r) {
                return [
                    'value' => (string) $r,
                    'label' => '⭐ ' . $r . ' فأكثر'
                ];
            })
            ->values();

        return response()->json($ratings);
    }



    public function priceRange()
    {
        $min = Product::min('price');
        $max = Product::max('price');

        return response()->json([
            'min' => floor($min),  // ممكن تعمل round/floor
            'max' => ceil($max),
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with([
            'categories',
            'images',
            'tags',
            'sizes',
            'brands',
            'variants.color',
            'variants.size',
        ]) // حسب العلاقات اللي عندك
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($product);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
