<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ardila Property') — {{ config('app.name') }}</title>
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
<body class="min-h-screen" x-data="appShell" :class="{ 'sidebar-collapsed': collapsed && !mobile }" @keydown.escape.window="if(sidebarOpen) closeSidebar()">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-[#101C2C] focus:text-white">
        {{ __('Saltar al contenido principal') }}
    </a>

    <div class="min-h-screen flex">
        <!-- Mobile Drawer Backdrop -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity duration-200 ease-out"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-150 ease-out"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeSidebar()"
             class="fixed inset-0 z-30 bg-[#0B111A]/65 backdrop-blur-[2px] lg:hidden"
             style="display: none;"></div>

        <!-- Editorial Midnight Navy Sidebar (consistent anchor in Light & Obsidian Dark) -->
        <aside x-ref="sidebar" :inert="mobile && !sidebarOpen" @keydown="trapSidebar($event)" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="sidebar fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#101C2C] dark:bg-[#0E1622] text-[#F5F5F0] flex flex-col justify-between shrink-0 border-r border-white/[0.08] transition-transform duration-200 ease-[cubic-bezier(0.32,0.72,0,1)]">
            <div class="flex flex-col flex-1 min-h-0">
                <div class="sidebar-brand h-20 px-6 flex items-center justify-between border-b border-white/[0.08]">
                    <a href="{{ route('dashboard') }}" aria-label="Ardila Property — {{ __('Dashboard') }}" title="{{ __('Dashboard') }}" class="flex items-center gap-3">
                        <x-ui.brand inverse />
                    </a>
                    <button type="button" @click="closeSidebar()" class="lg:hidden p-1.5 rounded-md text-[#94A3B8] hover:text-white" aria-label="{{ __('Cerrar navegación') }}">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <nav id="primary-navigation" class="flex-1 px-4 py-5 space-y-1 overflow-y-auto text-[13px]" aria-label="{{ __('Navegación principal') }}">
                    <a href="{{ route('dashboard') }}"
                       aria-label="{{ __('Dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" data-tooltip="{{ __('Dashboard') }}" title="{{ __('Dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                        <i data-lucide="compass" class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-[#C5A572]' : '' }}"></i>
                        <span class="sidebar-label">{{ __('Dashboard') }}</span>
                    </a>

                    <a href="{{ route('properties.index') }}"
                       aria-label="{{ __('Propiedades On Market') }}" aria-current="{{ request()->routeIs('properties.*') ? 'page' : 'false' }}" data-tooltip="{{ __('Propiedades On Market') }}" title="{{ __('Propiedades On Market') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('properties.*') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                        <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('properties.*') ? 'text-[#C5A572]' : '' }}"></i>
                        <span class="sidebar-label">{{ __('Propiedades On Market') }}</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                       aria-label="{{ __('Reportes') }}" aria-current="{{ request()->routeIs('reports.*') ? 'page' : 'false' }}" data-tooltip="{{ __('Reportes') }}" title="{{ __('Reportes') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                        <i data-lucide="file-bar-chart-2" class="w-4 h-4 {{ request()->routeIs('reports.*') ? 'text-[#C5A572]' : '' }}"></i>
                        <span class="sidebar-label">{{ __('Reportes') }}</span>
                    </a>

                    <a href="{{ route('evaluations.index') }}"
                       aria-label="{{ __('Evaluación Académica') }}" aria-current="{{ request()->routeIs('evaluations.*') ? 'page' : 'false' }}" data-tooltip="{{ __('Evaluación Académica') }}" title="{{ __('Evaluación Académica') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('evaluations.*') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                        <i data-lucide="flask-conical" class="w-4 h-4 {{ request()->routeIs('evaluations.*') ? 'text-[#C5A572]' : '' }}"></i>
                        <span class="sidebar-label">{{ __('Evaluación Académica') }}</span>
                    </a>

                    @can('manage-users')
                        <div class="sidebar-label pt-5 pb-1.5 px-3 text-xs font-medium text-[#94A3B8]">
                            {{ __('Administración') }}
                        </div>
                        <a href="{{ route('users.index') }}"
                           aria-label="{{ __('Usuarios') }}" aria-current="{{ request()->routeIs('users.*') ? 'page' : 'false' }}" data-tooltip="{{ __('Usuarios') }}" title="{{ __('Usuarios') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('users.*') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                            <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('users.*') ? 'text-[#C5A572]' : '' }}"></i>
                            <span class="sidebar-label">{{ __('Usuarios') }}</span>
                        </a>
                        <a href="{{ route('audit.index') }}"
                           aria-label="{{ __('Auditoría') }}" aria-current="{{ request()->routeIs('audit.*') ? 'page' : 'false' }}" data-tooltip="{{ __('Auditoría') }}" title="{{ __('Auditoría') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('audit.*') ? 'bg-white/10 text-white font-semibold' : 'text-[#94A3B8] hover:text-white hover:bg-white/[0.05]' }}">
                            <i data-lucide="shield-check" class="w-4 h-4 {{ request()->routeIs('audit.*') ? 'text-[#C5A572]' : '' }}"></i>
                            <span class="sidebar-label">{{ __('Auditoría') }}</span>
                        </a>
                    @endcan
                </nav>
            </div>

            <footer class="p-4 border-t border-white/[0.08]">
                <a href="{{ route('profile.edit') }}" title="{{ __('Mi Perfil') }}" class="flex items-center gap-3 px-2.5 py-2 rounded-lg hover:bg-white/[0.06] transition-colors">
                    <div class="w-8 h-8 rounded-full bg-[#C5A572]/20 border border-[#C5A572]/40 text-[#D4B483] flex items-center justify-center text-xs font-semibold shrink-0">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="sidebar-user min-w-0 flex-1">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-[#94A3B8] truncate">{{ __(auth()->user()->role?->name ?? 'Analista') }}</div>
                    </div>
                </a>
                <button type="button" @click="toggleCollapsed()" :aria-expanded="!collapsed" aria-label="{{ __('Contraer o expandir navegación') }}" class="hidden lg:flex items-center gap-3 mt-3 px-2.5 py-2 text-xs text-[#CBD5E1] rounded-lg hover:bg-white/10 w-full" title="{{ __('Contraer o expandir navegación') }}">
                    <i data-lucide="panel-left" class="w-4 h-4 shrink-0"></i><span class="sidebar-label">{{ __('Contraer navegación') }}</span>
                </button>
            </footer>
        </aside>

        <!-- Main Workspace -->
        <div :inert="mobile && sidebarOpen" class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0">
            <header class="h-16 px-4 lg:px-8 flex items-center justify-between gap-2 border-b border-[var(--border-hairline)] bg-[var(--surface-canvas)]/90 backdrop-blur-xs sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" x-ref="menuButton" @click="openSidebar()" :aria-expanded="sidebarOpen" aria-controls="primary-navigation"
                            class="lg:hidden p-2 rounded-lg text-[var(--text-secondary)] hover:bg-[var(--surface-muted)]"
                            aria-label="{{ __('Abrir menú de navegación') }}">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    @php($mobileContext = match (true) {
                        request()->routeIs('dashboard') => 'Resumen',
                        request()->routeIs('properties.create') => 'Nueva Propiedad',
                        request()->routeIs('properties.edit') => 'Editar propiedad',
                        request()->routeIs('properties.show') => 'Ficha',
                        request()->routeIs('properties.comparables.*') => 'Comparable',
                        request()->routeIs('properties.*') => 'Cartera',
                        request()->routeIs('evaluations.show') => 'Sesión',
                        request()->routeIs('evaluations.*') => 'Evaluación',
                        request()->routeIs('profile.*') => 'Perfil',
                        request()->routeIs('users.*') => 'Usuarios',
                        request()->routeIs('audit.*') => 'Auditoría',
                        default => 'Reportes',
                    })
                    <span class="lg:hidden text-xs font-semibold max-w-24 leading-snug">{{ __($mobileContext) }}</span>
                    <nav class="breadcrumb text-sm text-[var(--text-muted)] hidden lg:flex items-center gap-1.5" aria-label="{{ __('Ruta actual') }}">
                        @yield('breadcrumbs')
                    </nav>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <!-- Theme Switcher (Editorial Light <-> Obsidian Dark) -->
                    <button type="button"
                            @click="dark = (window.ardilaTheme.toggle() === 'dark')"
                            class="ui-press p-2 rounded-lg border border-[var(--border-strong)] bg-[var(--surface-card)] text-[var(--text-secondary)] hover:text-[var(--text-primary)] cursor-pointer"
                            :aria-label="dark ? @js(__('Cambiar a modo claro')) : @js(__('Cambiar a modo oscuro'))"
                            title="{{ __('Cambiar tema') }}">
                        <i x-show="!dark" data-lucide="moon" class="w-4 h-4"></i>
                        <i x-show="dark" data-lucide="sun" class="w-4 h-4 text-[#D4B483]" style="display:none;"></i>
                    </button>

                    <!-- Language Switcher -->
                    <div class="inline-flex rounded-lg border border-[var(--border-strong)] bg-[var(--surface-card)] p-0.5 text-xs font-semibold">
                        <a href="{{ route('locale.switch', 'es') }}"
                           class="px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'es' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">ES</a>
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="px-2.5 py-1 rounded-md transition-colors {{ app()->getLocale() === 'en' ? 'bg-[#101C2C] text-white dark:bg-[#D4B483] dark:text-[#0B111A]' : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">EN</a>
                    </div>

                    <details class="profile-menu relative" @keydown.escape.stop="$el.open = false; $el.querySelector('summary').focus()" @click.outside="$el.open = false">
                        <summary aria-label="{{ __('Menú de perfil') }}" class="ui-press flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-[var(--border-strong)] bg-[var(--surface-card)] list-none cursor-pointer"><i data-lucide="circle-user" class="h-5 w-5"></i></summary>
                        <div class="absolute right-0 top-full mt-2 w-64 rounded-xl border border-[var(--border-strong)] bg-[var(--surface-card)] p-2">
                            <p class="px-3 py-2 text-sm font-semibold break-words">{{ auth()->user()->name }}</p>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-3 text-sm hover:bg-[var(--surface-muted)]">{{ __('Mi Perfil') }}</a>
                            <a href="{{ route('profile.edit') }}#profile-preferences" class="block rounded-lg px-3 py-3 text-sm hover:bg-[var(--surface-muted)]">{{ __('Apariencia') }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="ui-press inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[var(--text-secondary)] hover:text-red-700 dark:hover:text-red-300 border border-[var(--border-strong)] bg-[var(--surface-card)] cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>{{ __('Cerrar sesión') }}</span>
                        </button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>

            <main id="main-content" class="flex-1 px-4 sm:px-6 lg:px-8 py-6 lg:py-8 max-w-[1320px] w-full mx-auto">
                <x-ui.toast />
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (Native App Ergonomics) -->
    <nav :inert="mobile && sidebarOpen" class="mobile-nav lg:hidden fixed bottom-0 inset-x-0 z-20 bg-[var(--surface-card)] border-t border-[var(--border-hairline)] px-2 py-1.5 grid grid-cols-4 gap-1 text-xs font-medium" aria-label="{{ __('Navegación móvil rápida') }}">
        <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="flex flex-col items-center justify-center py-1 rounded-lg {{ request()->routeIs('dashboard') ? 'text-[#101C2C] dark:text-[#D4B483] font-semibold' : 'text-[var(--text-muted)]' }}">
            <img src="{{ asset('brand/ardila-logo.png') }}" width="18" height="18" alt="" class="mb-0.5 rounded-full">
            <span>{{ __('Resumen') }}</span>
        </a>
        <a href="{{ route('properties.index') }}" aria-current="{{ request()->routeIs('properties.*') ? 'page' : 'false' }}" class="flex flex-col items-center justify-center py-1 rounded-lg {{ request()->routeIs('properties.*') ? 'text-[#101C2C] dark:text-[#D4B483] font-semibold' : 'text-[var(--text-muted)]' }}">
            <i data-lucide="building-2" class="w-4 h-4 mb-0.5"></i>
            <span>{{ __('Cartera') }}</span>
        </a>
        <a href="{{ route('profile.edit') }}" aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}" class="flex flex-col items-center justify-center py-1 rounded-lg {{ request()->routeIs('profile.*') ? 'text-[#101C2C] dark:text-[#D4B483] font-semibold' : 'text-[var(--text-muted)]' }}">
            <i data-lucide="circle-user" class="w-4 h-4 mb-0.5"></i>
            <span>{{ __('Mi Perfil') }}</span>
        </a>
        <a href="{{ route('reports.index') }}" aria-current="{{ request()->routeIs('reports.*') ? 'page' : 'false' }}" class="flex flex-col items-center justify-center py-1 rounded-lg {{ request()->routeIs('reports.*') ? 'text-[#101C2C] dark:text-[#D4B483] font-semibold' : 'text-[var(--text-muted)]' }}">
            <i data-lucide="file-bar-chart-2" class="w-4 h-4 mb-0.5"></i>
            <span>{{ __('Reportes') }}</span>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
