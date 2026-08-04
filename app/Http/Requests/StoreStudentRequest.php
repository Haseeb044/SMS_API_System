<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'roll_number' => ['required', 'string', 'max:100', 'unique:students,roll_number'],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The student name is required.',
            'email.required' => 'The student email is required.',
            'email.email' => 'The student email must be a valid email address.',
            'email.unique' => 'This email is already registered.',
            'roll_number.required' => 'The roll number is required.',
            'roll_number.unique' => 'This roll number is already in use.',
        ];
    }
}