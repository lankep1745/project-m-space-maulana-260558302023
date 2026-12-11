<x-app-layout>
    <x-slot name="title">C-03 // KALKULATOR BEP (BREAK-EVEN POINT)</x-slot>

    @php
        $productPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'hpp_price' => (float) $p->hpp_price,
            'selling_price' => (float) $p->selling_price,
        ])->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            products: @js($productPayload),
            selectedProductId: '',
            fixedCost: 12000000,
            sellingPrice: 30000,
            variableCost: 14000,
            dailySalesTarget: 20,
            chartInstance: null,
            loadProduct() {
                const found = this.products.find(p => String(p.id) === String(this.selectedProductId));
                if (!found) return;
                this.sellingPrice = Number(found.selling_price) || 0;
                this.variableCost = Number(found.hpp_price) || 0;
                this.renderChart();
            },
            get contributionMargin() {
                return Number(this.sellingPrice) - Number(this.variableCost);
            },
            get isViable() {
                return this.contributionMargin > 0;
            },
            get bepUnits() {
                if (!this.isViable) return 0;
                return Math.ceil(Number(this.fixedCost) / this.contributionMargin);
            },
            get bepRupiah() {
                return this.bepUnits * Number(this.sellingPrice);
            },
            get daysToBep() {
                if (!this.isViable || Number(this.dailySalesTarget) <= 0) return 0;
                return Math.ceil(this.bepUnits / Number(this.dailySalesTarget));
            },
            get monthsToBep() {
                return (this.daysToBep / 30).toFixed(1);
            },
            idr(val) {
                return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
            },
            initChart() {
                const boot = () => {
                    if (typeof window.Chart === 'undefined') {
                        setTimeout(boot, 50);
                        return;
                    }
                    this.renderChart();
                    window.addEventListener('mspace-theme-changed', () => this.renderChart());
                };
                boot();
            },
            renderChart() {
                const canvas = this.$refs.bepCanvas;
                if (!canvas || typeof window.Chart === 'undefined') return;
                if (this.chartInstance) this.chartInstance.destroy();

                const isDark = document.documentElement.classList.contains('dark');
                const gridColor = isDark ? 'rgba(63, 63, 70, 0.45)' : 'rgba(212, 212, 216, 0.75)';
                const tickColor = isDark ? '#A1A1AA' : '#52525B';

                const maxUnits = this.isViable && this.bepUnits > 0 ? Math.max(10, this.bepUnits * 2) : 100;
                const steps = 6;
                const labels = [];
                const revData = [];
                const costData = [];
                const fixedData = [];

                for (let i = 0; i <= steps; i++) {
                    const q = Math.round((maxUnits / steps) * i);
                    labels.push(q + ' u');
                    revData.push(q * Number(this.sellingPrice));
                    costData.push(Number(this.fixedCost) + (q * Number(this.variableCost)));
                    fixedData.push(Number(this.fixedCost));
                }

                this.chartInstance = new window.Chart(canvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'TOTAL REVENUE',
                                data: revData,
                                borderColor: '#7C3AED',
                                backgroundColor: '#7C3AED',
                                borderWidth: 2,
                                tension: 0,
                                fill: false,
                                pointRadius: 2.5,
                            },
                            {
                                label: 'TOTAL COST',
                                data: costData,
                                borderColor: '#71717A',
                                backgroundColor: '#71717A',
                                borderWidth: 2,
                                tension: 0,
                                fill: false,
                                pointRadius: 2.5,
                            },
                            {
                                label: 'FIXED COST',
                                data: fixedData,
                                borderColor: '#A1A1AA',
                                borderDash: [4, 4],
                                borderWidth: 1.25,
                                tension: 0,
                                fill: false,
                                pointRadius: 0,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    color: tickColor,
                                    boxWidth: 12,
                                    boxHeight: 2,
                                    font: { family: 'Plus Jakarta Sans, sans-serif', size: 10 }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: gridColor },
                                ticks: { color: tickColor, font: { family: 'Plus Jakarta Sans, sans-serif', size: 10 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: gridColor },
                                ticks: {
                                    color: tickColor,
                                    font: { family: 'Plus Jakarta Sans, sans-serif', size: 10 },
                                    callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toFixed(1) + 'M' : 'Rp ' + (v / 1000).toFixed(0) + 'K'
                                }
                            }
                        }
                    }
                });
            }
        }"
        x-init="initChart(); $watch('fixedCost', () => renderChart()); $watch('sellingPrice', () => renderChart()); $watch('variableCost', () => renderChart());"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-03 BREAK-EVEN RADAR</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Kalkulator BEP (Break-Even Point)</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                UNIT & REVENUE PAYBACK TELEMETRY
            </div>
        </div>

        <x-calculator-nav active="bep" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT PANEL: INPUTS --}}
            <div class="xl:col-span-5 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">PARAMETER BIAYA & TARGET</span>
                    <h2 class="text-sm font-bold">Konfigurasi Fixed Cost & Unit Economics</h2>
                </div>

                <div>
                    <label class="hud-label block mb-1">IMPORT HARGA & HPP PRODUK (OPTIONAL)</label>
                    <select
                        x-model="selectedProductId"
                        @change="loadProduct()"
                        class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                        <option value="">-- Input Manual --</option>
                        <template x-for="p in products" :key="p.id">
                            <option :value="p.id" x-text="p.sku + ' — ' + p.name"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="hud-label block mb-1">MODAL AWAL / BIAYA TETAP (FIXED COST RP)</label>
                    <input
                        type="number"
                        min="0"
                        step="50000"
                        x-model.number="fixedCost"
                        class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">HARGA JUAL / UNIT (RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="500"
                            x-model.number="sellingPrice"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <label class="hud-label block mb-1">HPP / VARIABEL PER UNIT (RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="500"
                            x-model.number="variableCost"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <label class="hud-label">TARGET PENJUALAN HARIAN</label>
                        <span class="font-sans text-xs font-bold text-violet-600 dark:text-violet-400" x-text="dailySalesTarget + ' UNIT / HARI'"></span>
                    </div>
                    <input
                        type="range"
                        min="1"
                        max="200"
                        step="1"
                        x-model.number="dailySalesTarget"
                        class="w-full accent-violet-600 cursor-pointer"
                    >
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border font-sans text-[11px] space-y-1">
                    <div class="hud-label">TRANSPARENT FORMULA</div>
                    <div>BEP Unit = ⌈ Fixed Cost ÷ (Harga Jual - HPP) ⌉</div>
                    <div class="text-slate-500" x-text="'⌈ ' + idr(fixedCost) + ' ÷ (' + idr(sellingPrice) + ' - ' + idr(variableCost) + ') ⌉'"></div>
                </div>
            </div>

            {{-- RIGHT PANEL: TELEMETRY OUTPUT & CHART.JS --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label">TELEMETRY OUTPUT</span>
                        <h2 class="text-sm font-bold">Titik Impas & Proyeksi Balik Modal</h2>
                    </div>
                    <span
                        class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase"
                        :class="isViable ? 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : 'border-rose-500/40 text-rose-500 bg-rose-500/10'"
                        x-text="isViable ? 'VIABLE UNIT ECONOMICS' : 'NEGATIVE CONTRIBUTION'"
                    ></span>
                </div>

                <div x-show="!isViable" style="display: none;" class="p-3 border border-rose-500 bg-rose-500/10 font-sans text-xs text-rose-600 dark:text-rose-400">
                    ALERT: Harga jual harus lebih besar daripada HPP per unit agar bisnis bisa mencapai titik impas.
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40">
                        <div class="hud-label text-violet-600 dark:text-violet-400">BEP (UNIT)</div>
                        <div class="hud-metric text-2xl font-extrabold mt-1" x-text="bepUnits.toLocaleString('id-ID') + ' UNIT'"></div>
                    </div>
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="hud-label">BEP (OMZET RUPIAH)</div>
                        <div class="hud-metric text-xl font-extrabold mt-1" x-text="idr(bepRupiah)"></div>
                    </div>
                    <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="hud-label">ESTIMASI BALIK MODAL</div>
                        <div class="hud-metric text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1" x-text="daysToBep + ' HARI'"></div>
                        <div class="font-sans text-[10px] text-slate-500" x-text="'≈ ' + monthsToBep + ' BULAN'"></div>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-200 dark:border-white/10">
                    <div class="hud-label mb-2">INTERSECTION TELEMETRY CHART (REVENUE VS TOTAL COST)</div>
                    <div class="relative h-64">
                        <canvas x-ref="bepCanvas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
