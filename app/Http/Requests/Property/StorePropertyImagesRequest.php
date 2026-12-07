<?php

namespace App\Http\Requests\Property;

use App\Models\Property;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyImagesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $property = $this->route('property');

        return $property instanceof Property && ($this->user()?->can('update', $property) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:12'],
            'images.*' => ['required', 'file', 'mimetypes:image/webp', 'max:2048'],
            'alt_text' => ['required', 'string', 'max:255'],
            'source' => ['required', 'string', 'max:500'],
            'is_illustrative' => ['required', 'boolean'],
            'rights_confirmed' => ['required', 'accepted'],
        ];
    }
}
