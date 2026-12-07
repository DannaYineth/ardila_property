<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('role'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'locale' => ['required', 'in:es,en'],
        ]);

        $user->update($validated);
        session(['locale' => $validated['locale']]);

        $this->auditLogger->log(
            action: 'profile.updated',
            auditableType: User::class,
            auditableId: $user->id,
            newValues: $validated,
            user: $user,
        );

        return back()->with('success', __('Perfil actualizado correctamente.'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->auditLogger->log(
            action: 'profile.password_changed',
            auditableType: User::class,
            auditableId: $user->id,
            user: $user,
        );

        return back()->with('success', __('Contraseña actualizada correctamente.'));
    }
}
