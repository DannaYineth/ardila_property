@extends('layouts.app')

@section('title', __('Dashboard'))

@section('breadcrumbs')
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Dashboard') }}</span>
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
    @endphp

    <section class="relative mb-7 overflow-hidden rounded-2xl bg-[#101C2C] text-white" aria-label="{{ __('Portafolio On Market') }}">
        <img src="{{ asset('assets/images/dashboard/minneapolis-01.webp') }}" width="1920" height="1280" alt="" aria-hidden="true" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-center dark:hidden">
        <img src="{{ asset('assets/images/dashboard/minneapolis-02.webp') }}" width="1920" height="1282" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 hidden h-full w-full object-cover object-center dark:block">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B111A]/95 via-[#101C2C]/65 to-[#101C2C]/30"></div>
        <div class="relative flex min-h-52 flex-col justify-end gap-5 p-6 sm:min-h-56 sm:flex-row sm:items-end sm:justify-between lg:p-8">
            <div><h1 class="font-editorial text-4xl leading-tight text-white">{{ __('Portafolio On Market') }}</h1><p class="mt-3 text-sm text-[#E2E8F0]">Minneapolis, Minnesota · {{ __('Panel Operativo Inmobiliario') }}</p><p class="mt-1 text-sm text-[#CBD5E1]">{{ __('Cartera, negociación y revisión humana en un mismo lugar.') }}</p></div>
            <x-ui.button :href="route('properties.create')" variant="secondary" class="shrink-0 self-start sm:self-auto"><i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>{{ __('Nueva Propiedad') }}</x-ui.button>
        </div>
        <p class="relative px-6 pb-3 text-xs text-[#CBD5E1] lg:px-8"><span class="dark:hidden">Minneapolis · <a href="https://www.pexels.com/photo/mississippi-river-beside-the-city-5770583/" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4">Mick Haupt / Pexels</a></span><span class="hidden dark:inline">Minneapolis · <a href="https://www.pexels.com/photo/a-city-skyline-during-night-time-11032963/" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4">Josh Hild / Pexels</a></span></p>
    </section>

    <!-- Elevated Midnight Navy Capital Strip (Desktop & Compact 2x2 Mobile) -->
    <section class="rounded-2xl bg-[#101C2C] dark:bg-[#111B29] border border-white/[0.08] text-white p-6 lg:p-7 mb-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-5 lg:border-r lg:border-white/10 lg:pr-6">
            <div class="text-xs text-[#94A3B8]">{{ __('Volumen ARV en cartera activa') }}</div>
            <div class="mt-1.5 text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums text-white">
                ${{ number_format($totalArv, 2) }}<span class="text-sm text-[#94A3B8] font-normal"> USD</span>
            </div>
            <p class="mt-2 text-xs text-[#CBD5E1]">{{ __('Estimaciones del analista. No es una valoración de IA.') }}</p>
            <div class="mt-2 text-xs text-[#2DD4BF] font-medium tabular-nums">
                {{ $analyzedCount }} {{ __('analizadas') }} · {{ $negotiatingCount }} {{ __('en negociación activa') }}
            </div>
        </div>

        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
            <div class="rounded-xl bg-white/[0.04] sm:bg-transparent p-3 sm:p-0">
                <div class="text-xs text-[#94A3B8]">{{ __('Cartera activa') }}</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $activeProperties }}</div>
                <div class="text-xs text-[#C5A572] mt-0.5">{{ $totalProperties }} {{ __('en total') }}</div>
            </div>
            <div class="rounded-xl bg-white/[0.04] sm:bg-transparent p-3 sm:p-0">
                <div class="text-xs text-[#94A3B8]">{{ __('En Negociación') }}</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $negotiatingCount }}</div>
                <div class="text-xs text-[#94A3B8] mt-0.5">{{ __('En curso') }}</div>
            </div>
            <div class="rounded-xl bg-white/[0.04] sm:bg-transparent p-3 sm:p-0">
                <div class="text-xs text-[#94A3B8]">{{ __('Propiedades Comparables') }}</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $totalComparables }}</div>
                <div class="text-xs text-[#94A3B8] mt-0.5">{{ __('Vinculadas') }}</div>
            </div>
            <div class="rounded-xl bg-white/[0.04] sm:bg-transparent p-3 sm:p-0">
                <div class="text-xs text-[#94A3B8]">{{ __('Extracciones IA') }}</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $aiRealTotal }}</div>
                <div class="text-xs text-[#2DD4BF] mt-0.5 tabular-nums">{{ $aiSimulatedTotal }} {{ __('simuladas, aparte') }}</div>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-[var(--text-muted)] mb-7" aria-label="{{ __('Estados de cartera') }}">
        <span>{{ __('Cerradas') }} <strong class="tabular-nums text-[var(--text-primary)]">{{ $closedProperties }}</strong></span>
        <span>{{ __('Descartadas') }} <strong class="tabular-nums text-[var(--text-primary)]">{{ $discardedProperties }}</strong></span>
        <span>{{ __('Archivadas') }} <strong class="tabular-nums text-[var(--text-primary)]">{{ $archivedProperties }}</strong></span>
    </div>
    <!-- Charts & Refined Pipeline -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-7">
        <x-ui.card class="lg:col-span-7 min-w-0">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Flujo de negociación por etapa') }}</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ __('Propiedades registradas por etapa') }}</p>
                </div>
                <span class="text-xs font-medium text-[var(--text-muted)] tabular-nums">{{ $registeredProperties }} {{ __('inmuebles') }}</span>
            </div>
            <div class="h-64 relative min-w-0">
                <canvas id="statusChart" role="img" aria-label="{{ __('Propiedades por estado de negociación') }}"></canvas>
            </div>
            <details class="mt-3 text-xs text-[var(--text-muted)]"><summary>{{ __('Ver datos del gráfico') }}</summary><ul class="mt-2 space-y-1">@foreach ($statusesWithCounts as $status)<li>{{ __($status->name) }}: {{ $status->properties_count }}</li>@endforeach</ul></details>
        </x-ui.card>

        <x-ui.card class="lg:col-span-5 min-w-0">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Extracciones reales') }}</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ __('Respuesta real promedio') }}: {{ $aiAvgLatency === null ? __('Sin mediciones') : $aiAvgLatency.' ms' }}</p>
                </div>
                <span class="text-xs font-semibold text-[var(--accent-emerald)] tabular-nums">{{ $aiRealConfirmed }}/{{ $aiRealTotal }}</span>
            </div>
            <div class="h-48 flex items-center justify-center">
                <canvas id="aiChart" role="img" aria-label="{{ __('Estados de extracciones reales') }}"></canvas>
            </div>
            <ul class="mt-4 grid grid-cols-2 gap-2 text-xs text-[var(--text-muted)]">@foreach ($aiChartData['labels'] as $index => $label)<li>{{ $label }}: <strong>{{ $aiChartData['counts'][$index] }}</strong></li>@endforeach</ul>
        </x-ui.card>
    </div>

    <p class="text-xs text-[var(--text-muted)] -mt-3 mb-7">{{ __('Proveedores reales registrados') }}: {{ implode(', ', $aiProviders) ?: __('Sin registros') }}. {{ __('Las confirmaciones indican revisión humana, no exactitud académica.') }}</p>
    <!-- Priority Listings + Human-Readable Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 surface-card rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Registros Recientes') }}</h2>
                <a href="{{ route('properties.index') }}" class="text-xs font-semibold text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline transition-colors">
                    {{ __('Ver portafolio completo') }}
                </a>
            </div>
            <div class="overflow-x-auto hidden md:block">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-[var(--text-muted)] border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)]">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">{{ __('Propiedad') }}</th>
                            <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Precio (USD)') }}</th>
                            <th scope="col" class="px-4 py-3 font-medium text-right">ARV</th>
                            <th scope="col" class="px-4 py-3 font-medium">{{ __('Etapa') }}</th>
                            <th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Comps') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-hairline)]">
                        @forelse ($recentProperties as $prop)
                            @php($tone = $statusToneMap[$prop->negotiationStatus?->slug ?? ''] ?? 'neutral')
                            <tr class="hover:bg-[var(--surface-subtle)] transition-colors">
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('properties.show', $prop) }}" class="font-semibold text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline transition-colors">
                                        {{ $prop->address }}
                                    </a>
                                    <div class="text-xs text-[var(--text-muted)]">{{ $prop->city }}, {{ $prop->state }} {{ $prop->zip_code }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold tabular-nums">${{ number_format((float)$prop->listing_price, 0) }}</td>
                                <td class="px-4 py-3.5 text-right tabular-nums text-[var(--text-muted)]">
                                    {{ $prop->arv !== null ? '$'.number_format((float)$prop->arv, 0) : '—' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-ui.badge :tone="$tone">{{ __($prop->negotiationStatus?->name ?? '') }}</x-ui.badge>
                                </td>
                                <td class="px-6 py-3.5 text-right tabular-nums text-xs text-[var(--text-muted)]">{{ $prop->comparables_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-ui.empty-state icon="building-2" title="{{ __('Sin propiedades registradas') }}" description="{{ __('Comienza registrando una propiedad On Market en Minneapolis.') }}" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="md:hidden divide-y divide-[var(--border-hairline)]">
                @foreach ($recentProperties as $prop)
                    <a href="{{ route('properties.show', $prop) }}" class="block p-4">
                        <span class="block text-sm font-semibold">{{ $prop->address }}</span>
                        <span class="text-xs text-[var(--text-muted)]">{{ __($prop->negotiationStatus?->name ?? '') }}</span>
                        <span class="flex justify-between mt-2 text-sm tabular-nums"><span>${{ number_format((float) $prop->listing_price) }}</span><span>{{ __('Ver propiedad') }} →</span></span>
                    </a>
                @endforeach
            </div>
        </div>

        <x-ui.card class="lg:col-span-4" padding="p-0">
            <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Actividad Reciente') }}</h2>
                @can('view-audit-logs')
                    <a href="{{ route('audit.index') }}" class="text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text-primary)]">{{ __('Ver auditoría') }}</a>
                @endcan
            </div>
            <div class="divide-y divide-[var(--border-hairline)] px-6 max-h-96 overflow-y-auto">
                @forelse ($recentActivity as $log)
                    <div class="py-3.5 text-xs">
                        <div class="text-[var(--text-primary)] leading-snug">
                            <span class="font-semibold">{{ $log->user?->name ?? 'Sistema' }}</span>
                            · {{ $log->action_label }}@if ($activityProviders[$log->id] ?? null) · {{ $activityProviders[$log->id] }}@endif
                        </div>
                        <div class="text-xs text-[var(--text-muted)] mt-1">{{ $log->created_at?->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-[var(--text-muted)]">{{ __('Sin movimientos recientes.') }}</div>
                @endforelse
            </div>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const statusData = @json($statusChartData);
    const aiData = @json($aiChartData);

    const buildCharts = () => {
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#94A3B8' : '#64748B';
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : '#F0EFEA';

        // Editorial cohesive palette (Midnight Navy, Champagne Gold, Emerald — NO rainbow colors)
        const palette = statusData.labels.map((label) => {
            const l = label.toLowerCase();
            if (l.includes('cerrada')) return '#168575';
            if (l.includes('oferta') || l.includes('negociaci')) return '#C5A572';
            if (l.includes('descart')) return isDark ? '#475569' : '#94A3B8';
            return isDark ? '#334E6E' : '#101C2C';
        });

        const statusCtx = document.getElementById('statusChart');
        if (statusCtx && window.Chart) {
            if (window._ardilaStatusChart) window._ardilaStatusChart.destroy();
            window._ardilaStatusChart = new window.Chart(statusCtx, {
                type: 'bar',
                data: {
                    labels: statusData.labels,
                    datasets: [{
                        label: 'Propiedades',
                        data: statusData.counts,
                        backgroundColor: palette,
                        borderRadius: 6,
                        maxBarThickness: 36,
                    }]
                },
                options: {
                    animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 180 },
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    indexAxis: 'y',
                    scales: {
                        x: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: textColor } },
                        y: { grid: { display: false }, ticks: { color: textColor, font: { size: 12 } } }
                    }
                }
            });
        }

        const aiCtx = document.getElementById('aiChart');
        if (aiCtx && window.Chart) {
            if (window._ardilaAiChart) window._ardilaAiChart.destroy();
            window._ardilaAiChart = new window.Chart(aiCtx, {
                type: 'doughnut',
                data: {
                    labels: aiData.labels,
                    datasets: [{
                        data: aiData.counts,
                        backgroundColor: ['#168575', '#C5A572', '#B91C1C', isDark ? '#334155' : '#CBD5E1'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 180 },
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: textColor, boxWidth: 10, padding: 14, font: { size: 11 } }
                        }
                    }
                }
            });
        }
    };

    buildCharts();
    window.addEventListener('ardila-theme-changed', buildCharts);
});
</script>
@endpush
