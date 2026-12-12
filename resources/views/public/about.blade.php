<x-public-layout title="Tentang &amp; FAQ — M-Space">
    {{-- Header --}}
    <section class="relative overflow-hidden public-grid-bg border-b border-slate-200/70 dark:border-white/10 py-16 lg:py-20 px-4 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[580px] h-[250px] rounded-full bg-violet-500/15 blur-3xl"></div>
        <div class="relative max-w-4xl mx-auto text-center space-y-4">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 border border-violet-200/70 dark:border-violet-500/20 text-xs font-semibold text-violet-700 dark:text-violet-300">
                Tentang M-Space
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Dibangun untuk kejelasan angka dan eksekusi bisnis.
            </h1>
            <p class="text-base text-slate-600 dark:text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Banyak usaha rintisan dan UMKM berjalan dengan produk bagus, tetapi kehilangan arah saat margin tergerus biaya tersembunyi atau arus kas tidak tercatat rapi. M-Space hadir menjembatani perencanaan strategis dan disiplin keuangan harian.
            </p>
        </div>
    </section>

    {{-- Target Pengguna --}}
    <section class="py-16 lg:py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="max-w-2xl space-y-2 reveal-up">
            <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Untuk Siapa M-Space</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Dirancang relevan bagi tiga profil pelaku usaha modern
            </h2>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                [
                    'tag' => 'UMKM & Kuliner',
                    'title' => 'Pemilik Usaha F&B & Retail',
                    'desc' => 'Menghitung HPP resep atau produk secara detail, membandingkan margin aplikasi pesan-antar vs direct, serta memantau stok bahan atau SKU agar tidak kehabisan mendadak.',
                ],
                [
                    'tag' => 'Founder Muda & Brand Lokal',
                    'title' => 'Perintis Brand & Co-Founder',
                    'desc' => 'Menyusun rencana modal awal, menganalisis kompetitor dengan SWOT, membuat copywriting kampanye, hingga menghitung pembagian gaji dan profit sharing antar founder.',
                ],
                [
                    'tag' => 'Kreator & Seller Marketplace',
                    'title' => 'Pebisnis Online & Produk Digital',
                    'desc' => 'Menguji apakah diskon dan bundling masih menghasilkan profit bersih positif setelah potongan admin platform, lalu menerbitkan invoice digital profesional ke pelanggan.',
                ],
            ] as $audience)
                <div class="rounded-3xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] p-7 shadow-xs hover:shadow-md transition-all reveal-up">
                    <span class="inline-flex px-2.5 py-1 rounded-full bg-slate-100 dark:bg-white/10 text-[11px] font-bold text-slate-700 dark:text-slate-200">
                        {{ $audience['tag'] }}
                    </span>
                    <h3 class="mt-4 text-lg font-extrabold text-slate-900 dark:text-white">{{ $audience['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $audience['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ Accordion --}}
    <section
        x-data="{ openIndex: 0 }"
        class="py-16 lg:py-20 px-4 sm:px-6 lg:px-8 border-t border-slate-200/70 dark:border-white/10 bg-white/70 dark:bg-[#141220]/70"
    >
        <div class="max-w-3xl mx-auto">
            <div class="text-center space-y-2 mb-10 reveal-up">
                <div class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">FAQ</div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Pertanyaan yang Sering Diajukan
                </h2>
            </div>

            @php
                $faqs = [
                    [
                        'q' => 'Apakah saya bisa mencoba fitur M-Space sebelum mendaftar?',
                        'a' => 'Ya. Anda dapat langsung membuka halaman Preview untuk menguji kalkulator simulasi HPP, margin marketplace, dan titik impas (BEP), serta melihat contoh hasil output AI Business Planner tanpa perlu login.',
                    ],
                    [
                        'q' => 'Apa perbedaan M-Space dengan aplikasi kasir atau spreadsheet biasa?',
                        'a' => 'Spreadsheet membutuhkan rumus manual yang rawan salah, sementara aplikasi kasir umumnya hanya mencatat penjualan. M-Space menggabungkan perencanaan strategis (AI Planner, SWOT, Roaster), kalkulator keuangan (HPP, BEP, Promo, Profit Sharing), dan operasional harian (Cashflow, Stok, Invoice, Target, CRM) dalam satu sistem yang saling terhubung.',
                    ],
                    [
                        'q' => 'Apakah data keuangan dan produk saya aman serta terpisah dari pengguna lain?',
                        'a' => 'Ya. Setiap akun memiliki workspace terisolasi berdasarkan identitas pengguna masing-masing, sehingga catatan transaksi, daftar produk, data pelanggan, dan riwayat AI Anda tidak tercampur dengan pengguna lain.',
                    ],
                    [
                        'q' => 'Apakah M-Space mendukung ekspor laporan keuangan?',
                        'a' => 'Ya. Setelah masuk ke dashboard, Anda dapat mengekspor laporan arus kas, rekap HPP produk, dan daftar invoice ke format PDF maupun Excel (.xlsx) untuk kebutuhan dokumentasi atau laporan ke rekan bisnis.',
                    ],
                    [
                        'q' => 'Apakah tampilan M-Space mendukung Mode Gelap dan akses dari HP?',
                        'a' => 'Seluruh halaman publik maupun workspace dashboard M-Space responsif untuk layar ponsel maupun desktop, serta dilengkapi toggle Mode Terang dan Mode Gelap yang tersimpan otomatis.',
                    ],
                ];
            @endphp

            <div class="space-y-3 reveal-up">
                @foreach($faqs as $idx => $faq)
                    <div class="rounded-2xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#181626] overflow-hidden transition-colors">
                        <button
                            type="button"
                            @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4"
                        >
                            <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                            <span
                                :class="openIndex === {{ $idx }} ? 'rotate-45 text-violet-600 dark:text-violet-400' : 'text-slate-400'"
                                class="w-6 h-6 rounded-full bg-slate-100 dark:bg-white/10 flex items-center justify-center shrink-0 transition-transform duration-200"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                            </span>
                        </button>
                        <div
                            x-show="openIndex === {{ $idx }}"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            style="{{ $idx === 0 ? '' : 'display: none;' }}"
                            class="px-6 pb-5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed border-t border-slate-100 dark:border-white/5 pt-3"
                        >
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold transition-colors">
                        Masuk ke Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-violet-600 dark:hover:bg-violet-200 text-sm font-semibold transition-colors">
                        Mulai Gratis Sekarang &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </section>
</x-public-layout>
