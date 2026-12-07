@extends('layouts.app')

@section('title', __('Auditoría'))

@section('breadcrumbs')
    <a href="{{ route('dashboard') }}" class="hover:text-[var(--text-primary)]">{{ __('Dashboard') }}</a>
    <span aria-hidden="true" class="text-[var(--text-muted)]">/</span>
    <span class="text-[var(--text-primary)] font-semibold">{{ __('Auditoría') }}</span>
@endsection

@section('content')
    <div class="mb-7">
        <h1 class="font-editorial text-4xl text-[var(--text-primary)] leading-none">{{ __('Bitácora de auditoría') }}</h1>
        <p class="text-sm text-[var(--text-muted)] mt-2">{{ __('Registro inmutable de cambios y accesos. Los detalles técnicos están disponibles para administradores.') }}</p>
    </div>

    <section class="surface-card rounded-2xl overflow-hidden">
        <form method="GET" class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] flex flex-wrap items-end gap-3 text-xs">
            <div class="w-full sm:w-auto">
                <label for="audit-event" class="block mb-1.5 font-medium">{{ __('Evento') }}</label>
                <select id="audit-event" name="action" class="ui-input min-h-11 w-full rounded-lg px-3 py-2 sm:w-64">
                    <option value="">{{ __('Todos los eventos') }}</option>
                    @foreach (\App\Models\AuditLog::ACTION_LABELS as $action => $label)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label for="audit-user" class="block mb-1.5 font-medium">{{ __('Usuario') }}</label>
                <select id="audit-user" name="user_id" class="ui-input min-h-11 w-full rounded-lg px-3 py-2">
                    <option value="">{{ __('Todos los usuarios') }}</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-ui.button type="submit" variant="primary" size="sm">{{ __('Filtrar') }}</x-ui.button>
            <a href="{{ route('audit.index') }}" class="inline-flex min-h-11 items-center px-2 text-[var(--text-muted)] hover:text-[var(--text-primary)]">{{ __('Limpiar') }}</a>
        </form>

        <div class="overflow-x-auto" tabindex="0" role="region" aria-label="{{ __('Auditoría') }}">
            <table class="responsive-records w-full text-sm text-left" role="table">
                <caption class="sr-only">{{ __('Historial de actividad de la plataforma') }}</caption>
                <thead class="text-xs text-[var(--text-muted)] border-b border-[var(--border-hairline)]">
                    <tr><th scope="col" class="px-6 py-3 font-medium">{{ __('Fecha') }}</th><th scope="col" class="px-4 py-3 font-medium">{{ __('Usuario') }}</th><th scope="col" class="px-4 py-3 font-medium">{{ __('Evento') }}</th><th scope="col" class="px-4 py-3 font-medium">{{ __('Recurso') }}</th><th scope="col" class="px-4 py-3 font-medium">{{ __('Resumen') }}</th><th scope="col" class="px-6 py-3 font-medium text-right">{{ __('Acciones') }}</th></tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-hairline)]">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-[var(--surface-subtle)]">
                            <td data-label="{{ __('Fecha') }}" class="px-6 py-3 text-xs text-[var(--text-muted)] whitespace-nowrap tabular-nums"><time datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->format('Y-m-d H:i') }}</time></td>
                            <td data-label="{{ __('Usuario') }}" class="px-4 py-3 font-semibold text-[var(--text-primary)]">{{ $log->user?->name ?? __('Sistema') }}</td>
                            <td data-label="{{ __('Evento') }}" class="px-4 py-3 font-medium">{{ $log->action_label }}</td>
                            <td data-label="{{ __('Recurso') }}" class="px-4 py-3 text-xs text-[var(--text-muted)]">{{ $log->resource_label }}</td>
                            <td data-label="{{ __('Resumen') }}" class="px-4 py-3 text-xs text-[var(--text-muted)]">
                                @if (isset($log->new_values['address']))
                                    {{ $log->new_values['address'] }}
                                @elseif (isset($log->new_values['provider']))
                                    {{ __('Proveedor registrado') }}: {{ ucfirst($log->new_values['provider']) }}
                                @elseif (isset($log->new_values['count']))
                                    {{ __('Registros exportados') }}: {{ $log->new_values['count'] }}
                                @else
                                    {{ __('Actividad registrada') }}
                                @endif
                            </td>
                            <td data-label="{{ __('Acciones') }}" class="px-6 py-3 text-right" x-data="{}">
                                <x-ui.button variant="secondary" size="sm" @click="$refs.details.showModal()" aria-haspopup="dialog" aria-label="{{ __('Ver detalles') }}: {{ $log->action_label }}">{{ __('Ver detalles') }}</x-ui.button>
                                <dialog x-ref="details" aria-labelledby="audit-detail-{{ $log->id }}" class="m-auto max-h-[85dvh] w-[calc(100%_-_2rem)] max-w-2xl overflow-y-auto rounded-2xl border border-[var(--border-strong)] bg-[var(--surface-card)] p-6 text-left text-[var(--text-primary)] backdrop:bg-[#0B111A]/70">
                                    <div class="flex items-start justify-between gap-3">
                                        <div><h2 id="audit-detail-{{ $log->id }}" class="text-lg font-semibold">{{ $log->action_label }}</h2><p class="mt-1 text-sm text-[var(--text-muted)]">{{ __('Detalle original de auditoría') }}</p></div>
                                        <button type="button" @click="$refs.details.close()" autofocus class="ui-press flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-[var(--border-strong)]" aria-label="{{ __('Cerrar') }}"><i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i></button>
                                    </div>
                                    <dl class="my-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                        <div><dt class="text-xs text-[var(--text-muted)]">{{ __('Código del evento') }}</dt><dd class="mt-1 break-all">{{ $log->action }}</dd></div>
                                        <div><dt class="text-xs text-[var(--text-muted)]">{{ __('Recurso e identificador') }}</dt><dd class="mt-1 break-all">{{ $log->auditable_type }} #{{ $log->auditable_id ?? '—' }}</dd></div>
                                        <div><dt class="text-xs text-[var(--text-muted)]">{{ __('Fecha') }}</dt><dd class="mt-1 tabular-nums">{{ $log->created_at?->format('Y-m-d H:i:s') }}</dd></div>
                                        <div><dt class="text-xs text-[var(--text-muted)]">{{ __('Dirección IP') }}</dt><dd class="mt-1">{{ $log->ip_address ?? '—' }}</dd></div>
                                    </dl>
                                    <h3 class="mb-2 text-sm font-semibold">{{ __('Valores anteriores') }}</h3>
                                    <pre class="mb-4 max-h-64 overflow-auto whitespace-pre-wrap break-all rounded-lg bg-[var(--surface-subtle)] p-3 text-xs">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                    <h3 class="mb-2 text-sm font-semibold">{{ __('Valores registrados') }}</h3>
                                    <pre class="max-h-64 overflow-auto whitespace-pre-wrap break-all rounded-lg bg-[var(--surface-subtle)] p-3 text-xs">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                </dialog>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="shield-check" :title="request()->filled('action') || request()->filled('user_id') ? __('Sin eventos para estos filtros') : __('Sin eventos registrados')" :description="__('Los filtros solo cambian la consulta; el historial original se conserva.')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())<div class="px-6 py-4 border-t border-[var(--border-hairline)]">{{ $logs->links() }}</div>@endif
    </section>
@endsection
