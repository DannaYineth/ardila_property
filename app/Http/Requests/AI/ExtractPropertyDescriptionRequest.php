<?php

namespace App\Http\Requests\AI;

use Illuminate\Foundation\Http\FormRequest;

class ExtractPropertyDescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:15', 'max:15000'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ];
    }
}
