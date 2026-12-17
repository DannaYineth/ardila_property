<?php

namespace App\Support;

use App\Models\PropertyRentProfile;

/** Convierte los campos de renta del formulario en un arreglo listo para guardar. */
final class RentProfileInput
{
    /**
     * @param  array<string, mixed>  $validated
     * @return array{property_type: string, units_count: int, rent_mode: string, rent_factor: string, rents: list<float>}|null
     */
    public static function fromValidated(array $validated): ?array
    {
        $type = (string) ($validated['property_type'] ?? '');

        if ($type === '' || ! array_key_exists($type, PropertyRentProfile::TYPES)) {
            return null;
        }

        $units = PropertyRentProfile::TYPES[$type] ?? (int) ($validated['units_count'] ?? 0);
        $mode = (string) ($validated['rent_mode'] ?? 'equal');

        $rents = $mode === 'equal'
            ? array_fill(0, $units, round((float) ($validated['rent_equal'] ?? 0), 2))
            : array_map(static fn ($rent): float => round((float) $rent, 2), array_values((array) ($validated['rent_units'] ?? [])));

        return [
            'property_type' => $type,
            'units_count' => $units,
            'rent_mode' => $mode,
            'rent_factor' => (string) PropertyRentProfile::DEFAULT_FACTOR,
            'rents' => $rents,
        ];
    }
}
