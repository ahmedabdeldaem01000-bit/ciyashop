<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
 public function storeOrUpdate(Request $request, $id) {
    $product = Product::findOrFail($id);

    $validated = $request->validate([
        'type' => 'required|in:percent,fixed',
        'value' => 'required|numeric|min:0',
        'start_at' => 'nullable|date',
        'end_at' => 'nullable|date|after_or_equal:start_at',
    ]);

    $product->discount()->updateOrCreate([], $validated);

    return response()->json(['message' => 'Discount saved successfully']);
}

public function destroy($id) {
    $product = Product::findOrFail($id);
    $product->discount()->delete();

    return response()->json(['message' => 'Discount removed']);
}
}
