@extends('layouts.app')

@section('title', __('Usuarios'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Usuarios') }}</span>
@endsection

@section('content')
    <div x-data="{}">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Usuarios y permisos') }}</h1>
                <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Cuentas autorizadas, acceso y preferencias de idioma.') }}</p>
            </div>
            <x-ui.button variant="primary" @click="$refs.newUser.showModal()" aria-haspopup="dialog">
                <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i>{{ __('Nuevo usuario') }}
            </x-ui.button>
        </div>

        <dialog x-ref="newUser" aria-labelledby="new-user-title" class="ui-drawer overflow-y-auto border border-[var(--border-strong)] bg-[var(--surface-card)] p-6 text-[var(--text-primary)] backdrop:bg-[#0B111A]/70"
                @if ($errors->any() && old('_user_form') === 'create') x-init="$el.showModal()" @endif>
            <div class="mb-5 flex items-start justify-between gap-4">
                <div><h2 id="new-user-title" class="text-xl font-semibold">{{ __('Nuevo usuario') }}</h2><p class="mt-1 text-sm text-[var(--text-muted)]">{{ __('Las nuevas cuentas comienzan con el perfil de analista.') }}</p></div>
                <button type="button" @click="$refs.newUser.close()" class="ui-press flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-[var(--border-strong)]" aria-label="{{ __('Cerrar') }}"><i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i></button>
            </div>
            @if ($errors->any() && old('_user_form') === 'create')
                <div role="alert" class="mb-5 rounded-lg border border-red-300 p-3 text-sm text-red-700 dark:text-red-300"><ul class="list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form method="POST" action="{{ route('users.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                @csrf
                <input type="hidden" name="_user_form" value="create">
                <div class="sm:col-span-2">
                    <label for="new-user-name" class="mb-1.5 block text-xs font-semibold">{{ __('Nombre completo') }} *</label>
                    <input id="new-user-name" type="text" name="name" value="{{ old('_user_form') === 'create' ? old('name') : '' }}" required maxlength="120" autocomplete="name" autofocus class="ui-input w-full rounded-lg px-3 py-2.5">
                </div>
                <div class="sm:col-span-2">
                    <label for="new-user-email" class="mb-1.5 block text-xs font-semibold">{{ __('Correo electrónico') }} *</label>
                    <input id="new-user-email" type="email" name="email" value="{{ old('_user_form') === 'create' ? old('email') : '' }}" required maxlength="191" autocomplete="email" class="ui-input w-full rounded-lg px-3 py-2.5">
                </div>
                <div>
                    <label for="new-user-role" class="mb-1.5 block text-xs font-semibold">{{ __('Rol') }} *</label>
                    <select id="new-user-role" name="role_id" required class="ui-input w-full rounded-lg px-3 py-2.5">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) (old('_user_form') === 'create' ? old('role_id', $roles->firstWhere('slug', 'analyst')?->id) : $roles->firstWhere('slug', 'analyst')?->id) === (string) $role->id)>{{ __($role->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="new-user-locale" class="mb-1.5 block text-xs font-semibold">{{ __('Idioma') }} *</label>
                    <select id="new-user-locale" name="locale" required class="ui-input w-full rounded-lg px-3 py-2.5"><option value="es" @selected(old('locale', 'es') === 'es')>{{ __('Español') }}</option><option value="en" @selected(old('locale') === 'en')>English</option></select>
                </div>
                <div>
                    <label for="new-user-password" class="mb-1.5 block text-xs font-semibold">{{ __('Contraseña (mín. 8 caracteres)') }} *</label>
                    <input id="new-user-password" type="password" name="password" required minlength="8" autocomplete="new-password" class="ui-input w-full rounded-lg px-3 py-2.5">
                </div>
                <div>
                    <label for="new-user-password-confirmation" class="mb-1.5 block text-xs font-semibold">{{ __('Confirmar contraseña') }} *</label>
                    <input id="new-user-password-confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="ui-input w-full rounded-lg px-3 py-2.5">
                </div>
                <div class="sm:col-span-2 mt-2 flex justify-end gap-3 border-t border-[var(--border-hairline)] pt-4">
                    <x-ui.button variant="secondary" @click="$refs.newUser.close()">{{ __('Cancelar') }}</x-ui.button>
                    <x-ui.button type="submit" variant="primary">{{ __('Crear usuario') }}</x-ui.button>
                </div>
            </form>
        </dialog>

        <section class="surface-card rounded-2xl overflow-hidden">
            <form method="GET" action="{{ route('users.index') }}" class="grid sm:grid-cols-[minmax(0,1fr)_minmax(10rem,auto)_auto] items-end gap-3 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] p-5">
                <div><label for="user-search" class="block text-xs font-semibold mb-1.5">{{ __('Buscar usuarios') }}</label><input id="user-search" type="search" name="search" value="{{ request('search') }}" class="ui-input w-full rounded-lg px-3 py-2.5" autocomplete="off"></div>
                <div><label for="user-role-filter" class="block text-xs font-semibold mb-1.5">{{ __('Rol') }}</label><select id="user-role-filter" name="role_id" class="ui-input w-full rounded-lg px-3 py-2.5"><option value="">{{ __('Todos los roles') }}</option>@foreach ($roles as $role)<option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ __($role->name) }}</option>@endforeach</select></div>
                <div class="flex flex-wrap items-center gap-2"><x-ui.button type="submit">{{ __('Filtrar') }}</x-ui.button>@if (request()->filled('search') || request()->filled('role_id'))<x-ui.button :href="route('users.index')" variant="ghost">{{ __('Limpiar filtros') }}</x-ui.button>@endif</div>
                <p class="sm:col-span-3 text-xs text-[var(--text-muted)] tabular-nums">{{ $users->total() }} {{ __('registros') }}</p>
            </form>
            <div class="overflow-x-auto" tabindex="0" role="region" aria-label="{{ __('Usuarios') }}">
                <table class="responsive-records w-full text-sm text-left" role="table">
                    <caption class="sr-only">{{ __('Gestión de usuarios autorizados') }}</caption>
                    <thead class="text-xs text-[var(--text-muted)] border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)]">
                        <tr><th scope="col" class="px-6 py-3.5 font-medium">{{ __('Usuario') }}</th><th scope="col" class="px-4 py-3.5 font-medium">{{ __('Rol') }}</th><th scope="col" class="px-4 py-3.5 font-medium">{{ __('Estado') }}</th><th scope="col" class="px-4 py-3.5 font-medium">{{ __('Idioma') }}</th><th scope="col" class="px-6 py-3.5 font-medium text-right">{{ __('Acciones') }}</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @forelse ($users as $u)
                            <tr class="hover:bg-[var(--surface-subtle)]">
                                <td data-label="{{ __('Usuario') }}" class="px-6 py-4"><div class="flex min-w-0 items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--surface-muted)] font-semibold text-[var(--text-secondary)]" aria-hidden="true">{{ mb_strtoupper(mb_substr($u->name, 0, 2)) }}</span><div class="min-w-0"><div class="break-words font-semibold text-[var(--text-primary)]">{{ $u->name }}</div><div class="break-all text-xs text-[var(--text-muted)]">{{ $u->email }}</div></div></div></td>
                                <td data-label="{{ __('Rol') }}" class="px-4 py-4 text-xs">{{ __($u->role?->name ?? 'Usuario') }}</td>
                                <td data-label="{{ __('Estado') }}" class="px-4 py-4"><x-ui.badge :tone="$u->is_active ? 'emerald' : 'danger'">{{ $u->is_active ? __('Activo') : __('Inactivo') }}</x-ui.badge></td>
                                <td data-label="{{ __('Idioma') }}" class="px-4 py-4 text-xs">{{ $u->locale === 'en' ? 'English' : 'Español' }}</td>
                                <td data-label="{{ __('Acciones') }}" class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('users.update', $u) }}" class="inline-flex flex-wrap items-center justify-end gap-2" @submit="if (!window.confirm(@js(__('¿Confirmas el cambio de acceso de este usuario?')))) $event.preventDefault()">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $u->name }}"><input type="hidden" name="email" value="{{ $u->email }}">
                                        <select name="role_id" aria-label="{{ __('Rol de') }} {{ $u->name }}" class="ui-input min-h-11 rounded-lg px-2 py-2 text-xs">@foreach ($roles as $role)<option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ __($role->name) }}</option>@endforeach</select>
                                        <select name="is_active" aria-label="{{ __('Estado de') }} {{ $u->name }}" class="ui-input min-h-11 rounded-lg px-2 py-2 text-xs"><option value="1" @selected($u->is_active)>{{ __('Activo') }}</option><option value="0" @selected(! $u->is_active)>{{ __('Inactivo') }}</option></select>
                                        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('Guardar') }}</x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-ui.empty-state icon="users" :title="__('Sin usuarios registrados')" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())<div class="border-t border-[var(--border-hairline)] px-6 py-4">{{ $users->links() }}</div>@endif
        </section>
    </div>
@endsection
