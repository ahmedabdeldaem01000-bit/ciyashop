<?php

namespace App\Http\Controllers;

 use App\Http\Requests\EmployeeRequest;
 use App\Models\Employee;
use Hash;
use Illuminate\Http\Request;
use Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {
         
 $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = Str::uuid() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('public/employees', $imageName);
            $data['image'] = 'employees/' . $imageName;
        }

        // Hash password
        $data['password'] = Hash::make($data['password']);

        // Create employee
        $employee = Employee::create($data);

        return response()->json([
            'message' => 'Employee created successfully',
            'employee' => $employee,
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
