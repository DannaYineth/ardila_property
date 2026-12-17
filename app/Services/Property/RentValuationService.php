<?php

namespace App\Services\Property;

use App\Models\Property;
use App\Models\PropertyRentProfile;
use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Support\Facades\DB;

class RentValuationService
{
    public function __construct(
        private readonly AuditLoggerService $auditLogger,
    ) {}

    /**
     * Guarda (o reemplaza) los datos de renta de una propiedad.
     *
     * @param  array{property_type: string, units_count: int, rent_mode: string, rent_factor: string, rents: list<float>}  $input
     */
    public function sync(Property $property, array $input, User $user): PropertyRentProfile
    {
        return DB::transaction(function () use ($property, $input, $user) {
            $profile = PropertyRentProfile::updateOrCreate(
                ['property_id' => $property->id],
                [
                    'property_type' => $input['property_type'],
                    'units_count' => $input['units_count'],
                    'rent_mode' => $input['rent_mode'],
                    'rent_factor' => PropertyRentProfile::DEFAULT_FACTOR,
                ],
            );

            $profile->units()->delete();

            foreach (array_values($input['rents']) as $index => $rent) {
                $profile->units()->create([
                    'unit_number' => $index + 1,
                    'monthly_rent' => $rent,
                ]);
            }

            $profile->load('units');

            $this->auditLogger->log(
                action: 'property.rent_profile.saved',
                auditableType: Property::class,
                auditableId: $property->id,
                newValues: [
                    'property_type' => $profile->property_type,
                    'units_count' => $profile->units_count,
                    'rent_mode' => $profile->rent_mode,
                    'rent_factor' => $profile->rent_factor,
                    'total_monthly_rent' => $profile->total_monthly_rent,
                    'rent_based_value' => $profile->rent_based_value,
                ],
                user: $user,
            );

            return $profile;
        });
    }
}
