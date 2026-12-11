<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Ringkasan Bisnis' }} — M-Space</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            const saved = localStorage.getItem('mspace_theme') || 'light';
            document.documentElement.classList.toggle('dark', saved === 'dark');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body
    x-data="{
        theme: localStorage.getItem('mspace_theme') || 'light',
        sidebarOpen: false,
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('mspace_theme', this.theme);
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
            window.dispatchEvent(new CustomEvent('mspace-theme-changed', { detail: { theme: this.theme } }));
        }
    }"
    class="min-h-screen font-sans bg-[#F8F7FC] text-slate-900 dark:bg-[#0F0E17] dark:text-slate-100 overflow-x-hidden"
>
    @php
        $user = Auth::user();
        $isActive = static fn (string|array $patterns): bool => request()->routeIs($patterns);
    @endphp

    <div class="min-h-screen flex flex-col">
        {{-- TOP HEADER BAR --}}
        <header class="sticky top-0 z-40 h-16 bg-white/90 dark:bg-[#181626]/90 backdrop-blur-md border-b border-slate-100 dark:border-white/10 px-4 lg:px-6 flex items-center justify-between gap-4">
            {{-- Left: Mobile Menu + Brand + Business Name --}}
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-white/10 hover:bg-violet-50 dark:hover:bg-white/10 text-slate-600 dark:text-slate-300"
                    aria-label="Buka Menu"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                        M
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white">M-Space</div>
                        <div class="hidden sm:block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            Asisten Keuangan &amp; Bisnis
                        </div>
                    </div>
                </a>

                <div class="hidden md:flex items-center h-7 pl-4 ml-2 border-l border-slate-200 dark:border-white/10 min-w-0">
                    <span class="px-3 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-xs font-semibold truncate max-w-[240px]">
                        {{ $user->business_name ?: 'Bisnis Saya' }}
                    </span>
                </div>
            </div>

            {{-- Right: Guide Pill, Theme Toggle Pill & User Profile Capsule --}}
            <div class="flex items-center gap-2.5 shrink-0">
                <button
                    type="button"
                    @click="$dispatch('open-onboarding')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-orange-50 dark:bg-orange-500/15 hover:bg-orange-100 dark:hover:bg-orange-500/25 text-orange-600 dark:text-orange-300 text-xs font-semibold transition-colors"
                    title="Buka Panduan Pemakaian"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Panduan</span>
                    <span class="sr-only">[ ? GUIDE ]</span>
                </button>

                <button
                    type="button"
                    @click="toggleTheme()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-violet-50 dark:hover:bg-violet-500/20 text-xs font-semibold text-slate-700 dark:text-slate-200 transition-colors"
                    title="Ganti Tema Terang / Gelap"
                >
                    <template x-if="theme === 'light'">
                        <span class="flex items-center gap-1.5">
                            <span>🌙</span>
                            <span class="hidden sm:inline">Gelap</span>
                        </span>
                    </template>
                    <template x-if="theme === 'dark'">
                        <span class="flex items-center gap-1.5">
                            <span>☀️</span>
                            <span class="hidden sm:inline">Terang</span>
                        </span>
                    </template>
                </button>

                {{-- Profile Dropdown Capsule --}}
                <div class="relative" x-data="{ open: false }">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0F0E17] hover:border-violet-400 transition-colors"
                    >
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-violet-600 to-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <span class="hidden md:inline text-xs font-semibold truncate max-w-[130px]">
                            {{ $user->name }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        @click.outside="open = false"
                        x-transition
                        style="display: none;"
                        class="absolute right-0 mt-2 w-64 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl shadow-lg z-50 overflow-hidden"
                    >
                        <div class="p-4 border-b border-slate-100 dark:border-white/10 bg-slate-50/70 dark:bg-white/5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold truncate">{{ $user->name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-orange-100 text-orange-700' : 'bg-violet-100 text-violet-700' }}">
                                    {{ $user->role }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $user->email }}</div>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-violet-50 dark:hover:bg-white/10 transition-colors">
                                <span>Pengaturan Akun &amp; Bisnis</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-left transition-colors">
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- WORKSPACE SHELL (SIDEBAR + MAIN CONTENT) --}}
        <div class="flex-1 flex relative">
            <div
                x-show="sidebarOpen"
                @click="sidebarOpen = false"
                style="display: none;"
                class="fixed inset-0 top-16 z-30 bg-slate-900/40 backdrop-blur-xs lg:hidden"
            ></div>

            {{-- LEFT MODERN SAAS SIDEBAR --}}
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed lg:sticky top-16 left-0 z-30 w-64 h-[calc(100vh-4rem)] bg-white dark:bg-[#181626] border-r border-slate-100 dark:border-white/10 flex flex-col transition-transform duration-150 shrink-0 overflow-y-auto"
            >
                <nav class="flex-1 p-3.5 space-y-6">
                    {{-- 4 MENU UTAMA --}}
                    <div>
                        <div class="px-3 mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</div>
                        <div class="space-y-1.5">
                            <a
                                href="{{ route('dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $isActive('dashboard') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-500/20 text-violet-600 dark:text-violet-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </span>
                                <span class="truncate">Ringkasan Bisnis</span>
                            </a>

                            <a
                                href="{{ route('calculators.hpp') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $isActive('calculators.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </span>
                                <span class="truncate">Kalkulator Bisnis</span>
                            </a>

                            <a
                                href="{{ route('ai.idea') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $isActive('ai.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-8 h-8 rounded-lg bg-fuchsia-100 dark:bg-fuchsia-500/20 text-fuchsia-600 dark:text-fuchsia-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </span>
                                <span class="truncate">Asisten AI</span>
                            </a>

                            <a
                                href="{{ route('operations.cashflow.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $isActive('operations.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </span>
                                <span class="truncate">Catatan &amp; Stok</span>
                            </a>
                        </div>
                    </div>

                    {{-- LAINNYA --}}
                    <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                        <div class="px-3 mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Lainnya</div>
                        <div class="space-y-1">
                            <a
                                href="{{ route('academy.index') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs transition-colors {{ $isActive('academy.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-7 h-7 rounded-lg bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-300 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </span>
                                <span class="truncate">Akademi Bisnis</span>
                            </a>

                            <a
                                href="{{ route('forum.index') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs transition-colors {{ $isActive('forum.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                            >
                                <span class="w-7 h-7 rounded-lg bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                                </span>
                                <span class="truncate">Forum Diskusi</span>
                            </a>

                            @if($user->isAdmin())
                                <a
                                    href="{{ route('admin.panel') }}"
                                    class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs transition-colors {{ $isActive('admin.*') ? 'bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 font-medium' }}"
                                >
                                    <span class="w-7 h-7 rounded-lg bg-rose-100 dark:bg-rose-500/20 text-rose-600 dark:text-rose-300 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                    </span>
                                    <span class="truncate">Panel Admin</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </nav>

                {{-- Sidebar Footer --}}
                <div class="p-3.5 border-t border-slate-100 dark:border-white/10 bg-slate-50/70 dark:bg-white/5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 truncate max-w-[140px]">{{ $user->business_category ?: 'Umum' }}</span>
                    </div>
                </div>
            </aside>

            {{-- MAIN VIEWPORT --}}
            <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 pb-20">
                <div class="max-w-7xl mx-auto">
                    @if(session('status'))
                        <div class="mb-5 px-4 py-3 rounded-2xl bg-violet-50 dark:bg-violet-500/15 border border-violet-200 dark:border-violet-500/30 text-violet-800 dark:text-violet-200 text-xs font-semibold flex items-center justify-between">
                            <span>{{ session('status') }}</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full bg-white dark:bg-[#181626] text-violet-600">Berhasil</span>
                        </div>
                    @endif

                    <x-module-tabs />

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    {{-- Interactive Onboarding Wizard --}}
    <x-onboarding-wizard />

    {{-- Floating AI Copilot Widget (Tertutup Default) --}}
    <x-ai-copilot-widget />

    @stack('scripts')
</body>
</html>
