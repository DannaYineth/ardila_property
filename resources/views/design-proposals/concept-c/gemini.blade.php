@extends('design-proposals.concept-c.layout', ['active' => 'gemini'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-[#0F172A]">Extracción Inteligente con Gemini</h1>
            <p class="text-sm text-[#64748B] mt-1">Compara la descripción original con los campos detectados y confirma solo lo que desees aplicar.</p>
        </div>
        <span class="px-3 py-1.5 rounded-xl bg-white border border-[#E7E5E0] text-xs font-bold text-[#0F766E]">
            {{ $geminiSample['provider'] }} · {{ $geminiSample['latency_ms'] }} ms
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-[#E7E5E0] overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Half: Original Description -->
        <div class="lg:col-span-5 p-8 border-b lg:border-b-0 lg:border-r border-[#F0EFEA] bg-[#FAF9F6]/60 flex flex-col justify-between">
            <div>
                <div class="text-xs font-bold text-[#64748B]">Fuente original</div>
                <h2 class="text-lg font-extrabold text-[#0F172A] mt-0.5">{{ $geminiSample['address'] }}</h2>

                <div class="mt-5 rounded-2xl bg-white border border-[#E7E5E0] p-5 text-sm leading-7 text-[#0F172A]">
                    Classic South Minneapolis <mark class="bg-[#0F766E]/15 text-[#0F172A] px-1 rounded">1,680 sq ft</mark> craftsman with
                    <mark class="bg-[#0F766E]/15 text-[#0F172A] px-1 rounded">3 bedrooms</mark>,
                    <mark class="bg-[#0F766E]/15 text-[#0F172A] px-1 rounded">2 baths</mark>, and a
                    <mark class="bg-[#0F766E]/15 text-[#0F172A] px-1 rounded">2-car detached garage</mark>. Property
                    <mark class="bg-[#0F766E]/15 text-[#0F172A] px-1 rounded">needs renovation</mark> in kitchen and upstairs bath; solid mechanicals and newer roof. Sold as-is with strong upside in the Uptown corridor.
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#E7E5E0] flex items-center justify-between">
                <span class="text-xs text-[#64748B]">Alcance: solo 6 atributos físicos</span>
                <button type="button" class="px-4 py-2 rounded-xl bg-[#0F172A] text-white text-xs font-bold">Volver a extraer</button>
            </div>
        </div>

        <!-- Right Half: Structured Confirmation Matrix -->
        <div class="lg:col-span-7 p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-extrabold text-[#0F172A]">Resultados estructurados (editables)</h2>
                    <span class="text-xs font-semibold text-[#64748B]">Confirmación selectiva</span>
                </div>

                <div class="space-y-3">
                    @foreach ($geminiSample['fields'] as $f)
                        <div class="rounded-2xl border p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $f['status'] === 'conflict' ? 'border-[#B8965E] bg-[#B8965E]/5' : 'border-[#E7E5E0] bg-white' }}">
                            <div class="flex items-center gap-3 flex-1">
                                <input type="checkbox" @checked($f['selected']) @disabled($f['status'] === 'missing') class="rounded accent-[#0F172A]">
                                <div class="w-40 shrink-0">
                                    <div class="text-xs font-bold text-[#0F172A]">{{ $f['label'] }}</div>
                                    @if ($f['status'] === 'conflict')
                                        <div class="text-[11px] font-semibold text-[#8A6A34]">Existente: {{ $f['current'] }}</div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    @if ($f['extracted'])
                                        <input type="text" value="{{ $f['extracted'] }}"
                                               class="w-full rounded-lg border border-[#DCD9D0] px-3 py-1.5 text-xs font-semibold text-[#0F172A] tabular">
                                    @else
                                        <span class="text-xs text-[#64748B]">No mencionado en la descripción (null)</span>
                                    @endif
                                </div>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg {{ $f['status'] === 'extracted' ? 'bg-[#0F766E]/10 text-[#0F766E]' : ($f['status'] === 'conflict' ? 'bg-[#B8965E]/20 text-[#8A6A34]' : 'bg-[#F0EFEA] text-[#64748B]') }}">
                                {{ $f['status'] === 'extracted' ? 'Aplicar' : ($f['status'] === 'conflict' ? 'Sobrescritura protegida' : 'Sin dato') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#F0EFEA] flex items-center justify-between">
                <button type="button" class="text-xs font-bold text-[#64748B] hover:text-[#0F172A]">Cancelar</button>
                <button type="button" class="px-5 py-2.5 rounded-xl bg-[#0F766E] hover:bg-[#0D625B] text-white text-xs font-bold">
                    Confirmar y aplicar 4 campos
                </button>
            </div>
        </div>
    </div>
@endsection
