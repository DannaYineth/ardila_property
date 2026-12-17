<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Datos de renta de una propiedad (single family, duplex, triplex, etc.).
 * Valor por renta = renta mensual total ÷ factor de valoración.
 */
class PropertyRentProfile extends Model
{
    /** Tipo de propiedad => número fijo de unidades (null = el analista indica cuántas). */
    public const TYPES = [
        'single_family' => 1,
        'duplex' => 2,
        'triplex' => 3,
        'fourplex' => 4,
        'multifamily' => null,
    ];

    public const MODES = ['equal', 'different'];

    public const DEFAULT_FACTOR = 0.015;

    protected $fillable = [
        'property_id',
        'property_type',
        'units_count',
        'rent_mode',
        'rent_factor',
    ];

    protected function casts(): array
    {
        return [
            'units_count' => 'integer',
            'rent_factor' => 'decimal:5',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(PropertyRentUnit::class, 'rent_profile_id')->orderBy('unit_number');
    }

    public function getTotalMonthlyRentAttribute(): float
    {
        return round((float) $this->units->sum(fn (PropertyRentUnit $unit) => (float) $unit->monthly_rent), 2);
    }

    public function getRentBasedValueAttribute(): ?float
    {
        $factor = (float) $this->rent_factor;

        return $factor > 0 ? round($this->total_monthly_rent / $factor, 2) : null;
    }
}
