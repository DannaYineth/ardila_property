<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concepto C · Login — Ardila Property</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', system-ui, sans-serif; background: #FAF9F6; color: #0F172A; }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between p-6 lg:p-12 antialiased">
    <header class="max-w-6xl w-full mx-auto flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#0F172A] text-[#C5A572] flex items-center justify-center font-extrabold text-sm">A</div>
            <span class="text-sm font-extrabold tracking-tight text-[#0F172A]">Ardila Property</span>
        </div>
        <span class="text-xs font-semibold text-[#64748B]">Minneapolis · On Market 2026</span>
    </header>

    <main class="max-w-6xl w-full mx-auto my-10 grid lg:grid-cols-12 gap-12 items-center">
        <!-- Left: Clean Modernist Form -->
        <div class="lg:col-span-5">
            <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight text-[#0F172A] leading-tight">
                Análisis inmobiliario con claridad financiera.
            </h1>
            <p class="mt-3 text-sm text-[#64748B]">
                Inicia sesión para gestionar propiedades On Market, comparables y extracción estructurada.
            </p>

            <form class="mt-8 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-1.5">Correo electrónico</label>
                    <input type="email" value="admin@ardilaproperty.test"
                           class="w-full rounded-xl bg-white border border-[#DCD9D0] px-4 py-3 text-sm focus:border-[#0F172A] focus:outline-none">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-[#0F172A]">Contraseña</label>
                        <a href="#" class="text-xs font-semibold text-[#0F766E] hover:underline">¿Olvidaste tu contraseña?</a>
                    </div>
                    <input type="password" value="••••••••••"
                           class="w-full rounded-xl bg-white border border-[#DCD9D0] px-4 py-3 text-sm focus:border-[#0F172A] focus:outline-none">
                </div>
                <button type="button"
                        class="w-full py-3 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-sm font-bold transition cursor-pointer">
                    Entrar al espacio de trabajo
                </button>
            </form>
        </div>

        <!-- Right: Architectural Product Preview Card (Ramp/Stripe inspired) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E7E5E0] p-8 shadow-[0_20px_50px_-24px_rgba(15,23,42,0.12)]">
            <div class="flex items-center justify-between pb-6 border-b border-[#F0EFEA]">
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">Ejemplo de ficha estructurada</div>
                    <div class="text-lg font-extrabold text-[#0F172A] mt-0.5">2814 Lyndale Ave S · Uptown</div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#0F766E]/10 text-[#0F766E]">+30.1% margen est.</span>
            </div>

            <div class="grid grid-cols-3 gap-6 py-6 border-b border-[#F0EFEA]">
                <div>
                    <div class="text-xs text-[#64748B]">Precio listado</div>
                    <div class="text-xl font-extrabold tabular mt-1">$289,000</div>
                </div>
                <div>
                    <div class="text-xs text-[#64748B]">Oferta analista</div>
                    <div class="text-xl font-extrabold tabular mt-1 text-[#0F172A]">$248,000</div>
                </div>
                <div>
                    <div class="text-xs text-[#64748B]">ARV objetivo</div>
                    <div class="text-xl font-extrabold tabular mt-1 text-[#0F766E]">$355,000</div>
                </div>
            </div>

            <div class="pt-6 grid grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-[#FAF9F6] p-4">
                    <div class="font-bold text-[#0F172A]">Comparables vinculados</div>
                    <div class="text-[#64748B] mt-1">3 cierres recientes en ZIP 55408 · Prom. $353,225</div>
                </div>
                <div class="rounded-xl bg-[#FAF9F6] p-4">
                    <div class="font-bold text-[#0F172A]">Extracción Gemini</div>
                    <div class="text-[#64748B] mt-1">1,680 sqft (156.1 m²) · 3 hab · 2 baños · Confirmado</div>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-6xl w-full mx-auto text-xs text-[#64748B] flex justify-between">
        <span>Ardila Property · Sistema Operativo Inmobiliario</span>
        <span>Validación humana obligatoria en extracción IA</span>
    </footer>
</body>
</html>
