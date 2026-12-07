@extends('layouts.guest')
@section('title', __('Restablecer contraseña'))
@section('content')
    <h1 class="font-editorial text-4xl mb-6">{{ __('Restablecer contraseña') }}</h1>
    @if ($errors->any())
        <div role="alert" class="mb-5 text-[var(--accent-danger)]">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true" :aria-busy="submitting">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="block text-sm">{{ __('Correo electrónico') }}
            <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="ui-input w-full rounded-lg p-3 mt-2">
        </label>
        <label class="block text-sm">{{ __('Nueva contraseña (mín. 8 caracteres)') }}
            <input type="password" name="password" required minlength="8" autocomplete="new-password" class="ui-input w-full rounded-lg p-3 mt-2">
        </label>
        <label class="block text-sm">{{ __('Confirmar nueva contraseña') }}
            <input type="password" name="password_confirmation" required autocomplete="new-password" class="ui-input w-full rounded-lg p-3 mt-2">
        </label>
        <x-ui.button type="submit" class="w-full" x-bind:disabled="submitting"><span x-show="!submitting">{{ __('Restablecer contraseña') }}</span><span x-cloak x-show="submitting" role="status">{{ __('Guardando…') }}</span></x-ui.button>
    </form>
@endsection
