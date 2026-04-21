<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    /** @use HasFactory<\Database\Factories\SizeFactory> */
   use HasFactory;

    protected $fillable = ['name'];

public function colors()
{
    return $this->belongsToMany(Color::class, 'ProductVariant')
               ->withPivot(['product_id', 'quantity']);
}
public function variants()
{
    return $this->hasMany(ProductVariant::class);
}


// إذا كنت تريد علاقة مباشرة بين Size و Color
public function color()
{
    return $this->belongsTo(Color::class, 'color_id'); // إذا كان لديك color_id في جدول sizes
}
 
 
 
public function products()
{
    return $this->belongsToMany(Product::class, 'product_variants')
                ->withPivot(['color_id', 'quantity'])
                ->withTimestamps();
}
}
