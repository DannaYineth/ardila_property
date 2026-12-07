<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto C · Architectural Modernist — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', system-ui, sans-serif; background: #FAF9F6; color: #0F172A; }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    <!-- Top-Nav Full-Width Architecture (Reclaims 256px horizontal space for wide financial tables) -->
    <header class="bg-white border-b border-[#E7E5E0] sticky top-0 z-20">
        <div class="max-w-[1380px] mx-auto px-6 lg:px-10 h-16 flex items-center justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('design.proposals.show', ['concept-c', 'dashboard']) }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#0F172A] text-[#C5A572] flex items-center justify-center font-extrabold text-sm">A</div>
                    <span class="text-sm font-extrabold tracking-tight text-[#0F172A]">Ardila Property</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-xs font-semibold">
                    <a href="{{ route('design.proposals.show', ['concept-c', 'dashboard']) }}"
                       class="px-3.5 py-2 rounded-lg transition {{ ($active ?? '') === 'dashboard' ? 'bg-[#0F172A] text-white' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-[#F3F2EE]' }}">
                        Resumen
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-c', 'properties']) }}"
                       class="px-3.5 py-2 rounded-lg transition {{ ($active ?? '') === 'properties' ? 'bg-[#0F172A] text-white' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-[#F3F2EE]' }}">
                        Propiedades
                    </a>
                    <a href="{{ route('design.proposals.show', ['concept-c', 'gemini']) }}"
                       class="px-3.5 py-2 rounded-lg transition {{ ($active ?? '') === 'gemini' ? 'bg-[#0F172A] text-white' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-[#F3F2EE]' }}">
                        Extracción Gemini
                    </a>
                    <a href="#" class="px-3.5 py-2 rounded-lg text-[#64748B] hover:text-[#0F172A] hover:bg-[#F3F2EE]">Reportes</a>
                    <a href="#" class="px-3.5 py-2 rounded-lg text-[#64748B] hover:text-[#0F172A] hover:bg-[#F3F2EE]">Evaluación</a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <span class="hidden lg:inline text-[#64748B]">Propuesta C · Architectural Modernist</span>
                <span class="px-2.5 py-1 rounded-full bg-[#F3F2EE] text-[#0F172A] font-semibold">ES</span>
                <div class="w-8 h-8 rounded-full bg-[#0F172A] text-white flex items-center justify-center text-xs font-bold">CR</div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-[1380px] w-full mx-auto px-6 lg:px-10 py-8">
        @yield('content')
    </main>
</body>
</html>
