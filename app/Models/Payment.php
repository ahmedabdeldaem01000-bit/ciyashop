<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
       use HasFactory;
    protected $fillable = [
        'invoice_id', 'user_id', 'amount', 'payment_method', 
        'transaction_id', 'status', 'payment_date', 'notes'
    ];

 

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}