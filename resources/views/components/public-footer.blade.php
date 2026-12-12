<footer class="border-t border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#0B0A12]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12">
            {{-- Brand Summary --}}
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                        M
                    </span>
                    <div>
                        <div class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white">M-Space</div>
                        <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Business OS untuk UMKM &amp; Founder Modern</div>
                    </div>
                </a>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-sm">
                    Satu workspace terintegrasi untuk merencanakan strategi bisnis dengan AI, menghitung HPP &amp; margin secara presisi, serta menjaga arus kas tetap sehat.
                </p>
            </div>

            {{-- Navigasi Produk --}}
            <div class="md:col-span-3 space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Halaman Publik</div>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('public.home') }}" class="text-slate-600 dark:text-slate-300 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('public.features') }}" class="text-slate-600 dark:text-slate-300 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Eksplorasi Fitur</a>
                    </li>
                    <li>
                        <a href="{{ route('public.preview') }}" class="text-slate-600 dark:text-slate-300 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Simulasi Interaktif</a>
                    </li>
                    <li>
                        <a href="{{ route('public.about') }}" class="text-slate-600 dark:text-slate-300 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Tentang &amp; FAQ</a>
                    </li>
                </ul>
            </div>

            {{-- Akses Workspace --}}
            <div class="md:col-span-4 space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Mulai Sekarang</div>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Siap merapikan perhitungan HPP, cashflow, dan strategi bisnismu?
                </p>
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-semibold transition-colors">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-violet-600 dark:hover:bg-violet-200 text-xs font-semibold transition-colors">
                            Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-white/15 text-slate-700 dark:text-slate-200 hover:border-violet-400 text-xs font-semibold transition-colors">
                            Masuk Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-200/70 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400">
            <div>&copy; {{ date('Y') }} M-Space. Platform Perencanaan Bisnis &amp; Keuangan UMKM Modern.</div>
            <div>Dibangun untuk transparansi margin dan eksekusi bisnis yang terukur.</div>
        </div>
    </div>
</footer>
