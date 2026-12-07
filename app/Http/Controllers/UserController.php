<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('role')
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->string('search').'%')
                    ->orWhere('email', 'like', '%'.$request->string('search').'%');
            }))
            ->when($request->filled('role_id'), fn ($query) => $query->where('role_id', $request->integer('role_id')))
            ->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'locale' => ['required', 'in:es,en'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'locale' => $validated['locale'],
            'is_active' => true,
        ]);

        $this->auditLogger->log(
            action: 'user.created',
            auditableType: User::class,
            auditableId: $user->id,
            newValues: $user->only(['name', 'email', 'role_id', 'is_active']),
            user: $request->user(),
        );

        return redirect()->route('users.index')->with('success', __('Usuario creado correctamente.'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $old = $user->only(['name', 'email', 'role_id', 'is_active']);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user, $payload): void {
            $adminRole = Role::where('slug', 'admin')->lockForUpdate()->firstOrFail();
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($lockedUser->role_id === $adminRole->id && $lockedUser->is_active
                && (! $payload['is_active'] || (int) $payload['role_id'] !== $adminRole->id)
                && User::where('role_id', $adminRole->id)->where('is_active', true)->count() <= 1) {
                throw ValidationException::withMessages(['role_id' => __('Debe conservar al menos un administrador activo.')]);
            }
            $lockedUser->update($payload);
        });
        $user->refresh();

        $this->auditLogger->log(
            action: 'user.updated',
            auditableType: User::class,
            auditableId: $user->id,
            oldValues: $old,
            newValues: $user->only(['name', 'email', 'role_id', 'is_active']),
            user: $request->user(),
        );

        return redirect()->route('users.index')->with('success', __('Usuario actualizado correctamente.'));
    }
}
