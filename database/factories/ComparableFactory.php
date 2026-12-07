<?php

namespace Database\Factories;

use App\Models\Comparable;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comparable>
 */
class ComparableFactory extends Factory
{
    protected $model = Comparable::class;

    public function definition(): array
    {
        $areaSqft = fake()->numberBetween(950, 2700);

        return [
            'property_id' => Property::factory(),
            'address' => fake()->buildingNumber().' '.fake()->streetName(),
            'city' => 'Minneapolis',
            'state' => 'MN',
            'zip_code' => fake()->randomElement(['55406', '55407', '55408', '55417', '55418']),
            'sale_price' => fake()->numberBetween(180000, 480000),
            'area_value' => $areaSqft,
            'area_unit' => 'sqft',
            'area_sqm' => Property::computeAreaSqm($areaSqft, 'sqft'),
            'bedrooms' => fake()->numberBetween(2, 5),
            'bathrooms' => fake()->randomElement([1.0, 1.5, 2.0, 2.5, 3.0]),
            'garage' => fake()->randomElement(['2-car detached garage', '1-car detached garage', '2-car attached garage']),
            'property_condition' => fake()->randomElement(['Buena', 'Excelente / Lista para habitar', 'Regular']),
            'distance_miles' => fake()->randomFloat(2, 0.15, 1.50),
            'sale_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'source_url' => 'https://example.test/minneapolis-comps/'.fake()->slug(),
            'notes' => fake()->sentence(),
            'created_by' => fn () => User::first()?->id ?? User::factory(),
            'updated_by' => fn () => User::first()?->id ?? User::factory(),
        ];
    }
}
