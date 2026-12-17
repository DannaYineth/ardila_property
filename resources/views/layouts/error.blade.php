<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title') — Ardila Property</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('brand/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('brand/apple-touch-icon.png') }}">
    @fonts
    <script>
        try { if (localStorage.getItem('ardila_theme') === 'dark') document.documentElement.classList.add('dark'); } catch {}
    </script>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-svh flex items-center justify-center p-6">
    <main class="max-w-md w-full text-center">
        <div class="flex justify-center mb-10"><span class="dark:hidden"><x-ui.brand /></span><span class="hidden dark:inline-flex"><x-ui.brand inverse /></span></div>
        <p class="text-sm text-[var(--text-muted)] mb-3">@yield('code')</p>
        <h1 class="font-editorial text-4xl">@yield('title')</h1>
        <p class="text-sm text-[var(--text-muted)] mt-4 leading-relaxed">@yield('message')</p>
        <div class="mt-8"><x-ui.button :href="route('dashboard')">{{ __('Volver al resumen') }}</x-ui.button></div>
    </main>
</body>
</html>
