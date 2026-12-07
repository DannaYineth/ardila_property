<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UserProfileAndGeminiAiTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $analystRole;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $this->adminRole = Role::where('slug', 'admin')->firstOrFail();
        $this->analystRole = Role::where('slug', 'analyst')->firstOrFail();
    }

    public function test_inactive_user_cannot_authenticate(): void
    {
        $inactive = User::factory()->create([
            'role_id' => $this->analystRole->id,
            'password' => Hash::make('Inactive2026*'),
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'Inactive2026*',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_create_and_update_user_with_audit_logs_while_analyst_is_forbidden(): void
    {
        $admin = User::factory()->create([
            'role_id' => $this->adminRole->id,
            'is_active' => true,
        ]);

        $analyst = User::factory()->create([
            'role_id' => $this->analystRole->id,
            'is_active' => true,
        ]);

        $this->actingAs($analyst)->post('/users', [
            'name' => 'Unauthorized User',
            'email' => 'blocked@ardilaproperty.test',
            'role_id' => $this->analystRole->id,
            'password' => 'Password2026*',
            'password_confirmation' => 'Password2026*',
            'locale' => 'es',
        ])->assertForbidden();

        $this->actingAs($admin)->post('/users', [
            'name' => 'Nuevo Analista Minneapolis',
            'email' => 'nuevo.analista@ardilaproperty.test',
            'role_id' => $this->analystRole->id,
            'password' => 'Password2026*',
            'password_confirmation' => 'Password2026*',
            'locale' => 'en',
        ])->assertRedirect('/users');

        $created = User::where('email', 'nuevo.analista@ardilaproperty.test')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.created',
            'auditable_id' => $created->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)->put("/users/{$created->id}", [
            'name' => 'Analista Actualizado',
            'email' => $created->email,
            'role_id' => $this->analystRole->id,
            'is_active' => false,
        ])->assertRedirect('/users');

        $this->assertFalse($created->fresh()->is_active);
        $this->assertSame('Analista Actualizado', $created->fresh()->name);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.updated',
            'auditable_id' => $created->id,
            'user_id' => $admin->id,
        ]);
    }

    public function test_authenticated_user_can_update_profile_and_password_with_validation(): void
    {
        $user = User::factory()->create([
            'role_id' => $this->analystRole->id,
            'password' => Hash::make('CurrentPass2026*'),
            'locale' => 'es',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile', [
                'name' => 'Analista Perfil Editado',
                'locale' => 'en',
            ])
            ->assertRedirect('/profile');

        $this->assertSame('Analista Perfil Editado', $user->fresh()->name);
        $this->assertSame('en', $user->fresh()->locale);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'profile.updated',
            'auditable_id' => $user->id,
        ]);

        // Wrong current password must fail validation
        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile/password', [
                'current_password' => 'WrongPassword!',
                'password' => 'NewValidPass2026*',
                'password_confirmation' => 'NewValidPass2026*',
            ])
            ->assertSessionHasErrors('current_password');

        // Valid current password succeeds and is audited
        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile/password', [
                'current_password' => 'CurrentPass2026*',
                'password' => 'NewValidPass2026*',
                'password_confirmation' => 'NewValidPass2026*',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewValidPass2026*', $user->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'profile.password_changed',
            'auditable_id' => $user->id,
        ]);
    }

    public function test_gemini_extractor_parses_structured_json_and_handles_missing_key_gracefully(): void
    {
        $analyst = User::factory()->create([
            'role_id' => $this->analystRole->id,
            'is_active' => true,
        ]);

        // 1. Valid Gemini JSON response
        config([
            'ai.provider' => 'gemini',
            'ai.providers.gemini.api_key' => 'test-gemini-fake-key',
            'ai.providers.gemini.model' => 'gemini-2.5-flash',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'area_value' => 1720,
                                'area_unit' => 'sqft',
                                'bedrooms' => 3,
                                'bathrooms' => 2.0,
                                'garage' => '2-car detached garage',
                                'property_condition' => 'Buena',
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $okResponse = $this->actingAs($analyst)->postJson('/ai/extract', [
            'description' => 'Minneapolis duplex 1,720 sq ft, 3 bedrooms, 2 baths, 2-car detached garage in good condition.',
        ]);

        $okResponse->assertOk()
            ->assertJsonPath('provider', 'gemini')
            ->assertJsonPath('is_simulated', false)
            ->assertJsonPath('extracted.area_value', 1720)
            ->assertJsonPath('extracted.bedrooms', 3);

        $this->assertDatabaseHas('ai_extractions', [
            'provider' => 'gemini',
            'status' => 'pending_review',
            'is_simulated' => false,
        ]);

        // 2. Missing Gemini API key degrades gracefully to HTTP 503 with failure log
        config(['ai.providers.gemini.api_key' => '']);

        $failResponse = $this->actingAs($analyst)->postJson('/ai/extract', [
            'description' => 'Another Minneapolis listing with 1,500 sq ft and 3 bedrooms.',
        ]);

        $failResponse->assertStatus(503);
        $this->assertDatabaseHas('ai_extractions', [
            'provider' => 'gemini',
            'status' => 'failed',
        ]);
    }
}
