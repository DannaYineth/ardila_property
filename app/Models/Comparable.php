<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comparable extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'address',
        'city',
        'state',
        'zip_code',
        'sale_price',
        'area_value',
        'area_unit',
        'area_sqm',
        'bedrooms',
        'bathrooms',
        'garage',
        'property_condition',
        'distance_miles',
        'sale_date',
        'source_url',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'sale_price' => 'decimal:2',
            'area_value' => 'decimal:2',
            'area_sqm' => 'decimal:2',
            'bathrooms' => 'decimal:1',
            'distance_miles' => 'decimal:2',
            'bedrooms' => 'integer',
            'sale_date' => 'date',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
