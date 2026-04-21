<?php

use App\Http\Controllers\UserController;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
      Employee::create([
    'name' => 'admin',
    'phone' => '0111554545',
    'email' => 'admin3@example.com',
    'password' => Hash::make('password123'), // ده مهم جدًا
    'role_id' => 4,
]);
      Employee::create([
    'name' => 'user',
    'phone' => '0111554525',
    'email' => 'user@example.com',
    'password' => Hash::make('password123'), // ده مهم جدًا
    'role_id' => 2,
]);
// 
/**
 * discount
 * admin3@example.com
password123
 */
// 
});

Route::middleware(['auth:employee'])->get('/me', function (Request $request) {
    return response()->json($request->user());
});
