<?php

namespace App\Http\Requests\Property\Concerns;

use App\Models\PropertyRentProfile;
use App\Support\AddressNormalizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

/**
 * Reglas compartidas por el alta y la edición para los comparables (ARV automático)
 * y los datos de renta (single family, duplex, triplex, etc.).
 */
trait ValidatesValuationInput
{
    protected function prepareForValidation(): void
    {
        $rows = $this->input('comparables');

        if (is_array($rows)) {
            // Se descartan las filas completamente vacías para que el formulario pueda traer filas de sobra.
            $rows = array_values(array_filter($rows, static function ($row): bool {
                return is_array($row) && trim(implode('', array_filter($row, 'is_scalar'))) !== '';
            }));

            $this->merge(['comparables' => $rows === [] ? null : $rows]);
        }

        if (trim((string) $this->input('property_type')) === '') {
            $this->merge(['property_type' => null]);
        }
    }

    /** @return array<string, mixed> */
    protected function valuationRules(): array
    {
        $type = $this->input('property_type');
        $hasRent = is_string($type) && $type !== '';
        $mode = $this->input('rent_mode');

        return [
            'comparables' => ['nullable', 'array', 'min:3', 'max:10'],
            'comparables.*.address' => ['required', 'string', 'max:255'],
            'comparables.*.sale_price' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
            'comparables.*.source_url' => ['nullable', 'url', 'max:500'],

            'property_type' => ['nullable', Rule::in(array_keys(PropertyRentProfile::TYPES))],
            'units_count' => $type === 'multifamily' ? ['required', 'integer', 'min:5', 'max:100'] : ['nullable', 'integer'],
            'rent_mode' => $hasRent ? ['required', Rule::in(PropertyRentProfile::MODES)] : ['nullable'],
            'rent_equal' => ($hasRent && $mode === 'equal')
                ? ['required', 'numeric', 'gt:0', 'max:999999999.99']
                : ['nullable'],
            'rent_units' => ($hasRent && $mode === 'different')
                ? ['required', 'array', 'min:1', 'max:100']
                : ['nullable', 'array'],
            'rent_units.*' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'comparables.min' => __('Agrega al menos 3 comparables (máximo 10) con dirección y precio.'),
            'comparables.max' => __('Agrega como máximo 10 comparables.'),
            'comparables.*.address.required' => __('Cada comparable necesita una dirección.'),
            'comparables.*.sale_price.required' => __('Cada comparable necesita un precio mayor que cero.'),
            'comparables.*.sale_price.numeric' => __('Cada comparable necesita un precio mayor que cero.'),
            'comparables.*.sale_price.gt' => __('Cada comparable necesita un precio mayor que cero.'),
            'comparables.*.source_url.url' => __('Escribe un enlace válido para el comparable.'),
            'property_type.in' => __('Selecciona un tipo de propiedad válido.'),
            'units_count.required' => __('Multifamily debe tener entre 5 y 100 unidades.'),
            'units_count.min' => __('Multifamily debe tener entre 5 y 100 unidades.'),
            'units_count.max' => __('Multifamily debe tener entre 5 y 100 unidades.'),
            'rent_mode.required' => __('Selecciona rentas iguales o diferentes.'),
            'rent_mode.in' => __('Selecciona rentas iguales o diferentes.'),
            'rent_equal.required' => __('Indica una renta mensual mayor que cero.'),
            'rent_equal.gt' => __('Indica una renta mensual mayor que cero.'),
            'rent_units.required' => __('Indica una renta mensual mayor que cero.'),
            'rent_units.*.required' => __('Indica una renta mensual mayor que cero.'),
            'rent_units.*.gt' => __('Indica una renta mensual mayor que cero.'),
        ];
    }

    /** @return array<int, \Closure> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $rows = $this->input('comparables');

            if (is_array($rows)) {
                $seen = [];

                foreach ($rows as $index => $row) {
                    $key = AddressNormalizer::key((string) ($row['address'] ?? ''));

                    if ($key === '') {
                        continue;
                    }

                    if (isset($seen[$key])) {
                        $validator->errors()->add("comparables.{$index}.address", __('No repitas el mismo comparable.'));
                    }

                    $seen[$key] = true;
                }
            }

            $type = $this->input('property_type');

            if (is_string($type) && $this->input('rent_mode') === 'different' && array_key_exists($type, PropertyRentProfile::TYPES)) {
                $units = PropertyRentProfile::TYPES[$type] ?? (int) $this->input('units_count');

                if ($units > 0 && count((array) $this->input('rent_units')) !== $units) {
                    $validator->errors()->add('rent_units', __('Indica la renta de cada una de las :count unidades.', ['count' => $units]));
                }
            }
        }];
    }
}
