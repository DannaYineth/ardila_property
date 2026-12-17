<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') — Ardila Property</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('brand/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('brand/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#101C2C">
    @fonts
    <script>
        (function () {
            let saved; try { saved = localStorage.getItem('ardila_theme'); } catch {}
            if (saved === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh grid lg:grid-cols-12">
    <!-- Left Architectural Brand Canvas -->
    <section class="hidden lg:flex lg:col-span-6 bg-[#101C2C] dark:bg-[#0B111A] text-[#F5F5F0] p-12 xl:p-16 flex-col justify-between relative overflow-hidden border-r border-white/[0.06]">
        <div class="absolute inset-0" x-data="{ photo: 0 }">
            <img src="{{ asset('assets/images/auth/architecture-01.webp') }}" width="1067" height="1600" alt="" aria-hidden="true" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500" :class="photo === 0 ? 'opacity-100' : 'opacity-0'">
            <img src="{{ asset('assets/images/auth/architecture-02.webp') }}" width="1600" height="1067" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-500" :class="photo === 1 ? 'opacity-100' : 'opacity-0'">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B111A]/95 via-[#101C2C]/65 to-[#101C2C]/30"></div>
            <div class="absolute right-6 top-6 z-20 flex gap-2" role="group" aria-label="{{ __('Fotografías de arquitectura') }}">
                <button type="button" @click="photo = 0" :aria-pressed="photo === 0" class="min-h-11 min-w-11 rounded-full border border-white/50 text-sm text-white" :class="photo === 0 ? 'bg-white/20' : 'bg-[#101C2C]/50'" aria-label="{{ __('Fotografía arquitectónica 1') }}">1</button>
                <button type="button" @click="photo = 1" :aria-pressed="photo === 1" class="min-h-11 min-w-11 rounded-full border border-white/50 text-sm text-white" :class="photo === 1 ? 'bg-white/20' : 'bg-[#101C2C]/50'" aria-label="{{ __('Fotografía arquitectónica 2') }}">2</button>
            </div>
        </div>

        <div class="relative z-10 flex items-center gap-3">
            <x-ui.brand inverse :size="64" />
        </div>

        <div class="relative z-10 max-w-xl my-10">
            <h1 class="font-editorial text-4xl xl:text-5xl leading-[1.06] text-white tracking-tight">
                {{ __('Inteligencia inmobiliaria estructurada para el mercado de Minneapolis.') }}
            </h1>
            <p class="mt-6 text-base text-[#E2E8F0] leading-relaxed">
                {{ __('Centraliza oportunidades On Market, compara propiedades cerradas y estructura descripciones con asistencia controlada de Google Gemini — manteniendo siempre la decisión comercial en manos del analista.') }}
            </p>
        </div>

        <div class="relative z-10 grid grid-cols-3 gap-6 pt-8 border-t border-white/10">
            <div>
                <div class="text-xs text-[#CBD5E1]">{{ __('Mercado operativo') }}</div>
                <div class="mt-1 text-base font-semibold text-white">Minneapolis, MN</div>
            </div>
            <div>
                <div class="text-xs text-[#CBD5E1]">{{ __('Integridad de datos') }}</div>
                <div class="mt-1 text-base font-semibold text-[#C5A572]">{{ __('Concurrencia segura') }}</div>
            </div>
            <div>
                <div class="text-xs text-[#CBD5E1]">{{ __('Extracción NLP') }}</div>
                <div class="mt-1 text-base font-semibold text-[#2DD4BF]">{{ __('Validación humana') }}</div>
            </div>
        </div>
    </section>

    <!-- Right Sign-In Canvas -->
    <main id="main-content" class="lg:col-span-6 flex flex-col justify-between p-6 sm:p-10 xl:p-16 bg-[var(--surface-canvas)]">
        <div class="flex items-center justify-between lg:justify-end">
            <div class="flex lg:hidden items-center gap-2.5">
                <span class="dark:hidden"><x-ui.brand /></span><span class="hidden dark:inline-flex"><x-ui.brand inverse /></span>
            </div>
            <div class="inline-flex rounded-lg border border-[var(--border-strong)] bg-[var(--surface-card)] p-0.5 text-xs font-semibold">
                <a href="{{ route('locale.switch', 'es') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'es' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'text-[var(--text-muted)]' }}">ES</a>
                <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'text-[var(--text-muted)]' }}">EN</a>
            </div>
        </div>

        <img src="{{ asset('assets/images/auth/architecture-01.webp') }}" width="1067" height="1600" alt="" aria-hidden="true" class="lg:hidden mt-6 h-32 w-full rounded-xl object-cover" fetchpriority="high">

        <div class="auth-content w-full max-w-sm mx-auto my-10">
            @yield('content')
        </div>

        <div class="pt-6 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs text-[var(--text-muted)]">
            <span>{{ __('Ardila Property · Plataforma Interna') }}</span>
            <span>Minneapolis 2026</span>
        </div>
    </main>
</body>
</html>
