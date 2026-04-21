<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'ratings' => 'required|integer|min:1|max:5',
        'review' => 'required|string',
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:255',
    ]);

    $userId = auth()->check() ? auth()->id() : null;

    $rating = Rating::create([
        'product_id' => $request->product_id,
        'user_id'    => $userId,
        'ratings'    => $request->ratings,
        'review'     => $request->review,
        'name'       => $request->name,
        'email'      => $request->email,
    ]);

    return response()->json($rating);
}


public function index($productId)
{
    $ratings = Rating::where('product_id', $productId)->with('user')->latest()->get();
    return response()->json($ratings);
}

}
