<x-app-layout>
    <x-slot name="title">OP-3 // INVOICE & STRUK DIGITAL</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
        $productCatalog = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->selling_price,
        ])->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            createOpen: false,
            catalog: @js($productCatalog),
            customerMode: '{{ $customers->isNotEmpty() ? 'existing' : 'new' }}',
            discount: 0,
            items: [
                { product_id: '', name: '{{ addslashes($products->first()?->name ?? 'Produk Custom') }}', qty: 1, price: {{ (int) ($products->first()?->selling_price ?? 25000) }} }
            ],
            pickProduct(idx) {
                const row = this.items[idx];
                const found = this.catalog.find(p => String(p.id) === String(row.product_id));
                if (found) {
                    row.name = found.name;
                    row.price = Number(found.price);
                }
            },
            addItem() {
                this.items.push({ product_id: '', name: '', qty: 1, price: 0 });
            },
            removeItem(idx) {
                if (this.items.length > 1) this.items.splice(idx, 1);
            },
            get subtotal() {
                return this.items.reduce((s, r) => s + ((Number(r.qty) || 0) * (Number(r.price) || 0)), 0);
            },
            get totalAmount() {
                return Math.max(0, this.subtotal - (Number(this.discount) || 0));
            },
            idr(val) {
                return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
            }
        }"
    >
        {{-- Header --}}
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-03 // OP-3 DIGITAL BILLING &amp; PDF</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Invoice &amp; Struk Digital Generator</h1>
            </div>
            <button
                type="button"
                @click="createOpen = true"
                class="px-3.5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[11px] font-bold uppercase tracking-wider"
            >
                + BUAT INVOICE BARU
            </button>
        </div>

        <x-operations-nav active="invoices" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- KPI Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL INVOICE DITERBITKAN</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $invoices->count() }} DOCS</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TERBAYAR (PAID SETTLEMENT)</div>
                <div class="hud-metric text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $idr($paidTotal) }}</div>
            </div>
            <div class="hud-panel p-6 {{ $unpaidTotal > 0 ? 'border-violet-300 dark:border-violet-500/40' : '' }}">
                <div class="hud-label text-violet-600 dark:text-violet-400">MENUNGGU PEMBAYARAN (UNPAID)</div>
                <div class="hud-metric text-2xl font-extrabold text-violet-600 dark:text-violet-400 mt-2">{{ $idr($unpaidTotal) }}</div>
            </div>
        </div>

        {{-- Invoices Table --}}
        <div class="hud-panel p-6 space-y-3">
            <div class="border-b border-slate-200 dark:border-white/10 pb-2.5 flex items-center justify-between">
                <div>
                    <span class="hud-label">BILLING LEDGER</span>
                    <h2 class="text-sm font-bold">Daftar Invoice &amp; Aksi Cepat (PDF / WhatsApp)</h2>
                </div>
                <span class="font-sans text-[10px] text-slate-500">AUTO-SYNC KE CASHFLOW &amp; CRM SAAT PAID</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">INVOICE #</th>
                            <th class="py-2 pr-3">PELANGGAN</th>
                            <th class="py-2 pr-3">ITEMS</th>
                            <th class="py-2 pr-3 text-right">TOTAL</th>
                            <th class="py-2 pr-3 text-center">STATUS</th>
                            <th class="py-2 text-right">ACTIONS (PDF / WA)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @forelse($invoices as $inv)
                            @php
                                $items = is_array($inv->items_json) ? $inv->items_json : [];
                                $customerName = $inv->customer?->name ?? 'Walk-in Customer';
                                $waDigits = preg_replace('/\D+/', '', (string) ($inv->customer?->whatsapp ?? ''));
                                $itemSummary = collect($items)->map(fn ($it) => ($it['qty'] ?? 1) . 'x ' . ($it['name'] ?? 'Item'))->implode(', ');
                                $waText = urlencode("Halo {$customerName}, berikut rincian tagihan dari " . (Auth::user()->business_name ?: Auth::user()->name) . ":\n\nNo. Invoice: {$inv->invoice_number}\nItem: {$itemSummary}\nTotal Tagihan: " . $idr((float) $inv->total_amount) . "\nStatus: " . strtoupper($inv->status) . "\n\nTerima kasih!");
                                $waUrl = $waDigits !== '' ? "https://wa.me/{$waDigits}?text={$waText}" : "https://wa.me/?text={$waText}";
                            @endphp
                            <tr class="hover:bg-[#F8F7FC] dark:hover:bg-white/5">
                                <td class="py-3 pr-3 font-sans font-bold text-violet-600 dark:text-violet-400 whitespace-nowrap">
                                    {{ $inv->invoice_number }}
                                    <div class="text-[9px] text-slate-400 font-normal">{{ $inv->created_at?->format('Y-m-d') }}</div>
                                </td>
                                <td class="py-3 pr-3">
                                    <div class="font-semibold">{{ $customerName }}</div>
                                    @if($inv->customer?->whatsapp)
                                        <div class="font-sans text-[10px] text-slate-500">+{{ $inv->customer->whatsapp }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 text-slate-600 dark:text-slate-400 max-w-xs truncate">
                                    {{ $itemSummary }}
                                </td>
                                <td class="py-3 pr-3 text-right hud-metric font-extrabold whitespace-nowrap">
                                    {{ $idr((float) $inv->total_amount) }}
                                    @if((float) $inv->discount > 0)
                                        <div class="font-sans text-[9px] text-slate-500 font-normal">Disc: {{ $idr((float) $inv->discount) }}</div>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 text-center whitespace-nowrap">
                                    <form method="POST" action="{{ route('operations.invoices.status', $inv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $inv->status === 'paid' ? 'unpaid' : 'paid' }}">
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 border font-sans text-[10px] font-bold uppercase transition-colors {{ $inv->status === 'paid' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/20' : 'border-violet-500 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400 hover:bg-violet-600 hover:text-white' }}"
                                            title="Klik untuk ubah status PAID / UNPAID"
                                        >
                                            {{ strtoupper($inv->status) }} ↻
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a
                                            href="{{ route('operations.invoices.pdf', $inv) }}"
                                            class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] font-bold uppercase"
                                        >
                                            PDF
                                        </a>
                                        <a
                                            href="{{ $waUrl }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="px-2 py-1 border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/10 font-sans text-[10px] font-bold uppercase"
                                        >
                                            WA SHARE
                                        </a>
                                        <form method="POST" action="{{ route('operations.invoices.destroy', $inv) }}" onsubmit="return confirm('Hapus invoice ini?')">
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
                                    BELUM ADA INVOICE. KLIK "+ BUAT INVOICE BARU".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- CREATE INVOICE MODAL --}}
        <div x-show="createOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 overflow-y-auto">
            <div @click.outside="createOpen = false" class="w-full max-w-2xl hud-panel p-6 space-y-4 my-6">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">GENERATE DIGITAL INVOICE</span>
                    <button type="button" @click="createOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" action="{{ route('operations.invoices.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="customer_mode" :value="customerMode">

                    {{-- Customer Selector --}}
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="hud-label">DATA PELANGGAN</span>
                            <div class="flex border border-slate-200 dark:border-white/10">
                                <button type="button" @click="customerMode = 'existing'" :class="customerMode === 'existing' ? 'bg-violet-600 text-white' : ''" class="px-2.5 py-1 font-sans text-[10px] uppercase">PILIH DARI CRM</button>
                                <button type="button" @click="customerMode = 'new'" :class="customerMode === 'new' ? 'bg-violet-600 text-white' : ''" class="px-2.5 py-1 border-l border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase">PELANGGAN BARU</button>
                            </div>
                        </div>

                        <div x-show="customerMode === 'existing'">
                            <select name="customer_id" :required="customerMode === 'existing'" class="w-full px-3 py-2 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->name }} (+{{ $cust->whatsapp }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="customerMode === 'new'" style="display: none;" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="hud-label block mb-1">NAMA PELANGGAN</label>
                                <input type="text" name="new_customer_name" :required="customerMode === 'new'" placeholder="Nama pembeli" class="w-full px-3 py-2 text-xs bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                            <div>
                                <label class="hud-label block mb-1">NO. WHATSAPP</label>
                                <input type="text" name="new_customer_whatsapp" :required="customerMode === 'new'" placeholder="081234567890" class="w-full px-3 py-2 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                        </div>
                    </div>

                    {{-- Multi-Item Lines --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="hud-label">ITEM PRODUK / JASA</span>
                            <button type="button" @click="addItem()" class="px-2.5 py-1 bg-violet-600 text-white font-sans text-[10px] font-bold uppercase">+ ITEM</button>
                        </div>

                        <template x-for="(row, idx) in items" :key="idx">
                            <div class="grid grid-cols-12 gap-2 p-2 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border items-center">
                                <div class="col-span-12 sm:col-span-4">
                                    <select x-model="row.product_id" @change="pickProduct(idx)" class="w-full px-2 py-1.5 text-[11px] font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                        <option value="">-- Custom Item --</option>
                                        <template x-for="p in catalog" :key="p.id">
                                            <option :value="p.id" x-text="p.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="col-span-12 sm:col-span-3">
                                    <input type="text" :name="'items[' + idx + '][name]'" x-model="row.name" required placeholder="Nama item" class="w-full px-2 py-1.5 text-xs bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-4 sm:col-span-2">
                                    <input type="number" min="1" :name="'items[' + idx + '][qty]'" x-model.number="row.qty" required class="w-full px-2 py-1.5 text-xs font-sans text-center bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-6 sm:col-span-2">
                                    <input type="number" min="0" step="500" :name="'items[' + idx + '][price]'" x-model.number="row.price" required class="w-full px-2 py-1.5 text-xs font-sans text-right bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-2 sm:col-span-1 flex justify-end">
                                    <button type="button" @click="removeItem(idx)" :disabled="items.length <= 1" class="px-2 py-1.5 hud-border text-rose-500 disabled:opacity-30 font-sans text-xs">×</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Discount, Status & Live Summary --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        <div>
                            <label class="hud-label block mb-1">DISKON (RP)</label>
                            <input type="number" name="discount" min="0" step="500" x-model.number="discount" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">STATUS AWAL</label>
                            <select name="status" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                <option value="unpaid">UNPAID</option>
                                <option value="paid">PAID (AUTO CASHFLOW)</option>
                            </select>
                        </div>
                        <div class="p-2.5 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40 text-right">
                            <div class="hud-label text-violet-600 dark:text-violet-400">TOTAL TAGIHAN</div>
                            <div class="hud-metric text-base font-extrabold" x-text="idr(totalAmount)"></div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        TERBITKAN INVOICE DIGITAL
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
