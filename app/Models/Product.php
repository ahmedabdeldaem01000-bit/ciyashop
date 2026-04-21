<?php

namespace App\Models;
 
 
 use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

  
    protected $fillable = [
        'name',
        'price',
        'images',
        'description',
        'sku',
        'quantity',
        'Variants',
        'final_price',
        'rating'
     ];
     
 public function ratings()
{
    return $this->hasMany(Rating::class);
}

public function averageRating()
{
    return $this->ratings()->avg('rating');
}

    public function variants()
    {
        return $this->hasMany(ProductVariant::class); // بدلاً من ProductColorSize
    }
public function discount() {
    return $this->hasOne(Discount::class);
}
    // يمكن تبسيط العلاقات مع الألوان والمقاسات:
    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_variants')
            ->withPivot(['size_id', 'quantity'])
            ->using(ProductVariant::class);
    }
    

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_variants')
            ->withPivot(['color_id', 'quantity'])
            ->using(ProductVariant::class);
    }




    // علاقات أخرى...
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

  public function images()
{
    return $this->hasMany(ProductImage::class);
}

    public function brands()
    {
        return $this->belongsToMany(Brand::class);
    }
}
