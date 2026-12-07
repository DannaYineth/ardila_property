<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/properties')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $role = Role::where('slug', 'analyst')->firstOrFail();
        $user = User::factory()->create([
            'role_id' => $role->id,
            'password' => Hash::make('Secret2026*'),
            'is_active' => true,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret2026*',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_analyst_cannot_access_admin_modules_while_admin_can(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $analystRole = Role::where('slug', 'analyst')->firstOrFail();

        $admin = User::factory()->create(['role_id' => $adminRole->id, 'is_active' => true]);
        $analyst = User::factory()->create(['role_id' => $analystRole->id, 'is_active' => true]);

        $this->actingAs($analyst)->get('/users')->assertForbidden();
        $this->actingAs($analyst)->get('/audit-logs')->assertForbidden();

        $this->actingAs($admin)->get('/users')->assertOk();
        $this->actingAs($admin)->get('/audit-logs')->assertOk();
    }

    public function test_locale_can_be_switched_between_es_and_en(): void
    {
        $role = Role::where('slug', 'analyst')->firstOrFail();
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true, 'locale' => 'es']);

        $this->actingAs($user)
            ->from('/dashboard')
            ->get('/locale/en')
            ->assertRedirect('/dashboard');

        $this->assertSame('en', $user->fresh()->locale);
    }
}
