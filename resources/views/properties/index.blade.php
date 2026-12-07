@extends('layouts.app')

@section('title', __('Propiedades On Market'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Propiedades On Market') }}</span>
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
        $hasAdvancedFilters = request()->filled('min_price') || request()->filled('max_price') || request()->filled('min_bedrooms') || request()->filled('date_from') || request()->filled('date_to');
        $portfolioView = request('view') === 'cards' ? 'cards' : 'table';
        $clearFiltersUrl = route('properties.index', $portfolioView === 'cards' ? ['view' => 'cards'] : []);
    @endphp

    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Propiedades On Market') }}</h1>
            <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Portafolio centralizado en Minneapolis con precios exactos en USD y comparables vinculados.') }}</p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-ui.button :href="route('reports.export.properties', request()->query())" variant="secondary">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>{{ __('Exportar CSV') }}</span>
            </x-ui.button>
            <x-ui.button :href="route('properties.create')" variant="primary">
                <i data-lucide="plus" class="w-4 h-4 text-[#C5A572] dark:text-[#0B111A]"></i>
                <span>{{ __('Nueva Propiedad') }}</span>
            </x-ui.button>
        </div>
    </div>

    <!-- Unified Editorial Surface: Quick Status Tabs + Inline Search + Collapsible Advanced Filters -->
    <section class="surface-card rounded-2xl overflow-hidden" x-data="{ showAdvanced: {{ $hasAdvancedFilters ? 'true' : 'false' }} }">
        <form method="GET" action="{{ route('properties.index') }}" class="border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] px-5 py-4 space-y-3">
            <input type="hidden" name="view" value="{{ $portfolioView }}">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Quick Status Pills -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <a href="{{ route('properties.index', request()->except('status_id', 'page')) }}"
                       class="inline-flex min-h-11 items-center px-3 py-1.5 rounded-full text-xs font-medium transition-colors {{ ! request('status_id') ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'bg-[var(--surface-card)] border border-[var(--border-hairline)] text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">
                        {{ __('Todas') }}
                    </a>
                    @foreach ($statuses as $status)
                        <a href="{{ route('properties.index', array_merge(request()->except('page'), ['status_id' => $status->id])) }}"
                           class="inline-flex min-h-11 items-center px-3 py-1.5 rounded-full text-xs font-medium transition-colors {{ (string) request('status_id') === (string) $status->id ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'bg-[var(--surface-card)] border border-[var(--border-hairline)] text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">
                            {{ __($status->name) }} <span class="tabular-nums">{{ $status->properties_count }}</span>
                        </a>
                    @endforeach
                </div>

                <!-- Inline Search + Toggle -->
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    @if (request('status_id'))
                        <input type="hidden" name="status_id" value="{{ request('status_id') }}">
                    @endif
                    <div class="relative flex-1 sm:w-64">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-[var(--text-muted)] absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ request('search') }}" aria-label="{{ __('Buscar por dirección, ciudad o ZIP') }}" placeholder="{{ __('Buscar por dirección, ciudad o ZIP') }}"
                               class="ui-input w-full rounded-lg pl-8 pr-3 py-2 text-xs">
                    </div>
                    <button type="button" @click="showAdvanced = !showAdvanced" :aria-expanded="showAdvanced" aria-label="{{ __('Filtros avanzados') }}"
                            class="ui-press inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[var(--border-strong)] bg-[var(--surface-card)] text-xs font-medium text-[var(--text-primary)] cursor-pointer">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[var(--text-muted)]"></i>
                        <span class="hidden sm:inline">{{ __('Filtros') }}</span>
                    </button>
                    <x-ui.button type="submit" variant="primary" size="sm">{{ __('Filtrar') }}</x-ui.button>
                </div>
            </div>

            <!-- Collapsible Advanced Filters -->
            <div x-show="showAdvanced" x-transition class="pt-3 border-t border-[var(--border-hairline)] grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs" style="display:none;">
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1" for="properties-min_price">{{ __('Precio mín. (USD)') }}</label>
                    <input id="properties-min_price" type="number" step="0.01" name="min_price" value="{{ request('min_price') }}" placeholder="{{ __('0') }}" class="ui-input w-full rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1" for="properties-max_price">{{ __('Precio máx. (USD)') }}</label>
                    <input id="properties-max_price" type="number" step="0.01" name="max_price" value="{{ request('max_price') }}" placeholder="{{ __('500000') }}" class="ui-input w-full rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1" for="properties-min_bedrooms">{{ __('Dormitorios mín.') }}</label>
                    <input id="properties-min_bedrooms" type="number" min="0" name="min_bedrooms" value="{{ request('min_bedrooms') }}" placeholder="{{ __('3') }}" class="ui-input w-full rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1" for="properties-date_from">{{ __('Desde') }}</label>
                    <input id="properties-date_from" type="date" name="date_from" value="{{ request('date_from') }}" class="ui-input w-full rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1" for="properties-date_to">{{ __('Hasta') }}</label>
                    <input id="properties-date_to" type="date" name="date_to" value="{{ request('date_to') }}" class="ui-input w-full rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block font-medium text-[var(--text-muted)] mb-1">{{ __('Ordenar por') }}</label>
                    <div class="flex gap-1">
                        <select aria-label="{{ __('Ordenar por') }}" name="sort_by" class="ui-input w-full rounded-lg px-2 py-1.5">
                            <option value="created_at" @selected($sortBy === 'created_at')>{{ __('Fecha') }}</option>
                            <option value="listing_price" @selected($sortBy === 'listing_price')>{{ __('Precio') }}</option>
                            <option value="arv" @selected($sortBy === 'arv')>ARV</option>
                            <option value="offer_price" @selected($sortBy === 'offer_price')>{{ __('Oferta') }}</option>
                            <option value="address" @selected($sortBy === 'address')>{{ __('Dirección') }}</option>
                        </select>
                        <select aria-label="{{ __('Dirección de orden') }}" name="sort_dir" class="ui-input rounded-lg px-1.5 py-1.5">
                            <option value="desc" @selected($sortDir === 'desc')>↓</option>
                            <option value="asc" @selected($sortDir === 'asc')>↑</option>
                        </select>
                    </div>
                </div>
                <div class="col-span-full flex justify-end gap-2">
                    <a href="{{ $clearFiltersUrl }}" class="px-3 py-1.5 text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text-primary)]">{{ __('Limpiar') }}</a>
                </div>
            </div>
        </form>

        <div class="px-5 py-3 text-xs text-[var(--text-muted)] flex flex-wrap justify-between gap-2">
            <span>{{ $properties->total() }} {{ __('propiedades encontradas') }} · {{ __('Ordenar por') }}: {{ __(['created_at' => 'Fecha', 'listing_price' => 'Precio', 'arv' => 'ARV', 'offer_price' => 'Oferta', 'address' => 'Dirección'][$sortBy]) }} {{ $sortDir === 'asc' ? __('Ascendente') : __('Descendente') }}</span>
            @if (count(request()->except('page', 'view'))) <a class="underline underline-offset-4" href="{{ $clearFiltersUrl }}">{{ __('Limpiar filtros activos') }}</a> @endif
            <span>{{ __('Diferencia ARV frente al precio publicado; no incluye costos.') }}</span>
        </div>
        <nav class="px-5 pb-4 flex flex-wrap items-center gap-2" aria-label="{{ __('Vista de cartera') }}">
            <a href="{{ route('properties.index', array_merge(request()->query(), ['view' => 'table'])) }}" aria-current="{{ $portfolioView === 'table' ? 'page' : 'false' }}"
               class="ui-press inline-flex min-h-11 items-center rounded-lg px-4 py-2 text-sm font-semibold {{ $portfolioView === 'table' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'border border-[var(--border-strong)] text-[var(--text-secondary)] hover:bg-[var(--surface-muted)]' }}">{{ __('Tabla') }}</a>
            <a href="{{ route('properties.index', array_merge(request()->query(), ['view' => 'cards'])) }}" aria-current="{{ $portfolioView === 'cards' ? 'page' : 'false' }}"
               class="ui-press inline-flex min-h-11 items-center rounded-lg px-4 py-2 text-sm font-semibold {{ $portfolioView === 'cards' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'border border-[var(--border-strong)] text-[var(--text-secondary)] hover:bg-[var(--surface-muted)]' }}">{{ __('Tarjetas') }}</a>
        </nav>

        @if ($portfolioView === 'cards')
            <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-5 px-5 pb-5" data-portfolio-view="cards">
                @forelse ($properties as $property)
                    @php
                        $tone = $statusToneMap[$property->negotiationStatus?->slug ?? ''] ?? 'neutral';
                        $cover = $property->coverImage;
                        $referencePhoto = 'assets/images/properties/exterior-'.str_pad((string) (($property->id - 1) % 6 + 1), 2, '0', STR_PAD_LEFT).'.webp';
                    @endphp
                    <article class="min-w-0 overflow-hidden rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-card)]" aria-labelledby="property-card-{{ $property->id }}">
                        <div class="relative aspect-[3/2] bg-[var(--surface-muted)]">
                            <img src="{{ $cover ? route('properties.images.show', [$property, $cover]) : asset($referencePhoto) }}"
                                 alt="{{ $cover ? ($cover->alt_text ?: __('Fotografía del inmueble')) : __('Biblioteca de demostración. No corresponde a este inmueble.') }}" width="600" height="400" loading="lazy" decoding="async" class="h-full w-full object-cover">
                            @if (! $cover || $cover->is_illustrative)
                                <span class="absolute bottom-3 left-3 rounded-md bg-[#101C2C] px-3 py-1.5 text-xs font-semibold text-white">{{ __('Imagen ilustrativa') }}</span>
                            @endif
                        </div>
                        <div class="p-4 sm:p-5">
                            @if (! $cover)
                                <p class="mb-3 text-xs text-[var(--text-muted)]">{{ __('Biblioteca de demostración. No corresponde a este inmueble.') }}</p>
                            @endif
                            <div class="mb-3"><x-ui.badge :tone="$tone">{{ __($property->negotiationStatus?->name ?? '') }}</x-ui.badge></div>
                            <h2 id="property-card-{{ $property->id }}" class="text-base font-semibold leading-snug break-words">{{ $property->address }}</h2>
                            <p class="mt-1 text-xs text-[var(--text-muted)] break-words">{{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}</p>
                            <dl class="mt-4 space-y-2 text-sm tabular-nums">
                                <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1"><dt class="text-[var(--text-muted)]">{{ __('Precio listado') }}</dt><dd class="font-semibold">{{ $property->listing_price !== null ? '$'.number_format((float) $property->listing_price, 2) : __('Sin dato') }} <span class="text-xs font-normal text-[var(--text-muted)]">USD</span></dd></div>
                                <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1"><dt class="text-[var(--text-muted)]">{{ __('Oferta') }}</dt><dd>{{ $property->offer_price !== null ? '$'.number_format((float) $property->offer_price, 2).' USD' : __('Sin dato') }}</dd></div>
                                <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1"><dt class="text-[var(--text-muted)]">ARV</dt><dd>{{ $property->arv !== null ? '$'.number_format((float) $property->arv, 2).' USD' : __('Sin dato') }}</dd></div>
                            </dl>
                            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-[var(--border-hairline)] pt-4 text-xs tabular-nums">
                                <div><dt class="text-[var(--text-muted)]">{{ __('Dormitorios') }}</dt><dd class="mt-1 font-semibold">{{ $property->bedrooms ?? __('Sin dato') }}</dd></div>
                                <div><dt class="text-[var(--text-muted)]">{{ __('Baños') }}</dt><dd class="mt-1 font-semibold">{{ $property->bathrooms !== null ? rtrim(rtrim(number_format((float) $property->bathrooms, 2, '.', ''), '0'), '.') : __('Sin dato') }}</dd></div>
                                <div class="col-span-2"><dt class="text-[var(--text-muted)]">{{ __('Área publicada') }}</dt><dd class="mt-1 font-semibold">{{ $property->area_value !== null && $property->area_unit !== null ? number_format((float) $property->area_value, 2).' '.(['sqft' => 'sq ft', 'sqm' => 'm²'][$property->area_unit] ?? $property->area_unit) : __('Sin dato') }}</dd></div>
                            </dl>
                            <x-ui.button :href="route('properties.show', $property)" variant="secondary" size="sm" class="mt-5 w-full" :aria-label="__('Ver propiedad').': '.$property->address">
                                {{ __('Ver propiedad') }}<i data-lucide="arrow-up-right" class="w-4 h-4" aria-hidden="true"></i>
                            </x-ui.button>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full"><x-ui.empty-state icon="search-x" :title="__('No se encontraron propiedades')" :description="__('Prueba ajustando los filtros activos o registra una nueva oportunidad.')"><x-ui.button :href="$clearFiltersUrl" variant="secondary" size="sm">{{ __('Restablecer filtros') }}</x-ui.button></x-ui.empty-state></div>
                @endforelse
            </div>
        @else
        <!-- Desktop Ledger Table -->
        <div class="hidden xl:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-medium">{{ __('Propiedad') }}</th>
                        <th scope="col" class="px-4 py-3.5 font-medium text-right">{{ __('Precio listado') }}</th>
                        <th scope="col" class="px-4 py-3.5 font-medium text-right">{{ __('Oferta / ARV') }}</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">{{ __('Especificaciones') }}</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">{{ __('Estado') }}</th>
                        <th scope="col" class="px-4 py-3.5 font-medium text-center">{{ __('Comps') }}</th>
                        <th scope="col" class="px-6 py-3.5 font-medium text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($properties as $property)
                        @php
                            $tone = $statusToneMap[$property->negotiationStatus?->slug ?? ''] ?? 'neutral';
                            $spreadPct = $property->arv_listing_difference_pct;
                        @endphp
                        <tr class="hover:bg-[var(--surface-subtle)] transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('properties.show', $property) }}" class="font-semibold text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline transition-colors">
                                    {{ $property->address }}
                                </a>
                                <div class="text-xs text-[var(--text-muted)] mt-0.5">
                                    {{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}
                                </div>
                            </td>
                            <td class="px-4 py-4 text-right font-semibold tabular-nums">
                                ${{ number_format((float)$property->listing_price, 2) }}
                            </td>
                            <td class="px-4 py-4 text-right text-xs tabular-nums">
                                <div class="text-[var(--text-primary)]">{{ __('Oferta:') }} {{ $property->offer_price !== null ? '$'.number_format((float)$property->offer_price, 0) : '—' }}</div>
                                <div class="text-[var(--text-muted)]">
                                    ARV: {{ $property->arv !== null ? '$'.number_format((float)$property->arv, 0) : '—' }}
                                    @if ($spreadPct !== null)
                                        <span class="text-[var(--text-secondary)] font-semibold ml-1" title="{{ __('Diferencia ARV frente al precio publicado; no incluye costos.') }}">{{ $spreadPct > 0 ? '+' : '' }}{{ $spreadPct }}%</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 text-xs text-[var(--text-muted)] tabular-nums">
                                <div class="text-[var(--text-primary)] font-medium">{{ $property->bedrooms ?? '—' }} {{ __('hab') }} · {{ $property->bathrooms ?? '—' }} {{ __('baños') }}</div>
                                <div>
                                    @if ($property->area_value)
                                        {{ number_format((float)$property->area_value, 0) }} {{ $property->area_unit }} ({{ number_format((float)$property->area_sqm, 1) }} m²)
                                    @else
                                        Área pendiente
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <x-ui.badge :tone="$tone">{{ __($property->negotiationStatus?->name ?? '') }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-4 text-center tabular-nums text-xs font-semibold">{{ $property->comparables_count }}</td>
                            <td class="px-6 py-4 text-right">
                                <details class="text-left">
                                    <summary class="min-h-11 px-3 py-2.5 rounded-lg border border-[var(--border-strong)] text-xs font-semibold">{{ __('Acciones') }}<span class="sr-only">: {{ $property->address }}</span></summary>
                                    <div class="flex flex-col gap-1 py-2">
                                    <a href="{{ route('properties.show', $property) }}" class="inline-flex items-center min-h-11 px-3 py-2 rounded-md text-xs font-semibold text-[var(--text-primary)] hover:bg-[var(--surface-muted)]">{{ __('Ver') }}</a>
                                    <a href="{{ route('properties.edit', $property) }}" class="inline-flex items-center min-h-11 px-3 py-2 rounded-md text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text-primary)] hover:bg-[var(--surface-muted)]">{{ __('Editar') }}</a>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state icon="search-x" title="{{ __('No se encontraron propiedades') }}" description="{{ __('Prueba ajustando los filtros activos o registra una nueva oportunidad.') }}">
                                    <x-ui.button :href="$clearFiltersUrl" variant="secondary" size="sm">{{ __('Restablecer filtros') }}</x-ui.button>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Native Card List -->
        <div class="xl:hidden grid grid-cols-1 md:grid-cols-2 divide-y divide-[var(--border-hairline)]">
            @forelse ($properties as $property)
                @php($tone = $statusToneMap[$property->negotiationStatus?->slug ?? ''] ?? 'neutral')
                <a href="{{ route('properties.show', $property) }}" class="block p-4 hover:bg-[var(--surface-subtle)] transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-semibold text-sm text-[var(--text-primary)]">{{ $property->address }}</div>
                            <div class="text-xs text-[var(--text-muted)]">{{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}</div>
                        </div>
                        <x-ui.badge :tone="$tone">{{ __($property->negotiationStatus?->name ?? '') }}</x-ui.badge>
                    </div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-xs tabular-nums">
                        <div>
                            <div class="text-xs text-[var(--text-muted)]">{{ __('Lista') }}</div>
                            <div class="font-semibold">${{ number_format((float)$property->listing_price, 0) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[var(--text-muted)]">ARV</div>
                            <div class="font-semibold text-[var(--accent-emerald)]">{{ $property->arv !== null ? '$'.number_format((float)$property->arv, 0) : '—' }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-[var(--text-muted)]">{{ __('Espacio') }}</div>
                            <div>{{ $property->bedrooms ?? '—' }}h · {{ $property->bathrooms ?? '—' }}b</div>
                        </div>
                    </div>
                    <div class="mt-3 text-xs font-semibold flex justify-between"><span>{{ __('Ver propiedad') }}</span><i data-lucide="arrow-up-right" class="w-4 h-4"></i></div>
                </a>
            @empty
                <x-ui.empty-state icon="building-2" title="{{ __('Sin propiedades') }}" description="{{ __('No hay registros para los filtros seleccionados.') }}" />
            @endforelse
        </div>
        @endif

        @if ($properties->hasPages())
            <div class="px-6 py-4 border-t border-[var(--border-hairline)]">
                {{ $properties->links() }}
            </div>
        @endif
    </section>
@endsection
