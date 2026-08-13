<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AdminRegisterRequest extends FormRequest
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
            'admin_name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:admins,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->max(20)->mixedCase()->numbers()->symbols()
            ],
            'admin_profile' => 'nullable|image|mimes:jpeg,jpg,png,gif'
        ];
    }
}
