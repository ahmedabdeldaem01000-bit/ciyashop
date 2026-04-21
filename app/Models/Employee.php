<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasApiTokens, Notifiable,HasFactory;

    protected $fillable = [
        'name',
        'job_title',
        'email',
        'phone',
        'salary',
        'hire_date',
        'image',
        'address',
        'role_id',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
    
}
