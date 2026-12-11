<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk' }} — M-Space</title>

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
</head>
<body
    x-data="{
        theme: localStorage.getItem('mspace_theme') || 'light',
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('mspace_theme', this.theme);
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
        }
    }"
    class="min-h-screen font-sans bg-[#F8F7FC] text-slate-900 dark:bg-[#0F0E17] dark:text-slate-100 flex flex-col justify-between"
>
    {{-- Top Minimal SaaS Bar --}}
    <header class="h-16 bg-white/85 dark:bg-[#181626]/85 backdrop-blur-md border-b border-slate-100 dark:border-white/10 px-4 sm:px-6 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">M</span>
            <div>
                <div class="text-sm font-extrabold tracking-tight">M-Space</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Asisten Keuangan &amp; Bisnis</div>
            </div>
        </a>

        <button
            type="button"
            @click="toggleTheme()"
            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-violet-50 dark:hover:bg-violet-500/20 text-xs font-semibold text-slate-700 dark:text-slate-200 transition-colors"
        >
            <span x-text="theme === 'dark' ? '☀️ Mode Terang' : '🌙 Mode Gelap'"></span>
        </button>
    </header>

    {{-- Centered Rounded Auth Card --}}
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-3xl shadow-md overflow-hidden">
            {{ $slot }}
        </div>
    </main>

    <footer class="py-4 px-6 text-center text-xs text-slate-500 dark:text-slate-400">
        M-Space — Platform Keuangan &amp; Perencanaan Bisnis Gen-Z
    </footer>
</body>
</html>
