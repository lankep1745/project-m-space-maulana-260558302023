<x-public-layout title="Fitur Lengkap — M-Space">
    {{-- Page Header --}}
    <section class="relative overflow-hidden public-grid-bg border-b border-slate-200/70 dark:border-white/10 py-16 lg:py-20 px-4 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute -top-28 left-1/2 -translate-x-1/2 w-[620px] h-[280px] rounded-full bg-violet-500/15 blur-3xl"></div>
        <div class="relative max-w-4xl mx-auto text-center space-y-4">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 border border-violet-200/70 dark:border-violet-500/20 text-xs font-semibold text-violet-700 dark:text-violet-300">
                Eksplorasi Modul M-Space
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Semua perangkat yang dibutuhkan founder modern, dalam satu alur kerja.
            </h1>
            <p class="text-base text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                Telusuri setiap modul M-Space sebelum mendaftar—dari perhitungan HPP, asisten AI strategis, pencatatan transaksi, hingga pelaporan.
            </p>
        </div>
    </section>

    {{-- Interactive Module Explorer --}}
    <section
        x-data="{ tab: 'calculators' }"
        class="py-16 lg:py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto"
    >
        {{-- Tab Controls --}}
        <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
            @foreach([
                ['id' => 'calculators', 'label' => '6 Kalkulator Finansial'],
                ['id' => 'ai', 'label' => '5 AI Co-Pilot'],
                ['id' => 'operations', 'label' => 'Operasional & CRM'],
                ['id' => 'analytics', 'label' => 'Analitik, Akademi & Forum'],
            ] as $tabItem)
                <button
                    type="button"
                    @click="tab = '{{ $tabItem['id'] }}'"
                    :class="tab === '{{ $tabItem['id'] }}'
                        ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm'
                        : 'bg-white dark:bg-[#181626] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-white/10 hover:border-violet-400'"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all"
                >
                    {{ $tabItem['label'] }}
                </button>
            @endforeach
        </div>

        {{-- TAB 1: CALCULATORS --}}
        <div x-show="tab === 'calculators'" x-transition.opacity.duration.200ms class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-5">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Modul 01 &mdash; Smart Financial Calculators</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Enam kalkulator presisi agar margin tidak pernah tertebak-tebak
                    </h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Setiap perhitungan terhubung ke katalog produkmu sehingga perubahan harga bahan baku otomatis memperbarui evaluasi harga jual.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach([
                        ['title' => 'Kalkulator HPP Otomatis', 'desc' => 'Rinci biaya bahan baku, kemasan, tenaga kerja, dan overhead per unit.'],
                        ['title' => 'Smart Pricing & Margin', 'desc' => 'Hitung harga jual ideal dengan potongan fee Direct, Shopee, TikTok, maupun GoFood/GrabFood.'],
                        ['title' => 'Kalkulator BEP', 'desc' => 'Ketahui jumlah unit dan nominal omzet minimum untuk menutup biaya tetap bulanan.'],
                        ['title' => 'Budgeting Modal Awal', 'desc' => 'Petakan porsi CapEx peralatan, OpEx awal, stok perdana, dan dana cadangan.'],
                        ['title' => 'Simulator Promo & Diskon', 'desc' => 'Validasi skema Bundling, B1G1, atau diskon persen agar tidak merugi.'],
                        ['title' => 'Gaji & Profit Sharing', 'desc' => 'Atur gaji founder, kas ditahan, dan pembagian dividen sesuai porsi kontribusi.'],
                    ] as $calc)
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#181626] border border-slate-200/80 dark:border-white/10">
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $calc['title'] }}</div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{{ $calc['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mockup UI: Calculator Panel --}}
            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-lg space-y-5">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">Preview Tampilan Modul</div>
                        <div class="text-base font-extrabold text-slate-900 dark:text-white">Smart Pricing &amp; Margin Simulator</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300">Auto-Sync HPP</span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex justify-between items-center">
                        <span class="text-slate-500 dark:text-slate-400">Produk Terpilih</span>
                        <span class="font-bold text-slate-900 dark:text-white">Hoodie Heavyweight 380gsm</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                            <div class="text-slate-500 dark:text-slate-400">HPP per Unit</div>
                            <div class="mt-1 text-base font-extrabold tabular-nums text-slate-900 dark:text-white">Rp 142.000</div>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                            <div class="text-slate-500 dark:text-slate-400">Harga Jual Target</div>
                            <div class="mt-1 text-base font-extrabold tabular-nums text-slate-900 dark:text-white">Rp 279.000</div>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 space-y-2.5">
                        <div class="font-bold text-slate-800 dark:text-slate-200">Perbandingan Net Margin per Kanal</div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">Direct Web (Fee 0%)</span>
                            <span class="font-bold tabular-nums text-emerald-600 dark:text-emerald-400">Rp 137.000 (49.1%)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">Shopee Mall / Star (Fee 8.5%)</span>
                            <span class="font-bold tabular-nums text-violet-600 dark:text-violet-400">Rp 113.285 (40.6%)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">TikTok Shop (Fee 6.5%)</span>
                            <span class="font-bold tabular-nums text-indigo-600 dark:text-indigo-400">Rp 118.865 (42.6%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: AI CO-PILOT --}}
        <div x-show="tab === 'ai'" x-transition.opacity.duration.200ms style="display: none;" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-5">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Modul 02 &mdash; AI Co-Pilot Suite</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Lima asisten AI yang memahami konteks operasional bisnismu
                    </h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Bukan sekadar chat umum—setiap alat dirancang untuk keluaran terstruktur, tersimpan dalam riwayat, dan bisa membaca data arus kas maupun stokmu saat ini.
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach([
                        ['title' => 'AI Business Idea Generator', 'desc' => 'Menghasilkan konsep usaha realistis sesuai modal awal, minat, target pasar, dan toleransi risiko.'],
                        ['title' => 'AI Copywriting & Caption Generator', 'desc' => 'Membuat hook TikTok, caption Instagram, broadcast WhatsApp, dan deskripsi produk marketplace.'],
                        ['title' => 'AI Financial Roaster & Advisor', 'desc' => 'Mengaudit cashflow, margin, dan tagihan belum lunas untuk memberi saran perbaikan yang langsung bisa dijalankan.'],
                        ['title' => 'AI Competitor & SWOT Analyzer', 'desc' => 'Memetakan kekuatan, kelemahan, peluang, ancaman, serta strategi diferensiasi brand.'],
                        ['title' => 'AI Brand Name & Slogan Maker', 'desc' => 'Menyusun opsi nama brand, konsep handle media sosial, dan tagline yang mudah diingat.'],
                    ] as $aiItem)
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#181626] border border-slate-200/80 dark:border-white/10">
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $aiItem['title'] }}</div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $aiItem['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-lg space-y-5">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">Preview Tampilan Modul</div>
                        <div class="text-base font-extrabold text-slate-900 dark:text-white">AI Financial Roaster &amp; SWOT</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">Context-Aware</span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 space-y-3 text-xs">
                    <div class="font-bold text-slate-900 dark:text-white">Hasil Audit Cepat</div>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        "Biaya kemasan saat ini mengambil 14% dari harga jual—terlalu tinggi untuk kategori minuman harian. Negosiasikan pembelian cup minimal 1.000 pcs untuk memangkas HPP Rp 850 per unit."
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-500/10 border border-emerald-200/70 dark:border-emerald-500/20">
                        <div class="font-bold text-emerald-800 dark:text-emerald-300">Strengths</div>
                        <div class="mt-1 text-slate-600 dark:text-slate-300">Repeat order 38% melalui bundling mingguan.</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-amber-50/70 dark:bg-amber-500/10 border border-amber-200/70 dark:border-amber-500/20">
                        <div class="font-bold text-amber-800 dark:text-amber-300">Weaknesses</div>
                        <div class="mt-1 text-slate-600 dark:text-slate-300">Ketergantungan promo gratis ongkir marketplace.</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-sky-50/70 dark:bg-sky-500/10 border border-sky-200/70 dark:border-sky-500/20">
                        <div class="font-bold text-sky-800 dark:text-sky-300">Opportunities</div>
                        <div class="mt-1 text-slate-600 dark:text-slate-300">Kanal WhatsApp direct tanpa biaya admin.</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-rose-50/70 dark:bg-rose-500/10 border border-rose-200/70 dark:border-rose-500/20">
                        <div class="font-bold text-rose-800 dark:text-rose-300">Threats</div>
                        <div class="mt-1 text-slate-600 dark:text-slate-300">Kenaikan harga bahan baku impor kuartal depan.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: OPERATIONS --}}
        <div x-show="tab === 'operations'" x-transition.opacity.duration.200ms style="display: none;" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-5">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Modul 03 &mdash; Operational Engines</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Kelola arus kas, stok, pelanggan, hingga invoice dalam satu alur
                    </h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Data operasional langsung memberi sinyal ke skor kesehatan bisnismu, sehingga tidak ada tagihan tertinggal atau kehabisan stok mendadak.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach([
                        ['title' => 'Cashflow Tracker', 'desc' => 'Catat pemasukan dan pengeluaran harian lengkap dengan filter rentang tanggal dan kategori.'],
                        ['title' => 'Manajemen Stok & Alert', 'desc' => 'Pantau SKU, HPP, harga jual, serta indikator peringatan otomatis saat stok menipis.'],
                        ['title' => 'Invoice & Struk Digital', 'desc' => 'Buat invoice multi-item, kelola status lunas/belum, unduh PDF, dan bagikan via WhatsApp.'],
                        ['title' => 'Target Omzet & Mini CRM', 'desc' => 'Lacak progres milestone omzet serta riwayat belanja pelanggan setia.'],
                    ] as $op)
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#181626] border border-slate-200/80 dark:border-white/10">
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $op['title'] }}</div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{{ $op['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-lg space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">Preview Tampilan Modul</div>
                        <div class="text-base font-extrabold text-slate-900 dark:text-white">Pelacakan Stok, Invoice &amp; Target</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400">Real-Time Sync</span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-900 dark:text-white">Target Omzet Q4 2026</span>
                        <span class="font-bold tabular-nums text-violet-600 dark:text-violet-400">Rp 41,2 jt / Rp 50 jt</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                        <div class="h-full w-[82%] rounded-full bg-gradient-to-r from-violet-600 to-indigo-500"></div>
                    </div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400">Progres 82.4% &middot; Dibutuhkan Rp 586.000/hari untuk mencapai target tepat waktu.</div>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">INV-2026-109 &middot; PT Karya Nusantara</div>
                            <div class="text-slate-500 dark:text-slate-400">3 item &middot; Siap Unduh PDF / Kirim WA</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold">Lunas</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">INV-2026-110 &middot; Studio Kopi Selatan</div>
                            <div class="text-slate-500 dark:text-slate-400">Jatuh tempo 3 hari lagi</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold">Menunggu</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 4: ANALYTICS & ECOSYSTEM --}}
        <div x-show="tab === 'analytics'" x-transition.opacity.duration.200ms style="display: none;" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-5">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Modul 04 &mdash; Analytics &amp; Ecosystem</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                        Dari laporan siap cetak hingga komunitas diskusi pebisnis
                    </h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Evaluasi performa bisnismu dengan metrik yang objektif sekaligus tingkatkan kapabilitas lewat materi bisnis praktis.
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach([
                        ['title' => 'Business Health Score (0–100)', 'desc' => 'Indikator komposit yang menilai kesehatan arus kas, kepatuhan stok, rasio invoice lunas, dan margin produk.'],
                        ['title' => 'Export Laporan PDF & Excel', 'desc' => 'Unduh laporan transaksi, daftar invoice, dan ringkasan HPP kapan saja untuk pembukuan atau mitra.'],
                        ['title' => 'Akademi Bisnis Ringkas', 'desc' => 'Materi praktis bertempo singkat mengenai strategi harga, pengelolaan kas, dan pertumbuhan kanal digital.'],
                        ['title' => 'Forum Diskusi & Pitching Wall', 'desc' => 'Berbagi ide, berdiskusi, dan saling memberi masukan dengan sesama founder di dalam ekosistem M-Space.'],
                    ] as $eco)
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#181626] border border-slate-200/80 dark:border-white/10">
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $eco['title'] }}</div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $eco['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-6 sm:p-8 shadow-lg space-y-5">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-white/10 pb-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">Preview Tampilan Modul</div>
                        <div class="text-base font-extrabold text-slate-900 dark:text-white">Ekspor Laporan &amp; Skor Kesehatan</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-500/10 text-sky-600 dark:text-sky-400">PDF &amp; XLSX</span>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Skor Kesehatan Bisnis</div>
                        <div class="mt-1 text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white">91 <span class="text-sm font-medium text-slate-400">/ 100</span></div>
                        <div class="mt-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">Status: Optimal &middot; Arus kas positif 3 bulan berturut-turut</div>
                    </div>
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-lg flex items-center justify-center shadow-md">
                        A+
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="font-bold text-slate-900 dark:text-white">Laporan Keuangan.pdf</div>
                        <div class="mt-1 text-slate-500 dark:text-slate-400">Siap cetak untuk presentasi atau mitra.</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-[#0F0E17] border border-slate-200/70 dark:border-white/10">
                        <div class="font-bold text-slate-900 dark:text-white">Rekap Transaksi.xlsx</div>
                        <div class="mt-1 text-slate-500 dark:text-slate-400">Format spreadsheet terstruktur per kolom.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom CTA --}}
        <div class="mt-16 text-center space-y-4 reveal-up">
            <p class="text-sm text-slate-600 dark:text-slate-400">Ingin mencoba hitung margin atau melihat contoh output AI secara langsung?</p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('public.preview') }}" class="px-6 py-3 rounded-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    Buka Halaman Simulasi &rarr;
                </a>
                @guest
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-full border border-slate-200 dark:border-white/15 bg-white dark:bg-[#181626] text-slate-800 dark:text-slate-100 hover:border-violet-400 text-sm font-semibold transition-colors">
                        Daftar Gratis
                    </a>
                @endguest
            </div>
        </div>
    </section>
</x-public-layout>
