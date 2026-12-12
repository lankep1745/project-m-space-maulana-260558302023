@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => request()->routeIs('public.home')],
        ['label' => 'Fitur', 'route' => 'public.features', 'active' => request()->routeIs('public.features')],
        ['label' => 'Preview', 'route' => 'public.preview', 'active' => request()->routeIs('public.preview')],
        ['label' => 'Tentang & FAQ', 'route' => 'public.about', 'active' => request()->routeIs('public.about')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-slate-200/70 dark:border-white/10 bg-white/80 dark:bg-[#0F0E17]/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Brand --}}
        <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 shrink-0 group">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm shadow-violet-500/20 group-hover:scale-[1.03] transition-transform">
                M
            </span>
            <div class="leading-tight">
                <div class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white flex items-center gap-1.5">
                    <span>M-Space</span>
                    <span class="hidden sm:inline-flex px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-violet-100/80 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 border border-violet-200/60 dark:border-violet-500/20">
                        Business OS
                    </span>
                </div>
                <div class="hidden sm:block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                    AI Planner &amp; Keuangan Bisnis
                </div>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden md:flex items-center gap-1 bg-slate-100/80 dark:bg-white/5 p-1 rounded-full border border-slate-200/70 dark:border-white/10">
            @foreach($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all duration-150 {{ $item['active']
                        ? 'bg-white dark:bg-[#181626] text-slate-900 dark:text-white shadow-sm border border-slate-200/70 dark:border-white/10'
                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
            {{-- Theme Toggle --}}
            <button
                type="button"
                @click="toggleTheme()"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-200 dark:border-white/10 bg-white dark:bg-[#181626] text-slate-600 dark:text-slate-300 hover:border-violet-400 dark:hover:border-violet-500/50 hover:text-violet-600 dark:hover:text-violet-300 transition-colors"
                :aria-label="theme === 'dark' ? 'Aktifkan Mode Terang' : 'Aktifkan Mode Gelap'"
                title="Ganti Tema Terang / Gelap"
            >
                <svg x-show="theme === 'light'" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="theme === 'dark'" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>

            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white text-xs font-semibold shadow-sm shadow-violet-600/20 transition-all"
                >
                    <span>Masuk ke Dashboard</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-full text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/10 transition-colors"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-violet-600 dark:hover:bg-violet-200 text-xs font-semibold shadow-sm transition-all"
                >
                    <span>Daftar Gratis</span>
                </a>
            @endauth

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-200 dark:border-white/10 bg-white dark:bg-[#181626] text-slate-700 dark:text-slate-200"
                aria-label="Toggle Menu Navigasi"
            >
                <svg x-show="!mobileOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        style="display: none;"
        class="md:hidden border-t border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] px-4 py-4 space-y-3"
    >
        <nav class="space-y-1">
            @foreach($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="mobileOpen = false"
                    class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ $item['active']
                        ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300'
                        : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="pt-3 border-t border-slate-200/80 dark:border-white/10 flex flex-col gap-2">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="w-full text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold"
                >
                    Masuk ke Dashboard
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="w-full text-center px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/15 text-slate-700 dark:text-slate-200 text-sm font-semibold"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="w-full text-center px-4 py-2.5 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-sm font-semibold"
                >
                    Daftar Gratis
                </a>
            @endauth
        </div>
    </div>
</header>
