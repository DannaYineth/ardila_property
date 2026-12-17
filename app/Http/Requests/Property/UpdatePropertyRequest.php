<?php

namespace App\Http\Requests\Property;

use App\Models\Property;
use App\Rules\UniquePropertyAddress;
use App\Http\Requests\Property\Concerns\ValidatesValuationInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    use ValidatesValuationInput;

    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    private function currentPropertyId(): ?int
    {
        $property = $this->route('property');

        return $property instanceof Property ? $property->id : (is_numeric($property) ? (int) $property : null);
    }

    public function rules(): array
    {
        return [
            ...$this->valuationRules(),
            'version' => ['required', 'integer', 'min:1'],
            'address' => ['required', 'string', 'max:255', new UniquePropertyAddress($this->currentPropertyId())],
            'listing_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'arv' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'annual_taxes' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'debt_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'repair_cost_thousands' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'area_value' => ['nullable', 'numeric', 'min:1', 'max:100000'],
            'area_unit' => ['required', 'in:sqft,sqm'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'garage' => ['nullable', 'string', 'max:120'],
            'property_condition' => ['nullable', 'string', 'max:120'],
            'original_description' => ['nullable', 'string', 'max:15000'],
            'listing_url' => ['nullable', 'url', 'max:500'],
            'negotiation_status_id' => ['required', 'integer', 'exists:negotiation_statuses,id'],
            'status_change_note' => ['nullable', 'string', 'max:1000'],
            'analyst_notes' => ['nullable', 'string', 'max:5000'],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
