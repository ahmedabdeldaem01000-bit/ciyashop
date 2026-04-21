<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
          return [
            'name'       => 'required|string|max:255',
            'phone'       => 'required|string|max:12',
            'job_title'  => 'nullable|string|max:255',
            'email'      => 'required|email',
            'salary'     => 'nullable|numeric|min:0',
            'hire_date'  => 'nullable|date',
            'image'      => 'nullable',
            'address'    => 'nullable|string|max:500',
            'role_id'      => 'nullable|string|max:255',
            'password'   => 'required|string|min:6', // لازم تبعت password_confirmation كمان
        ];
    }
}
