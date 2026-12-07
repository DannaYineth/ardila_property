@extends('layouts.app')

@section('title', __('Evaluación Académica'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Evaluación Académica') }}</span>
@endsection

@section('content')
    @php($measurementCount = $sessions->sum('results_count'))
    <div class="mb-7">
        <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Evaluación Académica') }}</h1>
        <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Medición empírica controlada entre el registro manual y el flujo asistido por Google Gemini.') }}</p>
    </div>

    <section class="mb-7 grid grid-cols-2 lg:grid-cols-4 gap-5 border-y border-[var(--border-hairline)] py-5" aria-label="{{ __('Resumen de evaluaciones') }}">
        <div><p class="text-xs text-[var(--text-muted)]">{{ __('Sesiones registradas') }}</p><p class="mt-1 text-2xl font-semibold tabular-nums">{{ $sessions->count() }}</p></div>
        <div><p class="text-xs text-[var(--text-muted)]">{{ __('En curso') }}</p><p class="mt-1 text-2xl font-semibold tabular-nums">{{ $sessions->where('status', 'in_progress')->count() }}</p></div>
        <div><p class="text-xs text-[var(--text-muted)]">{{ __('Completadas') }}</p><p class="mt-1 text-2xl font-semibold tabular-nums">{{ $sessions->where('status', 'completed')->count() }}</p></div>
        <div><p class="text-xs text-[var(--text-muted)]">{{ __('Mediciones registradas') }}</p><p class="mt-1 text-2xl font-semibold tabular-nums">{{ $measurementCount }}</p></div>
    </section>

    <details class="mb-7 rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-subtle)] p-5" @if ($measurementCount === 0) open @endif>
        <summary class="cursor-pointer text-sm font-semibold">{{ __('Cómo comenzar una evaluación · Objetivo específico 4') }}</summary>
        <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm leading-relaxed text-[var(--text-secondary)]">
            <li>{{ __('Prepara descripciones de prueba y verifica manualmente sus seis atributos físicos de referencia.') }}</li>
            <li>{{ __('Crea una sesión y usa el mismo código de caso para registrar el método manual y el asistido por IA.') }}</li>
            <li>{{ __('Cronometra cada registro y cuenta campos correctos, incorrectos y omitidos contra la referencia.') }}</li>
            <li>{{ __('Revisa los resultados disponibles antes de completar la sesión. Confirmación humana no equivale a exactitud.') }}</li>
        </ol>
    </details>

    <x-ui.card class="mb-7">
        <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-4">{{ __('Nueva sesión de evaluación comparativa') }}</h2>
        <form method="POST" action="{{ route('evaluations.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="md:col-span-4">
                <label for="evaluations-index-title" class="block text-xs font-semibold mb-1.5">{{ __('Título de la sesión *') }}</label>
                <input id="evaluations-index-title" type="text" name="title" value="{{ old('title') }}" required maxlength="150" placeholder="{{ __('Ej. Lote 1 · Minneapolis') }}" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-6">
                <label for="evaluations-index-description" class="block text-xs font-semibold mb-1.5">{{ __('Protocolo y descripción') }}</label>
                <textarea id="evaluations-index-description" name="description" rows="3" maxlength="2000" aria-describedby="evaluation-protocol-help" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
                <p id="evaluation-protocol-help" class="mt-1.5 text-xs leading-relaxed text-[var(--text-muted)]">{{ __('Describe la fuente de referencia, los seis atributos, el criterio de corrección y cómo medirás el tiempo. No incluyas datos personales.') }}</p>
            </div>
            <div class="md:col-span-2">
                <x-ui.button type="submit" variant="primary" class="w-full">{{ __('Crear sesión') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($sessions as $session)
            <x-ui.card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <a href="{{ route('evaluations.show', $session) }}" class="text-base font-semibold text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline transition-colors">
                            {{ $session->title }}
                        </a>
                        <x-ui.badge :tone="$session->status === 'completed' ? 'emerald' : 'gold'">{{ __(['in_progress' => 'En curso', 'completed' => 'Completada'][$session->status] ?? 'Estado desconocido') }}</x-ui.badge>
                    </div>
                    <p class="text-xs text-[var(--text-muted)] mb-5">{{ $session->description }}</p>

                    <div class="grid grid-cols-3 gap-3 rounded-xl bg-[var(--surface-subtle)] border border-[var(--border-hairline)] p-4 text-center text-xs">
                        <div>
                            <div class="text-[var(--text-muted)]">{{ __('Exactitud IA') }}</div>
                            <div class="text-base font-bold tabular-nums mt-1">{{ $session->metrics['extraction_accuracy_pct'] !== null ? $session->metrics['extraction_accuracy_pct'].'%' : __('Sin medición') }}</div>
                        </div>
                        <div>
                            <div class="text-[var(--text-muted)]">{{ __('Reducción tiempo') }}</div>
                            <div class="text-base font-bold tabular-nums text-[var(--accent-emerald)] mt-1">{{ $session->metrics['time_reduction_pct'] !== null ? $session->metrics['time_reduction_pct'].'%' : __('Sin medición') }}</div>
                        </div>
                        <div>
                            <div class="text-[var(--text-muted)]">{{ __('Reducción errores') }}</div>
                            <div class="text-base font-bold tabular-nums text-[var(--text-secondary)] mt-1">{{ $session->metrics['error_reduction_pct'] !== null ? $session->metrics['error_reduction_pct'].'%' : __('Sin medición') }}</div>
                        </div>
                    </div>
                </div>

                @if ($session->results_count === 0)
                    <p class="mt-4 text-sm text-[var(--text-muted)]">{{ __('Aún no hay mediciones. Abre esta sesión para registrar el primer caso de referencia.') }}</p>
                @else
                    <p class="mt-4 text-xs text-[var(--text-muted)] tabular-nums">{{ __('Mediciones por método') }}: {{ __('Manual') }} {{ $session->metrics['manual_cases'] }} / {{ __('Asistido por IA') }} {{ $session->metrics['ai_cases'] }}</p>
                @endif

                <div class="mt-5 pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs text-[var(--text-muted)]">
                    <span class="tabular-nums">{{ $session->results_count }} {{ __('mediciones registradas') }}</span>
                    <a href="{{ route('evaluations.show', $session) }}" class="font-semibold text-[var(--text-primary)] hover:text-[var(--text-primary)] hover:underline">{{ __('Abrir sesión') }}</a>
                </div>
            </x-ui.card>
        @empty
            <div class="md:col-span-2 surface-card rounded-2xl">
                <x-ui.empty-state icon="flask-conical" :title="__('Sin sesiones creadas')" :description="__('Crea la primera sesión para comparar el registro manual frente al asistido por Gemini.')" />
            </div>
        @endforelse
    </div>
@endsection
