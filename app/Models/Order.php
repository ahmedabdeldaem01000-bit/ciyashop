<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
use HasFactory;

     protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'country',
        'city',
        'address',
        'zip_code',
        'phone',
        'email',
        'payment_method',
        'total',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
