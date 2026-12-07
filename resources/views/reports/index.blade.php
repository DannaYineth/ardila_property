@extends('layouts.app')

@section('title', __('Reportes'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Reportes') }}</span>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Reportes Operativos') }}</h1>
            <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Indicadores consolidados de propiedades y extracciones Gemini con exportación CSV compatible con Excel.') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button :href="route('reports.export.properties', request()->query())" variant="primary" size="sm">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#C5A572] dark:text-[#0B111A]"></i>
                <span>{{ __('Exportar propiedades') }}</span>
            </x-ui.button>
            <x-ui.button :href="route('reports.export.ai', request()->query())" variant="secondary" size="sm">
                <i data-lucide="scan-text" class="w-4 h-4"></i>
                <span>{{ __('Exportar extracciones IA') }}</span>
            </x-ui.button>
        </div>
    </div>

    <nav aria-label="{{ __('Secciones de reportes') }}" class="mb-6 flex flex-wrap gap-2 text-sm">
        <a href="#report-summary" class="ui-press rounded-lg px-3 py-2 hover:bg-[var(--surface-muted)]">{{ __('Resumen de cartera') }}</a>
        <a href="#report-distribution" class="ui-press rounded-lg px-3 py-2 hover:bg-[var(--surface-muted)]">{{ __('Estados de negociación') }}</a>
        <a href="#report-properties" class="ui-press rounded-lg px-3 py-2 hover:bg-[var(--surface-muted)]">{{ __('Propiedades') }}</a>
        <a href="#report-extractions" class="ui-press rounded-lg px-3 py-2 hover:bg-[var(--surface-muted)]">{{ __('Extracciones IA') }}</a>
        <a href="{{ route('evaluations.index') }}" class="ui-press rounded-lg px-3 py-2 hover:bg-[var(--surface-muted)]">{{ __('Evaluación Académica') }}</a>
    </nav>

    <form method="GET" class="mb-7 flex flex-wrap items-end gap-3 rounded-xl bg-[var(--surface-subtle)] p-5 text-xs" aria-label="{{ __('Filtros del reporte') }}">
        <div class="w-full sm:w-auto"><label for="report-status" class="block mb-1.5 font-semibold">{{ __('Estado') }}</label><select id="report-status" name="status_id" class="ui-input min-h-11 w-full rounded-lg px-3 py-2"><option value="">{{ __('Todos los estados') }}</option>@foreach ($statuses as $status)<option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>{{ __($status->name ?? '') }}</option>@endforeach</select></div>
        <div><label for="report-from" class="block mb-1.5 font-semibold">{{ __('Desde') }}</label><input id="report-from" type="date" name="date_from" value="{{ request('date_from') }}" class="ui-input min-h-11 rounded-lg px-3 py-2"></div>
        <div><label for="report-to" class="block mb-1.5 font-semibold">{{ __('Hasta') }}</label><input id="report-to" type="date" name="date_to" value="{{ request('date_to') }}" class="ui-input min-h-11 rounded-lg px-3 py-2"></div>
        <x-ui.button type="submit" variant="primary" size="sm">{{ __('Aplicar') }}</x-ui.button>
        @if (request()->hasAny(['status_id', 'date_from', 'date_to', 'search', 'min_price', 'max_price', 'min_bedrooms']))
            <x-ui.button :href="route('reports.index')" variant="ghost" size="sm">{{ __('Limpiar filtros') }}</x-ui.button>
        @endif
        <p class="w-full leading-relaxed text-[var(--text-muted)]">{{ __('Los filtros se aplican al resumen, las tablas y las exportaciones. Las fechas corresponden al registro de cada propiedad o extracción; el estado corresponde a la propiedad vinculada.') }}</p>
    </form>

    <section id="report-summary" class="scroll-mt-24 surface-card rounded-2xl grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 divide-y xl:divide-y-0 xl:divide-x divide-[var(--border-hairline)] mb-7" aria-label="{{ __('Resumen de cartera') }}">
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Propiedades registradas') }}</div>
            <div class="text-2xl font-bold tabular-nums mt-1">{{ $summary['total_properties'] }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Precio promedio (USD)') }}</div>
            <div class="text-2xl font-bold tabular-nums mt-1">${{ number_format($summary['avg_listing_price'], 2) }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('ARV promedio (USD)') }}</div>
            <div class="text-2xl font-bold tabular-nums text-[var(--accent-emerald)] mt-1">${{ number_format($summary['avg_arv'], 2) }}</div>
        </div>
        <div class="p-5">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Extracciones confirmadas') }}</div>
            <div class="text-2xl font-bold tabular-nums mt-1">{{ $summary['ai_confirmed'] }} / {{ $summary['ai_total'] }}</div>
        </div>
    </section>

    <section class="flex flex-wrap gap-x-8 gap-y-3 mb-7 text-sm text-[var(--text-muted)]" aria-label="{{ __('Métricas de inteligencia artificial') }}">
        <p>{{ __('Extracciones reales') }} <strong>{{ $summary['ai_real'] }}</strong></p>
        <p>{{ __('Simuladas') }} <strong>{{ $summary['ai_simulated'] }}</strong></p>
        <p>{{ __('Pendientes') }} <strong>{{ $summary['ai_pending'] }}</strong></p>
        <p>{{ __('Descartadas') }} <strong>{{ $summary['ai_discarded'] }}</strong></p>
        <p>{{ __('Fallidas') }} <strong>{{ $summary['ai_failed'] }}</strong></p>
        <p>{{ __('Respuesta real promedio') }} <strong>{{ $summary['ai_real_avg_latency_ms'] === null ? __('Sin mediciones') : $summary['ai_real_avg_latency_ms'].' ms' }}</strong></p>
        <p class="w-full text-xs">{{ __('Las confirmaciones indican revisión humana, no exactitud académica.') }} {{ __('El ARV es una estimación del analista.') }}</p>
    </section>

    <section class="surface-card rounded-2xl p-5 sm:p-6 mb-7" aria-labelledby="report-distribution">
        <h2 id="report-distribution" class="scroll-mt-24 text-sm font-semibold mb-4">{{ __('Distribución de estados') }}</h2>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3">
            @foreach ($statuses as $status)
                @php($count = (int) ($statusDistribution[$status->id] ?? 0))
                <li>
                    <div class="flex justify-between text-xs mb-1.5"><span>{{ __($status->name) }}</span><span class="tabular-nums">{{ $count }} / {{ $summary['total_properties'] }}</span></div>
                    <div class="h-1.5 rounded-full bg-[var(--surface-muted)]" aria-hidden="true"><div class="h-full rounded-full bg-[var(--accent-emerald)]" style="width: {{ $summary['total_properties'] > 0 ? ($count / $summary['total_properties']) * 100 : 0 }}%"></div></div>
                </li>
            @endforeach
        </ul>
    </section>
    <!-- Properties Report -->
    <section id="report-properties" class="scroll-mt-24 surface-card rounded-2xl overflow-hidden mb-7">
        <div class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Propiedades registradas') }}</h2>
            <span class="text-xs tabular-nums text-[var(--text-muted)]">{{ $properties->total() }} {{ __('registros') }}</span>
        </div>
        <div class="overflow-x-auto" tabindex="0" role="region" aria-label="{{ __('Propiedades registradas') }}">
            <table class="w-full text-xs text-left">
                <caption class="sr-only">{{ __('Propiedades registradas') }} · USD</caption>
                <thead class="text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">{{ __('Dirección') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Precio') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Oferta') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">ARV</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Estado') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-center">{{ __('Comps') }}</th>
                        <th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Fecha') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($properties as $p)
                        <tr class="hover:bg-[var(--surface-subtle)]">
                            <td class="px-6 py-3 font-semibold text-[var(--text-primary)]">{{ $p->address }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">${{ number_format((float)$p->listing_price, 2) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $p->offer_price !== null ? '$'.number_format((float)$p->offer_price, 2) : '—' }}</td>
                            <td class="px-4 py-3 text-right tabular-nums text-[var(--accent-emerald)]">{{ $p->arv !== null ? '$'.number_format((float)$p->arv, 2) : '—' }}</td>
                            <td class="px-4 py-3">{{ __($p->negotiationStatus?->name ?? '') }}</td>
                            <td class="px-4 py-3 text-center tabular-nums">{{ $p->comparables_count }}</td>
                            <td class="px-6 py-3 text-right text-[var(--text-muted)]">{{ $p->created_at?->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><x-ui.empty-state icon="file-spreadsheet" title="{{ __('Sin registros') }}" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $properties->links() }}</div>
    </section>

    <!-- AI Extractions Report -->
    <section id="report-extractions" class="scroll-mt-24 surface-card rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)]">
            <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Registro de extracciones IA') }}</h2>
        </div>
        <div class="overflow-x-auto" tabindex="0" role="region" aria-label="{{ __('Registro de extracciones IA') }}">
            <table class="w-full text-xs text-left">
                <caption class="sr-only">{{ __('Registro de extracciones IA') }}</caption>
                <thead class="text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">{{ __('Propiedad') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Proveedor / Modelo') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Modo') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Estado') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Latencia') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Analista') }}</th>
                        <th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Fecha') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($extractions as $e)
                        <tr class="hover:bg-[var(--surface-subtle)]">
                            <td class="px-6 py-3 font-medium">{{ $e->property?->address ?? __('En borrador') }}</td>
                            <td class="px-4 py-3">{{ strtoupper($e->provider) }} · {{ $e->model }}</td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$e->is_simulated ? 'gold' : 'emerald'" :dot="false">{{ __($e->is_simulated ? 'Simulado' : 'Real') }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3">{{ __(['pending_review' => 'Pendiente de revisión', 'confirmed' => 'Confirmada', 'failed' => 'Fallida', 'discarded' => 'Descartada'][$e->status] ?? 'Sin estado') }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $e->latency_ms ?? '—' }} ms</td>
                            <td class="px-4 py-3">{{ $e->user?->name }}</td>
                            <td class="px-6 py-3 text-right text-[var(--text-muted)]">{{ $e->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><x-ui.empty-state icon="scan-text" title="{{ __('Sin extracciones registradas') }}" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $extractions->links() }}</div>
    </section>
@endsection
