<?php

namespace App\Http\Requests\Evaluation;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'reference_case_code' => ['required', 'string', 'max:40'],
            'method' => ['required', 'in:manual,ai_assisted'],
            'duration_seconds' => ['required', 'integer', 'min:1', 'max:86400'],
            'fields_evaluated' => ['required', 'integer', 'min:1', 'max:20'],
            'fields_correct' => ['required', 'integer', 'min:0', 'max:20'],
            'fields_incorrect' => ['required', 'integer', 'min:0', 'max:20'],
            'fields_omitted' => ['required', 'integer', 'min:0', 'max:20'],
            'analyst_corrections' => ['nullable', 'integer', 'min:0', 'max:20'],
            'total_errors' => ['required', 'integer', 'min:0', 'max:50'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
