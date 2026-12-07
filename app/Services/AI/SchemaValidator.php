<?php

namespace App\Services\AI;

use App\Exceptions\AiExtractionException;

class SchemaValidator
{
    private const ALLOWED_KEYS = [
        'area_value',
        'area_unit',
        'bedrooms',
        'bathrooms',
        'garage',
        'property_condition',
    ];

    /**
     * Strictly validates AI output against the 6 allowed real-estate attributes.
     * Any unauthorized fields (e.g. valuation, price, investment recommendation) are stripped.
     */
    public function validate(array $rawPayload, string $provider, bool $isSimulated = false): ExtractedPropertyData
    {
        $filtered = array_intersect_key($rawPayload, array_flip(self::ALLOWED_KEYS));

        $areaValue = $this->normalizeFloat($filtered['area_value'] ?? null, 10.0, 100000.0);
        $areaUnit = $this->normalizeUnit($filtered['area_unit'] ?? null);

        if ($areaValue === null) {
            $areaUnit = null;
        } elseif ($areaUnit === null) {
            $areaUnit = 'sqft';
        }

        $bedrooms = $this->normalizeInt($filtered['bedrooms'] ?? null, 0, 30);
        $bathrooms = $this->normalizeFloat($filtered['bathrooms'] ?? null, 0.0, 25.0);
        $garage = $this->normalizeString($filtered['garage'] ?? null, 120);
        $condition = $this->normalizeString($filtered['property_condition'] ?? null, 120);

        if ($areaValue !== null && $areaValue <= 0) {
            throw new AiExtractionException('El valor de área devuelto por la IA no es válido.', $provider, 'schema_invalid');
        }

        return ExtractedPropertyData::fromValidatedArray([
            'area_value' => $areaValue,
            'area_unit' => $areaUnit,
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'garage' => $garage,
            'property_condition' => $condition,
        ], $isSimulated);
    }

    private function normalizeFloat(mixed $value, float $min, float $max): ?float
    {
        if ($value === null || $value === '' || $value === 'null') {
            return null;
        }

        if (is_string($value)) {
            $value = str_replace([',', ' '], '', $value);
        }

        if (! is_numeric($value)) {
            return null;
        }

        $float = round((float) $value, 2);

        return ($float >= $min && $float <= $max) ? $float : null;
    }

    private function normalizeInt(mixed $value, int $min, int $max): ?int
    {
        if ($value === null || $value === '' || $value === 'null') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        $int = (int) round((float) $value);

        return ($int >= $min && $int <= $max) ? $int : null;
    }

    private function normalizeUnit(mixed $unit): ?string
    {
        if (! is_string($unit) || trim($unit) === '') {
            return null;
        }

        $u = strtolower(trim($unit));

        if (in_array($u, ['sqft', 'sq ft', 'sq. ft.', 'ft2', 'sf', 'square feet', 'pies cuadrados'], true)) {
            return 'sqft';
        }

        if (in_array($u, ['sqm', 'm2', 'm²', 'sq m', 'square meters', 'metros cuadrados'], true)) {
            return 'sqm';
        }

        return null;
    }

    private function normalizeString(mixed $value, int $maxLength): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || in_array(strtolower($trimmed), ['null', 'n/a', 'none', 'unknown', 'not mentioned'], true)) {
            return null;
        }

        return mb_substr($trimmed, 0, $maxLength);
    }
}
