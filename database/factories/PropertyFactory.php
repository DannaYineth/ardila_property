<?php

namespace Database\Factories;

use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $areaSqft = fake()->numberBetween(950, 2800);
        $listingPrice = fake()->numberBetween(165000, 460000);

        return [
            // Formato Zillow; el número es único para no chocar con la detección de duplicados.
            'address' => fake()->unique()->numberBetween(100, 99999).' '.fake()->streetName()
                .', Minneapolis, MN '.fake()->randomElement(['55403', '55404', '55406', '55407', '55408', '55411', '55417', '55418']),
            'listing_price' => $listingPrice,
            'offer_price' => round($listingPrice * 0.86, 2),
            'arv' => round($listingPrice * 1.22, 2),
            'annual_taxes' => fake()->randomFloat(2, 2400, 6200),
            'debt_amount' => fake()->randomElement([0, 12500.00, 35000.00, null]),
            'area_value' => $areaSqft,
            'area_unit' => 'sqft',
            'area_sqm' => Property::computeAreaSqm($areaSqft, 'sqft'),
            'bedrooms' => fake()->numberBetween(2, 5),
            'bathrooms' => fake()->randomElement([1.0, 1.5, 2.0, 2.5, 3.0]),
            'garage' => fake()->randomElement(['2-car detached garage', '1-car attached garage', '2-car attached garage', 'Sin garaje']),
            'property_condition' => fake()->randomElement(['Buena', 'Requiere remodelación', 'Excelente / Lista para habitar', 'Regular']),
            'original_description' => "Charming {$areaSqft} sq ft Minneapolis single-family home featuring 3 bedrooms, 2 baths, and a 2-car detached garage. Well-maintained roof and solid mechanicals.",
            'listing_url' => 'https://example.test/minneapolis-listings/'.fake()->slug(),
            'negotiation_status_id' => fn () => NegotiationStatus::first()?->id ?? NegotiationStatus::create([
                'name' => 'Registrada', 'slug' => 'registrada', 'color' => '#64748B', 'sort_order' => 1, 'is_terminal' => false,
            ])->id,
            'analyst_notes' => fake()->sentence(),
            'assigned_user_id' => fn () => User::first()?->id ?? User::factory(),
            'created_by' => fn () => User::first()?->id ?? User::factory(),
            'updated_by' => fn () => User::first()?->id ?? User::factory(),
            'version' => 1,
        ];
    }
}
