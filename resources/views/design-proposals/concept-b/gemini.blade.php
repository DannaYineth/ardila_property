@extends('design-proposals.concept-b.layout', ['active' => 'gemini'])

@section('crumb', 'Gemini Studio')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-semibold text-white">Gemini Extraction Workbench</h1>
            <p class="text-xs text-[#94A3B8] mt-0.5">{{ $geminiSample['address'] }} · Revisión humana obligatoria</p>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="px-2.5 py-1 rounded-md bg-[#168575]/20 border border-[#168575]/40 text-[#5EEAD4]">
                {{ $geminiSample['provider'] }} · {{ $geminiSample['latency_ms'] }} ms
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left Pane: Raw Listing Inspector -->
        <section class="lg:col-span-5 surface rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xs font-semibold text-white">Texto fuente del anuncio</h2>
                <span class="text-[11px] text-[#64748B]">Datos no confiables (protegido)</span>
            </div>
            <div class="rounded-lg bg-[#0B111A] border border-white/[0.07] p-4 text-xs leading-6 text-[#CBD5E1]">
                Classic South Minneapolis <span class="bg-[#D4B483]/20 text-[#FDE68A] px-1 rounded">1,680 sq ft</span> craftsman with
                <span class="bg-[#D4B483]/20 text-[#FDE68A] px-1 rounded">3 bedrooms</span>,
                <span class="bg-[#D4B483]/20 text-[#FDE68A] px-1 rounded">2 baths</span>, and a
                <span class="bg-[#D4B483]/20 text-[#FDE68A] px-1 rounded">2-car detached garage</span>. Property
                <span class="bg-[#D4B483]/20 text-[#FDE68A] px-1 rounded">needs renovation</span> in kitchen and upstairs bath; solid mechanicals and newer roof. Sold as-is with strong upside in the Uptown corridor.
            </div>
            <div class="mt-4 flex justify-end">
                <button type="button" class="px-3.5 py-2 rounded-lg bg-white/[0.07] hover:bg-white/[0.12] border border-white/10 text-xs font-medium text-white">
                    Re-ejecutar extracción
                </button>
            </div>
        </section>

        <!-- Right Pane: Structured Diff & Selective Confirm -->
        <section class="lg:col-span-7 surface rounded-xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-white/[0.07] flex items-center justify-between">
                <h2 class="text-xs font-semibold text-white">Campos estructurados para validación</h2>
                <span class="text-[11px] text-[#D4B483]">Sin valoración ni recomendaciones</span>
            </div>
            <div class="divide-y divide-white/[0.06]">
                @foreach ($geminiSample['fields'] as $f)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 {{ $f['status'] === 'conflict' ? 'bg-[#D4B483]/[0.07]' : '' }}">
                        <div class="flex items-center gap-3 flex-1">
                            <input type="checkbox" @checked($f['selected']) @disabled($f['status'] === 'missing') class="rounded accent-[#D4B483]">
                            <div class="w-40 shrink-0">
                                <div class="text-xs font-medium text-white">{{ $f['label'] }}</div>
                                @if ($f['status'] === 'conflict')
                                    <div class="text-[10px] text-[#D4B483]">Actual: {{ $f['current'] }}</div>
                                @endif
                            </div>
                            <div class="flex-1">
                                @if ($f['extracted'])
                                    <input type="text" value="{{ $f['extracted'] }}"
                                           class="w-full rounded-md bg-[#0B111A] border border-white/10 px-2.5 py-1.5 text-xs text-white tabular">
                                @else
                                    <span class="text-xs text-[#64748B]">null — No encontrado en la descripción</span>
                                @endif
                            </div>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded {{ $f['status'] === 'extracted' ? 'bg-[#168575]/20 text-[#5EEAD4]' : ($f['status'] === 'conflict' ? 'bg-[#D4B483]/20 text-[#D4B483]' : 'bg-white/[0.05] text-[#64748B]') }}">
                            {{ $f['status'] === 'extracted' ? 'Nuevo' : ($f['status'] === 'conflict' ? 'Conflicto' : 'Nulo') }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-3.5 border-t border-white/[0.07] bg-white/[0.02] flex items-center justify-between">
                <button type="button" class="text-xs text-[#94A3B8] hover:text-white">Descartar</button>
                <button type="button" class="px-4 py-2 rounded-lg bg-[#168575] hover:bg-[#1A9A88] text-white text-xs font-semibold">
                    Confirmar y aplicar seleccionados
                </button>
            </div>
        </section>
    </div>
@endsection
