<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->nm_role === 'admin';
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->nm_id ?? null;

        return [
            'nm_name' => 'required|string|unique:nm_categories,nm_name,' . $categoryId . ',nm_id',
        ];
    }

    public function messages(): array
    {
        return [
            'nm_name.required' => 'The name of the category is required.',
            'nm_name.unique' => 'This category already exists.',
        ];
    }
}
//form request : c'est un bon pratique pour eviter la duplication de code dans les controllers et vous avez la main de autorisé qui va entrer ou pas 