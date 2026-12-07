<?php

namespace Tests\Feature;

use App\Models\Comparable;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComparableAndReportTest extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $role = Role::where('slug', 'analyst')->firstOrFail();
        $this->analyst = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
    }

    public function test_comparable_can_be_added_edited_and_unlinked(): void
    {
        $status = NegotiationStatus::firstOrFail();
        $property = Property::factory()->create([
            'negotiation_status_id' => $status->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
        ]);

        $this->actingAs($this->analyst)->post(route('properties.comparables.store', $property), [
            'address' => '2900 Girard Ave S',
            'sale_price' => '340000.00',
            'area_value' => '1600',
            'area_unit' => 'sqft',
            'bedrooms' => 3,
            'bathrooms' => 2.0,
            'distance_miles' => '0.45',
        ])->assertRedirect(route('properties.show', $property));

        $comp = Comparable::firstOrFail();
        $this->assertSame($property->id, $comp->property_id);

        $this->actingAs($this->analyst)->put(route('properties.comparables.update', [$property, $comp]), [
            'address' => '2900 Girard Ave S Updated',
            'sale_price' => '345000.00',
            'area_value' => '1600',
            'area_unit' => 'sqft',
        ])->assertRedirect(route('properties.show', $property));

        $this->assertSame('345000.00', (string) $comp->fresh()->sale_price);

        $this->actingAs($this->analyst)->delete(route('properties.comparables.destroy', [$property, $comp]))
            ->assertRedirect(route('properties.show', $property));

        $this->assertSoftDeleted('comparables', ['id' => $comp->id]);
    }

    public function test_comparable_validation_preserves_square_metres_and_detail_displays_zero_distance_and_decimal_area(): void
    {
        $property = Property::factory()->create([
            'negotiation_status_id' => NegotiationStatus::firstOrFail()->id,
            'created_by' => $this->analyst->id, 'assigned_user_id' => $this->analyst->id,
        ]);
        $this->actingAs($this->analyst)->from(route('properties.show', $property))
            ->post(route('properties.comparables.store', $property), [
                'address' => 'Synthetic comparable', 'sale_price' => -1, 'area_value' => '152.75', 'area_unit' => 'sqm',
            ])->assertSessionHasErrors('sale_price');
        $response = $this->get(route('properties.show', $property))->assertOk();
        $document = new \DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new \DOMXPath($document);
        $this->assertSame('sqm', $xpath->evaluate('string(//select[@name="area_unit"]/option[@selected]/@value)'));
        $this->assertSame('152.75', $xpath->evaluate('string(//input[@id="new-comparable-area"]/@value)'));
        $this->post(route('properties.comparables.store', $property), [
            'address' => 'Synthetic comparable', 'sale_price' => 100000, 'area_value' => '152.75',
            'area_unit' => 'sqm', 'distance_miles' => 0,
        ])->assertRedirect();
        $this->get(route('properties.show', $property))->assertOk()->assertSee('152.75')->assertSee('0.00 mi');
    }

    public function test_dashboard_and_csv_reports_return_real_data(): void
    {
        $status = NegotiationStatus::firstOrFail();
        Property::factory()->count(2)->create([
            'negotiation_status_id' => $status->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
        ]);

        $this->actingAs($this->analyst)->get('/dashboard')->assertOk()->assertSee('Panel Operativo Inmobiliario');
        $this->actingAs($this->analyst)->get('/reports')->assertOk();

        $csv = $this->actingAs($this->analyst)->get('/reports/export/properties');
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }
}
