<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(Request $request)
{
     $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'company_name' => 'nullable|string|max:255',
        'address' => 'required|string|max:255',
        'zip_code' => 'required|string|max:20',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'country' => 'required|string',
        'city' => 'required|string',
        'payment_method' => 'required|string|in:bank,check,cod,paypal',
        'total' => 'required|numeric',
        'cart' => 'required|array|min:1',
    'cart.*.product_id' => 'required|integer|exists:products,id',
    'cart.*.variant_id' => 'required|integer|exists:product_variants,id',
    'cart.*.price' => 'required|numeric',
     'cart.*.quantity' => 'required|integer|min:1',
    'cart.*.subtotal' => 'required|numeric',
 
        // cart item may include: size, color, etc., validate as needed
    ]);

    $order = Order::create($validated);

    foreach ($request->cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['product_id'],
            'variant_id' => $item['variant_id'],
            'price' => $item['price'],
             'quantity' => $item['quantity'],
            'subtotal' => $item['subtotal'],
        ]);
    }

    return response()->json([
        'message' => 'Order placed successfully',
        'order_id' => $order->id,
    ]);
}
}
