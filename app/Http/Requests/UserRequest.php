<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    // Autorisation : tout le monde peut créer un compte, admin peut modifier un user
    public function authorize(): bool
    {
        return true; // On peut gérer dans le controller si besoin
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->nm_id ?? null;

        return [
            'nm_name' => 'required|string|max:255',
            'nm_email' => 'required|email|unique:nm_users,nm_email,' . $userId . ',nm_id',
            'nm_password' => $userId ? 'nullable|string|min:6' : 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'nm_name.required' => 'The name is required.',
            'nm_email.required' => 'The email is required.',
            'nm_email.email' => 'The email must be valid.',
            'nm_email.unique' => 'This email is already used.',
            'nm_password.required' => 'The password is required.',
            'nm_password.min' => 'The password must contain at least 6 characters.',
        ];
    }
}