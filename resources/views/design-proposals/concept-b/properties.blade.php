@extends('design-proposals.concept-b.layout', ['active' => 'properties'])

@section('crumb', 'Propiedades On Market')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-xl font-semibold text-white">Propiedades On Market</h1>
            <p class="text-xs text-[#94A3B8] mt-0.5">Vista de alta precisión financiera · USD y m²/sqft normalizados</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="px-3 py-2 rounded-lg bg-white/[0.05] border border-white/[0.08] text-xs text-[#CBD5E1]">Exportar CSV</button>
            <button type="button" class="px-3.5 py-2 rounded-lg bg-[#D4B483] text-[#0B111A] text-xs font-semibold">+ Nueva propiedad</button>
        </div>
    </div>

    <section class="surface rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-white/[0.07] flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 text-xs">
                <span class="px-2.5 py-1 rounded-md bg-white/[0.1] text-white font-medium">Todas</span>
                <span class="px-2.5 py-1 rounded-md text-[#94A3B8] hover:text-white cursor-pointer">En análisis</span>
                <span class="px-2.5 py-1 rounded-md text-[#94A3B8] hover:text-white cursor-pointer">Oferta realizada</span>
                <span class="px-2.5 py-1 rounded-md text-[#94A3B8] hover:text-white cursor-pointer">En negociación</span>
                <span class="px-2.5 py-1 rounded-md text-[#94A3B8] hover:text-white cursor-pointer">Cerradas</span>
            </div>
            <div class="flex items-center gap-2">
                <input type="text" placeholder="Filtrar dirección, ZIP..."
                       class="rounded-md bg-[#0B111A] border border-white/10 px-3 py-1.5 text-xs text-white w-56 focus:border-[#D4B483] focus:outline-none">
                <button type="button" class="px-2.5 py-1.5 rounded-md bg-white/[0.05] border border-white/[0.08] text-xs text-[#CBD5E1]">Filtros</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-[#64748B] border-b border-white/[0.07] bg-white/[0.02]">
                    <tr>
                        <th class="px-5 py-3 font-medium">Propiedad</th>
                        <th class="px-4 py-3 font-medium text-right">Precio Lista</th>
                        <th class="px-4 py-3 font-medium text-right">Oferta</th>
                        <th class="px-4 py-3 font-medium text-right">ARV</th>
                        <th class="px-4 py-3 font-medium text-right">Spread</th>
                        <th class="px-4 py-3 font-medium">Físicas</th>
                        <th class="px-4 py-3 font-medium">Estado</th>
                        <th class="px-5 py-3 font-medium text-right">Comps</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.05]">
                    @foreach ($properties as $p)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-white">{{ $p['address'] }}</div>
                                <div class="text-[11px] text-[#64748B]">{{ $p['neighborhood'] }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-right tabular text-[#E2E8F0] font-medium">${{ number_format($p['listing_price']) }}</td>
                            <td class="px-4 py-3.5 text-right tabular text-[#94A3B8]">{{ $p['offer_price'] ? '$'.number_format($p['offer_price']) : '—' }}</td>
                            <td class="px-4 py-3.5 text-right tabular text-white font-semibold">${{ number_format($p['arv']) }}</td>
                            <td class="px-4 py-3.5 text-right tabular text-[#5EEAD4] font-semibold">+{{ $p['spread_pct'] }}%</td>
                            <td class="px-4 py-3.5 tabular text-[#94A3B8]">
                                {{ $p['beds'] }}bd · {{ $p['baths'] }}ba · {{ number_format($p['area_sqft']) }} sqft
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-white/[0.05] text-[#E2E8F0]">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $p['status_tone'] === 'emerald' ? 'bg-[#168575]' : ($p['status_tone'] === 'gold' || $p['status_tone'] === 'amber' ? 'bg-[#D4B483]' : 'bg-[#64748B]') }}"></span>
                                    {{ $p['status'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right tabular text-[#CBD5E1]">{{ $p['comps'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
