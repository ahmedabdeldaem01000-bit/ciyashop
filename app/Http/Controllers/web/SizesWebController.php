<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Size;
use DB;
use Illuminate\Http\Request;

class SizesWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
$sizes = Size::select('sizes.id', 'sizes.name')
    ->selectRaw('COUNT(DISTINCT product_variants.product_id) as products_count')
    ->join('product_variants', 'product_variants.size_id', '=', 'sizes.id')
    ->join('products', 'products.id', '=', 'product_variants.product_id')
    ->where('product_variants.quantity', '>', 0)
    ->when($request->filled('priceMin') && $request->filled('priceMax'), function ($query) use ($request) {
        $query->whereBetween('products.price', [$request->priceMin, $request->priceMax]);
    })
    ->when($request->filled('color'), function ($query) use ($request) {
        $query->whereExists(function ($q) use ($request) {
            $q->select(DB::raw(1))
              ->from('colors')
              ->join('product_variants as pcs', 'pcs.color_id', '=', 'colors.id')
              ->whereColumn('pcs.size_id', 'sizes.id')
              ->where('colors.name', $request->color);
        });
    })
    ->when($request->filled('size'), function ($query) use ($request) {
        $query->where('sizes.name', $request->size);
    })
    ->groupBy('sizes.id', 'sizes.name')
    ->get();


        return response()->json([
            'sizes' => $sizes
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
    public function show(string $id)
    {
        //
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
