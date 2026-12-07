@extends('layouts.app')

@section('title', __('Mi Perfil'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Mi Perfil') }}</span>
@endsection

@section('content')
    <div class="mb-7">
        <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Mi Perfil') }}</h1>
        <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Tu identidad, preferencias y seguridad de acceso.') }}</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <aside class="xl:col-span-3">
            <div class="flex items-center gap-4 xl:block">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-[var(--border-strong)] bg-[var(--surface-muted)] text-xl font-semibold text-[var(--text-primary)]" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}</span>
                <div class="xl:mt-4 min-w-0"><h2 class="text-lg font-semibold break-words">{{ $user->name }}</h2><p class="mt-1 text-sm text-[var(--text-muted)]">{{ __($user->role?->name ?? 'Usuario') }}</p><p class="mt-1 break-all text-xs text-[var(--text-muted)]">{{ $user->email }}</p></div>
            </div>
            <nav aria-label="{{ __('Secciones de configuración') }}" class="mt-6 flex flex-wrap gap-2 xl:flex-col text-sm">
                <a href="#profile-personal" class="ui-press rounded-lg px-3 py-2.5 hover:bg-[var(--surface-muted)]">{{ __('Información personal') }}</a>
                <a href="#profile-preferences" class="ui-press rounded-lg px-3 py-2.5 hover:bg-[var(--surface-muted)]">{{ __('Apariencia') }}</a>
                <a href="#profile-security" class="ui-press rounded-lg px-3 py-2.5 hover:bg-[var(--surface-muted)]">{{ __('Seguridad de cuenta') }}</a>
            </nav>
        </aside>
        <div class="xl:col-span-9 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="space-y-6">
                <x-ui.card id="profile-personal" class="scroll-mt-24">
                    <h2 class="text-sm font-semibold mb-4">{{ __('Información personal') }}</h2>
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div><label for="profile-name" class="block text-xs font-semibold mb-1.5">{{ __('Nombre') }} *</label><input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="120" autocomplete="name" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"></div>
                        <div><label for="profile-email" class="block text-xs font-semibold mb-1.5">{{ __('Correo electrónico') }}</label><input id="profile-email" type="email" value="{{ $user->email }}" readonly class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"></div>
                        <div><label for="profile-locale" class="block text-xs font-semibold mb-1.5">{{ __('Idioma preferido') }}</label><select id="profile-locale" name="locale" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"><option value="es" @selected(old('locale', $user->locale) === 'es')>{{ __('Español') }}</option><option value="en" @selected(old('locale', $user->locale) === 'en')>English</option></select></div>
                        <x-ui.button type="submit" variant="primary">{{ __('Guardar perfil') }}</x-ui.button>
                    </form>
                </x-ui.card>
                <x-ui.card id="profile-preferences" class="scroll-mt-24">
                    <h2 class="text-sm font-semibold mb-2">{{ __('Apariencia') }}</h2>
                    <p class="text-xs leading-relaxed text-[var(--text-muted)] mb-4">{{ __('La apariencia se conserva en este navegador.') }}</p>
                    <div x-data="{ theme: window.ardilaTheme.get() }" @ardila-theme-changed.window="theme = $event.detail?.theme || window.ardilaTheme.get()" role="group" aria-label="{{ __('Tema de la interfaz') }}" class="grid grid-cols-2 gap-3">
                        <button type="button" @click="if (theme !== 'light') window.ardilaTheme.toggle()" :aria-pressed="theme === 'light'" class="ui-press min-h-11 rounded-lg border border-[var(--border-strong)] px-3 py-2 text-sm font-semibold" :class="theme === 'light' ? 'bg-[var(--surface-muted)]' : ''">{{ __('Claro editorial') }}</button>
                        <button type="button" @click="if (theme !== 'dark') window.ardilaTheme.toggle()" :aria-pressed="theme === 'dark'" class="ui-press min-h-11 rounded-lg border border-[var(--border-strong)] px-3 py-2 text-sm font-semibold" :class="theme === 'dark' ? 'bg-[var(--surface-muted)]' : ''">{{ __('Oscuro Obsidian') }}</button>
                    </div>
                </x-ui.card>
            </div>
            <x-ui.card id="profile-security" class="scroll-mt-24">
                <h2 class="text-sm font-semibold mb-2">{{ __('Seguridad de cuenta') }}</h2>
                <p class="mb-5 text-xs leading-relaxed text-[var(--text-muted)]">{{ __('Confirma tu contraseña actual para guardar una nueva.') }}</p>
                <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div><label for="profile-current-password" class="block text-xs font-semibold mb-1.5">{{ __('Contraseña actual') }} *</label><input id="profile-current-password" type="password" name="current_password" required autocomplete="current-password" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <div><label for="profile-new-password" class="block text-xs font-semibold mb-1.5">{{ __('Nueva contraseña (mín. 8 caracteres)') }} *</label><input id="profile-new-password" type="password" name="password" required minlength="8" autocomplete="new-password" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <div><label for="profile-password-confirmation" class="block text-xs font-semibold mb-1.5">{{ __('Confirmar nueva contraseña') }} *</label><input id="profile-password-confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <x-ui.button type="submit" variant="secondary">{{ __('Actualizar contraseña') }}</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
@endsection
