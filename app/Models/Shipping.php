<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
       use HasFactory;
    protected $fillable = ['name', 'cost', 'delivery_time', 'is_active'];

    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }
}
