<?php

namespace App\Http\Requests\Comparable;

use Illuminate\Foundation\Http\FormRequest;

class StoreComparableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:50'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'sale_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'area_value' => ['nullable', 'numeric', 'min:1', 'max:100000'],
            'area_unit' => ['required', 'in:sqft,sqm'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'garage' => ['nullable', 'string', 'max:120'],
            'property_condition' => ['nullable', 'string', 'max:120'],
            'distance_miles' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sale_date' => ['nullable', 'date'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
