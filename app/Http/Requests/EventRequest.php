<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    // Autorisation : seulement admin peut créer / modifier
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->nm_role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nm_title' => 'required|string|max:255',
            'nm_description' => 'nullable|string',
            'nm_start_date' => 'required|date',
            'nm_end_date' => 'required|date|after_or_equal:nm_start_date',
            'nm_place' => 'required|string|max:255',
            'nm_price' => 'required|integer|min:0',
            'nm_category_id' => 'required|exists:nm_categories,nm_id',
            'nm_capacity' => 'required|integer|min:1',
            'nm_image' => 'nullable|image|max:2048',
            'nm_is_free' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nm_title.required' => 'The title is required.',
            'nm_start_date.required' => 'The start date is required.',
            'nm_end_date.after_or_equal' => 'Please select an end date that comes after the start date.',
            'nm_category_id.required' => 'The category is required.',
            'nm_capacity.min' => 'The number of places must be greater than or equal to 1.',
        ];
    }
}