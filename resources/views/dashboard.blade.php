<x-app-layout>
    <x-slot name="title">Ringkasan Bisnis</x-slot>

    @php
        $formatIdr = static fn (float|int $val): string => 'Rp ' . number_format($val, 0, ',', '.');
        $score = (int) ($telemetry['health_score'] ?? 0);
        $status = $telemetry['health_status'] ?? 'WARNING';

        $statusLabel = match ($status) {
            'OPTIMAL' => 'Sehat',
            'WARNING' => 'Perlu Perhatian',
            default => 'Kritis',
        };

        $statusColor = match ($status) {
            'OPTIMAL' => 'text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30',
            'WARNING' => 'text-orange-700 dark:text-orange-300 bg-orange-50 dark:bg-orange-500/15 border-orange-200 dark:border-orange-500/30',
            default => 'text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30',
        };

        $hasNoTransactions = $recentTransactions->isEmpty()
            && ($telemetry['total_income'] ?? 0) <= 0
            && ($telemetry['total_expense'] ?? 0) <= 0;

        $circumference = 263.89;
        $dashOffset = $circumference - (($score / 100) * $circumference);
    @endphp

    <div class="space-y-6">
        {{-- 1. KARTU SAMBUTAN + TOMBOL CEPAT --}}
        <div class="rounded-3xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white p-6 sm:p-8 shadow-md shadow-violet-500/15 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-amber-300"></span>
                    {{ Auth::user()->business_name ?: 'Workspace Bisnisku' }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Halo, {{ Auth::user()->name }}!
                </h1>
                <p class="text-sm text-violet-100 max-w-2xl">
                    Pantau arus pemasukan, pengeluaran, dan keuntungan bersih bisnismu dari satu tempat yang rapi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a
                    href="{{ route('operations.cashflow.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold shadow-sm transition-colors"
                >
                    + Catat Transaksi
                </a>
                <a
                    href="{{ route('calculators.hpp') }}"
                    class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold backdrop-blur-xs transition-colors"
                >
                    + Hitung HPP
                </a>
            </div>
        </div>

        {{-- 2. 3 RINGKASAN ANGKA UTAMA SEJAJAR 3 KOLOM --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Total Pemasukan --}}
            <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Pemasukan</span>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ ($telemetry['income_delta'] ?? 0) >= 0 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300' }}">
                        {{ ($telemetry['income_delta'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($telemetry['income_delta'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    {{ $formatIdr($telemetry['total_income'] ?? 0) }}
                </div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                    Seluruh uang masuk tercatat 90 hari terakhir
                </p>
            </div>

            {{-- Total Pengeluaran --}}
            <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-500/15 text-orange-600 dark:text-orange-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Pengeluaran</span>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 dark:bg-white/10 dark:text-slate-300">
                        {{ ($telemetry['expense_delta'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($telemetry['expense_delta'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    {{ $formatIdr($telemetry['total_expense'] ?? 0) }}
                </div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                    Biaya bahan baku, operasional &amp; promosi
                </p>
            </div>

            {{-- Keuntungan Bersih --}}
            <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Keuntungan Bersih</span>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300">
                        Margin {{ number_format($telemetry['profit_margin_pct'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-4 text-2xl font-extrabold tracking-tight {{ ($telemetry['net_profit'] ?? 0) >= 0 ? 'text-violet-600 dark:text-violet-300' : 'text-rose-600' }}">
                    {{ $formatIdr($telemetry['net_profit'] ?? 0) }}
                </div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                    Selisih bersih pemasukan dikurangi pengeluaran
                </p>
            </div>
        </div>

        {{-- 3. PANDUAN 3 LANGKAH (HANYA SAAT TRANSAKSI = 0) & SKOR KESEHATAN BISNIS --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            @if($hasNoTransactions)
                <div class="xl:col-span-7 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-5">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-500/15 text-orange-600 dark:text-orange-300 text-xs font-bold">
                            Panduan Memulai
                        </span>
                        <h2 class="text-lg font-extrabold mt-2">Mulai Bisnis dalam 3 Langkah</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Catatan transaksimu masih kosong. Ikuti 3 langkah praktis ini agar keuangan bisnismu rapi sejak hari pertama:
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <a href="{{ route('calculators.hpp') }}" class="p-4 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-100 dark:border-white/10 hover:border-violet-400 transition-all group">
                            <div class="w-9 h-9 rounded-full bg-violet-100 dark:bg-violet-500/20 text-violet-600 dark:text-violet-300 font-extrabold text-sm flex items-center justify-center">
                                1
                            </div>
                            <div class="text-xs font-bold mt-3 group-hover:text-violet-600">Hitung Modal (HPP)</div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                Hitung bahan baku &amp; kemasan agar modal per unit jelas.
                            </p>
                        </a>

                        <a href="{{ route('calculators.pricing') }}" class="p-4 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-100 dark:border-white/10 hover:border-orange-400 transition-all group">
                            <div class="w-9 h-9 rounded-full bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-300 font-extrabold text-sm flex items-center justify-center">
                                2
                            </div>
                            <div class="text-xs font-bold mt-3 group-hover:text-orange-600">Atur Harga Jual</div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                Simulasi potongan Shopee, TikTok, atau GoFood biar aman.
                            </p>
                        </a>

                        <a href="{{ route('operations.cashflow.index') }}" class="p-4 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-100 dark:border-white/10 hover:border-emerald-400 transition-all group">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-300 font-extrabold text-sm flex items-center justify-center">
                                3
                            </div>
                            <div class="text-xs font-bold mt-3 group-hover:text-emerald-600">Catat Kas Pertama</div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                Input penjualan atau modal awal agar grafik otomatis jalan.
                            </p>
                        </a>
                    </div>
                </div>
            @else
                {{-- Grafik Arus Kas (tampil jika sudah ada transaksi) --}}
                <div
                    class="xl:col-span-7 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm flex flex-col"
                    x-data="dashboardCashflowChart"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-base font-bold">Tren Arus Kas</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan uang masuk &amp; keluar</p>
                        </div>
                        <div class="inline-flex rounded-xl bg-slate-100 dark:bg-white/5 p-1">
                            @foreach([30 => '30 Hari', 60 => '60 Hari', 90 => '90 Hari'] as $days => $label)
                                <button
                                    type="button"
                                    @click="setRange({{ $days }})"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all"
                                    :class="range === {{ $days }} ? 'bg-white dark:bg-[#181626] text-violet-600 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                                >
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative flex-1 min-h-[240px]">
                        <canvas x-ref="cashflowCanvas"></canvas>
                    </div>
                </div>
            @endif

            {{-- Skor Kesehatan Bisnis --}}
            <div class="xl:col-span-5 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold">Skor Kesehatan Bisnis</h2>
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Penilaian otomatis dari arus kas, margin produk, ketersediaan stok, dan tagihan lunas.
                    </p>
                </div>

                <div class="my-5 flex items-center gap-5">
                    <div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
                        <svg class="w-24 h-24 -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" stroke-width="8" class="text-slate-100 dark:text-white/10"/>
                            <circle
                                cx="50"
                                cy="50"
                                r="42"
                                fill="none"
                                stroke="{{ $status === 'OPTIMAL' ? '#10B981' : ($status === 'WARNING' ? '#7C3AED' : '#EF4444') }}"
                                stroke-width="8"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}"
                            />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-extrabold leading-none">{{ $score }}</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">dari 100</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-2.5">
                        @php
                            $breakdown = [
                                ['label' => 'Arus Kas', 'val' => $telemetry['health_breakdown']['cashflow'] ?? 0, 'max' => 40],
                                ['label' => 'Margin Produk', 'val' => $telemetry['health_breakdown']['margin'] ?? 0, 'max' => 30],
                                ['label' => 'Stok Barang', 'val' => $telemetry['health_breakdown']['inventory'] ?? 0, 'max' => 20],
                                ['label' => 'Invoice Lunas', 'val' => $telemetry['health_breakdown']['invoices'] ?? 0, 'max' => 10],
                            ];
                        @endphp
                        @foreach($breakdown as $metric)
                            <div>
                                <div class="flex justify-between text-[11px]">
                                    <span class="text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</span>
                                    <span class="font-bold">{{ $metric['val'] }}/{{ $metric['max'] }}</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-slate-100 dark:bg-white/10 mt-1 overflow-hidden">
                                    <div
                                        class="h-full rounded-full bg-violet-600"
                                        style="width: {{ $metric['max'] > 0 ? round(($metric['val'] / $metric['max']) * 100) : 0 }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs text-slate-500">
                    <span>Nilai Aset Stok: <strong class="text-slate-800 dark:text-slate-200">{{ $formatIdr($telemetry['stock_asset_value'] ?? 0) }}</strong></span>
                    <span>Peringatan Stok: <strong class="text-orange-600">{{ $telemetry['low_stock_count'] ?? 0 }}</strong></span>
                </div>
            </div>
        </div>

        {{-- RINGKASAN OPERASIONAL SINGKAT (TARGET, STOK MENIPIS, TRANSAKSI TERBARU) --}}
        @if(!$hasNoTransactions || $targets->isNotEmpty() || $lowStockProducts->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Transaksi Terakhir --}}
                <div class="lg:col-span-7 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold">Transaksi Terbaru</h2>
                        <a href="{{ route('operations.cashflow.index') }}" class="text-xs font-semibold text-violet-600 hover:underline">
                            Lihat Semua →
                        </a>
                    </div>

                    @if($recentTransactions->isEmpty())
                        <p class="text-xs text-slate-400 py-4 text-center">Belum ada transaksi tercatat.</p>
                    @else
                        <div class="divide-y divide-slate-100 dark:divide-white/10">
                            @foreach($recentTransactions as $tx)
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $tx->description }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $tx->category }} • {{ $tx->transaction_date?->format('d M Y') }}</p>
                                    </div>
                                    <span class="text-xs font-bold shrink-0 {{ $tx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $tx->type === 'income' ? '+' : '-' }}{{ $formatIdr($tx->amount) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Target & Peringatan Stok --}}
                <div class="lg:col-span-5 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm space-y-5">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-base font-bold">Target Omzet &amp; Stok</h2>
                            <a href="{{ route('operations.targets.index') }}" class="text-xs font-semibold text-violet-600 hover:underline">Kelola</a>
                        </div>
                        @if($targets->isEmpty())
                            <p class="text-xs text-slate-400">Belum ada target omzet aktif.</p>
                        @else
                            <div class="space-y-3">
                                @foreach($targets->take(2) as $target)
                                    <div>
                                        <div class="flex justify-between text-xs font-semibold mb-1">
                                            <span class="truncate">{{ $target['title'] }}</span>
                                            <span class="text-violet-600">{{ number_format($target['progress'], 0) }}%</span>
                                        </div>
                                        <div class="h-2 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden">
                                            <div class="h-full rounded-full bg-violet-600" style="width: {{ min(100, $target['progress']) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Stok Hampir Habis</span>
                            <a href="{{ route('operations.inventory.index') }}" class="text-xs font-semibold text-violet-600 hover:underline">Cek Stok</a>
                        </div>
                        @if($lowStockProducts->isEmpty())
                            <p class="text-xs text-emerald-600 font-medium">Semua stok produk aman.</p>
                        @else
                            <div class="space-y-2">
                                @foreach($lowStockProducts->take(3) as $item)
                                    <div class="flex items-center justify-between text-xs px-3 py-2 rounded-xl bg-orange-50 dark:bg-orange-500/10 text-orange-800 dark:text-orange-200">
                                        <span class="font-medium truncate">{{ $item->name }}</span>
                                        <span class="font-bold shrink-0">Sisa {{ $item->stock }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- 4. UNDUH LAPORAN (PDF & EXCEL) --}}
        <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <span class="w-11 h-11 rounded-2xl bg-violet-100 dark:bg-violet-500/20 text-violet-600 dark:text-violet-300 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Unduh Laporan Keuangan</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Ekspor rekapan pemasukan, pengeluaran, dan laba bersih bisnis kamu dalam format PDF resmi atau Excel (.xlsx).
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a
                    href="{{ route('reports.pdf') }}"
                    class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-xs transition-colors"
                >
                    Unduh PDF
                </a>
                <a
                    href="{{ route('reports.excel') }}"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors"
                >
                    Unduh Excel (.xlsx)
                </a>
                <a
                    href="{{ route('reports.index') }}"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-white/10 dark:hover:bg-white/15 text-slate-700 dark:text-slate-200 text-xs font-semibold transition-colors"
                >
                    Filter Tanggal
                </a>
            </div>
        </div>
    </div>

    @if(!$hasNoTransactions)
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('dashboardCashflowChart', () => ({
                    range: 90,
                    chartInstance: null,
                    raw: @js($chartSeries),
                    init() {
                        const attempt = () => {
                            if (typeof window.Chart === 'undefined') {
                                setTimeout(attempt, 50);
                                return;
                            }
                            this.renderChart();
                            window.addEventListener('mspace-theme-changed', () => this.renderChart());
                        };
                        attempt();
                    },
                    setRange(days) {
                        this.range = days;
                        this.renderChart();
                    },
                    renderChart() {
                        const canvas = this.$refs.cashflowCanvas;
                        if (!canvas) return;
                        const ctx = canvas.getContext('2d');
                        if (this.chartInstance) {
                            this.chartInstance.destroy();
                        }

                        const isDark = document.documentElement.classList.contains('dark');
                        const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.8)';
                        const tickColor = isDark ? '#94A3B8' : '#64748B';

                        const sliceStart = Math.max(0, this.raw.labels.length - this.range);
                        const labels = this.raw.labels.slice(sliceStart);
                        const income = this.raw.income.slice(sliceStart);
                        const expense = this.raw.expense.slice(sliceStart);

                        this.chartInstance = new window.Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Pemasukan (Rp)',
                                        data: income,
                                        borderColor: '#7C3AED',
                                        backgroundColor: 'rgba(124, 58, 237, 0.1)',
                                        borderWidth: 2.5,
                                        tension: 0.3,
                                        fill: true,
                                        pointRadius: 2,
                                        pointHoverRadius: 5,
                                    },
                                    {
                                        label: 'Pengeluaran (Rp)',
                                        data: expense,
                                        borderColor: '#F97316',
                                        backgroundColor: 'rgba(249, 115, 22, 0.08)',
                                        borderWidth: 2,
                                        tension: 0.3,
                                        fill: false,
                                        pointRadius: 1.5,
                                        pointHoverRadius: 4,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        align: 'end',
                                        labels: {
                                            usePointStyle: true,
                                            color: tickColor,
                                            font: { family: 'Plus Jakarta Sans, sans-serif', size: 11 }
                                        }
                                    },
                                    tooltip: {
                                        backgroundColor: isDark ? '#181626' : '#0F172A',
                                        padding: 10,
                                        cornerRadius: 10,
                                        callbacks: {
                                            label: (ctx) => ' ' + ctx.dataset.label + ': Rp ' + Number(ctx.raw || 0).toLocaleString('id-ID')
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        ticks: { color: tickColor, maxTicksLimit: 10, font: { family: 'Plus Jakarta Sans, sans-serif', size: 11 } }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: gridColor },
                                        ticks: {
                                            color: tickColor,
                                            font: { family: 'Plus Jakarta Sans, sans-serif', size: 11 },
                                            callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                                        }
                                    }
                                }
                            }
                        });
                    }
                }));
            });
        </script>
    @endif
</x-app-layout>
