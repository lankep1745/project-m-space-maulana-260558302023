<x-app-layout>
    <x-slot name="title">OP-1 // CASHFLOW TRACKER</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
        $categories = ['Penjualan Produk', 'Penjualan F&B', 'Penjualan Streetwear', 'Penjualan Bundling', 'Bahan Baku', 'Kemasan', 'Operasional', 'Marketing', 'Gaji & Tenaga Kerja', 'Lainnya'];
    @endphp

    <div
        class="space-y-4"
        x-data="{
            editOpen: false,
            editAction: '',
            editForm: {
                type: 'income',
                category: 'Penjualan Produk',
                amount: 0,
                transaction_date: '',
                description: ''
            },
            openEdit(tx) {
                this.editAction = '{{ url('/operations/cashflow') }}/' + tx.id;
                this.editForm = {
                    type: tx.type,
                    category: tx.category,
                    amount: Number(tx.amount),
                    transaction_date: tx.transaction_date,
                    description: tx.description
                };
                this.editOpen = true;
            }
        }"
    >
        {{-- Header --}}
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-03 // OP-1 CASHFLOW LEDGER</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Cashflow Tracker (Pemasukan &amp; Pengeluaran)</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                REAL-TIME LEDGER CRUD
            </div>
        </div>

        <x-operations-nav active="cashflow" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- KPI Summary Strip --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL PEMASUKAN (INCOME)</div>
                <div class="hud-metric text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">
                    + {{ $idr($totalIncome) }}
                </div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL PENGELUARAN (EXPENSE)</div>
                <div class="hud-metric text-2xl font-extrabold text-rose-600 dark:text-rose-400 mt-2">
                    - {{ $idr($totalExpense) }}
                </div>
            </div>
            <div class="hud-panel p-6 border-violet-300 dark:border-violet-500/40">
                <div class="hud-label text-violet-600 dark:text-violet-400">SALDO BERSIH (NET BALANCE)</div>
                <div class="hud-metric text-2xl font-extrabold mt-2 {{ $netBalance >= 0 ? 'text-slate-900 dark:text-white' : 'text-rose-500' }}">
                    {{ $netBalance < 0 ? '-' : '' }}{{ $idr(abs($netBalance)) }}
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT: QUICK ADD TRANSACTION FORM --}}
            <div class="xl:col-span-4 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">QUICK ENTRY</span>
                    <h2 class="text-sm font-bold">Catat Transaksi Baru</h2>
                </div>

                <form method="POST" action="{{ route('operations.cashflow.store') }}" class="space-y-3">
                    @csrf

                    <div>
                        <label class="hud-label block mb-1">TIPE TRANSAKSI</label>
                        <select name="type" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            <option value="income">INCOME (PEMASUKAN)</option>
                            <option value="expense">EXPENSE (PENGELUARAN)</option>
                        </select>
                    </div>

                    <div>
                        <label class="hud-label block mb-1">KATEGORI</label>
                        <select name="category" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="hud-label block mb-1">NOMINAL (RP)</label>
                            <input type="number" name="amount" min="1" step="100" required placeholder="150000" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">TANGGAL</label>
                            <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>

                    <div>
                        <label class="hud-label block mb-1">DESKRIPSI TRANSAKSI</label>
                        <textarea name="description" rows="2" required placeholder="Contoh: Penjualan 15 cup Kopi Susu Aren..." class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em] transition-colors">
                        + SIMPAN TRANSAKSI
                    </button>
                </form>
            </div>

            {{-- RIGHT: FILTERABLE LEDGER TABLE --}}
            <div class="xl:col-span-8 hud-panel p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-white/10 pb-3">
                    <div>
                        <span class="hud-label">TRANSACTION STREAM</span>
                        <h2 class="text-sm font-bold">Riwayat Arus Kas</h2>
                    </div>

                    <form method="GET" action="{{ route('operations.cashflow.index') }}" class="flex flex-wrap items-center gap-2">
                        <select name="type" class="px-2.5 py-1.5 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            <option value="all" @selected($typeFilter === 'all')>ALL TYPES</option>
                            <option value="income" @selected($typeFilter === 'income')>INCOME ONLY</option>
                            <option value="expense" @selected($typeFilter === 'expense')>EXPENSE ONLY</option>
                        </select>
                        <input type="month" name="month" value="{{ $monthFilter }}" class="px-2.5 py-1.5 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        <button type="submit" class="px-3 py-1.5 bg-violet-600 text-white font-sans text-[10px] font-bold uppercase">FILTER</button>
                        @if($typeFilter !== 'all' || $monthFilter !== '')
                            <a href="{{ route('operations.cashflow.index') }}" class="px-2.5 py-1.5 hud-border font-sans text-[10px] uppercase">RESET</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                                <th class="py-2 pr-3">DATE</th>
                                <th class="py-2 pr-3">TYPE</th>
                                <th class="py-2 pr-3">CATEGORY</th>
                                <th class="py-2 pr-3">DESCRIPTION</th>
                                <th class="py-2 pr-3 text-right">AMOUNT</th>
                                <th class="py-2 text-right">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                            @forelse($transactions as $tx)
                                <tr class="hover:bg-[#F8F7FC] dark:hover:bg-white/5">
                                    <td class="py-2.5 pr-3 font-sans text-[11px] whitespace-nowrap text-slate-500">
                                        {{ $tx->transaction_date?->format('Y-m-d') }}
                                    </td>
                                    <td class="py-2.5 pr-3 whitespace-nowrap">
                                        <span class="font-sans text-[10px] px-1.5 py-0.5 uppercase border {{ $tx->type === 'income' ? 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : 'border-rose-500/40 text-rose-600 dark:text-rose-400 bg-rose-500/10' }}">
                                            {{ $tx->type }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 pr-3 font-medium whitespace-nowrap">{{ $tx->category }}</td>
                                    <td class="py-2.5 pr-3 text-slate-600 dark:text-slate-400 max-w-xs truncate">{{ $tx->description }}</td>
                                    <td class="py-2.5 pr-3 text-right hud-metric font-bold whitespace-nowrap {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $tx->type === 'income' ? '+' : '-' }} {{ $idr((float) $tx->amount) }}
                                    </td>
                                    <td class="py-2.5 text-right whitespace-nowrap">
                                        @php
                                            $txPayload = [
                                                'id' => $tx->id,
                                                'type' => $tx->type,
                                                'category' => $tx->category,
                                                'amount' => (float) $tx->amount,
                                                'transaction_date' => $tx->transaction_date?->format('Y-m-d'),
                                                'description' => $tx->description,
                                            ];
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                @click="openEdit(@js($txPayload))"
                                                class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase"
                                            >EDIT</button>
                                            <form method="POST" action="{{ route('operations.cashflow.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[10px] uppercase">DEL</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center font-sans text-xs text-slate-500">
                                        TIDAK ADA TRANSAKSI PADA FILTER INI.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pt-2">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>

        {{-- EDIT MODAL --}}
        <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="editOpen = false" class="w-full max-w-md hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">EDIT TRANSACTION RECORD</span>
                    <button type="button" @click="editOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" :action="editAction" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="hud-label block mb-1">TIPE</label>
                        <select name="type" x-model="editForm.type" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            <option value="income">INCOME</option>
                            <option value="expense">EXPENSE</option>
                        </select>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">KATEGORI</label>
                        <input type="text" name="category" x-model="editForm.category" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="hud-label block mb-1">NOMINAL (RP)</label>
                            <input type="number" name="amount" min="1" step="100" x-model="editForm.amount" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">TANGGAL</label>
                            <input type="date" name="transaction_date" x-model="editForm.transaction_date" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">DESKRIPSI</label>
                        <textarea name="description" rows="2" x-model="editForm.description" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        UPDATE TRANSAKSI
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
