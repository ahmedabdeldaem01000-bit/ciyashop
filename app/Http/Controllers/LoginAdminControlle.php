<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Auth;
use Hash;
use Illuminate\Http\Request;

class LoginAdminControlle extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $employee = \App\Models\Employee::where('email', $request->email)->first();

    if (!$employee || !Hash::check($request->password, $employee->password)) {
        return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 403);
    }

    $token = $employee->createToken('employee-token')->plainTextToken;

    return response()->json([
        'user' => $employee,
        'token' => $token,
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
