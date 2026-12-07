<?php

namespace Tests\Feature;

use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyWorkflowAndConcurrencyTest extends TestCase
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

    public function test_analyst_can_create_property_with_usd_precision_and_area_conversion(): void
    {
        $status = NegotiationStatus::where('slug', 'registrada')->firstOrFail();

        $response = $this->actingAs($this->analyst)->post('/properties', [
            'address' => '3100 Hennepin Ave S',
            'city' => 'Minneapolis',
            'state' => 'MN',
            'zip_code' => '55408',
            'listing_price' => '275500.75',
            'offer_price' => '240000.50',
            'arv' => '345000.00',
            'annual_taxes' => '3890.25',
            'debt_amount' => '0.00',
            'area_value' => '1500',
            'area_unit' => 'sqft',
            'bedrooms' => 3,
            'bathrooms' => 2.5,
            'garage' => '2-car detached garage',
            'property_condition' => 'Buena',
            'negotiation_status_id' => $status->id,
        ]);

        $property = Property::firstOrFail();
        $response->assertRedirect(route('properties.show', $property));

        $this->assertSame('275500.75', (string) $property->listing_price);
        $this->assertSame('139.35', (string) $property->area_sqm);
        $this->assertSame(1, $property->version);
        $this->assertDatabaseHas('property_status_histories', [
            'property_id' => $property->id,
            'new_status_id' => $status->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'property.created',
            'auditable_id' => $property->id,
        ]);
    }

    public function test_optimistic_concurrency_prevents_silent_overwrite(): void
    {
        $status = NegotiationStatus::where('slug', 'registrada')->firstOrFail();
        $property = Property::factory()->create([
            'negotiation_status_id' => $status->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
            'version' => 1,
        ]);

        // Analyst A updates successfully (version 1 -> 2)
        $this->actingAs($this->analyst)->put(route('properties.update', $property), [
            'version' => 1,
            'address' => 'Updated By Analyst A',
            'city' => 'Minneapolis',
            'state' => 'MN',
            'listing_price' => '250000.00',
            'area_unit' => 'sqft',
            'negotiation_status_id' => $status->id,
        ])->assertRedirect(route('properties.show', $property));

        $this->assertSame(2, $property->fresh()->version);

        // Analyst B tries to save using stale version 1 -> rejected
        $this->actingAs($this->analyst)
            ->from(route('properties.edit', $property))
            ->put(route('properties.update', $property), [
                'version' => 1,
                'address' => 'Stale Overwrite Attempt',
                'city' => 'Minneapolis',
                'state' => 'MN',
                'listing_price' => '199000.00',
                'area_unit' => 'sqft',
                'negotiation_status_id' => $status->id,
            ])
            ->assertRedirect(route('properties.edit', $property))
            ->assertSessionHasErrors('version');

        $this->assertSame('Updated By Analyst A', $property->fresh()->address);
    }

    public function test_status_change_records_history_and_archiving_soft_deletes(): void
    {
        $reg = NegotiationStatus::where('slug', 'registrada')->firstOrFail();
        $ana = NegotiationStatus::where('slug', 'en-analisis')->firstOrFail();

        $property = Property::factory()->create([
            'negotiation_status_id' => $reg->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
            'version' => 1,
        ]);

        $this->actingAs($this->analyst)->patch(route('properties.status.update', $property), [
            'negotiation_status_id' => $ana->id,
            'version' => 1,
            'notes' => 'Iniciando análisis de comparables.',
        ])->assertRedirect(route('properties.show', $property));

        $this->assertDatabaseHas('property_status_histories', [
            'property_id' => $property->id,
            'previous_status_id' => $reg->id,
            'new_status_id' => $ana->id,
        ]);

        $this->actingAs($this->analyst)->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.index'));

        $this->assertSoftDeleted('properties', ['id' => $property->id]);
    }
}
