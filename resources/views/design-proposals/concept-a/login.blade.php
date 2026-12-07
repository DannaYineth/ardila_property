<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto A · Login — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #F5F5F0; color: #101C2C; }
        .font-editorial { font-family: 'Instrument Serif', Georgia, serif; }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen grid lg:grid-cols-12 antialiased">
    <!-- Left Architectural Brand Canvas -->
    <section class="lg:col-span-7 bg-[#101C2C] text-[#F5F5F0] p-12 lg:p-16 flex flex-col justify-between relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(to right, #C5A572 1px, transparent 1px), linear-gradient(to bottom, #C5A572 1px, transparent 1px); background-size: 64px 64px;"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="w-9 h-9 rounded-md bg-[#C5A572]/15 border border-[#C5A572]/50 flex items-center justify-center">
                <span class="font-editorial text-xl text-[#C5A572]">A</span>
            </div>
            <span class="text-sm font-semibold tracking-wide text-white">ARDILA PROPERTY</span>
        </div>

        <div class="relative z-10 max-w-xl my-12">
            <h1 class="font-editorial text-5xl lg:text-6xl leading-[1.06] text-white tracking-tight">
                Inteligencia inmobiliaria estructurada para el mercado de Minneapolis.
            </h1>
            <p class="mt-6 text-base text-[#94A3B8] leading-relaxed">
                Centraliza oportunidades On Market, valida comparables cerrados y estructura descripciones con asistencia controlada de Google Gemini — manteniendo siempre el criterio humano al mando.
            </p>
        </div>

        <div class="relative z-10 grid grid-cols-3 gap-8 pt-8 border-t border-white/10">
            <div>
                <div class="text-xs text-[#94A3B8]">Mercado activo</div>
                <div class="mt-1 text-lg font-semibold text-white tabular">Minneapolis, MN</div>
            </div>
            <div>
                <div class="text-xs text-[#94A3B8]">Control de cambios</div>
                <div class="mt-1 text-lg font-semibold text-[#C5A572]">Concurrencia segura</div>
            </div>
            <div>
                <div class="text-xs text-[#94A3B8]">Extracción NLP</div>
                <div class="mt-1 text-lg font-semibold text-[#168575]">Validación humana</div>
            </div>
        </div>
    </section>

    <!-- Right Clean Ivory Sign-in -->
    <section class="lg:col-span-5 flex items-center justify-center p-8 lg:p-16 bg-[#F5F5F0]">
        <div class="w-full max-w-sm">
            <div class="mb-8">
                <h2 class="font-editorial text-4xl text-[#101C2C]">Bienvenido de nuevo</h2>
                <p class="mt-2 text-sm text-[#64748B]">Ingresa con tus credenciales de analista o administrador.</p>
            </div>

            <form class="space-y-5">
                <div>
                    <label class="block text-xs font-medium text-[#101C2C] mb-1.5">Correo corporativo</label>
                    <input type="email" value="admin@ardilaproperty.test"
                           class="w-full rounded-lg bg-white border border-[#D8D5CC] px-3.5 py-2.5 text-sm text-[#101C2C] focus:border-[#101C2C] focus:outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-medium text-[#101C2C]">Contraseña</label>
                        <a href="#" class="text-xs text-[#64748B] hover:text-[#101C2C] underline underline-offset-4">¿Olvidaste tu contraseña?</a>
                    </div>
                    <input type="password" value="••••••••••"
                           class="w-full rounded-lg bg-white border border-[#D8D5CC] px-3.5 py-2.5 text-sm text-[#101C2C] focus:border-[#101C2C] focus:outline-none">
                </div>

                <label class="flex items-center gap-2.5 text-xs text-[#64748B]">
                    <input type="checkbox" checked class="rounded border-[#D8D5CC] accent-[#101C2C]">
                    <span>Mantener sesión activa en este equipo</span>
                </label>

                <button type="button"
                        class="w-full py-3 px-4 rounded-lg bg-[#101C2C] hover:bg-[#192B42] text-white text-sm font-semibold tracking-tight transition cursor-pointer">
                    Ingresar a la plataforma
                </button>
            </form>

            <div class="mt-10 pt-6 border-t border-[#E5E3DC] flex items-center justify-between text-xs text-[#64748B]">
                <span>Ardila Property · Plataforma Interna</span>
                <span>ES / EN</span>
            </div>
        </div>
    </section>
</body>
</html>
