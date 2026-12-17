<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Support\AddressNormalizer;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    public const SQFT_TO_SQM = 0.09290304;

    /** Valor de compra del inversionista = ARV × 70 %. */
    public const INVESTOR_PURCHASE_RATE = 0.70;

    /** @deprecated Use INVESTOR_PURCHASE_RATE. */
    public const MAX_OFFER_RATE = self::INVESTOR_PURCHASE_RATE;

    protected $fillable = [
        'address',
        'address_key',
        'listing_price',
        'offer_price',
        'arv',
        'annual_taxes',
        'debt_amount',
        'repair_cost',
        'area_value',
        'area_unit',
        'area_sqm',
        'bedrooms',
        'bathrooms',
        'garage',
        'property_condition',
        'original_description',
        'listing_url',
        'negotiation_status_id',
        'analyst_notes',
        'assigned_user_id',
        'created_by',
        'updated_by',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'listing_price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'arv' => 'decimal:2',
            'annual_taxes' => 'decimal:2',
            'debt_amount' => 'decimal:2',
            'repair_cost' => 'decimal:2',
            'area_value' => 'decimal:2',
            'area_sqm' => 'decimal:2',
            'bathrooms' => 'decimal:1',
            'bedrooms' => 'integer',
            'version' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Mantiene al día la clave de comparación cada vez que cambia la dirección.
        static::saving(function (Property $property): void {
            if ($property->isDirty('address') || empty($property->address_key)) {
                $property->address_key = AddressNormalizer::key($property->address);
            }
        });
    }

    /** Busca una propiedad con esa clave de dirección, incluidas las archivadas. */
    public static function findByAddressKey(string $key, ?int $ignoreId = null): ?self
    {
        return static::withTrashed()
            ->with('negotiationStatus')
            ->where('address_key', $key)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
            ->first();
    }

    public static function computeAreaSqm(?float $value, string $unit = 'sqft'): ?float
    {
        if ($value === null) {
            return null;
        }

        return $unit === 'sqm'
            ? round($value, 2)
            : round($value * self::SQFT_TO_SQM, 2);
    }

    public function scopeActivePortfolio(Builder $query): Builder
    {
        return $query->whereNull('properties.deleted_at')
            ->whereHas('negotiationStatus', fn (Builder $statusQuery) => $statusQuery
                ->where('is_terminal', false)
                ->whereNotIn('slug', ['cerrada', 'descartada', 'archivada']));
    }

    public function getArvListingDifferenceAttribute(): ?float
    {
        return $this->arv === null || $this->listing_price === null
            ? null
            : round((float) $this->arv - (float) $this->listing_price, 2);
    }

    public function getArvListingDifferencePctAttribute(): ?float
    {
        return $this->arv_listing_difference === null || (float) $this->listing_price === 0.0
            ? null
            : round($this->arv_listing_difference / (float) $this->listing_price * 100, 2);
    }

    public function negotiationStatus(): BelongsTo
    {
        return $this->belongsTo(NegotiationStatus::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function comparables(): HasMany
    {
        return $this->hasMany(Comparable::class);
    }

    public function rentProfile(): HasOne
    {
        return $this->hasOne(PropertyRentProfile::class);
    }

    public function getInvestorPurchaseValueAttribute(): ?float
    {
        return $this->arv === null
            ? null
            : round((float) $this->arv * self::INVESTOR_PURCHASE_RATE, 2);
    }

    public function getCalculatedOfferPriceAttribute(): ?float
    {
        return $this->investor_purchase_value === null
            ? null
            : max(0, round($this->investor_purchase_value - (float) ($this->repair_cost ?? 0), 2));
    }

    /** @deprecated Use investor_purchase_value. */
    public function getMaxOfferAttribute(): ?float
    {
        return $this->investor_purchase_value;
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderByDesc('is_cover')->orderBy('sort_order')->orderBy('id');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)->where('is_cover', true);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PropertyStatusHistory::class)->orderByDesc('changed_at');
    }

    public function aiExtractions(): HasMany
    {
        return $this->hasMany(AiExtraction::class)->latest();
    }

    public function getFullAddressAttribute(): string
    {
        return trim((string) $this->address);
    }
}
