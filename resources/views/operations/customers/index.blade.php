<x-app-layout>
    <x-slot name="title">OP-5 // MINI CRM DATABASE PELANGGAN</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div
        class="space-y-4"
        x-data="{
            createOpen: false,
            editOpen: false,
            historyOpen: false,
            editAction: '',
            editForm: { name: '', whatsapp: '', notes: '' },
            historyCustomer: { name: '', invoices: [] },
            openEdit(c) {
                this.editAction = '{{ url('/operations/customers') }}/' + c.id;
                this.editForm = { name: c.name, whatsapp: c.whatsapp, notes: c.notes || '' };
                this.editOpen = true;
            },
            openHistory(c) {
                this.historyCustomer = c;
                this.historyOpen = true;
            },
            idr(val) {
                return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
            }
        }"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-03 // OP-5 CUSTOMER INTELLIGENCE</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Mini CRM (Database Pelanggan)</h1>
            </div>
            <button
                type="button"
                @click="createOpen = true"
                class="px-3.5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[11px] font-bold uppercase tracking-wider"
            >
                + TAMBAH PELANGGAN
            </button>
        </div>

        <x-operations-nav active="customers" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Segmentation KPI Strip --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL CONTACTS</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $customers->count() }} PELANGGAN</div>
            </div>
            <div class="hud-panel p-6 border-violet-300 dark:border-violet-500/40">
                <div class="hud-label text-violet-600 dark:text-violet-400">VIP TIER (SPENT &ge; RP 500K)</div>
                <div class="hud-metric text-2xl font-extrabold text-violet-600 dark:text-violet-400 mt-2">{{ $vipCount }} VIP</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">REPEAT BUYERS (&ge; 2 ORDERS)</div>
                <div class="hud-metric text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $repeatCount }} REPEAT</div>
            </div>
        </div>

        {{-- CRM Table --}}
        <div class="hud-panel p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-white/10 pb-3">
                <div>
                    <span class="hud-label">CUSTOMER DIRECTORY &amp; SEGMENTATION</span>
                    <h2 class="text-sm font-bold">Database Pembeli &amp; Riwayat Transaksi</h2>
                </div>
                <form method="GET" action="{{ route('operations.customers.index') }}" class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / WhatsApp..." class="px-3 py-1.5 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    <button type="submit" class="px-3 py-1.5 bg-violet-600 text-white font-sans text-[10px] font-bold uppercase">SEARCH</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">TIER</th>
                            <th class="py-2 pr-3">NAMA &amp; CATATAN</th>
                            <th class="py-2 pr-3">WHATSAPP</th>
                            <th class="py-2 pr-3 text-center">ORDERS</th>
                            <th class="py-2 pr-3 text-right">TOTAL SPENT</th>
                            <th class="py-2 text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @forelse($customers as $customer)
                            @php
                                $tier = match(true) {
                                    (float) $customer->total_spent >= 500000 => ['label' => 'VIP', 'cls' => 'border-violet-500 bg-violet-500/15 text-violet-600 dark:text-violet-400'],
                                    (int) $customer->total_orders >= 2 => ['label' => 'REPEAT', 'cls' => 'border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'],
                                    default => ['label' => 'NEW', 'cls' => 'border-zinc-400/40 bg-zinc-500/10 text-slate-600 dark:text-slate-300'],
                                };
                                $waChatUrl = 'https://wa.me/' . preg_replace('/\D+/', '', (string) $customer->whatsapp)
                                    . '?text=' . urlencode('Halo ' . $customer->name . ', ada promo terbaru dari ' . (Auth::user()->business_name ?: Auth::user()->name) . ' nih!');
                                $invoicePayload = $customer->invoices->map(fn ($inv) => [
                                    'invoice_number' => $inv->invoice_number,
                                    'total_amount' => (float) $inv->total_amount,
                                    'status' => $inv->status,
                                    'date' => $inv->created_at?->format('Y-m-d'),
                                ])->values()->all();
                            @endphp
                            <tr class="hover:bg-[#F8F7FC] dark:hover:bg-white/5">
                                <td class="py-3 pr-3 whitespace-nowrap">
                                    <span class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase {{ $tier['cls'] }}">
                                        {{ $tier['label'] }}
                                    </span>
                                </td>
                                <td class="py-3 pr-3">
                                    <div class="font-bold">{{ $customer->name }}</div>
                                    @if($customer->notes)
                                        <div class="text-[11px] text-slate-500 max-w-xs truncate">{{ $customer->notes }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 font-sans text-[11px] whitespace-nowrap">+{{ $customer->whatsapp }}</td>
                                <td class="py-3 pr-3 text-center font-sans font-bold">{{ $customer->total_orders }}x</td>
                                <td class="py-3 pr-3 text-right hud-metric font-bold whitespace-nowrap">{{ $idr((float) $customer->total_spent) }}</td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    @php
                                        $historyPayload = [
                                            'name' => $customer->name,
                                            'invoices' => $invoicePayload,
                                        ];
                                        $customerEditPayload = [
                                            'id' => $customer->id,
                                            'name' => $customer->name,
                                            'whatsapp' => $customer->whatsapp,
                                            'notes' => $customer->notes,
                                        ];
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="openHistory(@js($historyPayload))"
                                            class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase"
                                        >INVOICES ({{ count($invoicePayload) }})</button>
                                        <a
                                            href="{{ $waChatUrl }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="px-2 py-1 border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/10 font-sans text-[10px] font-bold uppercase"
                                        >WA CHAT</a>
                                        <button
                                            type="button"
                                            @click="openEdit(@js($customerEditPayload))"
                                            class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase"
                                        >EDIT</button>
                                        <form method="POST" action="{{ route('operations.customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan ini dari CRM?')">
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
                                    BELUM ADA DATA PELANGGAN DI MINI CRM.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- CREATE CUSTOMER MODAL --}}
        <div x-show="createOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="createOpen = false" class="w-full max-w-md hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">ADD NEW CRM CONTACT</span>
                    <button type="button" @click="createOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" action="{{ route('operations.customers.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">NAMA PELANGGAN</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">NO. WHATSAPP</label>
                        <input type="text" name="whatsapp" required placeholder="081234567890" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">CATATAN PREFERENSI</label>
                        <textarea name="notes" rows="2" placeholder="Suka kopi less sugar, size L..." class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        SIMPAN PELANGGAN
                    </button>
                </form>
            </div>
        </div>

        {{-- EDIT CUSTOMER MODAL --}}
        <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="editOpen = false" class="w-full max-w-md hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">EDIT CRM CONTACT</span>
                    <button type="button" @click="editOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" :action="editAction" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="hud-label block mb-1">NAMA PELANGGAN</label>
                        <input type="text" name="name" x-model="editForm.name" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">NO. WHATSAPP</label>
                        <input type="text" name="whatsapp" x-model="editForm.whatsapp" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">CATATAN PREFERENSI</label>
                        <textarea name="notes" rows="2" x-model="editForm.notes" class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        UPDATE PELANGGAN
                    </button>
                </form>
            </div>
        </div>

        {{-- CUSTOMER INVOICE HISTORY MODAL --}}
        <div x-show="historyOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="historyOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label text-violet-600 dark:text-violet-400">CUSTOMER INVOICE HISTORY</span>
                        <h3 class="text-sm font-bold" x-text="historyCustomer.name"></h3>
                    </div>
                    <button type="button" @click="historyOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <div class="space-y-2 max-h-72 overflow-y-auto">
                    <template x-for="inv in historyCustomer.invoices" :key="inv.invoice_number">
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border flex items-center justify-between">
                            <div>
                                <div class="font-sans text-xs font-bold text-violet-600 dark:text-violet-400" x-text="inv.invoice_number"></div>
                                <div class="font-sans text-[10px] text-slate-500" x-text="inv.date"></div>
                            </div>
                            <div class="text-right">
                                <div class="hud-metric text-xs font-bold" x-text="idr(inv.total_amount)"></div>
                                <span
                                    class="font-sans text-[9px] px-1.5 py-0.5 border uppercase"
                                    :class="inv.status === 'paid' ? 'border-emerald-500/40 text-emerald-600' : 'border-violet-500 text-violet-600 dark:text-violet-400'"
                                    x-text="inv.status"
                                ></span>
                            </div>
                        </div>
                    </template>
                    <div x-show="!historyCustomer.invoices || historyCustomer.invoices.length === 0" class="p-4 text-center font-sans text-xs text-slate-500 hud-border">
                        BELUM ADA RIWAYAT INVOICE.
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
