<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto A · Editorial Private Brokerage — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #F5F5F0; color: #101C2C; }
        .font-editorial { font-family: 'Instrument Serif', Georgia, serif; }
        .tabular { font-variant-numeric: tabular-nums; }
        .btn-press { transition: transform 140ms cubic-bezier(0.23, 1, 0.32, 1), background-color 150ms ease; }
        .btn-press:active { transform: scale(0.96); }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex">
        <!-- Editorial Midnight Navy Sidebar -->
        <aside class="w-64 bg-[#101C2C] text-[#F5F5F0] flex flex-col justify-between shrink-0 border-r border-white/10">
            <div>
                <div class="px-6 pt-7 pb-6 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-md bg-[#C5A572]/15 border border-[#C5A572]/40 flex items-center justify-center">
                            <span class="font-editorial text-lg text-[#C5A572] leading-none">A</span>
                        </div>
                        <div>
                            <div class="text-sm font-semibold tracking-tight text-white">Ardila Property</div>
                            <div class="text-[11px] text-[#94A3B8]">Minneapolis · On Market</div>
                        </div>
                    </div>
                </div>

                <nav class="px-4 py-6 space-y-1 text-[13px]">
                    <a href="{{ route('design.proposals.show', ['concept-a', 'dashboard']) }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ ($active ?? '') === 'dashboard' ? 'bg-white/10 text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/5' }}">
                        <span class="flex items-center gap-3"><i data-lucide="compass" class="w-4 h-4 text-[#C5A572]"></i>Resumen</span>
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-a', 'properties']) }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ ($active ?? '') === 'properties' ? 'bg-white/10 text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/5' }}">
                        <span class="flex items-center gap-3"><i data-lucide="building-2" class="w-4 h-4"></i>Propiedades</span>
                        <span class="text-[11px] text-[#C5A572] tabular">33</span>
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-a', 'gemini']) }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ ($active ?? '') === 'gemini' ? 'bg-white/10 text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/5' }}">
                        <span class="flex items-center gap-3"><i data-lucide="scan-text" class="w-4 h-4"></i>Extracción Gemini</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#94A3B8] hover:text-white hover:bg-white/5 transition">
                        <i data-lucide="git-compare" class="w-4 h-4"></i>Comparables
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#94A3B8] hover:text-white hover:bg-white/5 transition">
                        <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>Reportes
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#94A3B8] hover:text-white hover:bg-white/5 transition">
                        <i data-lucide="flask-conical" class="w-4 h-4"></i>Evaluación
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-white/10">
                <div class="px-3 py-2 rounded-lg bg-white/5 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#C5A572]/20 text-[#C5A572] flex items-center justify-center text-xs font-semibold">CR</div>
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-white truncate">Camila Rojas</div>
                        <div class="text-[11px] text-[#94A3B8]">Analista Senior</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Canvas -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 px-8 flex items-center justify-between border-b border-[#E5E3DC] bg-[#F5F5F0]/90 backdrop-blur-xs sticky top-0 z-10">
                <div class="text-xs text-[#64748B]">
                    <span>Ardila Property</span>
                    <span class="mx-2 text-[#C5A572]">/</span>
                    <span class="text-[#101C2C] font-medium">@yield('crumb', 'Resumen')</span>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="text-[#64748B]">Propuesta A · Editorial Private Brokerage</span>
                    <div class="inline-flex border border-[#D8D5CC] rounded-md overflow-hidden bg-white">
                        <span class="px-2.5 py-1 bg-[#101C2C] text-white font-medium">ES</span>
                        <span class="px-2.5 py-1 text-[#64748B]">EN</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-8 py-8 max-w-[1280px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
