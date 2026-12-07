@extends('layouts.guest')

@section('title', __('Iniciar sesión'))

@section('content')
    <div class="mb-8">
        <h2 class="font-editorial text-4xl text-[var(--text-primary)] leading-tight">{{ __('Iniciar sesión') }}</h2>
        <p class="mt-2 text-sm text-[var(--text-muted)]">{{ __('Ingresa con tu cuenta corporativa de analista o administrador.') }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 p-3.5 text-xs text-red-700 dark:text-red-300" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('status')) <p role="status" class="mb-4 text-sm text-[var(--accent-emerald)]">{{ session('status') }}</p> @endif
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" x-data="{ showPassword: false, submitting: false }" @submit="submitting = true" :aria-busy="submitting">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Correo electrónico') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-[var(--text-primary)]">{{ __('Contraseña') }}</label>
                <a href="{{ route('password.request') }}" class="text-xs text-[var(--text-muted)] hover:text-[var(--text-primary)] underline underline-offset-4">
                    {{ __('¿Olvidaste tu contraseña?') }}
                </a>
            </div>
            <div class="relative">
                <input id="password" name="password" type="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password"
                       class="ui-input w-full rounded-lg pl-3.5 pr-24 py-2.5 text-sm">
                <button type="button" @click="showPassword = !showPassword" :aria-pressed="showPassword" aria-controls="password" class="absolute right-2 inset-y-0 px-2 text-xs font-semibold">
                    <span x-show="!showPassword">{{ __('Mostrar') }}</span><span x-cloak x-show="showPassword">{{ __('Ocultar') }}</span>
                </button>
            </div>
        </div>

        <label class="flex items-center gap-2.5 text-xs text-[var(--text-muted)]">
            <input type="checkbox" name="remember" class="rounded border-[var(--border-strong)] accent-[#101C2C] dark:accent-[#D4B483]">
            <span>{{ __('Recordarme') }}</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full" x-bind:disabled="submitting">
            <span x-show="!submitting">{{ __('Iniciar sesión') }}</span>
            <span x-cloak x-show="submitting" role="status">{{ __('Ingresando…') }}</span>
        </x-ui.button>
    </form>
@endsection
