<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyRentUnit extends Model
{
    protected $fillable = [
        'rent_profile_id',
        'unit_number',
        'monthly_rent',
    ];

    protected function casts(): array
    {
        return [
            'unit_number' => 'integer',
            'monthly_rent' => 'decimal:2',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PropertyRentProfile::class, 'rent_profile_id');
    }
}
