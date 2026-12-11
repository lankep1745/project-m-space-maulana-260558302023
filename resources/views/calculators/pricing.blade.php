<x-app-layout>
    <x-slot name="title">C-02 // SMART PRICING & MARGIN SIMULATOR</x-slot>

    @php
        $productPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'hpp_price' => (float) $p->hpp_price,
            'selling_price' => (float) $p->selling_price,
            'marketplace_platform' => $p->marketplace_platform,
        ])->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            products: @js($productPayload),
            selectedProductId: '',
            hpp: 15000,
            targetMargin: 35,
            platform: 'shopee',
            platforms: {
                direct: { label: 'Direct / Offline', pct: 0, flat: 0 },
                shopee: { label: 'Shopee Star / Non-Star', pct: 7.5, flat: 0 },
                tiktok_shop: { label: 'TikTok Shop', pct: 6.5, flat: 0 },
                gofood: { label: 'GoFood / GrabFood', pct: 20.0, flat: 1000 },
            },
            loadProduct() {
                const found = this.products.find(p => String(p.id) === String(this.selectedProductId));
                if (!found) return;
                this.hpp = Number(found.hpp_price) || 0;
                if (this.platforms[found.marketplace_platform]) {
                    this.platform = found.marketplace_platform;
                }
            },
            get activePlatform() {
                return this.platforms[this.platform] || this.platforms.direct;
            },
            get denominator() {
                return Math.max(0.05, 1 - (this.activePlatform.pct / 100) - (this.targetMargin / 100));
            },
            get recommendedPrice() {
                const raw = (Number(this.hpp) + this.activePlatform.flat) / this.denominator;
                return Math.ceil(raw / 100) * 100;
            },
            get feeNominal() {
                return (this.recommendedPrice * (this.activePlatform.pct / 100)) + this.activePlatform.flat;
            },
            get netProfit() {
                return this.recommendedPrice - this.feeNominal - Number(this.hpp);
            },
            get actualMarginPct() {
                if (this.recommendedPrice <= 0) return 0;
                return (this.netProfit / this.recommendedPrice) * 100;
            },
            get marginStatus() {
                if (this.actualMarginPct > 30) return { label: 'SEHAT (> 30%)', cls: 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' };
                if (this.actualMarginPct >= 15) return { label: 'TIPIS (15-30%)', cls: 'border-violet-200 dark:border-violet-500/30 text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/15' };
                return { label: 'BAHAYA (< 15%)', cls: 'border-rose-500/40 text-rose-500 bg-rose-500/10' };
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
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-02 PRICING TELEMETRY</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Smart Pricing & Margin Simulator</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                MARKETPLACE FEE GROSS-UP ENGINE
            </div>
        </div>

        <x-calculator-nav active="pricing" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT PANEL: INPUTS --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">SIMULATION PARAMETERS</span>
                    <h2 class="text-sm font-bold">Pilih Produk, Target Margin & Kanal Jual</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">AMBIL HPP DARI PRODUK DB</label>
                        <select
                            x-model="selectedProductId"
                            @change="loadProduct()"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                            <option value="">-- Input HPP Manual --</option>
                            <template x-for="p in products" :key="p.id">
                                <option :value="p.id" x-text="p.sku + ' (' + idr(p.hpp_price) + ') — ' + p.name"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="hud-label block mb-1">HPP PER UNIT (RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="100"
                            x-model.number="hpp"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                {{-- Slider Target Margin --}}
                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                    <div class="flex items-center justify-between mb-2">
                        <label class="hud-label">TARGET NET MARGIN PROFIT</label>
                        <span class="hud-metric text-sm font-bold text-violet-600 dark:text-violet-400" x-text="targetMargin + '%'"></span>
                    </div>
                    <input
                        type="range"
                        min="5"
                        max="70"
                        step="1"
                        x-model.number="targetMargin"
                        class="w-full accent-violet-600 cursor-pointer"
                    >
                    <div class="flex justify-between font-sans text-[9px] text-slate-500 mt-1">
                        <span>5% (AGRESIF)</span>
                        <span>30% (IDEAL)</span>
                        <span>70% (PREMIUM)</span>
                    </div>
                </div>

                {{-- Marketplace Selector --}}
                <div>
                    <label class="hud-label block mb-2">KANAL PENJUALAN & BIAYA ADMIN PLATFORM</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <template x-for="(cfg, key) in platforms" :key="key">
                            <button
                                type="button"
                                @click="platform = key"
                                :class="platform === key ? 'border-violet-500 bg-violet-50 dark:bg-violet-500/15' : 'border-slate-200 dark:border-white/10 bg-[#F8F7FC] dark:bg-[#0F0E17] hover:border-violet-500'"
                                class="p-3 border text-left transition-colors"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold" x-text="cfg.label"></span>
                                    <span class="font-sans text-[10px] text-violet-600 dark:text-violet-400 font-bold" x-text="cfg.pct + '%' + (cfg.flat > 0 ? ' + Rp1.000' : '')"></span>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL: TELEMETRY OUTPUT & APPLY TO DB --}}
            <div class="xl:col-span-5 hud-panel p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                        <div>
                            <span class="hud-label">TELEMETRY OUTPUT</span>
                            <h2 class="text-sm font-bold">Rekomendasi Harga Jual</h2>
                        </div>
                        <span class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase" :class="marginStatus.cls" x-text="marginStatus.label"></span>
                    </div>

                    <div class="p-4 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40">
                        <div class="hud-label text-violet-600 dark:text-violet-400">HARGA JUAL REKOMENDASI</div>
                        <div class="hud-metric text-3xl font-extrabold mt-1" x-text="idr(recommendedPrice)"></div>
                        <div class="font-sans text-[10px] text-slate-500 mt-1" x-text="'KANAL: ' + activePlatform.label.toUpperCase()"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                            <div class="hud-label">POTONGAN MARKETPLACE</div>
                            <div class="hud-metric text-base font-bold text-rose-500 mt-1" x-text="'- ' + idr(feeNominal)"></div>
                        </div>
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                            <div class="hud-label">LABA BERSIH / UNIT</div>
                            <div class="hud-metric text-base font-bold text-emerald-600 dark:text-emerald-400 mt-1" x-text="'+ ' + idr(netProfit)"></div>
                        </div>
                    </div>

                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border font-sans text-[11px] space-y-1">
                        <div class="hud-label">TRANSPARENT FORMULA</div>
                        <div>P = (HPP + Fee Tetap) ÷ (1 - %Fee - %TargetMargin)</div>
                        <div class="text-slate-500" x-text="'(' + idr(hpp) + ' + ' + idr(activePlatform.flat) + ') ÷ ' + denominator.toFixed(3) + ' ≈ ' + idr(recommendedPrice)"></div>
                        <div class="pt-1.5 border-t border-slate-200 dark:border-white/10 flex justify-between">
                            <span>ACTUAL NET MARGIN:</span>
                            <span class="font-bold text-violet-600 dark:text-violet-400" x-text="actualMarginPct.toFixed(1) + '%'"></span>
                        </div>
                    </div>
                </div>

                {{-- Apply to Selected Product --}}
                <form method="POST" action="{{ route('calculators.pricing.apply') }}" class="pt-3 border-t border-slate-200 dark:border-white/10">
                    @csrf
                    <input type="hidden" name="product_id" :value="selectedProductId">
                    <input type="hidden" name="selling_price" :value="recommendedPrice">
                    <input type="hidden" name="marketplace_platform" :value="platform">
                    <input type="hidden" name="marketplace_fee_percent" :value="activePlatform.pct">

                    <button
                        type="submit"
                        :disabled="!selectedProductId"
                        class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 disabled:bg-zinc-400 disabled:cursor-not-allowed text-white font-sans text-xs font-bold uppercase tracking-[0.16em] transition-colors"
                    >
                        <span x-text="selectedProductId ? 'TERAPKAN HARGA JUAL KE PRODUK' : 'PILIH PRODUK DULU UNTUK MENERAPKAN'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
