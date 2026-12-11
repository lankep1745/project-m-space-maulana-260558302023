<x-app-layout>
    <x-slot name="title">OP-2 // MANAJEMEN STOK & INVENTORY ALERT</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div
        class="space-y-4"
        x-data="{
            createOpen: false,
            editOpen: false,
            editAction: '',
            editForm: {
                name: '',
                sku: '',
                stock: 0,
                min_stock_alert: 5,
                hpp_price: 0,
                selling_price: 0,
                marketplace_platform: 'direct',
                marketplace_fee_percent: 0
            },
            openEdit(p) {
                this.editAction = '{{ url('/operations/inventory') }}/' + p.id;
                this.editForm = {
                    name: p.name,
                    sku: p.sku,
                    stock: Number(p.stock),
                    min_stock_alert: Number(p.min_stock_alert),
                    hpp_price: Number(p.hpp_price),
                    selling_price: Number(p.selling_price),
                    marketplace_platform: p.marketplace_platform,
                    marketplace_fee_percent: Number(p.marketplace_fee_percent)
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
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-03 // OP-2 INVENTORY RADAR</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Manajemen Stok &amp; Inventory Alert</h1>
            </div>
            <button
                type="button"
                @click="createOpen = true"
                class="px-3.5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[11px] font-bold uppercase tracking-wider"
            >
                + TAMBAH PRODUK BARU
            </button>
        </div>

        <x-operations-nav active="inventory" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Inventory Summary KPIs --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL SKU TERDAFTAR</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $totalSkus }} SKU</div>
            </div>
            <div class="hud-panel p-6 {{ $lowStockCount > 0 ? 'border-violet-500' : '' }}">
                <div class="hud-label {{ $lowStockCount > 0 ? 'text-violet-600 dark:text-violet-400' : '' }}">RADAR LOW STOCK ALERT</div>
                <div class="hud-metric text-2xl font-extrabold mt-2 {{ $lowStockCount > 0 ? 'text-violet-600 dark:text-violet-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                    {{ $lowStockCount }} PRODUK
                </div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL NILAI ASET STOK (HPP)</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $idr($totalAssetValue) }}</div>
            </div>
        </div>

        {{-- Filter & Product Catalog Table --}}
        <div class="hud-panel p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-white/10 pb-3">
                <div>
                    <span class="hud-label">PRODUCT CATALOG &amp; TELEMETRY STATUS</span>
                    <h2 class="text-sm font-bold">Daftar Produk &amp; Kontrol Stok Cepat</h2>
                </div>

                <form method="GET" action="{{ route('operations.inventory.index') }}" class="flex flex-wrap items-center gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau SKU..."
                        class="px-3 py-1.5 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                    <select name="status" class="px-2.5 py-1.5 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        <option value="all" @selected($statusFilter === 'all')>ALL STATUS</option>
                        <option value="low_stock" @selected($statusFilter === 'low_stock')>LOW STOCK ONLY</option>
                        <option value="nominal" @selected($statusFilter === 'nominal')>NOMINAL ONLY</option>
                    </select>
                    <button type="submit" class="px-3 py-1.5 bg-violet-600 text-white font-sans text-[10px] font-bold uppercase">SCAN</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">STATUS</th>
                            <th class="py-2 pr-3">SKU / PRODUK</th>
                            <th class="py-2 pr-3 text-right">HPP</th>
                            <th class="py-2 pr-3 text-right">HARGA JUAL</th>
                            <th class="py-2 pr-3 text-center">STOK / MIN</th>
                            <th class="py-2 pr-3 text-center">QUICK STOCK</th>
                            <th class="py-2 text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @forelse($products as $product)
                            @php $isLow = (int) $product->stock <= (int) $product->min_stock_alert; @endphp
                            <tr class="hover:bg-[#F8F7FC] dark:hover:bg-white/5">
                                <td class="py-2.5 pr-3 whitespace-nowrap">
                                    @if($isLow)
                                        <span class="inline-flex items-center gap-1.5 font-sans text-[10px] font-bold px-2 py-0.5 border border-violet-500 bg-violet-500/15 text-violet-600 dark:text-violet-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-violet-600 animate-ping"></span>
                                            LOW STOCK
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-sans text-[10px] font-bold px-2 py-0.5 border border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            NOMINAL
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 pr-3">
                                    <div class="font-sans text-[10px] text-violet-600 dark:text-violet-400">{{ $product->sku }} // {{ strtoupper($product->marketplace_platform) }} ({{ number_format((float) $product->marketplace_fee_percent, 1) }}%)</div>
                                    <div class="font-semibold">{{ $product->name }}</div>
                                </td>
                                <td class="py-2.5 pr-3 text-right hud-metric whitespace-nowrap text-slate-500">{{ $idr((float) $product->hpp_price) }}</td>
                                <td class="py-2.5 pr-3 text-right hud-metric font-bold whitespace-nowrap">{{ $idr((float) $product->selling_price) }}</td>
                                <td class="py-2.5 pr-3 text-center hud-metric whitespace-nowrap">
                                    <span class="font-bold {{ $isLow ? 'text-violet-600 dark:text-violet-400' : '' }}">{{ $product->stock }}</span>
                                    <span class="text-slate-400 text-[10px]"> / {{ $product->min_stock_alert }}</span>
                                </td>
                                <td class="py-2.5 pr-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <form method="POST" action="{{ route('operations.inventory.adjust', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="delta" value="-1">
                                            <button type="submit" class="px-2 py-1 hud-border hover:border-rose-500 font-sans text-[10px] text-rose-500" title="Kurangi 1 (Terjual)">- Terjual</button>
                                        </form>
                                        <form method="POST" action="{{ route('operations.inventory.adjust', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="delta" value="5">
                                            <button type="submit" class="px-2 py-1 hud-border hover:border-emerald-500 font-sans text-[10px] text-emerald-600 dark:text-emerald-400" title="Tambah 5 (Restock)">+5 Restock</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="py-2.5 text-right whitespace-nowrap">
                                    @php
                                        $productEditPayload = [
                                            'id' => $product->id,
                                            'name' => $product->name,
                                            'sku' => $product->sku,
                                            'stock' => $product->stock,
                                            'min_stock_alert' => $product->min_stock_alert,
                                            'hpp_price' => (float) $product->hpp_price,
                                            'selling_price' => (float) $product->selling_price,
                                            'marketplace_platform' => $product->marketplace_platform,
                                            'marketplace_fee_percent' => (float) $product->marketplace_fee_percent,
                                        ];
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="openEdit(@js($productEditPayload))"
                                            class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase"
                                        >EDIT</button>
                                        <form method="POST" action="{{ route('operations.inventory.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini beserta komponen HPP-nya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[10px] uppercase">DEL</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center font-sans text-xs text-slate-500">
                                    BELUM ADA PRODUK DI KATALOG.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- CREATE PRODUCT MODAL --}}
        <div x-show="createOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="createOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">CREATE NEW PRODUCT SKU</span>
                    <button type="button" @click="createOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" action="{{ route('operations.inventory.store') }}" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="hud-label block mb-1">NAMA PRODUK</label>
                            <input type="text" name="name" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">SKU</label>
                            <input type="text" name="sku" required placeholder="MS-NEW-01" class="w-full px-3 py-2 text-xs font-sans uppercase bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">STOK SAAT INI</label>
                            <input type="number" name="stock" min="0" value="20" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">BATAS MIN. ALERT</label>
                            <input type="number" name="min_stock_alert" min="0" value="5" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">HPP (RP)</label>
                            <input type="number" name="hpp_price" min="0" step="100" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">HARGA JUAL (RP)</label>
                            <input type="number" name="selling_price" min="0" step="100" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">PLATFORM JUAL</label>
                            <select name="marketplace_platform" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                <option value="direct">DIRECT (0%)</option>
                                <option value="shopee">SHOPEE</option>
                                <option value="tiktok_shop">TIKTOK SHOP</option>
                                <option value="gofood">GOFOOD / GRABFOOD</option>
                            </select>
                        </div>
                        <div>
                            <label class="hud-label block mb-1">FEE PLATFORM (%)</label>
                            <input type="number" name="marketplace_fee_percent" min="0" max="100" step="0.5" value="0" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        SIMPAN PRODUK BARU
                    </button>
                </form>
            </div>
        </div>

        {{-- EDIT PRODUCT MODAL --}}
        <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="editOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">EDIT PRODUCT SKU</span>
                    <button type="button" @click="editOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" :action="editAction" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="hud-label block mb-1">NAMA PRODUK</label>
                            <input type="text" name="name" x-model="editForm.name" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">SKU</label>
                            <input type="text" name="sku" x-model="editForm.sku" required class="w-full px-3 py-2 text-xs font-sans uppercase bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">STOK SAAT INI</label>
                            <input type="number" name="stock" min="0" x-model="editForm.stock" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">BATAS MIN. ALERT</label>
                            <input type="number" name="min_stock_alert" min="0" x-model="editForm.min_stock_alert" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">HPP (RP)</label>
                            <input type="number" name="hpp_price" min="0" step="100" x-model="editForm.hpp_price" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">HARGA JUAL (RP)</label>
                            <input type="number" name="selling_price" min="0" step="100" x-model="editForm.selling_price" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">PLATFORM JUAL</label>
                            <select name="marketplace_platform" x-model="editForm.marketplace_platform" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                <option value="direct">DIRECT</option>
                                <option value="shopee">SHOPEE</option>
                                <option value="tiktok_shop">TIKTOK SHOP</option>
                                <option value="gofood">GOFOOD</option>
                            </select>
                        </div>
                        <div>
                            <label class="hud-label block mb-1">FEE PLATFORM (%)</label>
                            <input type="number" name="marketplace_fee_percent" min="0" max="100" step="0.5" x-model="editForm.marketplace_fee_percent" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        UPDATE PRODUK
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
