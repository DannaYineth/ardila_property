<?php

namespace Tests\Feature;

use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use App\Services\Property\ComparableService;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyValuationTest extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    private NegotiationStatus $status;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $role = Role::where('slug', 'analyst')->firstOrFail();
        $this->analyst = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $this->status = NegotiationStatus::where('slug', 'registrada')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'address' => '1068 Chatsworth St N, Saint Paul, MN 55103',
            'listing_price' => '150000.00',
            'area_unit' => 'sqft',
            'negotiation_status_id' => $this->status->id,
        ], $overrides);
    }

    private function comparableRows(array $prices): array
    {
        $rows = [];
        foreach ($prices as $index => $price) {
            $rows[] = ['address' => ($index + 100).' Test Ave S, Minneapolis, MN 55408', 'sale_price' => (string) $price, 'source_url' => ''];
        }

        return $rows;
    }

    private function registered(array $overrides = []): Property
    {
        return Property::factory()->create(array_merge([
            'negotiation_status_id' => $this->status->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
        ], $overrides));
    }

    private function addComparable(Property $property, int $number, float $price): void
    {
        app(ComparableService::class)->create($property, [
            'address' => ($number + 500).' Sample St N, Minneapolis, MN 55411',
            'sale_price' => $price,
        ], $this->analyst);
    }

    public function test_three_comparables_set_arv_investor_value_and_offer_ignoring_a_typed_arv(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'arv' => '999999',
            'comparables' => $this->comparableRows([250000, 260000, 270000]),
        ]))->assertRedirect();

        $property = Property::firstOrFail();
        $this->assertSame('260000.00', (string) $property->arv);
        $this->assertSame(182000.0, $property->investor_purchase_value);
        $this->assertSame('182000.00', (string) $property->offer_price);
        $this->assertSame(3, $property->comparables()->count());
        $this->assertSame(1, (int) $property->version);
    }

    public function test_repair_cost_is_entered_in_thousands_and_offer_price_is_calculated(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'repair_cost_thousands' => '20',
            'comparables' => $this->comparableRows([190000, 200000, 210000]),
        ]))->assertRedirect();

        $property = Property::firstOrFail();
        $this->assertSame('200000.00', (string) $property->arv);
        $this->assertSame('20000.00', (string) $property->repair_cost);
        $this->assertSame(140000.0, $property->investor_purchase_value);
        $this->assertSame('120000.00', (string) $property->offer_price);
    }

    public function test_fewer_than_three_comparables_are_rejected(): void
    {
        $this->actingAs($this->analyst)
            ->from(route('properties.create'))
            ->post('/properties', $this->payload(['comparables' => $this->comparableRows([250000, 260000])]))
            ->assertSessionHasErrors('comparables');

        $this->assertSame(0, Property::withTrashed()->count());
    }

    public function test_blank_comparable_rows_are_ignored_and_arv_waits_for_comparables(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'arv' => '345000',
            'comparables' => [['address' => '', 'sale_price' => '', 'source_url' => ''], ['address' => '', 'sale_price' => '', 'source_url' => '']],
        ]))->assertRedirect();

        $property = Property::firstOrFail();
        $this->assertNull($property->arv);
        $this->assertSame(0, $property->comparables()->count());
    }

    public function test_the_same_comparable_cannot_be_repeated(): void
    {
        $rows = $this->comparableRows([250000, 260000, 270000]);
        $rows[2]['address'] = '100 Test Avenue South, Minneapolis, MN';

        $this->actingAs($this->analyst)
            ->from(route('properties.create'))
            ->post('/properties', $this->payload(['comparables' => $rows]))
            ->assertSessionHasErrors('comparables.2.address');
    }

    public function test_duplex_with_equal_rents_uses_the_default_factor(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'property_type' => 'duplex',
            'rent_mode' => 'equal',
            'rent_equal' => '1500',
        ]))->assertRedirect();

        $profile = Property::firstOrFail()->rentProfile()->with('units')->firstOrFail();
        $this->assertSame(2, $profile->units_count);
        $this->assertSame('0.01500', (string) $profile->rent_factor);
        $this->assertSame(3000.0, $profile->total_monthly_rent);
        $this->assertSame(200000.0, $profile->rent_based_value);
    }

    public function test_triplex_with_different_rents_uses_the_fixed_factor(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'property_type' => 'triplex',
            'rent_mode' => 'different',
            'rent_factor' => '0.012', // Se ignora: el factor del sistema es fijo.
            'rent_units' => ['1200', '1300', '1400'],
        ]))->assertRedirect();

        $profile = Property::firstOrFail()->rentProfile()->with('units')->firstOrFail();
        $this->assertSame(3, $profile->units->count());
        $this->assertSame('0.01500', (string) $profile->rent_factor);
        $this->assertSame(3900.0, $profile->total_monthly_rent);
        $this->assertSame(260000.0, $profile->rent_based_value);
    }

    public function test_single_family_has_one_unit(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'property_type' => 'single_family',
            'rent_mode' => 'equal',
            'rent_equal' => '1800',
        ]))->assertRedirect();

        $profile = Property::firstOrFail()->rentProfile()->with('units')->firstOrFail();
        $this->assertSame(1, $profile->units_count);
        $this->assertSame(120000.0, $profile->rent_based_value);
    }

    public function test_multifamily_needs_five_or_more_units(): void
    {
        $this->actingAs($this->analyst)
            ->from(route('properties.create'))
            ->post('/properties', $this->payload([
                'property_type' => 'multifamily',
                'units_count' => 4,
                'rent_mode' => 'equal',
                'rent_equal' => '900',
            ]))->assertSessionHasErrors('units_count');

        $this->actingAs($this->analyst)->post('/properties', $this->payload([
            'property_type' => 'multifamily',
            'units_count' => 6,
            'rent_mode' => 'equal',
            'rent_equal' => '900',
        ]))->assertRedirect();

        $this->assertSame(6, Property::firstOrFail()->rentProfile->units_count);
    }

    public function test_different_rents_must_match_the_number_of_units(): void
    {
        $this->actingAs($this->analyst)
            ->from(route('properties.create'))
            ->post('/properties', $this->payload([
                'property_type' => 'duplex',
                'rent_mode' => 'different',
                'rent_units' => ['1200'],
            ]))->assertSessionHasErrors('rent_units');

        $this->assertSame(0, Property::withTrashed()->count());
    }

    public function test_without_a_property_type_no_rent_profile_is_created(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload())->assertRedirect();

        $this->assertNull(Property::firstOrFail()->rentProfile);
    }

    public function test_adding_the_third_comparable_later_recalculates_the_arv_and_bumps_the_version(): void
    {
        $property = $this->registered(['arv' => 100000, 'repair_cost' => 20000, 'version' => 1]);

        $this->addComparable($property, 1, 200000);
        $this->addComparable($property, 2, 220000);
        $this->assertSame('100000.00', (string) $property->fresh()->arv);
        $this->assertSame(1, (int) $property->fresh()->version);

        $this->addComparable($property, 3, 240000);
        $fresh = $property->fresh();
        $this->assertSame('220000.00', (string) $fresh->arv);
        $this->assertSame('134000.00', (string) $fresh->offer_price);
        $this->assertSame(2, (int) $fresh->version);
    }

    public function test_update_keeps_the_computed_arv_when_there_are_three_comparables(): void
    {
        $property = $this->registered(['arv' => 100000]);
        $this->addComparable($property, 1, 200000);
        $this->addComparable($property, 2, 220000);
        $this->addComparable($property, 3, 240000);
        $property = $property->fresh();

        $this->actingAs($this->analyst)->put(route('properties.update', $property), [
            'version' => $property->version,
            'address' => $property->address,
            'listing_price' => '150000',
            'area_unit' => 'sqft',
            'negotiation_status_id' => $this->status->id,
            'repair_cost_thousands' => '20',
            'arv' => '1',
        ])->assertRedirect(route('properties.show', $property));

        $this->assertSame('220000.00', (string) $property->fresh()->arv);
        $this->assertSame('134000.00', (string) $property->fresh()->offer_price);
    }

    public function test_update_can_add_or_replace_the_rent_profile(): void
    {
        $property = $this->registered();

        $this->actingAs($this->analyst)->put(route('properties.update', $property), [
            'version' => $property->version,
            'address' => $property->address,
            'listing_price' => '150000',
            'area_unit' => 'sqft',
            'negotiation_status_id' => $this->status->id,
            'property_type' => 'fourplex',
            'rent_mode' => 'equal',
            'rent_equal' => '1000',
        ])->assertRedirect(route('properties.show', $property));

        $profile = $property->fresh()->rentProfile()->with('units')->firstOrFail();
        $this->assertSame(4, $profile->units_count);
        $this->assertSame(266666.67, $profile->rent_based_value);
    }

    public function test_show_page_displays_the_valuation(): void
    {
        $property = $this->registered(['arv' => 260000]);

        $this->actingAs($this->analyst)->get(route('properties.show', $property))
            ->assertOk()
            ->assertSee('182,000.00');
    }
}
