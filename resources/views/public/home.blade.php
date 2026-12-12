<x-public-layout title="M-Space — Perencanaan Bisnis AI &amp; Keuangan Modern untuk UMKM">
    {{-- 1. HERO SECTION --}}
    <section class="relative overflow-hidden public-grid-bg border-b border-slate-200/70 dark:border-white/10">
        {{-- Subtle Background Glow --}}
        <div class="pointer-events-none absolute -top-36 left-1/2 -translate-x-1/2 w-[780px] h-[420px] rounded-full bg-gradient-to-tr from-violet-500/20 via-indigo-500/15 to-amber-400/10 dark:from-violet-600/25 dark:via-indigo-600/20 dark:to-transparent blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20 lg:pt-20 lg:pb-24">
            <div class="max-w-3xl mx-auto text-center space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 dark:bg-[#181626]/90 border border-slate-200/80 dark:border-white/10 shadow-xs text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse-dot"></span>
                    <span>Workspace Terintegrasi: AI Planner, Kalkulator HPP &amp; Cashflow</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.1]">
                    Rancang Bisnis Terukur,
                    <span class="bg-gradient-to-r from-violet-600 via-indigo-600 to-violet-500 dark:from-violet-400 dark:via-indigo-300 dark:to-violet-400 bg-clip-text text-transparent">
                        Jaga Margin Tetap Sehat.
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    Dari menghitung HPP dan harga jual marketplace hingga menyusun strategi bisnis dengan AI Co-Pilot. Semua keputusan finansial dan operasional kini berada dalam satu kendali yang rapi.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white text-sm font-semibold shadow-md shadow-violet-600/20 hover:-translate-y-0.5 transition-all"
                        >
                            <span>Masuk ke Dashboard</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-violet-600 dark:hover:bg-violet-200 text-sm font-semibold shadow-md hover:-translate-y-0.5 transition-all"
                        >
                            <span>Coba Gratis</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endauth

                    <a
                        href="{{ route('public.preview') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/15 hover:border-violet-400 dark:hover:border-violet-500/50 text-slate-800 dark:text-slate-100 text-sm font-semibold shadow-xs hover:-translate-y-0.5 transition-all"
                    >
                        <span>Lihat Demo</span>
                        <svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </a>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Tanpa kartu kredit
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        6 Kalkulator Finansial Siap Pakai
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Ekspor Laporan PDF &amp; Excel
                    </span>
                </div>
            </div>

            {{-- INTERACTIVE DASHBOARD MOCKUP --}}
            <div
                x-data="{
                    activeTab: 'overview',
                    channel: 'shopee',
                    channels: {
                        direct: { name: 'Direct / WhatsApp', fee: 0, netMargin: '48.2%', profit: 'Rp 23.150' },
                        shopee: { name: 'Shopee / Marketplace', fee: 8.5, netMargin: '39.7%', profit: 'Rp 19.070' },
                        tiktok: { name: 'TikTok Shop', fee: 6.5, netMargin: '41.7%', profit: 'Rp 20.030' }
                    }
                }"
                class="mt-12 lg:mt-16 max-w-5xl mx-auto reveal-up"
            >
                <div class="rounded-3xl border border-slate-200/90 dark:border-white/10 bg-white/95 dark:bg-[#181626]/95 shadow-2xl shadow-slate-900/10 dark:shadow-black/50 overflow-hidden backdrop-blur-md">
                    {{-- Mockup Window Bar --}}
                    <div class="px-4 sm:px-6 py-3.5 border-b border-slate-200/80 dark:border-white/10 bg-slate-50/90 dark:bg-white/[0.03] flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-white/20"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-white/20"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-white/20"></span>
                            </div>
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">workspace.m-space.app / ringkasan-bisnis</span>
                        </div>

                        {{-- Interactive Tab Switcher --}}
                        <div class="flex items-center gap-1 bg-slate-200/70 dark:bg-[#0F0E17] p-1 rounded-xl">
                            <button
                                type="button"
                                @click="activeTab = 'overview'"
                                :class="activeTab === 'overview' ? 'bg-white dark:bg-[#181626] text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="px-3 py-1 rounded-lg text-xs font-semibold transition-all"
                            >
                                Ringkasan
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'pricing'"
                                :class="activeTab === 'pricing' ? 'bg-white dark:bg-[#181626] text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="px-3 py-1 rounded-lg text-xs font-semibold transition-all"
                            >
                                Simulasi Margin
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'ai'"
                                :class="activeTab === 'ai' ? 'bg-white dark:bg-[#181626] text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="px-3 py-1 rounded-lg text-xs font-semibold transition-all"
                            >
                                AI Co-Pilot
                            </button>
                        </div>
                    </div>

                    {{-- Mockup Content: Tab 1 (Overview) --}}
                    <div x-show="activeTab === 'overview'" x-transition.opacity.duration.200ms class="p-5 sm:p-8 space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                                <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 font-medium">
                                    <span>Business Health Score</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">Sehat</span>
                                </div>
                                <div class="mt-2 flex items-baseline gap-2">
                                    <span class="text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">88</span>
                                    <span class="text-xs text-slate-400">/ 100</span>
                                </div>
                                <div class="mt-3 h-1.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                                    <div class="h-full w-[88%] rounded-full bg-gradient-to-r from-violet-600 to-emerald-500"></div>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Omzet Bulan Ini</div>
                                <div class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">Rp 28.450.000</div>
                                <div class="mt-2 text-xs font-semibold text-emerald-600 dark:text-emerald-400">+18.4% dari bulan lalu</div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Rata-rata Margin Bersih</div>
                                <div class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">39.7%</div>
                                <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Sudah potong biaya admin kanal</div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">Status Stok &amp; Invoice</div>
                                <div class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">14 Lunas</div>
                                <div class="mt-2 text-xs font-semibold text-amber-600 dark:text-amber-400">2 SKU mendekati batas aman</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                            {{-- Simulated Cashflow Chart --}}
                            <div class="lg:col-span-8 p-5 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                                <div class="flex items-center justify-between mb-5">
                                    <div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white">Arus Kas 6 Bulan Terakhir</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">Perbandingan Pemasukan vs Pengeluaran Operasional</div>
                                    </div>
                                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                                        <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
                                            <span class="w-2.5 h-2.5 rounded-xs bg-violet-600"></span> Pemasukan
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
                                            <span class="w-2.5 h-2.5 rounded-xs bg-slate-300 dark:bg-white/25"></span> Pengeluaran
                                        </span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-6 gap-3 items-end h-36 pt-4">
                                    @foreach([
                                        ['m' => 'Jul', 'in' => '52%', 'out' => '34%'],
                                        ['m' => 'Agu', 'in' => '64%', 'out' => '40%'],
                                        ['m' => 'Sep', 'in' => '58%', 'out' => '36%'],
                                        ['m' => 'Okt', 'in' => '74%', 'out' => '44%'],
                                        ['m' => 'Nov', 'in' => '82%', 'out' => '47%'],
                                        ['m' => 'Des', 'in' => '94%', 'out' => '49%'],
                                    ] as $bar)
                                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                                            <div class="w-full flex items-end justify-center gap-1.5 h-full">
                                                <div class="w-3.5 sm:w-4 rounded-t-md bg-gradient-to-t from-violet-600 to-indigo-500 transition-all duration-300" style="height: {{ $bar['in'] }}"></div>
                                                <div class="w-3.5 sm:w-4 rounded-t-md bg-slate-300/80 dark:bg-white/15" style="height: {{ $bar['out'] }}"></div>
                                            </div>
                                            <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ $bar['m'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Simulated Quick AI Insight --}}
                            <div class="lg:col-span-4 p-5 rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-700 text-white flex flex-col justify-between gap-4">
                                <div class="space-y-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-semibold">
                                        AI Co-Pilot Insight
                                    </span>
                                    <h3 class="text-base font-bold leading-snug">
                                        Rekomendasi Harga &amp; Promo Akhir Pekan
                                    </h3>
                                    <p class="text-xs text-violet-100 leading-relaxed">
                                        Margin produk terlaris masih menyisakan ruang 11% setelah potongan marketplace. Bundling 2 unit dapat menaikkan nilai order rata-rata tanpa menggerus HPP.
                                    </p>
                                </div>
                                <a href="{{ route('public.preview') }}" class="inline-flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold transition-colors">
                                    <span>Uji Simulasi di Halaman Preview</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Mockup Content: Tab 2 (Interactive Pricing Switcher) --}}
                    <div x-show="activeTab === 'pricing'" x-transition.opacity.duration.200ms style="display: none;" class="p-5 sm:p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-5 space-y-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Simulasi Kanal Penjualan</div>
                                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">Pilih kanal, lihat margin bersih seketika</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    Contoh produk: <span class="font-semibold text-slate-800 dark:text-slate-200">Kopi Susu Signature 250ml</span> dengan HPP Rp 24.850 dan harga jual Rp 48.000.
                                </p>
                                <div class="space-y-2 pt-1">
                                    <template x-for="(data, key) in channels" :key="key">
                                        <button
                                            type="button"
                                            @click="channel = key"
                                            :class="channel === key
                                                ? 'border-violet-500 bg-violet-50/70 dark:bg-violet-500/15 text-slate-900 dark:text-white'
                                                : 'border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#0F0E17] text-slate-600 dark:text-slate-300'"
                                            class="w-full px-4 py-3 rounded-xl border text-left flex items-center justify-between text-xs font-semibold transition-all"
                                        >
                                            <span x-text="data.name"></span>
                                            <span class="tabular-nums" x-text="'Admin ' + data.fee + '%'"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <div class="lg:col-span-7 p-6 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/80 dark:border-white/10 space-y-5">
                                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">Kanal Terpilih</div>
                                        <div class="text-base font-bold text-slate-900 dark:text-white" x-text="channels[channel].name"></div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                        Profit Positif
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">HPP per Unit</div>
                                        <div class="mt-1 text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">Rp 24.850</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">Net Profit / Unit</div>
                                        <div class="mt-1 text-lg font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400" x-text="channels[channel].profit"></div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">Margin Bersih</div>
                                        <div class="mt-1 text-lg font-extrabold tabular-nums text-violet-600 dark:text-violet-400" x-text="channels[channel].netMargin"></div>
                                    </div>
                                </div>
                                <div class="pt-2">
                                    <a href="{{ route('public.preview') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-600 dark:text-violet-400 hover:underline">
                                        <span>Buka Kalkulator Interaktif Lengkap</span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mockup Content: Tab 3 (AI Co-Pilot) --}}
                    <div x-show="activeTab === 'ai'" x-transition.opacity.duration.200ms style="display: none;" class="p-5 sm:p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/80 dark:border-white/10 space-y-3">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Prompt Masukan Founder</div>
                                <div class="p-3.5 rounded-xl bg-white dark:bg-[#181626] border border-slate-200/70 dark:border-white/10 text-xs text-slate-700 dark:text-slate-200 leading-relaxed">
                                    "Modal awal Rp 12 juta untuk brand minuman matcha kemasan botol di area kampus. Target jual Rp 22.000/botol. Bagaimana proyeksi BEP dan strategi peluncuran 14 hari pertama?"
                                </div>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <span class="px-2.5 py-1 rounded-lg bg-violet-100/80 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-[11px] font-semibold">AI Business Planner</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200/70 dark:bg-white/10 text-slate-700 dark:text-slate-300 text-[11px] font-semibold">SWOT Analyzer</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200/70 dark:bg-white/10 text-slate-700 dark:text-slate-300 text-[11px] font-semibold">Financial Roaster</span>
                                </div>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/80 dark:border-white/10 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Ringkasan Output AI M-Space</span>
                                    <span class="text-[11px] font-medium text-slate-400">Siap Dieksekusi</span>
                                </div>
                                <ul class="space-y-2.5 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1 w-1.5 h-1.5 rounded-full bg-violet-500 shrink-0"></span>
                                        <span><strong>Alokasi Modal:</strong> Rp 5,2 jt stok bahan &amp; botol, Rp 3,8 jt peralatan dingin, Rp 1,5 jt konten peluncuran, Rp 1,5 jt cadangan kas.</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span><strong>Target BEP Operasional:</strong> Dengan HPP Rp 9.800 dan margin kotor Rp 12.200, balik modal tercapai di 312 botol/bulan atau ~11 botol/hari.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. BENTO GRID: PREVIEW FITUR UTAMA --}}
    <section class="py-20 lg:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="max-w-2xl space-y-3 reveal-up">
            <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Preview Fitur Utama</div>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Satu platform, empat pilar kendali bisnis.
            </h2>
            <p class="text-base text-slate-600 dark:text-slate-400">
                Dirancang agar pebisnis pemula maupun UMKM berkembang bisa menghitung angka penting tanpa spreadsheet rumit.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-6 gap-5">
            {{-- Bento Card 1 (Large): AI Business Planner --}}
            <div class="md:col-span-4 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-6 reveal-up">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-xs font-semibold">
                        <span>AI Co-Pilot &amp; Business Planner</span>
                    </div>
                    <h3 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Validasi ide, analisis SWOT, hingga audit keuangan otomatis
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-xl leading-relaxed">
                        Lima alat AI yang terhubung dengan konteks usahamu: Business Idea Generator, Brand &amp; Slogan Maker, Copywriting Generator, Competitor SWOT Analyzer, dan Financial Roaster.
                    </p>
                </div>

                {{-- Mini Visual Card UI --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Idea &amp; Planner</div>
                        <div class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white">Peta Strategi Modal</div>
                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Rekomendasi model bisnis sesuai budget &amp; risiko.</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">SWOT Matrix</div>
                        <div class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white">Posisi Kompetitor</div>
                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Temukan celah diferensiasi sebelum ekspansi.</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-orange-600 dark:text-orange-400">Financial Roast</div>
                        <div class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white">Deteksi Kebocoran</div>
                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Audit jujur rasio biaya dan margin produkmu.</div>
                    </div>
                </div>
            </div>

            {{-- Bento Card 2 (Side): Kalkulator Keuangan & HPP --}}
            <div class="md:col-span-2 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-6 reveal-up">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-500/15 text-orange-700 dark:text-orange-300 text-xs font-semibold">
                        <span>6 Kalkulator Finansial</span>
                    </div>
                    <h3 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        HPP, Pricing, BEP &amp; Promo Anti-Boncos
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Hitung bahan baku, kemasan, tenaga kerja, overhead, hingga potongan biaya marketplace sebelum memasang harga.
                    </p>
                </div>

                {{-- Mini Receipt UI --}}
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 space-y-2.5 text-xs">
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Bahan Baku &amp; Kemasan</span>
                        <span class="font-semibold tabular-nums text-slate-800 dark:text-slate-200">Rp 18.500</span>
                    </div>
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Tenaga &amp; Overhead</span>
                        <span class="font-semibold tabular-nums text-slate-800 dark:text-slate-200">Rp 6.350</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200 dark:border-white/10 flex justify-between font-bold text-slate-900 dark:text-white">
                        <span>Total HPP / Unit</span>
                        <span class="tabular-nums text-violet-600 dark:text-violet-400">Rp 24.850</span>
                    </div>
                </div>
            </div>

            {{-- Bento Card 3: Operasional Cashflow, Stok & Invoice --}}
            <div class="md:col-span-3 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-6 reveal-up">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-semibold">
                        <span>Operasional Harian</span>
                    </div>
                    <h3 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Cashflow, Inventaris &amp; Invoice Digital
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Catat pemasukan/pengeluaran, pantau peringatan stok menipis, kelola pelanggan (CRM), serta terbitkan invoice PDF siap kirim ke WhatsApp.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="px-4 py-3 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">INV-2026-084 &middot; Pelanggan Retail</span>
                        </div>
                        <span class="font-bold tabular-nums text-emerald-600 dark:text-emerald-400">+Rp 1.450.000</span>
                    </div>
                    <div class="px-4 py-3 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">SKU-MTC-02 &middot; Stok Tersisa 6 Unit</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold">Restock</span>
                    </div>
                </div>
            </div>

            {{-- Bento Card 4: Laporan, Akademi & Forum --}}
            <div class="md:col-span-3 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-6 reveal-up">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 text-xs font-semibold">
                        <span>Analitik &amp; Ekosistem Belajar</span>
                    </div>
                    <h3 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Laporan PDF/Excel, Akademi Bisnis &amp; Forum
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Unduh rekap keuangan rapi kapan saja, pelajari modul bisnis ringkas, dan diskusikan ide produk dengan sesama pebisnis.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="font-bold text-slate-900 dark:text-white">Ekspor Sekali Klik</div>
                        <div class="mt-1 text-slate-500 dark:text-slate-400">Format PDF &amp; Excel (.xlsx) siap arsip.</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="font-bold text-slate-900 dark:text-white">Target &amp; Health Score</div>
                        <div class="mt-1 text-slate-500 dark:text-slate-400">Pantau progres omzet menuju milestone.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center reveal-up">
            <a href="{{ route('public.features') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-600 dark:text-violet-400 hover:underline">
                <span>Pelajari seluruh modul secara mendalam di halaman Fitur</span>
                <span>&rarr;</span>
            </a>
        </div>
    </section>

    {{-- 3. CARA KERJA (3 LANGKAH) --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8 border-y border-slate-200/70 dark:border-white/10 bg-white/70 dark:bg-[#141220]/70">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-2xl mx-auto text-center space-y-3 reveal-up">
                <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Cara Kerja</div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Dari akun baru hingga bisnis terencana dalam hitungan menit
                </h2>
            </div>

            <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    [
                        'step' => '01',
                        'title' => 'Daftar & Atur Profil Usaha',
                        'desc' => 'Buat akun gratis dalam 30 detik, tentukan nama brand dan kategori bisnis agar dashboard dan AI menyesuaikan konteks usahamu.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Hitung HPP & Rencanakan Strategi',
                        'desc' => 'Masukkan komponen biaya produk di Kalkulator HPP, simulasikan harga marketplace, lalu susun rencana eksekusi bersama AI Co-Pilot.',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Pantau Cashflow & Profitabilitas',
                        'desc' => 'Catat arus kas harian, terbitkan invoice, jaga stok aman, dan evaluasi Business Health Score serta laporan PDF/Excel setiap bulan.',
                    ],
                ] as $item)
                    <div class="relative rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-7 shadow-xs reveal-up">
                        <div class="w-10 h-10 rounded-2xl bg-violet-600/10 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 font-extrabold text-sm flex items-center justify-center tabular-nums">
                            {{ $item['step'] }}
                        </div>
                        <h3 class="mt-5 text-lg font-extrabold text-slate-900 dark:text-white">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. CLOSING CTA SECTION --}}
    <section class="py-20 lg:py-24 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-br from-slate-900 via-[#1C1833] to-violet-950 text-white p-8 sm:p-12 lg:p-14 border border-white/10 shadow-xl relative overflow-hidden reveal-up">
            <div class="pointer-events-none absolute -right-24 -top-24 w-72 h-72 rounded-full bg-violet-500/25 blur-3xl"></div>
            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="space-y-3 max-w-xl">
                    <div class="text-xs font-bold uppercase tracking-wider text-violet-300">Siap Mulai</div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Bangun fondasi keuangan bisnis yang rapi mulai hari ini.
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Coba simulasi langsung tanpa login, atau daftar gratis untuk membuka seluruh kalkulator, AI Co-Pilot, dan workspace operasional M-Space.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-full bg-white text-slate-900 hover:bg-violet-100 text-sm font-semibold shadow-sm transition-colors">
                            Masuk ke Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-full bg-white text-slate-900 hover:bg-violet-100 text-sm font-semibold shadow-sm transition-colors">
                            Daftar Gratis Sekarang
                        </a>
                        <a href="{{ route('public.preview') }}" class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/15 text-sm font-semibold transition-colors">
                            Coba Simulasi
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
