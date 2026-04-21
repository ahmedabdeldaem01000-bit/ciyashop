<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Sale extends Model
{
       use HasFactory;
    protected $fillable = [
        'employee_id', 'order_id', 'sale_date', 
        'total_amount', 'commission', 'notes'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

   
}