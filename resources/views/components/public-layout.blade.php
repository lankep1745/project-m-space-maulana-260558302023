@props(['title' => null, 'description' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description ?? 'M-Space adalah platform perencanaan bisnis berbasis AI, kalkulator HPP dan margin, serta pencatatan operasional untuk UMKM dan pebisnis modern.' }}">

    <title>{{ $title ?? 'M-Space — Platform Perencanaan Bisnis & Keuangan Modern' }}</title>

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
        mobileOpen: false,
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('mspace_theme', this.theme);
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
            window.dispatchEvent(new CustomEvent('mspace-theme-changed', { detail: { theme: this.theme } }));
        }
    }"
    class="min-h-screen flex flex-col font-sans bg-[#F8F7FC] text-slate-900 dark:bg-[#0F0E17] dark:text-slate-100 antialiased overflow-x-hidden"
>
    <x-public-navbar />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-public-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('.reveal-up');
            if (!elements.length) return;

            if (!('IntersectionObserver' in window)) {
                elements.forEach((el) => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -32px 0px',
            });

            elements.forEach((el) => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>
