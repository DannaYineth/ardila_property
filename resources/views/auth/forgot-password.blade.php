@extends('layouts.guest')

@section('title', __('Recuperar contraseña'))

@section('content')
    <div class="mb-8">
        <h2 class="font-editorial text-4xl text-[var(--text-primary)] leading-tight">{{ __('Recuperar acceso') }}</h2>
        <p class="mt-2 text-sm text-[var(--text-muted)]">{{ __('Ingresa tu correo corporativo para solicitar un enlace de restablecimiento.') }}</p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-5 rounded-xl bg-[#168575]/10 border border-[#168575]/30 p-3.5 text-xs text-[#0F6357] dark:text-[#5EEAD4]">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 p-3.5 text-xs text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true" :aria-busy="submitting">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Correo electrónico') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
        </div>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full" x-bind:disabled="submitting">
            <span x-show="!submitting">{{ __('Enviar enlace de recuperación') }}</span>
            <span x-cloak x-show="submitting" role="status">{{ __('Enviando…') }}</span>
        </x-ui.button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text-primary)] underline underline-offset-4">
            {{ __('Volver al inicio de sesión') }}
        </a>
    </div>
@endsection
