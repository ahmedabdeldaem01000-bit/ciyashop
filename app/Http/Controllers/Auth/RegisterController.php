<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
      public function register(Request $request)
    {
        $request->merge(['role_id' => 2]); // Force user role

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed|min:6',
        'image' => 'nullable|max:2048',
        'role_id' => 'required|exists:roles,id',
    ]);

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('users', 'public');
        $validated['image'] = $path;
    }

    $user = User::create([
        ...$validated,
        'password' => bcrypt($validated['password']),
    ]);
        $token = $user->createToken('user-token')->plainTextToken;
    $user['image_url'] = $user->image ? asset('storage/' . $user->image) : null;

    return response()->json([
        'message' => 'User registered successfully',
        'user' => $user,
        // 'token' => $token, // ✅ نرجّع التوكن للفرونت
    ], 201);
}
}
