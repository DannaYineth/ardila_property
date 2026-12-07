@extends('design-proposals.concept-c.layout', ['active' => 'properties'])

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-[#0F172A]">Propiedades On Market</h1>
            <p class="text-sm text-[#64748B] mt-1">Ancho completo optimizado para comparación rápida de cifras financieras y comparables.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" class="px-4 py-2.5 rounded-xl border border-[#DCD9D0] bg-white text-xs font-bold text-[#0F172A]">Exportar CSV</button>
            <button type="button" class="px-4 py-2.5 rounded-xl bg-[#0F172A] text-xs font-bold text-white">+ Registrar propiedad</button>
        </div>
    </div>

    <!-- Segmented Status Tabs + Clean Search Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div class="inline-flex rounded-xl bg-[#F0EFEA] p-1 text-xs font-bold">
            <span class="px-3.5 py-1.5 rounded-lg bg-white text-[#0F172A] shadow-xs">Todas (33)</span>
            <span class="px-3.5 py-1.5 rounded-lg text-[#64748B] hover:text-[#0F172A] cursor-pointer">En análisis</span>
            <span class="px-3.5 py-1.5 rounded-lg text-[#64748B] hover:text-[#0F172A] cursor-pointer">Oferta</span>
            <span class="px-3.5 py-1.5 rounded-lg text-[#64748B] hover:text-[#0F172A] cursor-pointer">Negociación</span>
            <span class="px-3.5 py-1.5 rounded-lg text-[#64748B] hover:text-[#0F172A] cursor-pointer">Cerradas</span>
        </div>
        <div class="flex items-center gap-2">
            <input type="text" placeholder="Buscar dirección, barrio o ZIP..."
                   class="rounded-xl border border-[#DCD9D0] bg-white px-4 py-2 text-xs w-64 focus:border-[#0F172A] focus:outline-none">
            <button type="button" class="px-3.5 py-2 rounded-xl border border-[#DCD9D0] bg-white text-xs font-bold text-[#0F172A]">Filtros avanzados</button>
        </div>
    </div>

    <!-- Wide Modernist Table -->
    <div class="bg-white rounded-2xl border border-[#E7E5E0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-[#64748B] border-b border-[#F0EFEA]">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Propiedad</th>
                        <th class="px-4 py-4 font-semibold text-right">Precio Lista</th>
                        <th class="px-4 py-4 font-semibold text-right">Oferta</th>
                        <th class="px-4 py-4 font-semibold text-right">ARV</th>
                        <th class="px-4 py-4 font-semibold text-right">Impuestos/año</th>
                        <th class="px-4 py-4 font-semibold">Área y distribución</th>
                        <th class="px-4 py-4 font-semibold">Estado</th>
                        <th class="px-6 py-4 font-semibold text-right">Comps</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F2EE]">
                    @foreach ($properties as $p)
                        <tr class="hover:bg-[#FAF9F6] transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F172A]">{{ $p['address'] }}</div>
                                <div class="text-xs text-[#64748B]">{{ $p['neighborhood'] }}</div>
                            </td>
                            <td class="px-4 py-4 text-right tabular font-bold text-[#0F172A]">${{ number_format($p['listing_price']) }}</td>
                            <td class="px-4 py-4 text-right tabular text-[#64748B]">{{ $p['offer_price'] ? '$'.number_format($p['offer_price']) : '—' }}</td>
                            <td class="px-4 py-4 text-right tabular font-bold text-[#0F766E]">${{ number_format($p['arv']) }}</td>
                            <td class="px-4 py-4 text-right tabular text-xs text-[#64748B]">${{ number_format($p['taxes'], 2) }}</td>
                            <td class="px-4 py-4 text-xs tabular">
                                <div class="font-semibold text-[#0F172A]">{{ number_format($p['area_sqft']) }} sqft · {{ $p['area_sqm'] }} m²</div>
                                <div class="text-[#64748B]">{{ $p['beds'] }} hab · {{ $p['baths'] }} baños · {{ $p['garage'] }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $p['status_tone'] === 'emerald' ? 'bg-[#0F766E]/10 text-[#0F766E]' : ($p['status_tone'] === 'gold' || $p['status_tone'] === 'amber' ? 'bg-[#B8965E]/15 text-[#8A6A34]' : 'bg-[#F0EFEA] text-[#0F172A]') }}">
                                    {{ $p['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right tabular font-bold text-[#0F172A]">{{ $p['comps'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
