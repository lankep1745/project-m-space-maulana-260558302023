<x-app-layout>
    <x-slot name="title">C-04 // BUDGETING & MODAL AWAL PLANNER</x-slot>

    <div
        class="space-y-4"
        x-data="{
            totalCapital: 15000000,
            buckets: [
                { key: 'produksi', label: 'Bahan Baku & Produksi', pct: 45, ideal: 45, color: '#7C3AED' },
                { key: 'branding', label: 'Packaging & Branding', pct: 15, ideal: 15, color: '#F97316' },
                { key: 'marketing', label: 'Marketing & Ads', pct: 20, ideal: 20, color: '#52525B' },
                { key: 'operasional', label: 'Operasional & Legalitas', pct: 10, ideal: 10, color: '#71717A' },
                { key: 'darurat', label: 'Dana Darurat Bisnis', pct: 10, ideal: 10, color: '#10B981' },
            ],
            updateAllocation(changedIdx, rawVal) {
                const newVal = Math.max(0, Math.min(100, parseInt(rawVal || 0, 10)));
                this.buckets[changedIdx].pct = newVal;

                const remaining = 100 - newVal;
                const others = this.buckets.map((b, i) => ({ b, i })).filter(x => x.i !== changedIdx);
                const otherSum = others.reduce((acc, x) => acc + x.b.pct, 0);

                if (otherSum <= 0) {
                    const base = Math.floor(remaining / others.length);
                    let rem = remaining - (base * others.length);
                    others.forEach((x) => {
                        x.b.pct = base + (rem > 0 ? 1 : 0);
                        if (rem > 0) rem--;
                    });
                } else {
                    let allocated = 0;
                    others.forEach((x, idx) => {
                        if (idx === others.length - 1) {
                            x.b.pct = Math.max(0, remaining - allocated);
                        } else {
                            const val = Math.round((x.b.pct / otherSum) * remaining);
                            const safeVal = Math.min(val, remaining - allocated);
                            x.b.pct = Math.max(0, safeVal);
                            allocated += x.b.pct;
                        }
                    });
                }
            },
            resetIdeal() {
                this.buckets.forEach(b => b.pct = b.ideal);
            },
            get totalPct() {
                return this.buckets.reduce((s, b) => s + Number(b.pct), 0);
            },
            nominal(pct) {
                return (Number(this.totalCapital) || 0) * (Number(pct) / 100);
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
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-01 // C-04 CAPITAL ALLOCATOR</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Budgeting & Modal Awal Planner</h1>
            </div>
            <button
                type="button"
                @click="resetIdeal()"
                class="px-3 py-1.5 hud-border hover:border-violet-500 font-sans text-[10px] uppercase tracking-wider bg-[#F8F7FC] dark:bg-[#0F0E17]"
            >
                RESET IDEAL (45/15/20/10/10)
            </button>
        </div>

        <x-calculator-nav active="budgeting" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT PANEL: INPUT MODAL & SLIDER TERKUNCI 100% --}}
            <div class="xl:col-span-7 hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <div>
                        <span class="hud-label">CAPITAL POOL & SLIDERS</span>
                        <h2 class="text-sm font-bold">Total Modal Awal & Bobot Alokasi</h2>
                    </div>
                    <span class="font-sans text-[10px] font-bold px-2 py-0.5 border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 bg-emerald-500/10">
                        LOCKED: <span x-text="totalPct + '%'"></span>
                    </span>
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                    <label class="hud-label block mb-1">TOTAL MODAL AWAL TERSEDIA (RP)</label>
                    <input
                        type="number"
                        min="0"
                        step="100000"
                        x-model.number="totalCapital"
                        class="w-full px-3 py-2 text-sm font-sans font-bold bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 focus:border-violet-500 focus:ring-0 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach([5000000 => '5 JT', 15000000 => '15 JT', 30000000 => '30 JT', 50000000 => '50 JT'] as $preset => $label)
                            <button
                                type="button"
                                @click="totalCapital = {{ $preset }}"
                                class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] bg-white dark:bg-[#181626]"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3">
                    <template x-for="(bucket, idx) in buckets" :key="bucket.key">
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-bold" x-text="bucket.label"></span>
                                <div class="flex items-center gap-2 font-sans text-xs">
                                    <span class="text-slate-500" x-text="idr(nominal(bucket.pct))"></span>
                                    <span class="font-bold text-violet-600 dark:text-violet-400 w-10 text-right" x-text="bucket.pct + '%'"></span>
                                </div>
                            </div>
                            <input
                                type="range"
                                min="0"
                                max="100"
                                step="1"
                                :value="bucket.pct"
                                @input="updateAllocation(idx, $event.target.value)"
                                class="w-full accent-violet-600 cursor-pointer"
                            >
                        </div>
                    </template>
                </div>
            </div>

            {{-- RIGHT PANEL: TELEMETRY OUTPUT --}}
            <div class="xl:col-span-5 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">TELEMETRY BREAKDOWN</span>
                    <h2 class="text-sm font-bold">Peta Alokasi Anggaran</h2>
                </div>

                {{-- Segmented Bar --}}
                <div>
                    <div class="hud-label mb-1.5">PORTFOLIO DISTRIBUTION BAR (100%)</div>
                    <div class="h-4 w-full flex border border-slate-200 dark:border-white/10 overflow-hidden">
                        <template x-for="bucket in buckets" :key="bucket.key + '-bar'">
                            <div
                                class="h-full transition-all duration-150"
                                :style="'width:' + bucket.pct + '%; background-color:' + bucket.color"
                                :title="bucket.label + ': ' + bucket.pct + '%'"
                            ></div>
                        </template>
                    </div>
                </div>

                <div class="space-y-2">
                    <template x-for="bucket in buckets" :key="bucket.key + '-row'">
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 shrink-0" :style="'background-color:' + bucket.color"></span>
                                <div>
                                    <div class="text-xs font-semibold" x-text="bucket.label"></div>
                                    <div class="font-sans text-[10px] text-slate-500" x-text="'IDEAL: ' + bucket.ideal + '% // AKTIF: ' + bucket.pct + '%'"></div>
                                </div>
                            </div>
                            <div class="hud-metric text-sm font-extrabold" x-text="idr(nominal(bucket.pct))"></div>
                        </div>
                    </template>
                </div>

                <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-300 dark:border-violet-500/40 flex items-center justify-between">
                    <span class="hud-label text-violet-600 dark:text-violet-400">TOTAL TERALOKASI</span>
                    <span class="hud-metric text-lg font-extrabold" x-text="idr(totalCapital)"></span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
