<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class LoginController extends Controller
{
   public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
            'remember' => 'nullable|boolean',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 401);
        }

        $user = Auth::user();

        // تحديد مدة التوكن
        $tokenName   = 'auth_token';
        $tokenExpiry = $request->boolean('remember')
            ? now()->addWeeks(2)
            : now()->addHours(2);

        $token = $user->createToken($tokenName, ['*'], $tokenExpiry)->plainTextToken;

        // إضافة رابط الصورة لو موجودة
        $user->image_url = $user->image
            ? asset('storage/' . $user->image)
            : null;

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'user'    => $user,
            'token'   => $token,
        ]);
    }
   public function logout(Request $request)
    {
        // حذف التوكن الحالي فقط:
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح',
        ]);
    }
}
