<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiExtraction extends Model
{
    protected $fillable = [
        'property_id',
        'user_id',
        'provider',
        'model',
        'is_simulated',
        'source_description',
        'extracted_payload',
        'confirmed_payload',
        'status',
        'error_message',
        'latency_ms',
        'confirmed_by',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_simulated' => 'boolean',
            'extracted_payload' => 'array',
            'confirmed_payload' => 'array',
            'latency_ms' => 'integer',
            'confirmed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
