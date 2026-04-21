<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class color extends Model
{
    /** @use HasFactory<\Database\Factories\ColorFactory> */
    use HasFactory;
  protected $fillable = ['name', 'name2'];
public function variants()
{
    return $this->hasMany(ProductVariant::class);
}

public function products()
{
    return $this->belongsToMany(Product::class, 'product_variants')
                ->using(ProductVariant::class)
                ->withPivot(['size_id', 'quantity'])
                ->withTimestamps();
}
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_variants')
                    ->withPivot(['product_id', 'quantity']);
    }
    
 
}
