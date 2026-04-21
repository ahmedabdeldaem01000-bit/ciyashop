<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductVariant extends Pivot
{
    use HasFactory;
protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'color_id',
        'size_id',
        'quantity',
    ];

    // العلاقة مع المنتج الأساسي
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // العلاقة مع اللون
    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    // العلاقة مع المقاس
    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    // العلاقة مع عناصر الطلب (لو بتستخدم variant_id في order_items)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }
}
