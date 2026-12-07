@extends('layouts.app')

@section('title', $session->title)

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <a href="{{ route('evaluations.index') }}" class="hover:text-[var(--text-primary)]">{{ __('Evaluación Académica') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ $session->title }}</span>
@endsection

@section('content')
    @php
        $casesByCode = $session->results->groupBy('reference_case_code');
        $pairedCases = $casesByCode->filter(fn ($results) => $results->pluck('method')->unique()->count() === 2)->count();
        $caseCount = $casesByCode->count();
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ $session->title }}</h1>
            <p class="text-sm text-[var(--text-muted)] mt-2">{{ $session->description }}</p>
        </div>
        @if ($session->status !== 'completed')
            <form method="POST" action="{{ route('evaluations.complete', $session) }}">
                @csrf
                @method('PATCH')
                <x-ui.button type="submit" variant="emerald" size="sm">{{ __('Marcar sesión como completada') }}</x-ui.button>
            </form>
        @endif
    </div>

    <section class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-subtle)] p-5" aria-label="{{ __('Progreso de registro') }}">
        <div><h2 class="text-sm font-semibold">{{ __('Casos con ambas mediciones') }}</h2><p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('Un caso se identifica por su código; cada método es una medición distinta.') }}</p></div>
        <div class="flex items-center gap-3"><progress class="h-2 w-32 accent-[var(--accent-emerald)]" value="{{ $pairedCases }}" max="{{ max(1, $caseCount) }}" aria-label="{{ __('Casos con medición manual y asistida') }}"></progress><span class="text-sm font-semibold tabular-nums">{{ $pairedCases }} / {{ $caseCount }}</span></div>
    </section>
    @if ($session->results->isEmpty())
        <p class="mb-6 text-sm leading-relaxed text-[var(--text-muted)]">{{ __('Sin resultados disponibles. Registra un caso manual y otro asistido con el mismo código, usando una referencia verificada. Los indicadores aparecerán cuando existan mediciones suficientes.') }}</p>
    @endif

    <section class="surface-card rounded-2xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[var(--border-hairline)] mb-7">
        <div class="p-6">
            <div class="text-xs text-[var(--text-muted)]">{{ __('% Campos correctamente extraídos (E_IA)') }}</div>
            <div class="text-3xl font-bold tabular-nums mt-1.5">{{ $metrics['extraction_accuracy_pct'] !== null ? $metrics['extraction_accuracy_pct'].'%' : __('Sin medición') }}</div>
            <div class="text-xs text-[var(--text-muted)] mt-1 tabular-nums">{{ $metrics['fields_correct_ai'] }} / {{ $metrics['fields_evaluated_ai'] }} {{ __('campos correctos') }} · {{ $metrics['analyst_corrections_ai'] }} {{ __('correcciones') }}</div>
            <div class="text-xs text-[var(--text-muted)] mt-1 tabular-nums">{{ __('Incorrectos') }}: {{ $metrics['fields_incorrect_ai'] }} · {{ __('Omitidos') }}: {{ $metrics['fields_omitted_ai'] }}</div>
        </div>
        <div class="p-6">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Reducción porcentual de tiempo (R_T)') }}</div>
            <div class="text-3xl font-bold tabular-nums text-[var(--text-primary)] mt-1.5">{{ $metrics['time_reduction_pct'] !== null ? $metrics['time_reduction_pct'].'%' : __('Sin medición') }}</div>
            <div class="text-xs text-[var(--text-muted)] mt-1 tabular-nums">{{ __('Manual') }}: {{ $metrics['avg_time_manual_sec'] ?? '—' }}s · {{ __('Asistido por IA') }}: {{ $metrics['avg_time_ai_sec'] ?? '—' }}s</div>
        </div>
        <div class="p-6">
            <div class="text-xs text-[var(--text-muted)]">{{ __('Reducción porcentual de errores (R_E)') }}</div>
            <div class="text-3xl font-bold tabular-nums text-[var(--text-primary)] mt-1.5">{{ $metrics['error_reduction_pct'] !== null ? $metrics['error_reduction_pct'].'%' : __('Sin medición') }}</div>
            <div class="text-xs text-[var(--text-muted)] mt-1 tabular-nums">{{ __('Manual') }}: {{ $metrics['total_errors_manual'] }} · {{ __('Asistido por IA') }}: {{ $metrics['total_errors_ai'] }}</div>
        </div>
    </section>

    <details class="mb-7 rounded-xl border border-[var(--border-hairline)] p-5 text-sm">
        <summary class="font-semibold">{{ __('Cómo se calculan estos resultados') }}</summary>
        <dl class="mt-4 space-y-3 text-xs leading-relaxed text-[var(--text-secondary)]">
            <div><dt class="font-semibold">E_IA</dt><dd>{{ __('Campos correctos del método asistido / campos evaluados del método asistido × 100.') }}</dd></div>
            <div><dt class="font-semibold">R_T</dt><dd>{{ __('(Tiempo promedio manual − tiempo promedio asistido) / tiempo promedio manual × 100.') }}</dd></div>
            <div><dt class="font-semibold">R_E</dt><dd>{{ __('(Total de errores manuales − total de errores asistidos) / total de errores manuales × 100.') }}</dd></div>
        </dl>
        <p class="mt-4 text-xs leading-relaxed text-[var(--text-muted)]">{{ __('Los indicadores utilizan todas las mediciones de la sesión. Compara el mismo conjunto de casos en ambos métodos. Sin datos suficientes o con denominador cero se muestra Sin medición; un resultado negativo indica un aumento.') }}</p>
    </details>

    @if ($session->status !== 'completed')
    <x-ui.card class="mb-7">
        <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-4">{{ __('Registrar medición real') }}</h2>
        <p class="mb-4 text-xs leading-relaxed text-[var(--text-muted)]">{{ __('El código y el método identifican una medición. Guardar de nuevo la misma combinación actualiza sus valores. Correctos + incorrectos + omitidos debe ser igual a campos evaluados.') }}</p>
        <form method="POST" action="{{ route('evaluations.results.store', $session) }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <label for="evaluations-show-reference-case-code" class="block text-xs font-semibold mb-1.5">{{ __('Código de caso *') }}</label>
                    <input id="evaluations-show-reference-case-code" type="text" name="reference_case_code" value="{{ old('reference_case_code') }}" required placeholder="{{ __('MPLS-001') }}" class="ui-input w-full rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="evaluations-show-method" class="block text-xs font-semibold mb-1.5">{{ __('Método *') }}</label>
                    <select id="evaluations-show-method" name="method" required class="ui-input w-full rounded-lg px-3 py-2">
                        <option value="manual" @selected(old('method') === 'manual')>{{ __('Manual') }}</option>
                        <option value="ai_assisted" @selected(old('method') === 'ai_assisted')>{{ __('Asistido por IA') }}</option>
                    </select>
                </div>
                <div>
                    <label for="evaluations-show-duration-seconds" class="block text-xs font-semibold mb-1.5">{{ __('Tiempo (segundos) *') }}</label>
                    <input id="evaluations-show-duration-seconds" type="number" name="duration_seconds" min="1" value="{{ old('duration_seconds') }}" required class="ui-input w-full rounded-lg px-3 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluations-show-fields-evaluated" class="block text-xs font-semibold mb-1.5">{{ __('Campos evaluados *') }}</label>
                    <input id="evaluations-show-fields-evaluated" type="number" name="fields_evaluated" min="1" value="{{ old('fields_evaluated', 6) }}" required class="ui-input w-full rounded-lg px-3 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluations-show-fields-correct" class="block text-xs font-semibold mb-1.5">{{ __('Correctos *') }}</label>
                    <input id="evaluations-show-fields-correct" type="number" name="fields_correct" min="0" value="{{ old('fields_correct') }}" required class="ui-input w-full rounded-lg px-3 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluations-show-fields-incorrect" class="block text-xs font-semibold mb-1.5">{{ __('Incorrectos *') }}</label>
                    <input id="evaluations-show-fields-incorrect" type="number" name="fields_incorrect" min="0" value="{{ old('fields_incorrect') }}" required class="ui-input w-full rounded-lg px-3 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluations-show-fields-omitted" class="block text-xs font-semibold mb-1.5">{{ __('Omitidos *') }}</label>
                    <input id="evaluations-show-fields-omitted" type="number" name="fields_omitted" min="0" value="{{ old('fields_omitted') }}" required class="ui-input w-full rounded-lg px-3 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluation-corrections" class="block text-xs font-semibold mb-1.5">{{ __('Correcciones del analista') }}</label>
                    <input id="evaluation-corrections" type="number" name="analyst_corrections" min="0" value="{{ old('analyst_corrections') }}" class="ui-input w-full rounded-lg px-2.5 py-2 tabular-nums">
                </div>
                <div>
                    <label for="evaluation-total-errors" class="block text-xs font-semibold mb-1.5">{{ __('Total de errores') }} *</label>
                    <input id="evaluation-total-errors" type="number" name="total_errors" min="0" value="{{ old('total_errors') }}" required class="ui-input w-full rounded-lg px-2.5 py-2 tabular-nums">
                </div>
            </div>
            <div>
                <label for="evaluation-notes" class="block text-xs font-semibold mb-1.5">{{ __('Notas de la medición') }}</label>
                <textarea id="evaluation-notes" name="notes" maxlength="2000" rows="3" class="ui-input w-full rounded-lg px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>
            <div class="flex justify-end">
                <x-ui.button type="submit" variant="primary" size="sm">{{ __('Guardar medición') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    @else
        <p role="status" class="mb-7 rounded-xl bg-[var(--surface-muted)] p-5 text-sm">{{ __('La sesión está completada y no admite nuevas mediciones.') }}</p>
    @endif

    <section class="surface-card rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)]">
            <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Mediciones registradas') }}</h2>
        </div>
        <div class="overflow-x-auto" tabindex="0" role="region" aria-label="{{ __('Mediciones registradas') }}">
            <table class="w-full text-xs text-left">
                <caption class="sr-only">{{ __('Mediciones por caso y método; tiempos en segundos y conteos registrados por el evaluador.') }}</caption>
                <thead class="text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">{{ __('Caso') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium">{{ __('Método') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-right">{{ __('Tiempo') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-center">{{ __('Eval / Corr / Inc / Omit') }}</th>
                        <th scope="col" class="px-4 py-3 font-medium text-center">{{ __('Correcciones') }}</th>
                        <th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Errores') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($session->results as $r)
                        <tr>
                            <td class="px-6 py-3 font-semibold">
                                {{ $r->reference_case_code }}
                                @if ($r->notes)
                                    <details class="mt-2 max-w-xs font-normal"><summary class="cursor-pointer text-[var(--text-muted)]">{{ __('Notas de la medición') }}</summary><p class="mt-2 whitespace-pre-wrap break-words leading-relaxed">{{ $r->notes }}</p></details>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$r->method === 'ai_assisted' ? 'emerald' : 'neutral'" :dot="false">
                                    {{ $r->method === 'ai_assisted' ? __('Asistido por IA') : __('Manual') }}
                                </x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $r->duration_seconds }} s</td>
                            <td class="px-4 py-3 text-center tabular-nums">{{ $r->fields_evaluated }} / {{ $r->fields_correct }} / {{ $r->fields_incorrect }} / {{ $r->fields_omitted }}</td>
                            <td class="px-4 py-3 text-center tabular-nums">{{ $r->analyst_corrections }}</td>
                            <td class="px-6 py-3 text-right tabular-nums font-semibold">{{ $r->total_errors }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="clipboard-list" :title="__('Sin mediciones registradas')" :description="__('Ingresa los tiempos y conteos de cada caso de referencia.')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
