<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Services\AI\SchemaValidator;
use App\Services\AI\SimulatedPropertyExtractor;
use Tests\TestCase;

class AreaConversionAndSchemaValidatorTest extends TestCase
{
    public function test_converts_sqft_to_sqm_accurately(): void
    {
        $this->assertSame(139.35, Property::computeAreaSqm(1500, 'sqft'));
        $this->assertSame(120.0, Property::computeAreaSqm(120, 'sqm'));
        $this->assertNull(Property::computeAreaSqm(null, 'sqft'));
    }

    public function test_schema_validator_strips_unauthorized_valuation_and_recommendation_fields(): void
    {
        $validator = new SchemaValidator;

        $dto = $validator->validate([
            'area_value' => '1,650',
            'area_unit' => 'sq ft',
            'bedrooms' => 3,
            'bathrooms' => 2.5,
            'garage' => '2-car detached garage',
            'property_condition' => 'Buena',
            'estimated_value' => 390000,
            'investment_recommendation' => 'BUY NOW',
            'arv' => 420000,
        ], 'openai', false);

        $array = $dto->toArray();
        $this->assertArrayNotHasKey('estimated_value', $array);
        $this->assertArrayNotHasKey('investment_recommendation', $array);
        $this->assertArrayNotHasKey('arv', $array);
        $this->assertSame(1650.0, $dto->areaValue);
        $this->assertSame('sqft', $dto->areaUnit);
        $this->assertSame(153.29, $dto->areaSqm);
        $this->assertSame(3, $dto->bedrooms);
        $this->assertSame(2.5, $dto->bathrooms);
    }

    public function test_simulated_extractor_returns_null_for_missing_attributes(): void
    {
        $extractor = new SimulatedPropertyExtractor(new SchemaValidator);
        $dto = $extractor->extract('Starter home in Minneapolis offering 1,100 sq ft and 2 bedrooms.');

        $this->assertTrue($dto->isSimulated);
        $this->assertSame(1100.0, $dto->areaValue);
        $this->assertSame('sqft', $dto->areaUnit);
        $this->assertSame(2, $dto->bedrooms);
        $this->assertNull($dto->bathrooms);
        $this->assertNull($dto->garage);
        $this->assertNull($dto->propertyCondition);
    }
}
