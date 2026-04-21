<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
      use HasApiTokens, HasFactory, Notifiable;
 
protected $attributes = [
    'role_id' => 2,
];
    protected $fillable = [
        'name', 'email', 'password', 'phone', 'password_confirmation',
        'birth_date', 'gender', 'role_id','image',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
public function ratings()
{
    return $this->hasMany(Rating::class);
}

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

 

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // public function reviews()
    // {
    //     return $this->hasMany(Reviews::class);
    // }

 
}
