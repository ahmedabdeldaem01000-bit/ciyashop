<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\OrderItemFactory> */
 use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'price',
        'quantity',
        'subtotal', 
        'discount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variants::class); // لو عامل جدول variants
    }
}
