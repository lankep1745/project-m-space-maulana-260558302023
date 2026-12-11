<x-app-layout>
    <x-slot name="title">MOD-18 // EXPORT LAPORAN KEUANGAN</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-04 // MOD-18 FINANCIAL REPORTING ENGINE</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Export Laporan Keuangan (PDF &amp; Excel)</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">DOMPDF + MAATWEBSITE EXCEL .XLSX</div>
        </div>

        {{-- Date Range Filter & Export Actions --}}
        <div class="hud-panel p-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="hud-label block mb-1">TANGGAL MULAI</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                </div>
                <div>
                    <label class="hud-label block mb-1">TANGGAL AKHIR</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                </div>
                <button type="submit" class="px-4 py-2 hud-border hover:border-violet-500 font-sans text-xs font-bold uppercase">
                    PREVIEW DATA
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="px-4 py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider"
                >
                    DOWNLOAD LAPORAN FORMAL PDF
                </a>
                <a
                    href="{{ route('reports.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="px-4 py-2.5 border border-emerald-500/60 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 font-sans text-xs font-bold uppercase tracking-wider"
                >
                    DOWNLOAD REKAP EXCEL (.XLSX)
                </a>
            </div>
        </div>

        {{-- Summary Preview Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">JUMLAH MUTASI</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $summary['count'] }} TX</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL PEMASUKAN</div>
                <div class="hud-metric text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">+ {{ $idr($summary['income']) }}</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL PENGELUARAN</div>
                <div class="hud-metric text-xl font-extrabold text-rose-500 mt-2">- {{ $idr($summary['expense']) }}</div>
            </div>
            <div class="hud-panel p-6 border-violet-300 dark:border-violet-500/40">
                <div class="hud-label text-violet-600 dark:text-violet-400">LABA BERSIH PERIODE</div>
                <div class="hud-metric text-xl font-extrabold mt-2">{{ $idr($summary['net_profit']) }}</div>
            </div>
        </div>

        {{-- Preview Table --}}
        <div class="hud-panel p-6">
            <div class="border-b border-slate-200 dark:border-white/10 pb-2.5 mb-3 flex items-center justify-between">
                <span class="hud-label">MUTATION PREVIEW ({{ $startDate }} — {{ $endDate }})</span>
                <span class="font-sans text-[10px] text-slate-500">{{ $transactions->count() }} ROWS READY</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">DATE</th>
                            <th class="py-2 pr-3">TYPE</th>
                            <th class="py-2 pr-3">CATEGORY</th>
                            <th class="py-2 pr-3">DESCRIPTION</th>
                            <th class="py-2 text-right">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @forelse($transactions as $tx)
                            <tr>
                                <td class="py-2 pr-3 font-sans text-[11px] text-slate-500 whitespace-nowrap">{{ $tx->transaction_date?->format('Y-m-d') }}</td>
                                <td class="py-2 pr-3 font-sans text-[10px] uppercase">{{ $tx->type }}</td>
                                <td class="py-2 pr-3">{{ $tx->category }}</td>
                                <td class="py-2 pr-3 text-slate-600 dark:text-slate-400">{{ $tx->description }}</td>
                                <td class="py-2 text-right hud-metric font-bold {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500' }}">
                                    {{ $tx->type === 'income' ? '+' : '-' }} {{ $idr((float) $tx->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center font-sans text-xs text-slate-500">
                                    TIDAK ADA TRANSAKSI PADA RENTANG TANGGAL INI.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
