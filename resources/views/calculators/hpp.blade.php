<x-app-layout>
    <x-slot name="title">C-01 // KALKULATOR HPP OTOMATIS</x-slot>

    @php
        $productPayload = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'stock' => (int) $p->stock,
                'min_stock_alert' => (int) $p->min_stock_alert,
                'selling_price' => (float) $p->selling_price,
                'components' => $p->hppComponents->map(fn ($c) => [
                    'component_name' => $c->component_name,
                    'category' => $c->category,
                    'batch_cost' => (float) $c->cost_per_unit,
                ])->values()->all(),
            ];
        })->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            products: @js($productPayload),
            mode: 'new',
            selectedProductId: '',
            name: 'Es Kopi Susu Matcha Fusion',
            sku: 'KS-KMF-001',
            stock: 25,
            min_stock_alert: 5,
            selling_price: 28000,
            batch_units: 1,
            components: [
                { component_name: 'Espresso Blend & Susu Oat', category: 'bahan_baku', batch_cost: 7800 },
                { component_name: 'Cup Double-Wall + Lid + Stiker', category: 'kemasan', batch_cost: 2100 },
                { component_name: 'Upah Barista per Cup', category: 'tenaga_kerja', batch_cost: 1500 },
                { component_name: 'Listrik, Es Batu & Gas', category: 'overhead', batch_cost: 900 },
            ],
            loadProduct() {
                if (!this.selectedProductId) {
                    this.mode = 'new';
                    return;
                }
                const found = this.products.find(p => String(p.id) === String(this.selectedProductId));
                if (!found) return;
                this.mode = 'update';
                this.name = found.name;
                this.sku = found.sku;
                this.stock = found.stock;
                this.min_stock_alert = found.min_stock_alert;
                this.selling_price = found.selling_price;
                this.batch_units = 1;
                this.components = found.components.length
                    ? JSON.parse(JSON.stringify(found.components))
                    : [{ component_name: 'Komponen Utama', category: 'bahan_baku', batch_cost: 0 }];
            },
            addRow() {
                this.components.push({ component_name: '', category: 'bahan_baku', batch_cost: 0 });
            },
            removeRow(index) {
                if (this.components.length > 1) {
                    this.components.splice(index, 1);
                }
            },
            get totalBatchCost() {
                return this.components.reduce((sum, item) => sum + (Number(item.batch_cost) || 0), 0);
            },
            get hppPerUnit() {
                const units = Math.max(1, Number(this.batch_units) || 1);
                return this.totalBatchCost / units;
            },
            get categoryTotals() {
                const units = Math.max(1, Number(this.batch_units) || 1);
                const sums = { bahan_baku: 0, kemasan: 0, tenaga_kerja: 0, overhead: 0 };
                this.components.forEach(c => {
                    if (sums[c.category] !== undefined) {
                        sums[c.category] += (Number(c.batch_cost) || 0) / units;
                    }
                });
                return sums;
            },
            get estimatedMarginPct() {
                const sell = Number(this.selling_price) || 0;
                if (sell <= 0) return 0;
                return ((sell - this.hppPerUnit) / sell) * 100;
            },
            idr(val) {
                return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
            }
        }"
    >
        {{-- Header & Module Switcher --}}
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-01 COGS ENGINE</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Kalkulator HPP Otomatis</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                AUTO-SYNC TO PRODUCTS & HPP_COMPONENTS
            </div>
        </div>

        <x-calculator-nav active="hpp" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                <div class="font-bold uppercase mb-1">VALIDATION ERROR:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('calculators.hpp.save') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            @csrf
            <input type="hidden" name="mode" :value="mode">

            {{-- LEFT PANEL: INPUT PARAMETER & KOMPONEN DINAMIS --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label">PARAMETER INPUT & BREAKDOWN</span>
                        <h2 class="text-sm font-bold">Konfigurasi Produk & Komponen Biaya</h2>
                    </div>
                    <span class="font-sans text-[10px] px-2 py-0.5 border border-violet-200 dark:border-violet-500/30 text-violet-600 dark:text-violet-400 uppercase" x-text="mode === 'update' ? 'MODE: UPDATE SKU' : 'MODE: NEW SKU'"></span>
                </div>

                {{-- Load Existing Product or Create New --}}
                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">LOAD EXISTING PRODUCT (OPTIONAL)</label>
                        <select
                            name="product_id"
                            x-model="selectedProductId"
                            @change="loadProduct()"
                            class="w-full px-2.5 py-2 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                            <option value="">-- Buat Produk Baru --</option>
                            <template x-for="p in products" :key="p.id">
                                <option :value="p.id" x-text="p.sku + ' — ' + p.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">UNIT PRODUKSI PER BATCH</label>
                        <input
                            type="number"
                            name="batch_units"
                            min="1"
                            step="1"
                            x-model.number="batch_units"
                            required
                            class="w-full px-2.5 py-2 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                        <p class="font-sans text-[9px] text-slate-500 mt-1">Isi 1 jika komponen biaya di bawah sudah biaya per unit.</p>
                    </div>
                </div>

                {{-- Product Identity Fields --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">NAMA PRODUK</label>
                        <input
                            type="text"
                            name="name"
                            x-model="name"
                            required
                            class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">KODE SKU</label>
                        <input
                            type="text"
                            name="sku"
                            x-model="sku"
                            required
                            class="w-full px-3 py-2 text-xs font-sans uppercase bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">STOK AWAL (UNIT)</label>
                        <input
                            type="number"
                            name="stock"
                            min="0"
                            x-model.number="stock"
                            required
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">ESTIMASI HARGA JUAL (RP)</label>
                        <input
                            type="number"
                            name="selling_price"
                            min="0"
                            step="100"
                            x-model.number="selling_price"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                {{-- Dynamic HPP Components Table --}}
                <div class="pt-2 border-t border-slate-200 dark:border-white/10">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="hud-label">KOMPONEN BIAYA HPP (<span x-text="components.length"></span> ITEMS)</span>
                        <button
                            type="button"
                            @click="addRow()"
                            class="px-2.5 py-1 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[10px] font-bold uppercase tracking-wider"
                        >
                            + TAMBAH KOMPONEN
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(row, idx) in components" :key="idx">
                            <div class="grid grid-cols-12 gap-2 items-center p-2 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                                <div class="col-span-12 sm:col-span-5">
                                    <input
                                        type="text"
                                        :name="'components[' + idx + '][component_name]'"
                                        x-model="row.component_name"
                                        placeholder="Nama bahan / biaya..."
                                        required
                                        class="w-full px-2.5 py-1.5 text-xs bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                                    >
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                    <select
                                        :name="'components[' + idx + '][category]'"
                                        x-model="row.category"
                                        class="w-full px-2 py-1.5 text-[11px] font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                                    >
                                        <option value="bahan_baku">BAHAN BAKU</option>
                                        <option value="kemasan">KEMASAN</option>
                                        <option value="tenaga_kerja">TENAGA KERJA</option>
                                        <option value="overhead">OVERHEAD</option>
                                    </select>
                                </div>
                                <div class="col-span-4 sm:col-span-3">
                                    <input
                                        type="number"
                                        min="0"
                                        step="50"
                                        :name="'components[' + idx + '][batch_cost]'"
                                        x-model.number="row.batch_cost"
                                        required
                                        class="w-full px-2.5 py-1.5 text-xs font-sans text-right bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                                    >
                                </div>
                                <div class="col-span-2 sm:col-span-1 flex justify-end">
                                    <button
                                        type="button"
                                        @click="removeRow(idx)"
                                        :disabled="components.length <= 1"
                                        class="px-2 py-1.5 hud-border text-rose-500 hover:border-rose-500 disabled:opacity-30 font-sans text-xs"
                                        title="Hapus baris"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL: TELEMETRY OUTPUT, RUMUS TRANSPARAN & SIMPAN --}}
            <div class="xl:col-span-5 space-y-4">
                <div class="hud-panel p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                        <div>
                            <span class="hud-label">TELEMETRY OUTPUT</span>
                            <h2 class="text-sm font-bold">Hasil Kalkulasi HPP Real-Time</h2>
                        </div>
                        <span
                            class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase"
                            :class="estimatedMarginPct >= 30 ? 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : (estimatedMarginPct >= 15 ? 'border-violet-200 dark:border-violet-500/30 text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/15' : 'border-rose-500/40 text-rose-500 bg-rose-500/10')"
                            x-text="estimatedMarginPct >= 30 ? 'MARGIN SEHAT' : (estimatedMarginPct >= 15 ? 'MARGIN TIPIS' : 'MARGIN BAHAYA')"
                        ></span>
                    </div>

                    {{-- Primary Metric --}}
                    <div class="p-4 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40">
                        <div class="hud-label text-violet-600 dark:text-violet-400">TOTAL HPP PER UNIT</div>
                        <div class="hud-metric text-3xl font-extrabold mt-1" x-text="idr(hppPerUnit)"></div>
                        <div class="mt-2 pt-2 border-t border-slate-200 dark:border-white/10 flex justify-between font-sans text-[10px] text-slate-500">
                            <span>TOTAL BIAYA BATCH: <strong class="text-slate-900 dark:text-white" x-text="idr(totalBatchCost)"></strong></span>
                            <span>QTY: <strong class="text-slate-900 dark:text-white" x-text="batch_units + ' UNIT'"></strong></span>
                        </div>
                    </div>

                    {{-- Category Breakdown Bars --}}
                    <div class="space-y-2.5">
                        <div class="hud-label">STRUKTUR BIAYA PER UNIT</div>
                        @php
                            $cats = [
                                ['key' => 'bahan_baku', 'label' => 'Bahan Baku'],
                                ['key' => 'kemasan', 'label' => 'Kemasan'],
                                ['key' => 'tenaga_kerja', 'label' => 'Tenaga Kerja'],
                                ['key' => 'overhead', 'label' => 'Overhead'],
                            ];
                        @endphp
                        @foreach($cats as $cat)
                            <div>
                                <div class="flex justify-between font-sans text-[11px]">
                                    <span class="text-slate-500">{{ $cat['label'] }}</span>
                                    <span class="font-semibold">
                                        <span x-text="idr(categoryTotals['{{ $cat['key'] }}'])"></span>
                                        <span class="text-slate-400 text-[10px]" x-text="'(' + (hppPerUnit > 0 ? Math.round((categoryTotals['{{ $cat['key'] }}'] / hppPerUnit) * 100) : 0) + '%)'"></span>
                                    </span>
                                </div>
                                <div class="h-1 bg-slate-100 dark:bg-white/10 mt-1">
                                    <div class="h-full bg-violet-600" :style="'width:' + (hppPerUnit > 0 ? Math.min(100, (categoryTotals['{{ $cat['key'] }}'] / hppPerUnit) * 100) : 0) + '%'"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Transparent Formula & Margin Check --}}
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border space-y-1.5 font-sans text-[11px]">
                        <div class="hud-label">TRANSPARENT FORMULA</div>
                        <div>HPP/Unit = Σ(Biaya Komponen Batch) ÷ Unit Batch</div>
                        <div class="text-slate-500" x-text="idr(totalBatchCost) + ' ÷ ' + Math.max(1, batch_units) + ' = ' + idr(hppPerUnit)"></div>
                        <div class="pt-1.5 border-t border-slate-200 dark:border-white/10 flex justify-between">
                            <span>PROYEKSI GROSS MARGIN:</span>
                            <span class="font-bold text-violet-600 dark:text-violet-400" x-text="estimatedMarginPct.toFixed(1) + '%'"></span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em] transition-colors"
                    >
                        <span x-text="mode === 'update' ? 'UPDATE PRODUK & KOMPONEN HPP' : 'SIMPAN SEBAGAI PRODUK BARU'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
