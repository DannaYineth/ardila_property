<?php

namespace Tests\Feature;

use App\Models\AiExtraction;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiExtractionWorkflowTest extends TestCase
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

    public function test_simulated_ai_extracts_fields_and_requires_human_confirmation(): void
    {
        config(['ai.provider' => 'simulated']);

        $res = $this->actingAs($this->analyst)->postJson('/ai/extract', [
            'description' => 'Updated 1,850 sq ft South Minneapolis home with 4 bedrooms, 2.5 baths, and 2-car attached garage. Move-in ready.',
        ]);

        $res->assertOk()
            ->assertJsonPath('is_simulated', true)
            ->assertJsonPath('extracted.area_value', 1850)
            ->assertJsonPath('extracted.area_unit', 'sqft')
            ->assertJsonPath('extracted.bedrooms', 4)
            ->assertJsonPath('extracted.bathrooms', 2.5);

        $extractionId = $res->json('extraction_id');
        $this->assertDatabaseHas('ai_extractions', [
            'id' => $extractionId,
            'status' => 'pending_review',
            'is_simulated' => true,
        ]);

        // Human confirms with slight adjustment
        $confirm = $this->actingAs($this->analyst)->postJson("/ai/{$extractionId}/confirm", [
            'confirmed_payload' => [
                'area_value' => 1850,
                'area_unit' => 'sqft',
                'bedrooms' => 4,
                'bathrooms' => 2.5,
                'garage' => '2-car attached garage',
                'property_condition' => 'Buena',
            ],
        ]);

        $confirm->assertOk()->assertJsonPath('status', 'confirmed');
        $extraction = AiExtraction::findOrFail($extractionId);
        $this->assertSame('Buena', $extraction->confirmed_payload['property_condition']);
        $this->assertNotSame($extraction->extracted_payload['property_condition'], $extraction->confirmed_payload['property_condition']);
    }

    public function test_openai_provider_failure_is_logged_gracefully_without_crashing(): void
    {
        config([
            'ai.provider' => 'openai',
            'ai.providers.openai.api_key' => 'test-fake-key',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response(['error' => 'Rate limited'], 429),
        ]);

        $res = $this->actingAs($this->analyst)->postJson('/ai/extract', [
            'description' => 'Charming 1,400 sq ft Minneapolis house with 3 bedrooms and 2 baths.',
        ]);

        $res->assertStatus(503);
        $this->assertDatabaseHas('ai_extractions', [
            'provider' => 'openai',
            'status' => 'failed',
        ]);
    }
}
