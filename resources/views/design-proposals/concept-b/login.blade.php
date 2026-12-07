<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto B · Login — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #0B111A; color: #E2E8F0; letter-spacing: -0.015em; }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden antialiased">
    <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(circle at 50% 0%, rgba(212,180,131,0.12), transparent 55%);"></div>

    <div class="relative z-10 w-full max-w-[400px]">
        <div class="flex items-center justify-center gap-2.5 mb-8">
            <div class="w-8 h-8 rounded-lg bg-[#D4B483] text-[#0B111A] flex items-center justify-center font-bold text-sm">A</div>
            <span class="text-base font-semibold text-white tracking-tight">Ardila Property</span>
        </div>

        <div class="rounded-2xl bg-[#111B29] border border-white/[0.08] p-8 shadow-2xl">
            <h1 class="text-xl font-semibold text-white">Acceso a terminal operativa</h1>
            <p class="text-xs text-[#94A3B8] mt-1.5">Análisis de propiedades On Market · Minneapolis 2026</p>

            <form class="mt-6 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-[#CBD5E1] mb-1.5">Correo corporativo</label>
                    <input type="email" value="admin@ardilaproperty.test"
                           class="w-full rounded-lg bg-[#0B111A] border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-[#D4B483] focus:outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-medium text-[#CBD5E1]">Contraseña</label>
                        <a href="#" class="text-xs text-[#94A3B8] hover:text-[#D4B483]">Recuperar acceso</a>
                    </div>
                    <input type="password" value="••••••••••"
                           class="w-full rounded-lg bg-[#0B111A] border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-[#D4B483] focus:outline-none">
                </div>

                <button type="button"
                        class="w-full mt-2 py-2.5 px-4 rounded-lg bg-[#D4B483] hover:bg-[#E1C598] text-[#0B111A] text-sm font-semibold transition cursor-pointer">
                    Iniciar sesión
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/[0.07] flex items-center justify-between text-[11px] text-[#64748B]">
                <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#168575]"></span>Gemini 3.5 activo</span>
                <span>Concurrencia protegida</span>
            </div>
        </div>
    </div>
</body>
</html>
