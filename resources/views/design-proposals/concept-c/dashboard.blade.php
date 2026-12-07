@extends('design-proposals.concept-c.layout', ['active' => 'dashboard'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-[#0F172A]">Resumen de Portafolio</h1>
            <p class="text-sm text-[#64748B] mt-1">Operación diaria On Market en Minneapolis · Cifras reales en USD</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('design.proposals.show', ['concept-c', 'gemini']) }}"
               class="px-4 py-2.5 rounded-xl border border-[#DCD9D0] bg-white hover:bg-[#F3F2EE] text-xs font-bold text-[#0F172A]">
                Abrir Extracción Gemini
            </a>
            <a href="{{ route('design.proposals.show', ['concept-c', 'properties']) }}"
               class="px-4 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-xs font-bold text-white">
                + Nueva propiedad
            </a>
        </div>
    </div>

    <!-- Asymmetric 2-Column Ramp-Style Canvas -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Main Column (8 cols) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Open Typographic Metrics Strip (No card borders!) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 pb-8 border-b border-[#E7E5E0]">
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">ARV en análisis</div>
                    <div class="text-3xl font-extrabold tabular text-[#0F172A] mt-1">$2.15M</div>
                    <div class="text-xs font-semibold text-[#0F766E] mt-1">+27.3% margen prom.</div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">Propiedades activas</div>
                    <div class="text-3xl font-extrabold tabular text-[#0F172A] mt-1">33</div>
                    <div class="text-xs text-[#64748B] mt-1">6 esta semana</div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">En negociación</div>
                    <div class="text-3xl font-extrabold tabular text-[#0F172A] mt-1">15</div>
                    <div class="text-xs font-semibold text-[#B8965E] mt-1">6 con oferta enviada</div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">Comparables</div>
                    <div class="text-3xl font-extrabold tabular text-[#0F172A] mt-1">74</div>
                    <div class="text-xs text-[#64748B] mt-1">Vinculados por ZIP</div>
                </div>
            </div>

            <!-- Borderless Clean Table -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-[#0F172A]">Oportunidades recientes</h2>
                    <a href="{{ route('design.proposals.show', ['concept-c', 'properties']) }}" class="text-xs font-bold text-[#0F766E] hover:underline">Ver todas</a>
                </div>
                <div class="bg-white rounded-2xl border border-[#E7E5E0] overflow-hidden">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-[#64748B] border-b border-[#F0EFEA]">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold">Propiedad</th>
                                <th class="px-4 py-3.5 font-semibold text-right">Lista</th>
                                <th class="px-4 py-3.5 font-semibold text-right">ARV</th>
                                <th class="px-4 py-3.5 font-semibold text-right">Margen</th>
                                <th class="px-5 py-3.5 font-semibold">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F3F2EE]">
                            @foreach (array_slice($properties, 0, 5) as $p)
                                <tr class="hover:bg-[#FAF9F6] transition">
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-[#0F172A]">{{ $p['address'] }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $p['neighborhood'] }} · {{ $p['beds'] }} hab · {{ $p['baths'] }} baños</div>
                                    </td>
                                    <td class="px-4 py-4 text-right tabular font-semibold">${{ number_format($p['listing_price']) }}</td>
                                    <td class="px-4 py-4 text-right tabular text-[#64748B]">${{ number_format($p['arv']) }}</td>
                                    <td class="px-4 py-4 text-right tabular font-bold text-[#0F766E]">+{{ $p['spread_pct'] }}%</td>
                                    <td class="px-5 py-4 text-xs font-semibold text-[#0F172A]">{{ $p['status'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Side Rail (4 cols): Pipeline + Team Activity -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E7E5E0] p-6">
                <h2 class="text-sm font-extrabold text-[#0F172A] mb-4">Embudo de negociación</h2>
                <div class="space-y-3.5">
                    @foreach ($pipeline as $stage)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-[#0F172A]">{{ $stage['name'] }}</span>
                                <span class="tabular font-bold text-[#64748B]">{{ $stage['count'] }}</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-[#F3F2EE] overflow-hidden">
                                <div class="h-full rounded-full {{ $stage['name'] === 'Cerrada' ? 'bg-[#0F766E]' : ($stage['name'] === 'Oferta realizada' ? 'bg-[#B8965E]' : 'bg-[#0F172A]') }}"
                                     style="width: {{ max($stage['pct'] * 3, 14) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#E7E5E0] p-6">
                <h2 class="text-sm font-extrabold text-[#0F172A] mb-4">Actividad reciente</h2>
                <div class="space-y-4">
                    @foreach ($activity as $item)
                        <div class="text-xs">
                            <div class="font-bold text-[#0F172A]">{{ $item['actor'] }}</div>
                            <div class="text-[#64748B] mt-0.5">{{ $item['event'] }}</div>
                            <div class="text-[11px] text-[#94A3B8] mt-0.5">{{ $item['time'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
@endsection
