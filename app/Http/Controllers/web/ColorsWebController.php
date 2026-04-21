<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\color;
use App\Models\colors;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;

class ColorsWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
       {
    $colors = Color::withCount(['variants as count' => function ($query) {
        $query->whereHas('product');
    }])->get();

    return response()->json($colors);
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
