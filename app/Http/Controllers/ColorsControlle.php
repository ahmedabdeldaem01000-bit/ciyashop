<?php

namespace App\Http\Controllers;

use App\Models\color;
use App\Models\colors;
use Illuminate\Http\Request;

class ColorsControlle extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $colors=color::all();
        return response()->json($colors);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'color' => 'required|string|max:7',
    ]);

    $color = new color();
    $color->name = $request->color;
    $color->save();

    return response()->json($color); // ✅ رجع اللون الجديد بـ id و name
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
