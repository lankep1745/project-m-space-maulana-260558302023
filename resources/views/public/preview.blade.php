<x-public-layout title="Simulasi &amp; Preview Interaktif — M-Space">
    {{-- Header --}}
    <section class="relative overflow-hidden public-grid-bg border-b border-slate-200/70 dark:border-white/10 py-14 lg:py-16 px-4 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[620px] h-[260px] rounded-full bg-indigo-500/15 blur-3xl"></div>
        <div class="relative max-w-4xl mx-auto text-center space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200/70 dark:border-emerald-500/20 text-xs font-semibold text-emerald-700 dark:text-emerald-300">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Mode Preview Read-Only &middot; Tanpa Perlu Login
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Uji Coba Simulasi Bisnis M-Space Secara Langsung
            </h1>
            <p class="text-base text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                Simulasikan HPP, margin marketplace, dan titik impas (BEP), atau lihat contoh hasil analisis AI Business Planner sebelum membuat akun.
            </p>
        </div>
    </section>

    {{-- Interactive Playground --}}
    <section
        x-data="{
            mode: 'calculator',
            bahan: 14000,
            kemasan: 3500,
            operasional: 4500,
            hargaJual: 45000,
            fixedCost: 4500000,
            channelKey: 'shopee',
            channels: {
                direct: { label: 'Direct / WhatsApp', fee: 0 },
                tiktok: { label: 'TikTok Shop', fee: 6.5 },
                shopee: { label: 'Shopee Marketplace', fee: 8.5 },
                food: { label: 'GoFood / GrabFood', fee: 20 }
            },
            applyPreset(type) {
                if (type === 'kopi') {
                    this.bahan = 9500;
                    this.kemasan = 2500;
                    this.operasional = 3000;
                    this.hargaJual = 28000;
                    this.fixedCost = 3500000;
                    this.channelKey = 'food';
                } else if (type === 'apparel') {
                    this.bahan = 85000;
                    this.kemasan = 8000;
                    this.operasional = 22000;
                    this.hargaJual = 219000;
                    this.fixedCost = 6500000;
                    this.channelKey = 'shopee';
                } else {
                    this.bahan = 14000;
                    this.kemasan = 3500;
                    this.operasional = 4500;
                    this.hargaJual = 45000;
                    this.fixedCost = 4500000;
                    this.channelKey = 'tiktok';
                }
            },
            get hpp() {
                return (Number(this.bahan) || 0) + (Number(this.kemasan) || 0) + (Number(this.operasional) || 0);
            },
            get feePercent() {
                return this.channels[this.channelKey].fee;
            },
            get channelFeeAmount() {
                return Math.round((Number(this.hargaJual) || 0) * (this.feePercent / 100));
            },
            get netProfit() {
                return (Number(this.hargaJual) || 0) - this.hpp - this.channelFeeAmount;
            },
            get marginPercent() {
                const hj = Number(this.hargaJual) || 0;
                if (hj <= 0) return 0;
                return (this.netProfit / hj) * 100;
            },
            get bepUnits() {
                if (this.netProfit <= 0) return null;
                return Math.ceil((Number(this.fixedCost) || 0) / this.netProfit);
            },
            get bepRevenue() {
                if (this.bepUnits === null) return null;
                return this.bepUnits * (Number(this.hargaJual) || 0);
            },
            formatRp(val) {
                const n = Math.round(Number(val) || 0);
                const prefix = n < 0 ? '-Rp ' : 'Rp ';
                return prefix + Math.abs(n).toLocaleString('id-ID');
            },
            aiScenario: 'kopi',
            aiSamples: {
                kopi: {
                    badge: 'Kuliner & Minuman Kemasan',
                    prompt: 'Modal Rp 15 juta untuk brand kopi susu literan & botol 250ml di area perkantoran. Target jual Rp 28.000/botol.',
                    capitalPlan: [
                        'Rp 5.500.000 — Bahan baku biji kopi, susu, gula aren & botol 250ml batch awal',
                        'Rp 4.500.000 — Chiller display, timbangan presisi & alat seduh batch',
                        'Rp 2.500.000 — Kemasan stiker tahan air, thermal bag kurir & sampel kantor',
                        'Rp 2.500.000 — Cadangan kas operasional bulan pertama'
                    ],
                    swot: {
                        s: 'Repeat order tinggi untuk paket langganan mingguan kantor.',
                        w: 'Margin tertekan jika 100% bergantung pada aplikasi pesan-antar (fee ~20%).',
                        o: 'Penjualan bundling 4 botol langsung via WhatsApp menghemat potongan platform.',
                        t: 'Fluktuasi harga susu UHT dan kompetisi promo kedai sekitar.'
                    },
                    roast: 'Jangan jual satuan di aplikasi pesan-antar tanpa paket bundling. Dengan HPP Rp 15.000 dan potongan 20%, laba satuanmu hanya Rp 7.400. Arahkan pelanggan repeat order ke paket 4 botol via WhatsApp agar margin melonjak ke 46%.'
                },
                apparel: {
                    badge: 'Fashion & Streetwear Lokal',
                    prompt: 'Modal Rp 25 juta untuk brand kaos heavyweight 240gsm produksi kecil (100 pcs). Target jual Rp 189.000.',
                    capitalPlan: [
                        'Rp 11.500.000 — Produksi CMT 100 pcs (kain combed 240gsm + sablon plastisol)',
                        'Rp 3.500.000 — Woven label, hangtag, mailer box & kartu garansi',
                        'Rp 5.000.000 — Produksi lookbook, konten short video & iklan uji pasar',
                        'Rp 5.000.000 — Dana cadangan restock ukuran paling laris (L & XL)'
                    ],
                    swot: {
                        s: 'Kualitas bahan tebal memberi persepsi nilai premium dibanding kaos standar.',
                        w: 'Stok ukuran S/XXL berisiko menumpuk jika rasio produksi tidak seimbang.',
                        o: 'Sistem pre-order terbatas untuk rilisan kedua guna menekan modal tertahan.',
                        t: 'Perang harga produk serupa di marketplace.'
                    },
                    roast: 'Kesalahan tersering brand apparel baru adalah mencetak semua ukuran sama rata. Gunakan proporsi 15% S, 30% M, 35% L, 20% XL dan kunci minimal margin 42% setelah biaya admin marketplace agar biaya iklan tetap tertutup.'
                },
                digital: {
                    badge: 'Produk Digital & Jasa Kreatif',
                    prompt: 'Modal Rp 3 juta untuk paket template Notion & sistem keuangan freelancer. Harga jual Rp 149.000.',
                    capitalPlan: [
                        'Rp 1.200.000 — Domain, landing page & sistem pembayaran otomatis',
                        'Rp 800.000 — Desain aset preview, video demo & dokumentasi panduan',
                        'Rp 600.000 — Uji coba traffic berbayar terarah ke konten edukasi',
                        'Rp 400.000 — Cadangan tools produktivitas & lisensi font/aset'
                    ],
                    swot: {
                        s: 'Margin kotor di atas 90% karena tidak ada biaya produksi fisik berulang.',
                        w: 'Membutuhkan edukasi pasar yang konsisten agar calon pembeli melihat nilainya.',
                        o: 'Upsell layanan setup kustom untuk agensi kecil atau studio kreatif.',
                        t: 'Risiko pembajakan file tanpa sistem lisensi atau update berkala.'
                    },
                    roast: 'Jangan hanya menjual file mentah. Sertakan video panduan 5 menit dan pembaruan berkala agar pembeli merasa aman berinvestasi, serta pasang paket bundel tim dengan harga 2,5x lipat.'
                }
            }
        }"
        class="py-14 lg:py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto"
    >
        {{-- Mode Switcher --}}
        <div class="flex flex-wrap items-center justify-center gap-2 mb-10">
            <button
                type="button"
                @click="mode = 'calculator'"
                :class="mode === 'calculator'
                    ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm'
                    : 'bg-white dark:bg-[#181626] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-white/10 hover:border-violet-400'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all"
            >
                1. Simulasi Kalkulator HPP, Margin &amp; BEP
            </button>
            <button
                type="button"
                @click="mode = 'ai'"
                :class="mode === 'ai'
                    ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm'
                    : 'bg-white dark:bg-[#181626] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-white/10 hover:border-violet-400'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all"
            >
                2. Contoh Output AI Business Planner
            </button>
        </div>

        {{-- MODE 1: INTERACTIVE CALCULATOR --}}
        <div x-show="mode === 'calculator'" x-transition.opacity.duration.200ms class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Input Controls --}}
            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Parameter Produk &amp; Biaya</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Ubah angka di bawah atau pilih contoh preset bisnis.</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="applyPreset('kopi')" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/10 hover:bg-violet-100 dark:hover:bg-violet-500/20 text-[11px] font-semibold text-slate-700 dark:text-slate-200 transition-colors">
                            Preset Kopi
                        </button>
                        <button type="button" @click="applyPreset('apparel')" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/10 hover:bg-violet-100 dark:hover:bg-violet-500/20 text-[11px] font-semibold text-slate-700 dark:text-slate-200 transition-colors">
                            Preset Apparel
                        </button>
                        <button type="button" @click="applyPreset('snack')" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/10 hover:bg-violet-100 dark:hover:bg-violet-500/20 text-[11px] font-semibold text-slate-700 dark:text-slate-200 transition-colors">
                            Preset Snack
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Bahan Baku (Rp)</label>
                        <input type="number" min="0" step="500" x-model.number="bahan" class="saas-input tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kemasan (Rp)</label>
                        <input type="number" min="0" step="500" x-model.number="kemasan" class="saas-input tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Tenaga &amp; Overhead</label>
                        <input type="number" min="0" step="500" x-model.number="operasional" class="saas-input tabular-nums">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Harga Jual per Unit (Rp)</label>
                        <input type="number" min="0" step="1000" x-model.number="hargaJual" class="saas-input tabular-nums font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Biaya Tetap Bulanan / Fixed Cost (Rp)</label>
                        <input type="number" min="0" step="100000" x-model.number="fixedCost" class="saas-input tabular-nums">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">Kanal Penjualan &amp; Potongan Platform</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <template x-for="(item, key) in channels" :key="key">
                            <button
                                type="button"
                                @click="channelKey = key"
                                :class="channelKey === key
                                    ? 'border-violet-500 bg-violet-50/70 dark:bg-violet-500/15 text-slate-900 dark:text-white'
                                    : 'border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#0F0E17] text-slate-600 dark:text-slate-300'"
                                class="px-3.5 py-2.5 rounded-xl border text-left flex items-center justify-between text-xs font-semibold transition-all"
                            >
                                <span x-text="item.label"></span>
                                <span class="tabular-nums text-[11px]" x-text="item.fee + '%'"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Live Results --}}
            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">Hasil Kalkulasi Otomatis</div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white" x-text="channels[channelKey].label"></h3>
                    </div>
                    <span
                        :class="marginPercent >= 25
                            ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
                            : (marginPercent > 0 ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400')"
                        class="px-3 py-1 rounded-full text-xs font-bold"
                        x-text="marginPercent >= 25 ? 'Margin Sehat' : (marginPercent > 0 ? 'Margin Tipis' : 'Berisiko Rugi')"
                    ></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Total HPP / Unit</div>
                        <div class="mt-1 text-xl font-extrabold tabular-nums text-slate-900 dark:text-white" x-text="formatRp(hpp)"></div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Biaya Admin Platform (<span x-text="feePercent"></span>%)</div>
                        <div class="mt-1 text-xl font-extrabold tabular-nums text-slate-900 dark:text-white" x-text="formatRp(channelFeeAmount)"></div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Laba Bersih / Unit</div>
                        <div
                            :class="netProfit > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'"
                            class="mt-1 text-xl font-extrabold tabular-nums"
                            x-text="formatRp(netProfit)"
                        ></div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Persentase Margin Bersih</div>
                        <div
                            :class="marginPercent >= 25 ? 'text-violet-600 dark:text-violet-400' : (marginPercent > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400')"
                            class="mt-1 text-xl font-extrabold tabular-nums"
                            x-text="marginPercent.toFixed(1) + '%'"
                        ></div>
                    </div>
                </div>

                {{-- BEP Box --}}
                <div class="p-5 rounded-2xl bg-gradient-to-br from-violet-600/10 to-indigo-600/10 dark:from-violet-500/15 dark:to-indigo-500/10 border border-violet-200/70 dark:border-violet-500/20 space-y-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-violet-700 dark:text-violet-300">Estimasi Titik Impas (BEP Bulanan)</div>
                    <template x-if="bepUnits !== null">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div class="text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">
                                <span x-text="bepUnits.toLocaleString('id-ID')"></span> unit / bulan
                            </div>
                            <div class="text-xs font-semibold text-slate-600 dark:text-slate-300 tabular-nums">
                                Setara omzet <span class="font-bold text-slate-900 dark:text-white" x-text="formatRp(bepRevenue)"></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="bepUnits === null">
                        <div class="text-sm font-semibold text-rose-600 dark:text-rose-400">
                            Laba per unit masih nol atau minus. Naikkan harga jual atau kurangi komponen HPP untuk mencapai BEP.
                        </div>
                    </template>
                </div>

                <div class="pt-1 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <span class="text-slate-500 dark:text-slate-400">Ingin menyimpan perhitungan ini ke katalog produkmu?</span>
                    @auth
                        <a href="{{ route('calculators.hpp') }}" class="font-bold text-violet-600 dark:text-violet-400 hover:underline">Buka Kalkulator HPP di Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('register') }}" class="font-bold text-violet-600 dark:text-violet-400 hover:underline">Daftar Gratis untuk Menyimpan &rarr;</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- MODE 2: AI BUSINESS PLANNER PREVIEW --}}
        <div x-show="mode === 'ai'" x-transition.opacity.duration.200ms style="display: none;" class="space-y-6">
            <div class="flex flex-wrap items-center justify-center gap-2">
                <button
                    type="button"
                    @click="aiScenario = 'kopi'"
                    :class="aiScenario === 'kopi' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-[#181626] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors"
                >
                    Skenario 1: Kopi Kemasan
                </button>
                <button
                    type="button"
                    @click="aiScenario = 'apparel'"
                    :class="aiScenario === 'apparel' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-[#181626] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors"
                >
                    Skenario 2: Streetwear Lokal
                </button>
                <button
                    type="button"
                    @click="aiScenario = 'digital'"
                    :class="aiScenario === 'digital' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-[#181626] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors"
                >
                    Skenario 3: Produk Digital
                </button>
            </div>

            <div class="rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 dark:border-white/10 pb-5">
                    <div>
                        <span class="inline-flex px-2.5 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-[11px] font-bold" x-text="aiSamples[aiScenario].badge"></span>
                        <p class="mt-2 text-sm font-semibold text-slate-800 dark:text-slate-100" x-text="aiSamples[aiScenario].prompt"></p>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-semibold shrink-0">
                            Jalankan untuk Bisnismu &rarr;
                        </a>
                    @endguest
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    {{-- Alokasi Modal --}}
                    <div class="lg:col-span-5 p-5 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 space-y-3">
                        <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Rekomendasi Alokasi Modal</div>
                        <ul class="space-y-2.5 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                            <template x-for="(line, idx) in aiSamples[aiScenario].capitalPlan" :key="idx">
                                <li class="flex items-start gap-2">
                                    <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-violet-500 shrink-0"></span>
                                    <span x-text="line"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- SWOT & Financial Roast --}}
                    <div class="lg:col-span-7 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-4 rounded-2xl bg-emerald-50/70 dark:bg-emerald-500/10 border border-emerald-200/70 dark:border-emerald-500/20">
                                <div class="font-bold text-emerald-800 dark:text-emerald-300">Strengths</div>
                                <p class="mt-1 text-slate-700 dark:text-slate-300" x-text="aiSamples[aiScenario].swot.s"></p>
                            </div>
                            <div class="p-4 rounded-2xl bg-amber-50/70 dark:bg-amber-500/10 border border-amber-200/70 dark:border-amber-500/20">
                                <div class="font-bold text-amber-800 dark:text-amber-300">Weaknesses</div>
                                <p class="mt-1 text-slate-700 dark:text-slate-300" x-text="aiSamples[aiScenario].swot.w"></p>
                            </div>
                            <div class="p-4 rounded-2xl bg-sky-50/70 dark:bg-sky-500/10 border border-sky-200/70 dark:border-sky-500/20">
                                <div class="font-bold text-sky-800 dark:text-sky-300">Opportunities</div>
                                <p class="mt-1 text-slate-700 dark:text-slate-300" x-text="aiSamples[aiScenario].swot.o"></p>
                            </div>
                            <div class="p-4 rounded-2xl bg-rose-50/70 dark:bg-rose-500/10 border border-rose-200/70 dark:border-rose-500/20">
                                <div class="font-bold text-rose-800 dark:text-rose-300">Threats</div>
                                <p class="mt-1 text-slate-700 dark:text-slate-300" x-text="aiSamples[aiScenario].swot.t"></p>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-900 dark:bg-[#0F0E17] text-white border border-white/10 space-y-1.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-orange-400">AI Financial Roaster</div>
                            <p class="text-xs text-slate-200 leading-relaxed" x-text="aiSamples[aiScenario].roast"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
