<?php

namespace App\Services\AI;

use App\Models\Property;

final readonly class ExtractedPropertyData
{
    public function __construct(
        public ?float $areaValue,
        public ?string $areaUnit,
        public ?float $areaSqm,
        public ?int $bedrooms,
        public ?float $bathrooms,
        public ?string $garage,
        public ?string $propertyCondition,
        public bool $isSimulated = false,
    ) {}

    public static function fromValidatedArray(array $data, bool $isSimulated = false): self
    {
        $areaValue = isset($data['area_value']) && $data['area_value'] !== null ? (float) $data['area_value'] : null;
        $areaUnit = isset($data['area_unit']) && in_array($data['area_unit'], ['sqft', 'sqm'], true) ? $data['area_unit'] : null;
        $areaSqm = ($areaValue !== null && $areaUnit !== null)
            ? Property::computeAreaSqm($areaValue, $areaUnit)
            : null;

        return new self(
            areaValue: $areaValue,
            areaUnit: $areaUnit,
            areaSqm: $areaSqm,
            bedrooms: isset($data['bedrooms']) && $data['bedrooms'] !== null ? (int) $data['bedrooms'] : null,
            bathrooms: isset($data['bathrooms']) && $data['bathrooms'] !== null ? (float) $data['bathrooms'] : null,
            garage: isset($data['garage']) && is_string($data['garage']) && trim($data['garage']) !== '' ? trim($data['garage']) : null,
            propertyCondition: isset($data['property_condition']) && is_string($data['property_condition']) && trim($data['property_condition']) !== '' ? trim($data['property_condition']) : null,
            isSimulated: $isSimulated,
        );
    }

    public function toArray(): array
    {
        return [
            'area_value' => $this->areaValue,
            'area_unit' => $this->areaUnit,
            'area_sqm' => $this->areaSqm,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'garage' => $this->garage,
            'property_condition' => $this->propertyCondition,
            'is_simulated' => $this->isSimulated,
        ];
    }
}
