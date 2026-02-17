<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'nm_email' => 'required|email',
            'nm_password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'nm_email.required' => 'The email is required.',
            'nm_email.email' => 'The email must be valid.',
            'nm_password.required' => 'The password is required.',
            'nm_password.min' => 'The password must contain at least 6 characters.',
        ];
    }
}