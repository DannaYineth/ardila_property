@extends('design-proposals.concept-a.layout', ['active' => 'gemini'])

@section('crumb', 'Extracción estructurada · Gemini')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-4xl text-[#101C2C] leading-none">Mesa de extracción Gemini</h1>
            <p class="text-sm text-[#64748B] mt-2">Compara la descripción original del anuncio con los atributos estructurados antes de confirmar.</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <span class="w-2 h-2 rounded-full bg-[#168575]"></span>
            <span>{{ $geminiSample['provider'] }} · {{ $geminiSample['latency_ms'] }} ms</span>
        </div>
    </div>

    <!-- Split Editorial Comparison Workbench -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Source Listing Manuscript -->
        <section class="lg:col-span-5 bg-white rounded-2xl border border-[#E5E3DC] p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-semibold text-[#101C2C]">Descripción original del anuncio</h2>
                    <p class="text-xs text-[#64748B]">{{ $geminiSample['address'] }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-[#FAF9F6] border border-[#E5E3DC] p-4 text-sm leading-7 text-[#101C2C]">
                Classic South Minneapolis <mark class="bg-[#C5A572]/25 text-[#101C2C] px-1 rounded">1,680 sq ft</mark> craftsman with
                <mark class="bg-[#C5A572]/25 text-[#101C2C] px-1 rounded">3 bedrooms</mark>,
                <mark class="bg-[#C5A572]/25 text-[#101C2C] px-1 rounded">2 baths</mark>, and a
                <mark class="bg-[#C5A572]/25 text-[#101C2C] px-1 rounded">2-car detached garage</mark>. Property
                <mark class="bg-[#C5A572]/25 text-[#101C2C] px-1 rounded">needs renovation</mark> in kitchen and upstairs bath; solid mechanicals and newer roof. Sold as-is with strong upside in the Uptown corridor.
            </div>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-xs text-[#64748B]">Solo extracción textual · Sin valoración financiera</span>
                <button type="button" class="btn-press inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#101C2C] text-white text-xs font-semibold">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#C5A572]"></i>
                    Analizar de nuevo
                </button>
            </div>
        </section>

        <!-- Right: Structured Verification Sheet -->
        <section class="lg:col-span-7 bg-white rounded-2xl border border-[#E5E3DC] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E5E3DC] flex items-center justify-between bg-[#FAF9F6]/70">
                <div>
                    <h2 class="text-sm font-semibold text-[#101C2C]">Revisión humana y confirmación selectiva</h2>
                    <p class="text-xs text-[#64748B]">Edita cualquier valor o desmarca los campos que no desees sobrescribir.</p>
                </div>
                <span class="text-xs font-medium text-[#168575]">4 de 6 seleccionados</span>
            </div>

            <div class="divide-y divide-[#F1EFE9]">
                @foreach ($geminiSample['fields'] as $field)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $field['status'] === 'conflict' ? 'bg-[#C5A572]/10' : '' }}">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" @checked($field['selected']) @disabled($field['status'] === 'missing')
                                   class="mt-1 rounded border-[#D8D5CC] accent-[#101C2C]">
                            <div>
                                <div class="text-xs font-semibold text-[#101C2C] flex items-center gap-2">
                                    <span>{{ $field['label'] }}</span>
                                    @if ($field['status'] === 'conflict')
                                        <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-[#C5A572]/25 text-[#101C2C]">
                                            Valor actual: {{ $field['current'] }} (protegido)
                                        </span>
                                    @elseif ($field['status'] === 'missing')
                                        <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-[#F1EFE9] text-[#64748B]">
                                            No mencionado (null)
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-1.5">
                                    @if ($field['extracted'])
                                        <input type="text" value="{{ $field['extracted'] }}"
                                               class="w-72 rounded-md border border-[#D8D5CC] bg-white px-2.5 py-1 text-xs text-[#101C2C] tabular">
                                    @else
                                        <span class="text-xs italic text-[#64748B]">Sin evidencia en la descripción original</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="text-xs text-[#64748B] shrink-0">
                            {{ $field['status'] === 'extracted' ? 'Listo para aplicar' : ($field['status'] === 'conflict' ? 'Requiere aprobación' : 'Omitido') }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t border-[#E5E3DC] bg-[#FAF9F6] flex items-center justify-between">
                <button type="button" class="text-xs font-medium text-[#64748B] hover:text-[#101C2C]">Descartar sugerencia</button>
                <button type="button" class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#168575] hover:bg-[#127063] text-white text-xs font-semibold">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Confirmar y aplicar 4 campos
                </button>
            </div>
        </section>
    </div>
@endsection
