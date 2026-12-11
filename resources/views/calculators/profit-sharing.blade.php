<x-app-layout>
    <x-slot name="title">C-06 // GAJI & PROFIT SHARING CO-FOUNDER</x-slot>

    <div
        class="space-y-4"
        x-data="{
            monthlyNetProfit: {{ (int) $defaultMonthlyProfit }},
            retainedPercent: 20,
            capitalWeight: 40,
            founders: [
                { name: 'Maulana (CEO / Ops)', salary: 2500000, capitalShare: 50, effortShare: 45 },
                { name: 'Raka (Product / R&D)', salary: 2000000, capitalShare: 30, effortShare: 35 },
                { name: 'Nadia (Growth / TikTok)', salary: 1500000, capitalShare: 20, effortShare: 20 },
            ],
            addFounder() {
                if (this.founders.length < 4) {
                    this.founders.push({ name: 'Co-Founder #' + (this.founders.length + 1), salary: 0, capitalShare: 0, effortShare: 0 });
                }
            },
            removeFounder(idx) {
                if (this.founders.length > 1) {
                    this.founders.splice(idx, 1);
                }
            },
            get effortWeight() {
                return 100 - Number(this.capitalWeight);
            },
            get totalSalaries() {
                return this.founders.reduce((s, f) => s + (Number(f.salary) || 0), 0);
            },
            get profitAfterSalaries() {
                return Number(this.monthlyNetProfit) - this.totalSalaries;
            },
            get retainedAmount() {
                if (this.profitAfterSalaries <= 0) return 0;
                return this.profitAfterSalaries * (Number(this.retainedPercent) / 100);
            },
            get dividendPool() {
                return Math.max(0, this.profitAfterSalaries - this.retainedAmount);
            },
            get sumCapitalShare() {
                return this.founders.reduce((s, f) => s + (Number(f.capitalShare) || 0), 0);
            },
            get sumEffortShare() {
                return this.founders.reduce((s, f) => s + (Number(f.effortShare) || 0), 0);
            },
            combinedPct(founder) {
                const capNorm = this.sumCapitalShare > 0 ? (Number(founder.capitalShare) / this.sumCapitalShare) * 100 : 0;
                const effNorm = this.sumEffortShare > 0 ? (Number(founder.effortShare) / this.sumEffortShare) * 100 : 0;
                return ((capNorm * (this.capitalWeight / 100)) + (effNorm * (this.effortWeight / 100)));
            },
            dividendFor(founder) {
                return this.dividendPool * (this.combinedPct(founder) / 100);
            },
            takeHomeFor(founder) {
                return (Number(founder.salary) || 0) + this.dividendFor(founder);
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
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-06 EQUITY & SALARY ENGINE</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Kalkulator Gaji & Profit Sharing Co-Founder</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                CAPITAL + SWEAT EQUITY WEIGHTED SPLIT (MAX 4 FOUNDERS)
            </div>
        </div>

        <x-calculator-nav active="profit-sharing" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT PANEL: POOL & FOUNDERS --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">PROFIT POOL & WEIGHTING</span>
                    <h2 class="text-sm font-bold">Laba Usaha, Kas Ditahan & Bobot Modal vs Kerja</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="hud-label block mb-1">LABA BERSIH BULANAN (SEBELUM GAJI RP)</label>
                        <input
                            type="number"
                            min="0"
                            step="250000"
                            x-model.number="monthlyNetProfit"
                            class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <label class="hud-label">KAS DITAHAN / EKSPANSI</label>
                            <span class="font-sans text-xs font-bold text-violet-600 dark:text-violet-400" x-text="retainedPercent + '%'"></span>
                        </div>
                        <input type="range" min="0" max="60" step="5" x-model.number="retainedPercent" class="w-full accent-violet-600 mt-1.5">
                    </div>
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                    <div class="flex justify-between font-sans text-[11px] mb-1.5">
                        <span>BOBOT MODAL UANG: <strong class="text-violet-600 dark:text-violet-400" x-text="capitalWeight + '%'"></strong></span>
                        <span>BOBOT SWEAT EQUITY (KERJA): <strong class="text-violet-600 dark:text-violet-400" x-text="effortWeight + '%'"></strong></span>
                    </div>
                    <input type="range" min="0" max="100" step="5" x-model.number="capitalWeight" class="w-full accent-violet-600">
                </div>

                {{-- Co-Founder Rows --}}
                <div class="pt-2 border-t border-slate-200 dark:border-white/10">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="hud-label">DAFTAR CO-FOUNDER (<span x-text="founders.length"></span>/4)</span>
                        <button
                            type="button"
                            @click="addFounder()"
                            :disabled="founders.length >= 4"
                            class="px-2.5 py-1 bg-violet-600 disabled:bg-zinc-400 text-white font-sans text-[10px] font-bold uppercase tracking-wider"
                        >
                            + TAMBAH CO-FOUNDER
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(founder, idx) in founders" :key="idx">
                            <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border grid grid-cols-12 gap-2 items-end">
                                <div class="col-span-12 sm:col-span-4">
                                    <label class="hud-label block mb-1">NAMA / PERAN</label>
                                    <input type="text" x-model="founder.name" class="w-full px-2.5 py-1.5 text-xs bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-5 sm:col-span-3">
                                    <label class="hud-label block mb-1">GAJI POKOK</label>
                                    <input type="number" min="0" step="100000" x-model.number="founder.salary" class="w-full px-2 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-3 sm:col-span-2">
                                    <label class="hud-label block mb-1">MODAL %</label>
                                    <input type="number" min="0" max="100" x-model.number="founder.capitalShare" class="w-full px-2 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-3 sm:col-span-2">
                                    <label class="hud-label block mb-1">KERJA %</label>
                                    <input type="number" min="0" max="100" x-model.number="founder.effortShare" class="w-full px-2 py-1.5 text-xs font-sans bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                </div>
                                <div class="col-span-1 flex justify-end">
                                    <button
                                        type="button"
                                        @click="removeFounder(idx)"
                                        :disabled="founders.length <= 1"
                                        class="px-2 py-1.5 hud-border text-rose-500 disabled:opacity-30 font-sans text-xs"
                                    >×</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL: TELEMETRY PAYOUT TABLE --}}
            <div class="xl:col-span-5 hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label">DISTRIBUTABLE DIVIDEND TELEMETRY</span>
                        <h2 class="text-sm font-bold">Distribusi Gaji & Dividen Bulanan</h2>
                    </div>
                    <span
                        class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase"
                        :class="profitAfterSalaries >= 0 ? 'border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : 'border-rose-500 bg-rose-500 text-white'"
                        x-text="profitAfterSalaries >= 0 ? 'SURPLUS POOL' : 'DEFICIT SALARY'"
                    ></span>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="p-2.5 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="hud-label">TOTAL GAJI</div>
                        <div class="hud-metric text-xs font-bold mt-1" x-text="idr(totalSalaries)"></div>
                    </div>
                    <div class="p-2.5 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                        <div class="hud-label">KAS DITAHAN</div>
                        <div class="hud-metric text-xs font-bold mt-1" x-text="idr(retainedAmount)"></div>
                    </div>
                    <div class="p-2.5 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40">
                        <div class="hud-label text-violet-600 dark:text-violet-400">DIVIDEND POOL</div>
                        <div class="hud-metric text-xs font-extrabold text-violet-600 dark:text-violet-400 mt-1" x-text="idr(dividendPool)"></div>
                    </div>
                </div>

                <div x-show="sumCapitalShare !== 100 || sumEffortShare !== 100" style="display: none;" class="p-2.5 border border-violet-300 dark:border-violet-500/40 bg-violet-50 dark:bg-violet-500/15 font-sans text-[10px] text-violet-600 dark:text-violet-400">
                    NOTE: Total Modal (<span x-text="sumCapitalShare"></span>%) / Kerja (<span x-text="sumEffortShare"></span>%) otomatis dinormalisasi proporsional ke 100%.
                </div>

                <div class="space-y-2.5">
                    <template x-for="(founder, idx) in founders" :key="'out-' + idx">
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold" x-text="founder.name"></span>
                                <span class="font-sans text-[10px] px-1.5 py-0.5 border border-violet-200 dark:border-violet-500/30 text-violet-600 dark:text-violet-400" x-text="'SHARE: ' + combinedPct(founder).toFixed(1) + '%'"></span>
                            </div>
                            <div class="mt-2 pt-2 border-t border-slate-200 dark:border-white/10 grid grid-cols-3 gap-2 font-sans text-[10px]">
                                <div>
                                    <div class="text-slate-500">GAJI</div>
                                    <div class="font-semibold" x-text="idr(founder.salary)"></div>
                                </div>
                                <div>
                                    <div class="text-slate-500">DIVIDEN</div>
                                    <div class="font-semibold text-violet-600 dark:text-violet-400" x-text="idr(dividendFor(founder))"></div>
                                </div>
                                <div class="text-right">
                                    <div class="text-slate-500">TAKE-HOME</div>
                                    <div class="font-extrabold text-emerald-600 dark:text-emerald-400" x-text="idr(takeHomeFor(founder))"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border font-sans text-[10px] text-slate-500">
                    FORMULA: Share% = (Modal% × BobotModal) + (Kerja% × BobotKerja) // Take-Home = Gaji Pokok + (Dividend Pool × Share%)
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
