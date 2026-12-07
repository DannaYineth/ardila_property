<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationResult extends Model
{
    protected $fillable = [
        'evaluation_session_id',
        'property_id',
        'reference_case_code',
        'method',
        'duration_seconds',
        'fields_evaluated',
        'fields_correct',
        'fields_incorrect',
        'fields_omitted',
        'analyst_corrections',
        'total_errors',
        'reference_data',
        'recorded_data',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'fields_evaluated' => 'integer',
            'fields_correct' => 'integer',
            'fields_incorrect' => 'integer',
            'fields_omitted' => 'integer',
            'analyst_corrections' => 'integer',
            'total_errors' => 'integer',
            'reference_data' => 'array',
            'recorded_data' => 'array',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(EvaluationSession::class, 'evaluation_session_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
