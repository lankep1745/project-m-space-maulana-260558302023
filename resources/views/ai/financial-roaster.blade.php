<x-app-layout>
    <x-slot name="title">AI-3 // FINANCIAL ROASTER & ADVISOR</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Asisten AI</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Audit Keuangan &amp; Saran Bisnis AI</h1>
            </div>
            <div class="text-xs font-semibold text-violet-600 dark:text-violet-400">Analisis Otomatis dari Data Keuanganmu</div>
        </div>

        <x-ai-nav active="roaster" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <div class="xl:col-span-5 hud-panel p-6 space-y-4 h-fit">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan Data Saat Ini</span>
                    <h2 class="text-sm font-bold">Data Aktual yang Akan Diperiksa AI</h2>
                </div>

                <div class="grid grid-cols-2 gap-2.5 font-sans text-xs">
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="text-[11px] font-sans text-slate-500">Total Pemasukan</div>
                        <div class="font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $idr($snapshot['total_income']) }}</div>
                    </div>
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="text-[11px] font-sans text-slate-500">Total Pengeluaran</div>
                        <div class="font-bold text-rose-500 mt-1">{{ $idr($snapshot['total_expense']) }}</div>
                    </div>
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="text-[11px] font-sans text-slate-500">Skor Kesehatan</div>
                        <div class="font-bold text-violet-600 dark:text-violet-400 mt-1">{{ $snapshot['health_score'] }}/100 ({{ $snapshot['health_status'] }})</div>
                    </div>
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="text-[11px] font-sans text-slate-500">Stok Menipis / Belum Lunas</div>
                        <div class="font-bold mt-1">{{ $snapshot['low_stock_count'] }} Produk / {{ $snapshot['unpaid_invoices_count'] }} Tagihan</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('ai.roaster.generate') }}" @submit="$dispatch('hud-loading', { label: 'ROASTING FINANCIAL LEDGER & SKU MARGINS...' })">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em]">
                        ROAST &amp; AUDIT KEUANGAN SAYA SEKARANG
                    </button>
                </form>
            </div>

            <div class="xl:col-span-7">
                <x-ai-output-panel :latest-result="$latestResult" :engine-used="$engineUsed" :histories="$histories" />
            </div>
        </div>
    </div>
</x-app-layout>
