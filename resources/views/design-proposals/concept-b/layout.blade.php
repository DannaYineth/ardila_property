<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto B · Obsidian Precision Terminal — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #0B111A; color: #E2E8F0; letter-spacing: -0.01em; }
        .tabular { font-variant-numeric: tabular-nums; }
        .surface { background: #111B29; border: 1px solid rgba(255,255,255,0.08); }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex">
        <!-- Compact Linear-Style Rail -->
        <aside class="w-56 bg-[#0E1622] border-r border-white/[0.07] flex flex-col justify-between shrink-0">
            <div>
                <div class="h-14 px-4 flex items-center justify-between border-b border-white/[0.07]">
                    <div class="flex items-center gap-2.5">
                        <div class="w-6 h-6 rounded bg-[#D4B483] text-[#0B111A] flex items-center justify-center text-xs font-bold">A</div>
                        <span class="text-xs font-semibold text-white tracking-tight">Ardila Property</span>
                    </div>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/[0.06] text-[#94A3B8]">MPLS</span>
                </div>

                <div class="px-3 pt-3">
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-md bg-white/[0.04] border border-white/[0.07] text-xs text-[#64748B]">
                        <span class="flex items-center gap-2"><i data-lucide="search" class="w-3.5 h-3.5"></i>Buscar...</span>
                        <kbd class="text-[10px] px-1 rounded bg-white/[0.06] text-[#94A3B8]">⌘K</kbd>
                    </div>
                </div>

                <nav class="px-3 py-4 space-y-0.5 text-xs">
                    <a href="{{ route('design.proposals.show', ['concept-b', 'dashboard']) }}"
                       class="flex items-center gap-2.5 px-2.5 py-2 rounded-md transition {{ ($active ?? '') === 'dashboard' ? 'bg-white/[0.09] text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.04]' }}">
                        <i data-lucide="activity" class="w-3.5 h-3.5 {{ ($active ?? '') === 'dashboard' ? 'text-[#D4B483]' : '' }}"></i>Overview
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-b', 'properties']) }}"
                       class="flex items-center justify-between px-2.5 py-2 rounded-md transition {{ ($active ?? '') === 'properties' ? 'bg-white/[0.09] text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.04]' }}">
                        <span class="flex items-center gap-2.5"><i data-lucide="building-2" class="w-3.5 h-3.5 {{ ($active ?? '') === 'properties' ? 'text-[#D4B483]' : '' }}"></i>Propiedades</span>
                        <span class="text-[10px] text-[#94A3B8] tabular">33</span>
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-b', 'gemini']) }}"
                       class="flex items-center gap-2.5 px-2.5 py-2 rounded-md transition {{ ($active ?? '') === 'gemini' ? 'bg-white/[0.09] text-white font-medium' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.04]' }}">
                        <i data-lucide="cpu" class="w-3.5 h-3.5 {{ ($active ?? '') === 'gemini' ? 'text-[#168575]' : '' }}"></i>Gemini Studio
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[#94A3B8] hover:text-white hover:bg-white/[0.04]">
                        <i data-lucide="git-compare" class="w-3.5 h-3.5"></i>Comparables
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[#94A3B8] hover:text-white hover:bg-white/[0.04]">
                        <i data-lucide="bar-chart-2" class="w-3.5 h-3.5"></i>Reportes
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[#94A3B8] hover:text-white hover:bg-white/[0.04]">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>Auditoría
                    </a>
                </nav>
            </div>

            <div class="p-3 border-t border-white/[0.07] flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-[#168575]/20 border border-[#168575]/40 text-[#5EEAD4] flex items-center justify-center text-[11px] font-semibold">CR</div>
                <div class="min-w-0">
                    <div class="text-xs font-medium text-white truncate">Camila Rojas</div>
                    <div class="text-[10px] text-[#64748B]">Analista · ES</div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-14 px-6 border-b border-white/[0.07] bg-[#0B111A]/90 backdrop-blur-xs flex items-center justify-between sticky top-0 z-10">
                <div class="text-xs text-[#64748B] flex items-center gap-2">
                    <span>Minneapolis</span>
                    <span>/</span>
                    <span class="text-white font-medium">@yield('crumb', 'Overview')</span>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="text-[#64748B]">Propuesta B · Obsidian Precision Terminal</span>
                    <span class="px-2 py-1 rounded bg-white/[0.06] text-[#D4B483] text-[11px] font-medium">Dark Mode</span>
                </div>
            </header>

            <main class="flex-1 p-6 max-w-[1320px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
