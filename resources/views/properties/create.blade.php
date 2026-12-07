@extends('layouts.app')

@section('title', __('Nueva Propiedad'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('properties.index') }}" class="hover:text-[var(--text-primary)]">{{ __('Propiedades On Market') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Nueva Propiedad') }}</span>
@endsection

@section('content')
    <div class="mb-7">
        <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Registrar Propiedad On Market') }}</h1>
        <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Ingresa las cifras financieras en USD y apoya la estructuración física con Google Gemini.') }}</p>
    </div>

    <form method="POST" action="{{ route('properties.store') }}">
        @csrf
        @include('properties._form')
    </form>
@endsection
