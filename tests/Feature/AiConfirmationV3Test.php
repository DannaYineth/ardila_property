<?php

namespace Tests\Feature;

use App\Models\AiExtraction;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiConfirmationV3Test extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $this->analyst = User::factory()->create(['role_id' => Role::where('slug', 'analyst')->value('id'), 'is_active' => true]);
    }

    private function extraction(string $status = 'pending_review', ?User $owner = null): AiExtraction
    {
        return AiExtraction::create([
            'user_id' => ($owner ?? $this->analyst)->id,
            'provider' => 'simulated',
            'model' => 'synthetic-model',
            'is_simulated' => true,
            'source_description' => 'Synthetic listing with 3 bedrooms.',
            'extracted_payload' => ['bedrooms' => 3],
            'status' => $status,
        ]);
    }

    public function test_confirmation_rejects_financial_fields_and_invalid_values(): void
    {
        $extraction = $this->extraction();

        $this->actingAs($this->analyst)->postJson(route('ai.confirm', $extraction), [
            'confirmed_payload' => ['bedrooms' => 3, 'arv' => 500000],
        ])->assertUnprocessable()->assertJsonValidationErrors('confirmed_payload');

        $this->postJson(route('ai.confirm', $extraction), [
            'confirmed_payload' => ['bedrooms' => -1, 'bathrooms' => 100],
        ])->assertUnprocessable()->assertJsonValidationErrors(['confirmed_payload.bedrooms', 'confirmed_payload.bathrooms']);

        $this->assertSame('pending_review', $extraction->fresh()->status);
        $this->assertNull($extraction->fresh()->confirmed_payload);
    }

    public function test_failed_discarded_and_foreign_extractions_cannot_be_confirmed(): void
    {
        foreach (['failed', 'discarded'] as $status) {
            $this->actingAs($this->analyst)->postJson(route('ai.confirm', $this->extraction($status)), [
                'confirmed_payload' => ['bedrooms' => 3],
            ])->assertUnprocessable();
        }

        $other = User::factory()->create(['role_id' => $this->analyst->role_id]);
        $this->postJson(route('ai.confirm', $this->extraction(owner: $other)), [
            'confirmed_payload' => ['bedrooms' => 3],
        ])->assertForbidden();
    }

    public function test_selective_confirmation_preserves_source_and_does_not_write_property_fields(): void
    {
        $property = Property::factory()->create(['created_by' => $this->analyst->id, 'updated_by' => $this->analyst->id, 'assigned_user_id' => $this->analyst->id, 'bedrooms' => 1]);
        $extraction = $this->extraction();

        $this->actingAs($this->analyst)->postJson(route('ai.confirm', $extraction), [
            'confirmed_payload' => ['bedrooms' => 3],
            'property_id' => $property->id,
        ])->assertOk()->assertJsonPath('confirmed_payload.bedrooms', 3);

        $this->assertSame(1, $property->fresh()->bedrooms);
        $this->assertSame(['bedrooms' => 3], $extraction->fresh()->extracted_payload);
        $this->assertSame($this->analyst->id, $extraction->fresh()->confirmed_by);
    }

    public function test_property_creation_rejects_foreign_and_unconfirmed_extraction_links(): void
    {
        $other = User::factory()->create(['role_id' => $this->analyst->role_id]);
        $payload = ['address' => 'Synthetic V3 test address', 'city' => 'Minneapolis', 'state' => 'MN', 'area_unit' => 'sqft', 'listing_price' => 200000, 'negotiation_status_id' => NegotiationStatus::firstOrFail()->id];

        foreach ([$this->extraction('confirmed', $other), $this->extraction()] as $extraction) {
            $this->actingAs($this->analyst)->postJson(route('properties.store'), $payload + ['ai_extraction_id' => $extraction->id])
                ->assertUnprocessable()->assertJsonValidationErrors('ai_extraction_id');
        }

        $this->assertDatabaseMissing('properties', ['address' => $payload['address']]);

        $own = $this->extraction('confirmed');
        $this->post(route('properties.store'), $payload + ['ai_extraction_id' => $own->id])->assertRedirect();
        $this->assertNotNull($own->fresh()->property_id);
    }
}
