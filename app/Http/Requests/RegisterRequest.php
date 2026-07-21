<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'first_name' => 'required|max:150',
            'last_name'  => 'required|max:150',
            'username'   => 'required|max:150',
            'email'      => 'required|email|max:150',
            'password'   => 'required|max:150',
        ];
    }

    /**
     * Custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First Name wajib diisi.',
            'first_name.max'      => 'First Name maksimal 150 karakter.',
            'last_name.required'  => 'Last Name wajib diisi.',
            'last_name.max'       => 'Last Name maksimal 150 karakter.',
            'username.required'   => 'Username wajib diisi.',
            'username.max'        => 'Username maksimal 150 karakter.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Inputan harus berupa email.',
            'email.max'           => 'Email maksimal 150 karakter.',
            'password.required'   => 'Password wajib diisi.',
            'password.max'        => 'Password maksimal 150 karakter.',
        ];
    }
}
