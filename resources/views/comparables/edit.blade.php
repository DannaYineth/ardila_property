@extends('layouts.app')

@section('title', __('Editar comparable'))

@section('breadcrumbs')
    <a href="{{ route('properties.index') }}" class="hover:text-[var(--text-primary)]">{{ __('Propiedades On Market') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('properties.show', $property) }}" class="hover:text-[var(--text-primary)]">{{ $property->address }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Editar comparable') }}</span>
@endsection

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Editar comparable') }}</h1>
            <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Vinculado a') }} {{ $property->address }}.</p>
        </div>

        <x-ui.card>
            <form method="POST" action="{{ route('properties.comparables.update', [$property, $comparable]) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="sm:col-span-2">
                        <label for="comparables-edit-address" class="block text-xs font-semibold mb-1.5">{{ __('Dirección *') }}</label>
                        <input id="comparables-edit-address" type="text" name="address" value="{{ old('address', $comparable->address) }}" required class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-sale-price" class="block text-xs font-semibold mb-1.5">{{ __('Precio venta (USD) *') }}</label>
                        <input id="comparables-edit-sale-price" type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $comparable->sale_price) }}" required class="ui-input w-full rounded-lg px-3.5 py-2.5 tabular-nums">
                    </div>
                    <div>
                        <label for="comparables-edit-sale-date" class="block text-xs font-semibold mb-1.5">{{ __('Fecha venta') }}</label>
                        <input id="comparables-edit-sale-date" type="date" name="sale_date" value="{{ old('sale_date', $comparable->sale_date?->format('Y-m-d')) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-area-value" class="block text-xs font-semibold mb-1.5">{{ __('Área') }}</label>
                        <input id="comparables-edit-area-value" type="number" step="0.01" name="area_value" value="{{ old('area_value', $comparable->area_value) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5 tabular-nums">
                    </div>
                    <div>
                        <label for="comparables-edit-area-unit" class="block text-xs font-semibold mb-1.5">{{ __('Unidad') }}</label>
                        <select id="comparables-edit-area-unit" name="area_unit" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                            <option value="sqft" @selected(old('area_unit', $comparable->area_unit) === 'sqft')>sqft</option>
                            <option value="sqm" @selected(old('area_unit', $comparable->area_unit) === 'sqm')>{{ __('m²') }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="comparables-edit-bedrooms" class="block text-xs font-semibold mb-1.5">{{ __('Dormitorios') }}</label>
                        <input id="comparables-edit-bedrooms" type="number" name="bedrooms" value="{{ old('bedrooms', $comparable->bedrooms) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-bathrooms" class="block text-xs font-semibold mb-1.5">{{ __('Baños') }}</label>
                        <input id="comparables-edit-bathrooms" type="number" step="0.5" name="bathrooms" value="{{ old('bathrooms', $comparable->bathrooms) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-garage" class="block text-xs font-semibold mb-1.5">{{ __('Garaje') }}</label>
                        <input id="comparables-edit-garage" type="text" name="garage" value="{{ old('garage', $comparable->garage) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-property-condition" class="block text-xs font-semibold mb-1.5">{{ __('Condición') }}</label>
                        <input id="comparables-edit-property-condition" type="text" name="property_condition" value="{{ old('property_condition', $comparable->property_condition) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-distance-miles" class="block text-xs font-semibold mb-1.5">{{ __('Distancia (millas)') }}</label>
                        <input id="comparables-edit-distance-miles" type="number" step="0.01" name="distance_miles" value="{{ old('distance_miles', $comparable->distance_miles) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label for="comparables-edit-source-url" class="block text-xs font-semibold mb-1.5">{{ __('Enlace fuente') }}</label>
                        <input id="comparables-edit-source-url" type="url" name="source_url" value="{{ old('source_url', $comparable->source_url) }}" class="ui-input w-full rounded-lg px-3.5 py-2.5">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="comparables-edit-notes" class="block text-xs font-semibold mb-1.5">{{ __('Notas') }}</label>
                        <textarea id="comparables-edit-notes" name="notes" rows="2" class="ui-input w-full rounded-lg px-3.5 py-2.5">{{ old('notes', $comparable->notes) }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button :href="route('properties.show', $property)" variant="secondary">{{ __('Cancelar') }}</x-ui.button>
                    <x-ui.button type="submit" variant="primary">{{ __('Guardar cambios') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
