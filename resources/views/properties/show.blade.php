@extends('layouts.app')

@section('title', $property->address)

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('properties.index') }}" class="hover:text-[var(--text-primary)]">{{ __('Propiedades On Market') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ $property->address }}</span>
@endsection

@section('content')
    @php
        $statusToneMap = [
            'cerrada' => 'emerald',
            'oferta-realizada' => 'gold',
            'en-negociacion' => 'gold',
            'en-analisis' => 'navy',
            'descartada' => 'danger',
        ];
        $tone = $statusToneMap[$property->negotiationStatus?->slug ?? ''] ?? 'neutral';
    @endphp

    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ $property->address }}</h1>
                <x-ui.badge :tone="$tone">{{ __($property->negotiationStatus?->name ?? '') }}</x-ui.badge>
            </div>
            <p class="text-sm text-[var(--text-muted)] mt-2">
                {{ __('Responsable') }}: {{ $property->assignedUser?->name ?? __('Sin asignar') }}
                @if ($property->listing_url)
                    · <a href="{{ $property->listing_url }}" target="_blank" rel="noopener noreferrer" class="text-[var(--text-primary)] underline underline-offset-4 hover:text-[var(--text-primary)] hover:underline">{{ __('Anuncio original') }}</a>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <x-ui.button :href="route('properties.edit', $property)" variant="primary">
                <i data-lucide="pencil" class="w-4 h-4 text-[#876631] dark:text-[#D4B483] dark:text-[#0B111A]"></i>
                <span>{{ __('Editar ficha') }}</span>
            </x-ui.button>
            @can('delete', $property)
                <form method="POST" action="{{ route('properties.destroy', $property) }}"
                      onsubmit="return confirm(@js(__('¿Archivar esta propiedad? Se conservará todo su historial en auditoría.')))">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="danger">
                        <i data-lucide="archive" class="w-4 h-4"></i>
                        <span>{{ __('Archivar') }}</span>
                    </x-ui.button>
                </form>
            @endcan
        </div>
    </div>

    <nav aria-label="{{ __('Secciones de la propiedad') }}" class="mb-6 flex flex-wrap gap-2 text-sm">
        <a href="#property-photos" class="ui-press rounded-lg border border-[var(--border-strong)] px-4 py-2.5">{{ __('Fotografías') }}</a>
        <a href="#property-summary" class="ui-press rounded-lg border border-[var(--border-strong)] px-4 py-2.5">{{ __('Resumen') }}</a>
        <a href="#property-comparables" class="ui-press rounded-lg border border-[var(--border-strong)] px-4 py-2.5">{{ __('Comparables') }}</a>
        <a href="#property-negotiation" class="ui-press rounded-lg border border-[var(--border-strong)] px-4 py-2.5">{{ __('Negociación') }}</a>
        <a href="#property-extractions" class="ui-press rounded-lg border border-[var(--border-strong)] px-4 py-2.5">{{ __('Extracciones IA') }}</a>
    </nav>

    @include('properties._photos')

    <!-- Unified Financial Strip (Replaces 5 repetitive cards) -->
    <section id="property-summary" class="scroll-mt-24 surface-card rounded-2xl grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-[var(--border-hairline)] mb-3" aria-label="{{ __('Resumen financiero en USD') }}">
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Precio publicado') }}</div>
            <div class="mt-1.5 text-xl font-bold tabular-nums">${{ number_format((float)$property->listing_price, 2) }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Precio de oferta') }}</div>
            <div class="mt-1.5 text-xl font-bold tabular-nums">{{ $property->offer_price !== null ? '$'.number_format((float)$property->offer_price, 2) : '—' }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('ARV (promedio de comparables)') }}</div>
            <div class="mt-1.5 text-xl font-bold tabular-nums text-[var(--accent-emerald)]">{{ $property->arv !== null ? '$'.number_format((float)$property->arv, 2) : '—' }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Impuestos / Taxes') }}</div>
            <div class="mt-1.5 text-xl font-bold tabular-nums">{{ $property->annual_taxes !== null ? '$'.number_format((float)$property->annual_taxes, 2) : '—' }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Deuda') }}</div>
            <div class="mt-1.5 text-xl font-bold tabular-nums text-[#876631] dark:text-[#D4B483]">{{ $property->debt_amount !== null ? '$'.number_format((float)$property->debt_amount, 2) : '?' }}</div>
        </div>
    </section>

    <div class="mb-7 flex flex-wrap items-start justify-between gap-3 text-xs text-[var(--text-muted)]">
        <p class="max-w-2xl leading-relaxed">{{ __('El ARV se calcula automáticamente con el promedio de al menos 3 comparables. La diferencia frente al precio publicado excluye reparaciones, gastos e impuestos; no representa rentabilidad.') }} {{ __('Con 3 comparables o más, el ARV se calcula solo como promedio de sus precios.') }}</p>
        <p class="font-semibold tabular-nums text-[var(--text-primary)]">{{ __('ARV frente a precio publicado') }}: {{ $property->arv_listing_difference_pct !== null ? number_format($property->arv_listing_difference_pct, 2).'%' : '—' }}</p>
    </div>

    @php
        $rp = $property->rentProfile;
        $rentTypeLabels = [
            'single_family' => __('Single Family (1 unidad)'),
            'duplex' => __('Duplex (2 unidades)'),
            'triplex' => __('Triplex (3 unidades)'),
            'fourplex' => __('Fourplex (4 unidades)'),
            'multifamily' => __('Multifamily (5 o más unidades)'),
        ];
    @endphp
    <section class="mb-7 grid grid-cols-1 gap-6 lg:grid-cols-2" aria-label="{{ __('Valoración') }}">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Valoración por comparables') }}</h2>
            <dl class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs text-[var(--text-muted)]">{{ __('ARV (promedio de comparables)') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums text-[var(--accent-emerald)]">{{ $property->arv !== null ? '$'.number_format((float) $property->arv, 2) : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[var(--text-muted)]">{{ __('Valor inversionista de compra (70 % del ARV)') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums">{{ $property->investor_purchase_value !== null ? '$'.number_format($property->investor_purchase_value, 2) : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[var(--text-muted)]">{{ __('Valor de arreglo') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums">{{ $property->repair_cost !== null ? '$'.number_format((float) $property->repair_cost, 2) : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[var(--text-muted)]">{{ __('Precio de oferta calculado') }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums">{{ $property->offer_price !== null ? '$'.number_format((float) $property->offer_price, 2) : '—' }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-xs text-[var(--text-muted)]">
                @if ($property->comparables->count() >= 3)
                    {{ __('El ARV se calcula automáticamente con :count comparables (promedio).', ['count' => $property->comparables->count()]) }}
                @else
                    {{ __('Con 3 comparables o más, el ARV se calcula automáticamente.') }}
                @endif
            </p>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Valoración por renta') }}</h2>
                @can('update', $property)
                    <a href="{{ route('properties.edit', $property) }}#property-rent" class="text-xs underline underline-offset-2 text-[var(--text-muted)]">{{ $rp ? __('Editar renta') : __('Agregar datos de renta') }}</a>
                @endcan
            </div>
            @if ($rp)
                <dl class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Tipo de propiedad') }}</dt>
                        <dd class="mt-1 text-sm font-semibold">{{ $rentTypeLabels[$rp->property_type] ?? $rp->property_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Número de unidades') }}</dt>
                        <dd class="mt-1 text-sm font-semibold tabular-nums">{{ $rp->units_count }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Renta mensual total') }}</dt>
                        <dd class="mt-1 text-lg font-bold tabular-nums">${{ number_format($rp->total_monthly_rent, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Valor por renta (total ÷ factor)') }}</dt>
                        <dd class="mt-1 text-lg font-bold tabular-nums text-[var(--accent-emerald)]">{{ $rp->rent_based_value !== null ? '$'.number_format($rp->rent_based_value, 2) : '—' }}</dd>
                    </div>
                    @if ($rp->rent_mode === 'different')
                        <div class="col-span-2 text-xs text-[var(--text-muted)] tabular-nums">
                            {{ __('Renta mensual por unidad (USD)') }}:
                            {{ $rp->units->map(fn ($unit) => '$'.number_format((float) $unit->monthly_rent, 2))->implode(' · ') }}
                        </div>
                    @endif
                </dl>
            @else
                <p class="mt-4 text-sm text-[var(--text-muted)]">{{ __('Sin datos de renta.') }}</p>
            @endif
        </x-ui.card>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-7">
        <!-- Physical Specs & Description -->
        <x-ui.card class="lg:col-span-8 space-y-6">
            <div>
                <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-4">{{ __('Características físicas') }}</h2>
                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-y-4 gap-x-6 text-sm pb-5 border-b border-[var(--border-hairline)]">
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Área habitable') }}</dt>
                        <dd class="font-semibold tabular-nums mt-0.5">
                            @if ($property->area_value)
                                {{ number_format((float)$property->area_value, 2) }} {{ $property->area_unit }}
                                <span class="text-xs font-normal text-[var(--text-muted)]">({{ number_format((float)$property->area_sqm, 2) }} m²)</span>
                            @else
                                {{ __('No especificado') }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Dormitorios') }}</dt>
                        <dd class="font-semibold tabular-nums mt-0.5">{{ $property->bedrooms ?? __('No especificado') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Baños') }}</dt>
                        <dd class="font-semibold tabular-nums mt-0.5">{{ $property->bathrooms ?? __('No especificado') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Garaje') }}</dt>
                        <dd class="font-semibold mt-0.5">{{ $property->garage ?? __('No especificado') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Condición física') }}</dt>
                        <dd class="font-semibold mt-0.5">{{ $property->property_condition ?? __('No especificado') }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <h3 class="text-xs font-semibold text-[var(--text-muted)] mb-2">{{ __('Descripción original del anuncio') }}</h3>
                <div class="rounded-xl bg-[var(--surface-subtle)] border border-[var(--border-hairline)] p-4 text-sm leading-relaxed text-[var(--text-secondary)] whitespace-pre-line">{{ $property->original_description ?: __('Sin descripción registrada.') }}</div>
            </div>

            @if ($property->analyst_notes)
                <div>
                    <h3 class="text-xs font-semibold text-[var(--text-muted)] mb-2">{{ __('Observaciones del analista') }}</h3>
                    <div class="rounded-xl bg-[#C5A572]/10 border border-[#C5A572]/30 p-4 text-sm text-[var(--text-primary)]">{{ $property->analyst_notes }}</div>
                </div>
            @endif
        </x-ui.card>

        <!-- Negotiation Status & Timeline -->
        <x-ui.card id="property-negotiation" class="lg:col-span-4 scroll-mt-24">
            <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-4">{{ __('Seguimiento de negociación') }}</h2>
            <form method="POST" action="{{ route('properties.status.update', $property) }}" class="space-y-3 pb-5 mb-5 border-b border-[var(--border-hairline)]">
                @csrf
                @method('PATCH')
                <input type="hidden" name="version" value="{{ $property->version }}">
                <div>
                    <label for="properties-show-negotiation-status-id" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Cambiar etapa') }}</label>
                    <select id="properties-show-negotiation-status-id" name="negotiation_status_id" class="ui-input w-full rounded-lg px-3 py-2 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected($property->negotiation_status_id === $status->id)>{{ __($status->name ?? '') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="properties-show-notes" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Nota del cambio') }}</label>
                    <input id="properties-show-notes" type="text" name="notes" placeholder="{{ __('Motivo o avance...') }}" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('notes') }}">
                </div>
                <x-ui.button type="submit" variant="primary" size="sm" class="w-full">{{ __('Actualizar estado') }}</x-ui.button>
            </form>

            <h3 class="text-xs font-semibold text-[var(--text-muted)] mb-3">{{ __('Historial cronológico') }}</h3>
            <ol class="space-y-3.5 max-h-64 overflow-y-auto pr-1">
                @forelse ($property->statusHistories as $h)
                    <li class="text-xs border-l-2 border-[#C5A572] pl-3">
                        <div class="font-semibold text-[var(--text-primary)]">
                            {{ $h->previousStatus?->name ? __($h->previousStatus->name).' → ' : '' }}{{ __($h->newStatus?->name ?? '') }}
                        </div>
                        <div class="text-xs text-[var(--text-muted)]">{{ $h->changer?->name }} · {{ $h->changed_at?->format('Y-m-d H:i') }}</div>
                        @if ($h->notes)
                            <div class="text-[var(--text-secondary)] mt-0.5">{{ $h->notes }}</div>
                        @endif
                    </li>
                @empty
                    <li class="text-xs text-[var(--text-muted)]">{{ __('Sin transiciones registradas.') }}</li>
                @endforelse
            </ol>
        </x-ui.card>
    </div>

    <!-- Comparables Section -->
    <section id="property-comparables" class="scroll-mt-24 surface-card rounded-2xl overflow-hidden mb-7" x-data="{ showAddComp: {{ $errors->any() ? 'true' : 'false' }} }">
        <div class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Propiedades comparables') }} ({{ $property->comparables->count() }})</h2>
                <p class="text-xs text-[var(--text-muted)] mt-0.5">
                    {{ __('Comparativa manual del analista (sin valoración automática por IA).') }}
                    @if ($avgComparablePrice !== null)
                        · <strong class="text-[var(--text-primary)] tabular-nums">{{ __('Promedio comparables') }}: ${{ number_format($avgComparablePrice, 2) }}</strong>
                    @endif
                </p>
            </div>
            <x-ui.button type="button" variant="primary" size="sm" @click="showAddComp = !showAddComp" x-bind:aria-expanded="showAddComp" aria-controls="property-add-comparable">
                <i data-lucide="plus" class="w-3.5 h-3.5 text-[#876631] dark:text-[#D4B483] dark:text-[#0B111A]"></i>
                <span>{{ __('Agregar comparable') }}</span>
            </x-ui.button>
        </div>

        <form id="property-add-comparable" x-show="showAddComp" x-transition method="POST" action="{{ route('properties.comparables.store', $property) }}"
              class="p-6 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)]/70 space-y-4" style="display:none;">
            @csrf
            <div class="text-xs font-semibold text-[var(--text-primary)]">{{ __('Nuevo comparable de mercado') }}</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                <div class="sm:col-span-2">
                    <label for="properties-show-address" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Dirección *') }}</label>
                    <input id="properties-show-address" type="text" name="address" required class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('address') }}">
                </div>
                <div>
                    <label for="properties-show-sale-price" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Precio venta (USD) *') }}</label>
                    <input id="properties-show-sale-price" type="number" step="0.01" min="0" name="sale_price" required class="ui-input w-full rounded-lg px-3 py-2 text-sm tabular-nums" value="{{ old('sale_price') }}">
                </div>
                <div>
                    <label for="properties-show-sale-date" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Fecha venta') }}</label>
                    <input id="properties-show-sale-date" type="date" name="sale_date" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('sale_date') }}">
                </div>
                <div>
                    <label for="new-comparable-area" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Área y unidad') }}</label>
                    <div class="flex gap-1.5">
                        <input id="new-comparable-area" type="number" step="0.01" min="1" max="100000" name="area_value" value="{{ old('area_value') }}" class="ui-input w-full rounded-lg px-2.5 py-2 text-sm">
                        <select name="area_unit" aria-label="{{ __('Unidad de área del comparable') }}" class="ui-input rounded-lg px-2 py-2 text-xs">
                            <option value="sqft" @selected(old('area_unit', 'sqft') === 'sqft')>sqft</option>
                            <option value="sqm" @selected(old('area_unit', 'sqft') === 'sqm')>{{ __('m²') }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="properties-show-bedrooms" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Dormitorios') }}</label>
                    <input id="properties-show-bedrooms" type="number" min="0" name="bedrooms" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('bedrooms') }}">
                </div>
                <div>
                    <label for="properties-show-bathrooms" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Baños') }}</label>
                    <input id="properties-show-bathrooms" type="number" step="0.5" min="0" name="bathrooms" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('bathrooms') }}">
                </div>
                <div>
                    <label for="properties-show-distance-miles" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Distancia (millas)') }}</label>
                    <input id="properties-show-distance-miles" type="number" step="0.01" min="0" name="distance_miles" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('distance_miles') }}">
                </div>
                <div>
                    <label for="properties-show-garage" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Garaje') }}</label>
                    <input id="properties-show-garage" type="text" name="garage" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('garage') }}">
                </div>
                <div>
                    <label for="properties-show-property-condition" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Condición') }}</label>
                    <input id="properties-show-property-condition" type="text" name="property_condition" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('property_condition') }}">
                </div>
                <div class="sm:col-span-2">
                    <label for="properties-show-source-url" class="block text-xs font-medium text-[var(--text-muted)] mb-1">{{ __('Enlace fuente original') }}</label>
                    <input id="properties-show-source-url" type="url" name="source_url" placeholder="{{ __('https://...') }}" class="ui-input w-full rounded-lg px-3 py-2 text-sm" value="{{ old('source_url') }}">
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <x-ui.button type="button" variant="ghost" size="sm" @click="showAddComp = false">{{ __('Cancelar') }}</x-ui.button>
                <x-ui.button type="submit" variant="emerald" size="sm">{{ __('Guardar comparable') }}</x-ui.button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">{{ __('Propiedad') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Precio (USD)') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Diferencia') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Área') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Hab / Baños') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Condición') }}</th>
                        <th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    <tr class="bg-[var(--surface-subtle)] font-medium">
                        <td class="px-6 py-3.5">
                            <span class="text-xs font-semibold text-[#876631] dark:text-[#D4B483] block">{{ __('Propiedad principal (On Market)') }}</span>
                            {{ $property->address }}
                        </td>
                        <td class="px-4 py-3.5 text-right tabular-nums">${{ number_format((float)$property->listing_price, 2) }}</td>
                        <td class="px-4 py-3.5 text-right text-xs text-[var(--text-muted)]">{{ __('Referencia') }}</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums">{{ $property->area_value ? number_format((float)$property->area_value, 2).' '.$property->area_unit.' ('.number_format((float)$property->area_sqm, 2).' m²)' : '—' }}</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums">{{ $property->bedrooms ?? '—' }} / {{ $property->bathrooms ?? '—' }}</td>
                        <td class="px-4 py-3.5 text-xs">{{ $property->property_condition ?? '—' }}</td>
                        <td class="px-6 py-3.5 text-right text-xs text-[var(--text-muted)]">—</td>
                    </tr>
                    @forelse ($property->comparables as $comp)
                        @php($diff = (float)$comp->sale_price - (float)$property->listing_price)
                        <tr class="hover:bg-[var(--surface-subtle)] transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="font-semibold text-[var(--text-primary)]">{{ $comp->address }}</div>
                                <div class="text-xs text-[var(--text-muted)]">
                                    {{ $comp->distance_miles !== null ? $comp->distance_miles.' mi · ' : '' }}{{ $comp->sale_date?->format('Y-m-d') ?? __('Sin fecha') }}
                                    @if ($comp->source_url)
                                        · <a href="{{ $comp->source_url }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-[var(--text-primary)] hover:underline">{{ __('Fuente') }}</a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums">${{ number_format((float)$comp->sale_price, 2) }}</td>
                            <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums text-[var(--text-secondary)]">
                                {{ $diff >= 0 ? '+' : '' }}${{ number_format($diff, 2) }}
                            </td>
                            <td class="px-4 py-3.5 text-xs tabular-nums">{{ $comp->area_value ? number_format((float)$comp->area_value, 2).' '.$comp->area_unit.' ('.number_format((float)$comp->area_sqm, 2).' m²)' : '—' }}</td>
                            <td class="px-4 py-3.5 text-xs tabular-nums">{{ $comp->bedrooms ?? '—' }} / {{ $comp->bathrooms ?? '—' }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ $comp->property_condition ?? '—' }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2 text-xs">
                                    <a href="{{ route('properties.comparables.edit', [$property, $comp]) }}" class="inline-flex min-h-11 items-center rounded-lg px-3 font-medium text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline">{{ __('Editar') }}</a>
                                    <form method="POST" action="{{ route('properties.comparables.destroy', [$property, $comp]) }}" onsubmit="return confirm(@js(__('¿Desvincular este comparable?')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-11 rounded-lg px-3 text-[var(--accent-danger)] hover:underline cursor-pointer">{{ __('Desvincular') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state icon="git-compare" :title="__('Sin comparables vinculados')" :description="__('Agrega propiedades cerradas cercanas para sustentar el ARV.')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- AI Extraction History -->
    <x-ui.card id="property-extractions" class="scroll-mt-24">
        <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-3">{{ __('Historial de extracciones IA') }}</h2>
        @if ($property->aiExtractions->isEmpty())
            <p class="text-xs text-[var(--text-muted)]">{{ __('No se han registrado extracciones de IA para esta propiedad.') }}</p>
        @else
            <div class="divide-y divide-[var(--border-hairline)]">
                @foreach ($property->aiExtractions as $ext)
                    <div class="py-3 text-xs flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold break-all text-[var(--text-primary)]">{{ strtoupper($ext->provider) }} · {{ $ext->model }}</span>
                            @if ($ext->is_simulated)
                                <x-ui.badge tone="gold" :dot="false">{{ __('Simulado') }}</x-ui.badge>
                            @else
                                <x-ui.badge tone="emerald" :dot="false">{{ __('Real') }}</x-ui.badge>
                            @endif
                            <x-ui.badge tone="neutral" :dot="false">{{ __(['confirmed' => 'Confirmada', 'pending_review' => 'Pendiente de revisión', 'failed' => 'Fallida', 'discarded' => 'Descartada'][$ext->status] ?? 'Estado desconocido') }}</x-ui.badge>
                            <span class="text-[var(--text-muted)]">{{ $ext->latency_ms !== null ? $ext->latency_ms.' ms' : '—' }} · {{ $ext->created_at?->format('Y-m-d H:i') }}</span>
                        </div>
                        <span class="text-[var(--text-muted)]">{{ $ext->user?->name }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </x-ui.card>
@endsection
