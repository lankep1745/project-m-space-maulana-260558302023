<x-app-layout>
    <x-slot name="title">C-05 // KALKULATOR PROMO & DISKON</x-slot>

    @php
        $productPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'hpp_price' => (float) $p->hpp_price,
            'selling_price' => (float) $p->selling_price,
            'marketplace_fee_percent' => (float) $p->marketplace_fee_percent,
        ])->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            products: @js($productPayload),
            selectedProductId: '',
            mode: 'discount',
            normalPrice: 159000,
            hpp: 77000,
            feePercent: 6.5,
            // Mode A: Discount %
            discountPercent: 20,
            // Mode B: Bundling
            bundleQty: 2,
            bundlePrice: 265000,
            bundleExtraCost: 5000,
            // Mode C: B1G1
            b1g1Price: 159000,
            b1g1ExtraPack: 2500,

            loadProduct() {
                const found = this.products.find(p => String(p.id) === String(this.selectedProductId));
                if (!found) return;
                this.normalPrice = Number(found.selling_price) || 0;
                this.hpp = Number(found.hpp_price) || 0;
                this.feePercent = Number(found.marketplace_fee_percent) || 0;
                this.b1g1Price = this.normalPrice;
                this.bundlePrice = Math.round(this.normalPrice * this.bundleQty * 0.85);
            },

            // Before promo (single unit)
            get normalFee() {
                return Number(this.normalPrice) * (Number(this.feePercent) / 100);
            },
            get normalProfit() {
                return Number(this.normalPrice) - this.normalFee - Number(this.hpp);
            },
            get normalMarginPct() {
                return this.normalPrice > 0 ? (this.normalProfit / this.normalPrice) * 100 : 0;
            },

            // After promo (dynamic by tab)
            get promoSellingPrice() {
                if (this.mode === 'discount') {
                    return Number(this.normalPrice) * (1 - (Number(this.discountPercent) / 100));
                }
                if (this.mode === 'bundling') {
                    return Number(this.bundlePrice);
                }
                return Number(this.b1g1Price);
            },
            get promoHppTotal() {
                if (this.mode === 'discount') {
                    return Number(this.hpp);
                }
                if (this.mode === 'bundling') {
                    return (Number(this.hpp) * Math.max(1, Number(this.bundleQty))) + Number(this.bundleExtraCost);
                }
                return (Number(this.hpp) * 2) + Number(this.b1g1ExtraPack);
            },
            get promoFee() {
                return this.promoSellingPrice * (Number(this.feePercent) / 100);
            },
            get promoProfit() {
                return this.promoSellingPrice - this.promoFee - this.promoHppTotal;
            },
            get promoMarginPct() {
                return this.promoSellingPrice > 0 ? (this.promoProfit / this.promoSellingPrice) * 100 : 0;
            },
            get isLoss() {
                return this.promoProfit < 0;
            },
            idr(val) {
                const n = Math.round(Number(val) || 0);
                return (n < 0 ? '-Rp ' : 'Rp ') + Math.abs(n).toLocaleString('id-ID');
            }
        }"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-05 PROMO STRESS TEST</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Kalkulator Promo & Diskon</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                CORET HARGA // BUNDLING // B1G1
            </div>
        </div>

        <x-calculator-nav active="promo" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT PANEL: BASE PRODUCT & 3 PROMO MODES --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">BASE UNIT ECONOMICS & PROMO MODE</span>
                    <h2 class="text-sm font-bold">Parameter Harga Normal & Skema Promo</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">LOAD PRODUK DB (OPTIONAL)</label>
                        <select
                            x-model="selectedProductId"
                            @change="loadProduct()"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                            <option value="">-- Simulasi Manual --</option>
                            <template x-for="p in products" :key="p.id">
                                <option :value="p.id" x-text="p.sku + ' — ' + p.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">FEE MARKETPLACE (%)</label>
                        <input
                            type="number"
                            min="0"
                            max="50"
                            step="0.5"
                            x-model.number="feePercent"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">HARGA JUAL NORMAL (RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="500"
                            x-model.number="normalPrice"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">HPP PER UNIT (RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="500"
                            x-model.number="hpp"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                {{-- 3 Tactical Tabs --}}
                <div class="pt-2 border-t border-slate-200 dark:border-white/10">
                    <div class="grid grid-cols-3 border border-slate-200 dark:border-white/10 mb-4">
                        <button
                            type="button"
                            @click="mode = 'discount'"
                            :class="mode === 'discount' ? 'bg-violet-600 text-white font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] text-slate-600 dark:text-slate-400'"
                            class="py-2 font-sans text-[10px] uppercase tracking-wider"
                        >
                            (A) CORET HARGA %
                        </button>
                        <button
                            type="button"
                            @click="mode = 'bundling'"
                            :class="mode === 'bundling' ? 'bg-violet-600 text-white font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] text-slate-600 dark:text-slate-400'"
                            class="py-2 border-l border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider"
                        >
                            (B) BUNDLING HEMAT
                        </button>
                        <button
                            type="button"
                            @click="mode = 'b1g1'"
                            :class="mode === 'b1g1' ? 'bg-violet-600 text-white font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] text-slate-600 dark:text-slate-400'"
                            class="py-2 border-l border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider"
                        >
                            (C) BUY 1 GET 1
                        </button>
                    </div>

                    {{-- Tab A: Discount % --}}
                    <div x-show="mode === 'discount'" class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border space-y-2">
                        <div class="flex justify-between">
                            <label class="hud-label">PERSENTASE DISKON CORET HARGA</label>
                            <span class="font-sans text-sm font-bold text-violet-600 dark:text-violet-400" x-text="discountPercent + '%'"></span>
                        </div>
                        <input type="range" min="0" max="80" step="1" x-model.number="discountPercent" class="w-full accent-violet-600">
                        <div class="font-sans text-[11px] text-slate-500">
                            Harga Setelah Diskon: <strong class="text-slate-900 dark:text-white" x-text="idr(promoSellingPrice)"></strong>
                        </div>
                    </div>

                    {{-- Tab B: Bundling --}}
                    <div x-show="mode === 'bundling'" style="display: none;" class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="hud-label block mb-1">QTY DALAM PAKET</label>
                            <input type="number" min="2" max="20" x-model.number="bundleQty" class="w-full px-2.5 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">HARGA PAKET BUNDLING</label>
                            <input type="number" min="0" step="1000" x-model.number="bundlePrice" class="w-full px-2.5 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">EXTRA PACKAGING PAKET</label>
                            <input type="number" min="0" step="500" x-model.number="bundleExtraCost" class="w-full px-2.5 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>

                    {{-- Tab C: B1G1 --}}
                    <div x-show="mode === 'b1g1'" style="display: none;" class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="hud-label block mb-1">HARGA JUAL B1G1 (DAPAT 2 UNIT)</label>
                            <input type="number" min="0" step="1000" x-model.number="b1g1Price" class="w-full px-2.5 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label class="hud-label block mb-1">BIAYA TAMBAHAN KEMASAN UNIT KE-2</label>
                            <input type="number" min="0" step="500" x-model.number="b1g1ExtraPack" class="w-full px-2.5 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL: BEFORE VS AFTER + BONCOS WARNING --}}
            <div class="xl:col-span-5 hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label">TELEMETRY COMPARISON</span>
                        <h2 class="text-sm font-bold">Sebelum vs Sesudah Promo</h2>
                    </div>
                    <span
                        class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase"
                        :class="isLoss ? 'border-rose-500 bg-rose-500 text-white' : 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10'"
                        x-text="isLoss ? 'BONCOS ALERT' : 'PROFITABLE PROMO'"
                    ></span>
                </div>

                {{-- Automatic Loss Warning --}}
                <div x-show="isLoss" style="display: none;" class="p-3 border-2 border-rose-500 bg-rose-500/10 font-sans text-xs text-rose-600 dark:text-rose-400">
                    <strong>CRITICAL WARNING (NET PROFIT &lt; 0):</strong> Skema promo ini membakar uang sebesar <span class="underline" x-text="idr(promoProfit)"></span> setiap kali transaksi terjadi! Turunkan diskon atau naikkan harga bundling.
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="hud-label">SEBELUM PROMO (1 UNIT)</div>
                        <div class="hud-metric text-lg font-bold mt-1" x-text="idr(normalProfit)"></div>
                        <div class="font-sans text-[10px] text-slate-500 mt-1">
                            Margin: <strong x-text="normalMarginPct.toFixed(1) + '%'"></strong>
                        </div>
                    </div>

                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17]" :class="isLoss ? 'border border-rose-500' : 'border border-violet-300 dark:border-violet-500/40'">
                        <div class="hud-label text-violet-600 dark:text-violet-400">SESUDAH PROMO</div>
                        <div class="hud-metric text-lg font-bold mt-1" :class="isLoss ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" x-text="idr(promoProfit)"></div>
                        <div class="font-sans text-[10px] text-slate-500 mt-1">
                            Margin: <strong x-text="promoMarginPct.toFixed(1) + '%'"></strong>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border font-sans text-[11px] space-y-1.5">
                    <div class="hud-label">RINCIAN PER TRANSAKSI PROMO</div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Harga Jual Promo:</span>
                        <span x-text="idr(promoSellingPrice)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Potongan Platform:</span>
                        <span class="text-rose-500" x-text="'- ' + idr(promoFee)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total HPP Terpakai:</span>
                        <span class="text-rose-500" x-text="'- ' + idr(promoHppTotal)"></span>
                    </div>
                    <div class="pt-1.5 border-t border-slate-200 dark:border-white/10 flex justify-between font-bold">
                        <span>NET PROFIT / TRANSAKSI:</span>
                        <span :class="isLoss ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" x-text="idr(promoProfit)"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
