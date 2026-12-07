@extends('design-proposals.concept-b.layout', ['active' => 'dashboard'])

@section('crumb', 'Overview')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-white tracking-tight">Inteligencia de Portafolio</h1>
            <p class="text-xs text-[#94A3B8] mt-0.5">Métricas financieras en tiempo real · Minneapolis, MN</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('design.proposals.show', ['concept-b', 'gemini']) }}"
               class="px-3 py-2 rounded-lg bg-white/[0.06] hover:bg-white/[0.1] border border-white/[0.08] text-xs font-medium text-white">
                Extraer con Gemini
            </a>
            <a href="{{ route('design.proposals.show', ['concept-b', 'properties']) }}"
               class="px-3.5 py-2 rounded-lg bg-[#D4B483] hover:bg-[#E1C598] text-[#0B111A] text-xs font-semibold">
                + Nueva propiedad
            </a>
        </div>
    </div>

    <!-- Inline Metric Ribbon (Zero boxy cards) -->
    <section class="surface rounded-xl grid grid-cols-2 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-white/[0.07] mb-6">
        <div class="p-4 lg:col-span-2">
            <div class="text-[11px] text-[#94A3B8]">ARV acumulado en cartera activa</div>
            <div class="mt-1.5 text-2xl font-semibold text-white tabular">$2,145,000.00</div>
            <div class="mt-1 text-[11px] text-[#5EEAD4] tabular">Margen promedio oferta/ARV: +27.3%</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] text-[#94A3B8]">Activas On Market</div>
            <div class="mt-1.5 text-2xl font-semibold text-white tabular">33</div>
            <div class="mt-1 text-[11px] text-[#D4B483]">15 en negociación</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] text-[#94A3B8]">Comparables</div>
            <div class="mt-1.5 text-2xl font-semibold text-white tabular">74</div>
            <div class="mt-1 text-[11px] text-[#64748B]">Verificados</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] text-[#94A3B8]">Extracciones Gemini</div>
            <div class="mt-1.5 text-2xl font-semibold text-white tabular">29</div>
            <div class="mt-1 text-[11px] text-[#5EEAD4]">96.5% confirmadas</div>
        </div>
    </section>

    <!-- Segmented Horizontal Pipeline Strip -->
    <section class="surface rounded-xl p-5 mb-6">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-semibold text-white">Distribución de pipeline de negociación</h2>
            <span class="text-[11px] text-[#94A3B8] tabular">33 oportunidades</span>
        </div>
        <div class="h-3 rounded-full overflow-hidden flex gap-0.5 bg-[#0B111A]">
            <div class="bg-[#475569]" style="width: 18%"></div>
            <div class="bg-[#3B82F6]/70" style="width: 27%"></div>
            <div class="bg-[#94A3B8]/60" style="width: 15%"></div>
            <div class="bg-[#D4B483]" style="width: 18%"></div>
            <div class="bg-[#D97706]" style="width: 12%"></div>
            <div class="bg-[#168575]" style="width: 10%"></div>
        </div>
        <div class="mt-4 grid grid-cols-3 sm:grid-cols-6 gap-3 text-xs">
            @foreach ($pipeline as $st)
                <div>
                    <div class="text-[#94A3B8] text-[11px]">{{ $st['name'] }}</div>
                    <div class="text-white font-semibold tabular mt-0.5">{{ $st['count'] }} <span class="text-[#64748B] font-normal">({{ $st['pct'] }}%)</span></div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- High-Signal Table + Activity Stream -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-8 surface rounded-xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-white/[0.07] flex items-center justify-between">
                <h2 class="text-xs font-semibold text-white">Oportunidades activas</h2>
                <a href="{{ route('design.proposals.show', ['concept-b', 'properties']) }}" class="text-[11px] text-[#D4B483] hover:underline">Ver todas</a>
            </div>
            <table class="w-full text-xs text-left">
                <thead class="text-[#64748B] border-b border-white/[0.07] bg-white/[0.02]">
                    <tr>
                        <th class="px-5 py-2.5 font-medium">Dirección</th>
                        <th class="px-3 py-2.5 font-medium text-right">Lista</th>
                        <th class="px-3 py-2.5 font-medium text-right">ARV</th>
                        <th class="px-3 py-2.5 font-medium text-right">Spread</th>
                        <th class="px-5 py-2.5 font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.05]">
                    @foreach (array_slice($properties, 0, 5) as $p)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-3">
                                <div class="font-medium text-white">{{ $p['address'] }}</div>
                                <div class="text-[11px] text-[#64748B]">{{ $p['neighborhood'] }}</div>
                            </td>
                            <td class="px-3 py-3 text-right tabular text-[#CBD5E1]">${{ number_format($p['listing_price']) }}</td>
                            <td class="px-3 py-3 text-right tabular text-white font-medium">${{ number_format($p['arv']) }}</td>
                            <td class="px-3 py-3 text-right tabular text-[#5EEAD4] font-semibold">+{{ $p['spread_pct'] }}%</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1.5 text-[11px] text-[#CBD5E1]">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $p['status_tone'] === 'emerald' ? 'bg-[#168575]' : ($p['status_tone'] === 'gold' || $p['status_tone'] === 'amber' ? 'bg-[#D4B483]' : 'bg-[#64748B]') }}"></span>
                                    {{ $p['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="lg:col-span-4 surface rounded-xl p-5">
            <h2 class="text-xs font-semibold text-white mb-4">Eventos recientes</h2>
            <div class="space-y-4">
                @foreach ($activity as $item)
                    <div class="border-l border-white/10 pl-3">
                        <div class="text-xs text-[#E2E8F0]"><span class="text-white font-medium">{{ $item['actor'] }}</span> · {{ $item['event'] }}</div>
                        <div class="text-[11px] text-[#64748B] mt-1">{{ $item['time'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
