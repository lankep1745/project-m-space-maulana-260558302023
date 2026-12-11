<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>M-Space — Asisten Keuangan &amp; Bisnis Gen-Z</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans bg-gradient-to-b from-[#FFFFFF] via-[#F8F7FC] to-[#FFFFFF] text-slate-900 antialiased">
    {{-- Clean SaaS Top Navbar --}}
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-base flex items-center justify-center shadow-sm">
                    M
                </span>
                <div>
                    <span class="text-base font-extrabold tracking-tight text-slate-900">M-Space</span>
                    <span class="hidden sm:inline-block ml-1.5 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-violet-50 text-violet-700">Beta</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                <a href="#fitur" class="hover:text-violet-600 transition-colors">Fitur Utama</a>
                <a href="#kalkulator" class="hover:text-violet-600 transition-colors">Kalkulator</a>
                <a href="#asisten-ai" class="hover:text-violet-600 transition-colors">Asisten AI</a>
                <a href="#akademi" class="hover:text-violet-600 transition-colors">Akademi Bisnis</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 rounded-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold shadow-sm transition-all">
                        Buka Dashboard →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-slate-900 hover:bg-violet-600 text-white text-sm font-semibold shadow-sm transition-all">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Centered Creative SaaS Hero Section --}}
    <section class="relative overflow-hidden pt-16 pb-20 px-4 sm:px-6">
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[680px] h-[340px] rounded-full bg-violet-200/40 blur-3xl"></div>

        <div class="relative max-w-4xl mx-auto text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-violet-50 border border-violet-100 text-violet-700 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                Dirancang Khusus untuk Gen-Z Entrepreneur &amp; UMKM Modern
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                Level Up Bisnis Kamu dengan
                <span class="inline-block px-3.5 py-1 mx-1 rounded-2xl bg-violet-600 text-white shadow-sm">Asisten Keuangan</span>
                &amp;
                <span class="inline-block px-3.5 py-1 mx-1 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-400 text-white shadow-sm">AI Pintar</span>
            </h1>

            <p class="max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed">
                Hitung modal HPP tanpa ribet, simulasi harga jual anti-boncos Shopee &amp; TikTok, catat arus kas harian, hingga konsultasi strategi bisnis bareng AI dalam satu workspace yang nyaman dipakai.
            </p>

            {{-- Primary CTA --}}
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('register') }}" class="px-7 py-3.5 rounded-full bg-violet-600 hover:bg-violet-700 text-white font-bold text-sm shadow-md shadow-violet-500/20 transition-all hover:-translate-y-0.5">
                    Mulai Bisnis Sekarang — Gratis
                </a>
                <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-full bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-semibold text-sm shadow-sm transition-all">
                    Masuk ke Akun
                </a>
            </div>

            {{-- Colorful Feature Pills --}}
            <div class="pt-6 flex flex-wrap items-center justify-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-violet-50 text-violet-700 border border-violet-100 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Hitung HPP
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-50 text-orange-700 border border-orange-100 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Ide Bisnis AI
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Catatan Kas
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-50 text-sky-700 border border-sky-100 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Invoice Otomatis
                </span>
            </div>
        </div>
    </section>

    {{-- Fitur Utama M-Space (3 Column Pastel Header Cards) --}}
    <section id="fitur" class="py-16 px-4 sm:px-6 bg-[#F8F7FC] border-t border-slate-100">
        <div class="max-w-6xl mx-auto space-y-10">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600">Fitur Utama M-Space</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Semua Alat yang Dibutuhkan Bisnis Kamu</h2>
                <p class="text-sm text-slate-600 mt-2">Dirancang simpel tanpa bahasa akuntansi yang bikin pusing. Langsung pakai dari hari pertama jualan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Card 1: Pastel Purple --}}
                <div id="kalkulator" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="bg-violet-50 p-6 border-b border-violet-100">
                        <div class="w-11 h-11 rounded-2xl bg-violet-600 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mt-4">6 Kalkulator Bisnis Pintar</h3>
                    </div>
                    <div class="p-6 text-sm text-slate-600 space-y-3 flex-1">
                        <p>Hitung HPP bahan baku &amp; kemasan, tentukan harga jual setelah potongan Shopee/TikTok/GoFood, cek titik balik modal (BEP), hingga bagi hasil co-founder secara adil.</p>
                        <ul class="space-y-1.5 text-xs font-medium text-slate-700">
                            <li>✓ Simulasi margin anti-boncos</li>
                            <li>✓ Kalkulator promo bundling &amp; B1G1</li>
                            <li>✓ Tersimpan otomatis ke katalog produk</li>
                        </ul>
                    </div>
                </div>

                {{-- Card 2: Pastel Orange --}}
                <div id="asisten-ai" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="bg-orange-50 p-6 border-b border-orange-100">
                        <div class="w-11 h-11 rounded-2xl bg-orange-500 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mt-4">Asisten AI Strategi 24/7</h3>
                    </div>
                    <div class="p-6 text-sm text-slate-600 space-y-3 flex-1">
                        <p>Butuh ide jualan, caption TikTok/Instagram yang menjual, analisis pesaing (SWOT), nama brand unik, atau audit keuangan jujur? Tanya langsung ke asisten AI kami.</p>
                        <ul class="space-y-1.5 text-xs font-medium text-slate-700">
                            <li>✓ Terhubung ke data nyata bisnismu</li>
                            <li>✓ Obrolan berlanjut (multi-turn)</li>
                            <li>✓ Bisa disalin dalam 1 klik</li>
                        </ul>
                    </div>
                </div>

                {{-- Card 3: Pastel Blue --}}
                <div id="akademi" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="bg-sky-50 p-6 border-b border-sky-100">
                        <div class="w-11 h-11 rounded-2xl bg-sky-600 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mt-4">Operasional, Laporan &amp; Akademi</h3>
                    </div>
                    <div class="p-6 text-sm text-slate-600 space-y-3 flex-1">
                        <p>Catat pemasukan &amp; pengeluaran, pantau stok menipis, terbitkan invoice PDF siap kirim ke WhatsApp, unduh laporan Excel, serta belajar dari artikel bisnis singkat.</p>
                        <ul class="space-y-1.5 text-xs font-medium text-slate-700">
                            <li>✓ Invoice PDF &amp; share WhatsApp</li>
                            <li>✓ Export laporan PDF &amp; Excel (.xlsx)</li>
                            <li>✓ Forum diskusi &amp; Akademi Gen-Z</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-100 py-8 px-4 sm:px-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} M-Space — Asisten Keuangan &amp; Bisnis untuk Gen-Z Entrepreneur.
    </footer>
</body>
</html>
