@extends('design-proposals.concept-a.layout', ['active' => 'properties'])

@section('crumb', 'Propiedades On Market')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-4xl text-[#101C2C] leading-none">Propiedades On Market</h1>
            <p class="text-sm text-[#64748B] mt-2">Portafolio centralizado en Minneapolis con precios exactos en USD y comparables vinculados.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" class="btn-press inline-flex items-center gap-2 px-3.5 py-2.5 rounded-lg border border-[#D8D5CC] bg-white text-xs font-medium text-[#101C2C]">
                <i data-lucide="download" class="w-4 h-4 text-[#64748B]"></i>
                Exportar CSV
            </button>
            <button type="button" class="btn-press inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#101C2C] text-xs font-semibold text-white">
                <i data-lucide="plus" class="w-4 h-4 text-[#C5A572]"></i>
                Registrar propiedad
            </button>
        </div>
    </div>

    <!-- Unified Table Surface with Integrated Filter Toolbar (No double-card soup) -->
    <section class="bg-white rounded-2xl border border-[#E5E3DC] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E3DC] flex flex-wrap items-center justify-between gap-3 bg-[#FAF9F6]/70">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1.5 rounded-full bg-[#101C2C] text-white text-xs font-medium">Todas (33)</span>
                <span class="px-3 py-1.5 rounded-full bg-white border border-[#E5E3DC] text-xs text-[#64748B] hover:text-[#101C2C] cursor-pointer">En análisis (9)</span>
                <span class="px-3 py-1.5 rounded-full bg-white border border-[#E5E3DC] text-xs text-[#64748B] hover:text-[#101C2C] cursor-pointer">Oferta realizada (6)</span>
                <span class="px-3 py-1.5 rounded-full bg-white border border-[#E5E3DC] text-xs text-[#64748B] hover:text-[#101C2C] cursor-pointer">En negociación (4)</span>
                <span class="px-3 py-1.5 rounded-full bg-white border border-[#E5E3DC] text-xs text-[#64748B] hover:text-[#101C2C] cursor-pointer">Cerradas (3)</span>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" placeholder="Buscar dirección o ZIP..."
                           class="pl-8 pr-3 py-1.5 rounded-lg border border-[#D8D5CC] bg-white text-xs w-56 focus:border-[#101C2C] focus:outline-none">
                </div>
                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#D8D5CC] bg-white text-xs text-[#101C2C]">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#64748B]"></i>
                    Filtros
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-[#64748B] border-b border-[#E5E3DC]">
                    <tr>
                        <th class="px-6 py-3.5 font-medium">Propiedad</th>
                        <th class="px-4 py-3.5 font-medium text-right">Precio listado</th>
                        <th class="px-4 py-3.5 font-medium text-right">Oferta</th>
                        <th class="px-4 py-3.5 font-medium text-right">ARV</th>
                        <th class="px-4 py-3.5 font-medium">Especificaciones</th>
                        <th class="px-4 py-3.5 font-medium">Estado</th>
                        <th class="px-6 py-3.5 font-medium text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EFE9]">
                    @foreach ($properties as $p)
                        <tr class="hover:bg-[#FAF9F6] transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#101C2C]">{{ $p['address'] }}</div>
                                <div class="text-xs text-[#64748B] mt-0.5">{{ $p['neighborhood'] }} · {{ $p['updated'] }}</div>
                            </td>
                            <td class="px-4 py-4 text-right tabular font-semibold text-[#101C2C]">${{ number_format($p['listing_price']) }}</td>
                            <td class="px-4 py-4 text-right tabular text-[#64748B]">{{ $p['offer_price'] ? '$'.number_format($p['offer_price']) : '—' }}</td>
                            <td class="px-4 py-4 text-right tabular">
                                <div class="font-semibold text-[#101C2C]">${{ number_format($p['arv']) }}</div>
                                <div class="text-[11px] text-[#168575] font-medium">+{{ $p['spread_pct'] }}% margen</div>
                            </td>
                            <td class="px-4 py-4 text-xs text-[#64748B] tabular">
                                <div class="text-[#101C2C] font-medium">{{ $p['beds'] }} hab · {{ $p['baths'] }} baños</div>
                                <div>{{ number_format($p['area_sqft']) }} sqft ({{ $p['area_sqm'] }} m²)</div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F5F5F0] text-[#101C2C] border border-[#E5E3DC]">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $p['status_tone'] === 'emerald' ? 'bg-[#168575]' : ($p['status_tone'] === 'gold' || $p['status_tone'] === 'amber' ? 'bg-[#C5A572]' : 'bg-[#101C2C]') }}"></span>
                                    {{ $p['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" class="px-3 py-1.5 rounded-md text-xs font-medium text-[#101C2C] hover:bg-[#F1EFE9] transition">
                                    Abrir ficha
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
