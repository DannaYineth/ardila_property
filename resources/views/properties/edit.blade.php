@extends('layouts.app')

@section('title', 'Editar Propiedad')

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('properties.index') }}" class="hover:text-[var(--text-primary)]">{{ __('Propiedades On Market') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('properties.show', $property) }}" class="hover:text-[var(--text-primary)]">{{ $property->address }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Editar') }}</span>
@endsection

@section('content')
    <div class="mb-7">
        <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ $property->address }}</h1>
        <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Edición protegida contra sobrescrituras simultáneas.') }}</p>
    </div>

    <form method="POST" action="{{ route('properties.update', $property) }}">
        @csrf
        @method('PUT')
        @include('properties._form')
    </form>
@endsection
