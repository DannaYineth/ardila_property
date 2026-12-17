<?php

namespace App\Services\Property;

use App\Models\Comparable;
use App\Models\Property;
use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Support\Facades\DB;

class ComparableService
{
    /** Con este número de comparables (o más) el ARV se calcula solo, como promedio de sus precios. */
    public const MIN_FOR_ARV = 3;

    public function __construct(
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function create(Property $property, array $data, User $user): Comparable
    {
        return DB::transaction(function () use ($property, $data, $user) {
            $areaUnit = $data['area_unit'] ?? 'sqft';
            $areaValue = isset($data['area_value']) && $data['area_value'] !== '' ? (float) $data['area_value'] : null;

            $comparable = $property->comparables()->create([
                'address' => $data['address'],
                'city' => $data['city'] ?? 'Minneapolis',
                'state' => $data['state'] ?? 'MN',
                'zip_code' => $data['zip_code'] ?? null,
                'sale_price' => $data['sale_price'],
                'area_value' => $areaValue,
                'area_unit' => $areaUnit,
                'area_sqm' => Property::computeAreaSqm($areaValue, $areaUnit),
                'bedrooms' => $data['bedrooms'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'garage' => $data['garage'] ?? null,
                'property_condition' => $data['property_condition'] ?? null,
                'distance_miles' => $data['distance_miles'] ?? null,
                'sale_date' => $data['sale_date'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->auditLogger->log(
                action: 'comparable.created',
                auditableType: Comparable::class,
                auditableId: $comparable->id,
                newValues: $comparable->only(['property_id', 'address', 'sale_price', 'area_value', 'area_unit']),
                user: $user,
            );

            $this->recalculateArv($property, $user);

            return $comparable;
        });
    }

    public function update(Comparable $comparable, array $data, User $user): Comparable
    {
        return DB::transaction(function () use ($comparable, $data, $user) {
            $old = $comparable->only(['address', 'sale_price', 'area_value', 'area_unit', 'bedrooms', 'bathrooms']);
            $areaUnit = $data['area_unit'] ?? $comparable->area_unit ?? 'sqft';
            $areaValue = isset($data['area_value']) && $data['area_value'] !== '' ? (float) $data['area_value'] : null;

            $comparable->update([
                'address' => $data['address'],
                'city' => $data['city'] ?? $comparable->city,
                'state' => $data['state'] ?? $comparable->state,
                'zip_code' => $data['zip_code'] ?? null,
                'sale_price' => $data['sale_price'],
                'area_value' => $areaValue,
                'area_unit' => $areaUnit,
                'area_sqm' => Property::computeAreaSqm($areaValue, $areaUnit),
                'bedrooms' => $data['bedrooms'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'garage' => $data['garage'] ?? null,
                'property_condition' => $data['property_condition'] ?? null,
                'distance_miles' => $data['distance_miles'] ?? null,
                'sale_date' => $data['sale_date'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'notes' => $data['notes'] ?? null,
                'updated_by' => $user->id,
            ]);

            $this->auditLogger->log(
                action: 'comparable.updated',
                auditableType: Comparable::class,
                auditableId: $comparable->id,
                oldValues: $old,
                newValues: $comparable->only(array_keys($old)),
                user: $user,
            );

            $this->recalculateArv($comparable->property, $user);

            return $comparable->refresh();
        });
    }

    public function unlink(Comparable $comparable, User $user): void
    {
        DB::transaction(function () use ($comparable, $user) {
            $comparable->update(['updated_by' => $user->id]);
            $comparable->delete();

            $this->auditLogger->log(
                action: 'comparable.unlinked',
                auditableType: Comparable::class,
                auditableId: $comparable->id,
                oldValues: ['property_id' => $comparable->property_id, 'address' => $comparable->address],
                user: $user,
            );

            $this->recalculateArv($comparable->property, $user);
        });
    }

    /** Promedio de precios de los comparables activos, o null si todavía no hay suficientes. */
    public function averagePrice(Property $property): ?float
    {
        $prices = $property->comparables()->pluck('sale_price')->map(static fn ($price): float => (float) $price);

        return $prices->count() >= self::MIN_FOR_ARV ? round((float) $prices->avg(), 2) : null;
    }

    /**
     * Con 3 comparables o más, el ARV de la propiedad pasa a ser el promedio de sus precios.
     * Con menos de 3 se respeta el ARV que ya tenía (el que escribió el analista).
     */
    public function recalculateArv(Property $property, User $user): void
    {
        $average = $this->averagePrice($property);

        // Si todavía no hay suficientes comparables, se conserva el ARV anterior.
        if ($average === null) {
            return;
        }

        $current = Property::withTrashed()->whereKey($property->id)->firstOrFail(['id', 'arv', 'repair_cost', 'offer_price']);
        $offerPrice = max(
            0,
            round(($average * Property::INVESTOR_PURCHASE_RATE) - (float) ($current->repair_cost ?? 0), 2),
        );

        if (
            $current->arv !== null
            && round((float) $current->arv, 2) === $average
            && $current->offer_price !== null
            && round((float) $current->offer_price, 2) === $offerPrice
        ) {
            return;
        }

        Property::withTrashed()->whereKey($property->id)->update([
            'arv' => $average,
            'offer_price' => $offerPrice,
            'updated_by' => $user->id,
            'version' => DB::raw('version + 1'),
            'updated_at' => now(),
        ]);

        $this->auditLogger->log(
            action: 'property.arv_recalculated',
            auditableType: Property::class,
            auditableId: $property->id,
            oldValues: ['arv' => $current->arv, 'offer_price' => $current->offer_price],
            newValues: ['arv' => $average, 'offer_price' => $offerPrice],
            user: $user,
        );
    }
}
