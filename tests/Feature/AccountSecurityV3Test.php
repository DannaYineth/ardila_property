<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AccountSecurityV3Test extends TestCase
{
    use RefreshDatabase;

    public function test_last_active_administrator_cannot_be_demoted_or_deactivated(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['role_id' => Role::where('slug', 'admin')->value('id'), 'is_active' => true]);
        $payload = ['name' => $admin->name, 'email' => $admin->email, 'role_id' => $admin->role_id, 'is_active' => false];
        $this->actingAs($admin)->put(route('users.update', $admin), $payload)->assertSessionHasErrors('role_id');
        $this->assertTrue($admin->fresh()->is_active);
        $payload['is_active'] = true;
        $payload['role_id'] = Role::where('slug', 'analyst')->value('id');
        $this->put(route('users.update', $admin), $payload)->assertSessionHasErrors('role_id');
        $this->assertTrue($admin->fresh()->isAdmin());
        User::factory()->create(['role_id' => $admin->role_id, 'is_active' => true]);
        $this->put(route('users.update', $admin), $payload)->assertSessionHasNoErrors();
        $this->assertFalse($admin->fresh()->isAdmin());
    }

    public function test_disabled_existing_session_is_rejected(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create(['is_active' => false]);
        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_password_reset_notification_has_a_working_route_and_token_is_single_use(): void
    {
        $this->seed(RoleSeeder::class);
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class);
        $token = Password::createToken($user);
        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();
        $payload = ['email' => $user->email, 'token' => $token, 'password' => 'ResetTest2026!', 'password_confirmation' => 'ResetTest2026!'];
        $this->post(route('password.update'), $payload)->assertRedirect('/login')->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check($payload['password'], $user->fresh()->password));
        $this->post(route('password.update'), $payload)->assertSessionHasErrors('email');
    }
}
