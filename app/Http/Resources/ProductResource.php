<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
 public function toArray($request)
    {
    $price = $this->price;
    $finalPrice = $price;
 
        return [
            'id' => $this->id,
            'name' => $this->name,
             'description' => $this->description,
            'quantity' => $this->quantity,
 
   'price' => $price,
        'final_price' => round($finalPrice, 2),

            'sku' => $this->sku,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'categories' => $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name
                ];
            }),
            'images' => $this->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image_url' => asset('storage/'.$image->image)
                ];
            }),
            'tags' => $this->tags->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'image_url' => asset('storage/'.$tag->image)
                ];
            }),
            'variants' => $this->getVariants()
        ];
    }

    protected function getVariants()
    {
        return $this->sizes->map(function ($size) {
            return [
                'size_id' => $size->id,
                'size_name' => $size->name,
                'color_id' => $size->pivot->color_id,
                'color_name' => optional($size->color)->name ?? 'Unknown',
                'quantity' => $size->pivot->quantity
            ];
        });
    }
}
