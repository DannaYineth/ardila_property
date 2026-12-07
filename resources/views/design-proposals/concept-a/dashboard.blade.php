@extends('design-proposals.concept-a.layout', ['active' => 'dashboard'])

@section('crumb', 'Resumen ejecutivo')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="font-editorial text-4xl text-[#101C2C] leading-none">Portafolio On Market</h1>
            <p class="text-sm text-[#64748B] mt-2">Seguimiento financiero y operativo de adquisiciones en Minneapolis.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('design.proposals.show', ['concept-a', 'gemini']) }}"
               class="btn-press inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-[#D8D5CC] bg-white hover:bg-[#FAF9F6] text-xs font-semibold text-[#101C2C]">
                <i data-lucide="scan-text" class="w-4 h-4 text-[#C5A572]"></i>
                Extraer con Gemini
            </a>
            <a href="{{ route('design.proposals.show', ['concept-a', 'properties']) }}"
               class="btn-press inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#101C2C] hover:bg-[#192B42] text-xs font-semibold text-white">
                <i data-lucide="plus" class="w-4 h-4 text-[#C5A572]"></i>
                Nueva propiedad
            </a>
        </div>
    </div>

    <!-- Elevated Midnight Navy Capital Strip (replaces 5 identical boxy cards) -->
    <section class="rounded-2xl bg-[#101C2C] text-white p-7 mb-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-5 lg:border-r lg:border-white/10 lg:pr-6">
            <div class="text-xs text-[#94A3B8]">Volumen ARV en evaluación activa</div>
            <div class="mt-2 text-4xl font-semibold tracking-tight tabular text-white">$2,145,000<span class="text-lg text-[#94A3B8] font-normal">.00</span></div>
            <div class="mt-2 text-xs text-[#168575] font-medium">Margen bruto promedio oferta vs. ARV: 27.3%</div>
        </div>
        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <div>
                <div class="text-xs text-[#94A3B8]">Activas On Market</div>
                <div class="mt-1.5 text-2xl font-semibold tabular">33</div>
                <div class="text-[11px] text-[#C5A572] mt-0.5">6 nuevas esta semana</div>
            </div>
            <div>
                <div class="text-xs text-[#94A3B8]">En negociación</div>
                <div class="mt-1.5 text-2xl font-semibold tabular">15</div>
                <div class="text-[11px] text-[#94A3B8] mt-0.5">Contacto y ofertas</div>
            </div>
            <div>
                <div class="text-xs text-[#94A3B8]">Comparables</div>
                <div class="mt-1.5 text-2xl font-semibold tabular">74</div>
                <div class="text-[11px] text-[#94A3B8] mt-0.5">2.2 prom. / inmueble</div>
            </div>
            <div>
                <div class="text-xs text-[#94A3B8]">Extracciones IA</div>
                <div class="mt-1.5 text-2xl font-semibold tabular">29</div>
                <div class="text-[11px] text-[#168575] mt-0.5">96.5% confirmadas</div>
            </div>
        </div>
    </section>

    <!-- Asymmetric Editorial Workspace: Pipeline Distribution + Human Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        <section class="lg:col-span-7 bg-white rounded-2xl border border-[#E5E3DC] p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-base font-semibold text-[#101C2C]">Flujo de negociación por etapa</h2>
                    <p class="text-xs text-[#64748B] mt-0.5">Distribución proporcional de oportunidades activas</p>
                </div>
                <span class="text-xs font-medium text-[#64748B] tabular">33 propiedades</span>
            </div>

            <div class="space-y-4">
                @foreach ($pipeline as $stage)
                    <div class="grid grid-cols-12 items-center gap-3">
                        <div class="col-span-4 text-xs font-medium text-[#101C2C]">{{ $stage['name'] }}</div>
                        <div class="col-span-6 h-2 rounded-full bg-[#F1EFE9] overflow-hidden">
                            <div class="h-full rounded-full {{ $stage['name'] === 'Cerrada' ? 'bg-[#168575]' : ($stage['name'] === 'Oferta realizada' ? 'bg-[#C5A572]' : 'bg-[#101C2C]') }}"
                                 style="width: {{ max($stage['pct'] * 2.8, 12) }}%"></div>
                        </div>
                        <div class="col-span-2 text-right text-xs tabular font-semibold text-[#101C2C]">{{ $stage['count'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="lg:col-span-5 bg-white rounded-2xl border border-[#E5E3DC] p-6">
            <h2 class="text-base font-semibold text-[#101C2C] mb-1">Actividad del equipo</h2>
            <p class="text-xs text-[#64748B] mb-5">Últimos movimientos verificados en el portafolio</p>

            <div class="divide-y divide-[#F1EFE9]">
                @foreach ($activity as $item)
                    <div class="py-3 first:pt-0 last:pb-0">
                        <div class="text-xs text-[#101C2C] leading-snug">
                            <span class="font-semibold">{{ $item['actor'] }}</span> · {{ $item['event'] }}
                        </div>
                        <div class="text-[11px] text-[#64748B] mt-1">{{ $item['time'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Refined Ledger Table -->
    <section class="bg-white rounded-2xl border border-[#E5E3DC] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E3DC] flex items-center justify-between">
            <h2 class="text-base font-semibold text-[#101C2C]">Oportunidades prioritarias</h2>
            <a href="{{ route('design.proposals.show', ['concept-a', 'properties']) }}" class="text-xs font-semibold text-[#101C2C] hover:text-[#C5A572] transition">
                Ver portafolio completo
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-[#64748B] border-b border-[#E5E3DC] bg-[#FAF9F6]">
                    <tr>
                        <th class="px-6 py-3 font-medium">Propiedad</th>
                        <th class="px-4 py-3 font-medium text-right">Precio listado</th>
                        <th class="px-4 py-3 font-medium text-right">Oferta / ARV</th>
                        <th class="px-4 py-3 font-medium text-right">Margen est.</th>
                        <th class="px-4 py-3 font-medium">Etapa</th>
                        <th class="px-6 py-3 font-medium text-right">Comps</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EFE9]">
                    @foreach (array_slice($properties, 0, 5) as $p)
                        <tr class="hover:bg-[#FAF9F6] transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#101C2C]">{{ $p['address'] }}</div>
                                <div class="text-xs text-[#64748B]">{{ $p['neighborhood'] }} · {{ number_format($p['area_sqft']) }} sqft</div>
                            </td>
                            <td class="px-4 py-4 text-right tabular font-medium text-[#101C2C]">${{ number_format($p['listing_price']) }}</td>
                            <td class="px-4 py-4 text-right tabular text-xs">
                                <div class="text-[#101C2C]">{{ $p['offer_price'] ? '$'.number_format($p['offer_price']) : 'Sin oferta' }}</div>
                                <div class="text-[#64748B]">ARV ${{ number_format($p['arv']) }}</div>
                            </td>
                            <td class="px-4 py-4 text-right tabular font-semibold text-[#168575]">+{{ $p['spread_pct'] }}%</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#101C2C]">
                                    <span class="w-2 h-2 rounded-full {{ $p['status_tone'] === 'emerald' ? 'bg-[#168575]' : ($p['status_tone'] === 'gold' || $p['status_tone'] === 'amber' ? 'bg-[#C5A572]' : 'bg-[#101C2C]') }}"></span>
                                    {{ $p['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right tabular text-xs text-[#64748B]">{{ $p['comps'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
