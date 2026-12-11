@php
    $user = Auth::user();
    $hasSeenOnboarding = (bool) ($user?->has_seen_onboarding ?? true);
@endphp

<div
    x-data="onboardingWizard"
    @open-onboarding.window="open = true; step = 1;"
    @keydown.escape.window="if (open) finish()"
    x-show="open"
    style="display: none;"
    class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-label="Panduan Memulai M-Space"
>
    <div class="w-full max-w-xl bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-3xl shadow-2xl overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-violet-50/70 dark:bg-white/5">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-violet-600 text-white text-[11px] font-bold" x-text="current.code"></span>
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Panduan Singkat</span>
            </div>
            <button
                type="button"
                @click="finish()"
                class="text-xs font-semibold text-slate-500 hover:text-violet-600"
            >
                Lewati
            </button>
        </div>

        {{-- Progress Bar --}}
        <div class="h-1.5 w-full bg-slate-100 dark:bg-white/10">
            <div class="h-full bg-gradient-to-r from-violet-600 to-orange-500 transition-all duration-200" :style="'width:' + ((step / totalSteps) * 100) + '%'"></div>
        </div>

        {{-- Body --}}
        <div class="p-6 sm:p-7 space-y-4">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white" x-text="current.title"></h2>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-1.5 leading-relaxed" x-text="current.desc"></p>
            </div>

            <div class="p-4 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-100 dark:border-white/10 space-y-2.5">
                <template x-for="(line, idx) in current.bullets" :key="idx">
                    <div class="flex items-start gap-2.5 text-xs sm:text-sm leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-300 text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5" x-text="idx + 1"></span>
                        <span class="text-slate-700 dark:text-slate-300" x-text="line"></span>
                    </div>
                </template>
            </div>

            <div class="pt-1">
                <button
                    type="button"
                    @click="triggerAction(current)"
                    class="px-4 py-2 rounded-xl bg-violet-50 dark:bg-violet-500/15 hover:bg-violet-100 text-violet-700 dark:text-violet-300 text-xs font-bold transition-colors"
                    x-text="current.ctaLabel"
                ></button>
            </div>
        </div>

        {{-- Footer Controls --}}
        <div class="px-6 py-4 border-t border-slate-100 dark:border-white/10 bg-slate-50/70 dark:bg-white/5 flex items-center justify-between">
            <button
                type="button"
                @click="prev()"
                :disabled="step === 1"
                class="px-4 py-2 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-semibold disabled:opacity-35 hover:bg-white dark:hover:bg-white/10 transition-colors"
            >
                ← Sebelumnya
            </button>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    x-show="step < totalSteps"
                    @click="next()"
                    class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-sm transition-colors"
                >
                    Lanjut →
                </button>

                <button
                    type="button"
                    x-show="step === totalSteps"
                    @click="finish()"
                    :disabled="saving"
                    class="px-5 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white text-xs font-bold shadow-sm transition-colors"
                >
                    <span x-text="saving ? 'Menyimpan...' : 'Mulai Pakai M-Space'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingWizard', () => ({
            open: {{ $hasSeenOnboarding ? 'false' : 'true' }},
            step: 1,
            totalSteps: 5,
            saving: false,
            completed: {{ $hasSeenOnboarding ? 'true' : 'false' }},
            steps: [
                {
                    code: 'Langkah 1 dari 5',
                    title: 'Kenalan dengan Workspace M-Space',
                    desc: 'Nggak perlu bingung melihat banyak menu. Cukup pahami 2 area utama di layarmu:',
                    bullets: [
                        'Menu Kiri: 4 menu utama — Ringkasan Bisnis, Kalkulator Bisnis, Asisten AI, dan Catatan & Stok.',
                        'Tab Atas & Area Tengah: Sub-fitur rapi di bagian atas untuk menghitung modal, harga, dan arus kas.'
                    ],
                    ctaLabel: 'Lihat Ringkasan Bisnis',
                    ctaUrl: @js(route('dashboard')),
                    action: null
                },
                {
                    code: 'Langkah 2 dari 5',
                    title: 'Hitung Modal Asli Produkmu (HPP)',
                    desc: 'Sering merasa jualan ramai tapi uangnya tidak terkumpul? Biasanya ada biaya kemasan atau operasional yang lupa dihitung.',
                    bullets: [
                        'Masukkan seluruh biaya bahan baku, kemasan, tenaga kerja, dan listrik per batch produksi.',
                        'Simpan hasilnya menjadi produk baru agar langsung masuk ke daftar stok gudangmu.'
                    ],
                    ctaLabel: 'Buka Kalkulator HPP →',
                    ctaUrl: @js(route('calculators.hpp')),
                    action: null
                },
                {
                    code: 'Langkah 3 dari 5',
                    title: 'Tentukan Harga Jual Aman Anti Boncos',
                    desc: 'Jualan di Shopee, TikTok Shop, atau GoFood/GrabFood pasti terkena potongan admin 6.5% sampai 20%.',
                    bullets: [
                        'Pilih produkmu di menu Harga & Margin lalu geser target keuntungan yang kamu inginkan.',
                        'Sistem otomatis menghitung harga jual aman setelah dipotong biaya admin platform.'
                    ],
                    ctaLabel: 'Coba Simulasi Harga →',
                    ctaUrl: @js(route('calculators.pricing')),
                    action: null
                },
                {
                    code: 'Langkah 4 dari 5',
                    title: 'Catat Kas, Stok & Kirim Invoice',
                    desc: 'Catat pemasukan dan pengeluaran harian agar Skor Kesehatan Bisnismu selalu terpantau.',
                    bullets: [
                        'Buat Invoice digital siap download PDF atau kirim langsung tagihannya ke WhatsApp pelanggan.',
                        'Cek Kalkulator BEP untuk tahu kapan modal awalmu bisa balik.'
                    ],
                    ctaLabel: 'Buka Kalkulator BEP →',
                    ctaUrl: @js(route('calculators.bep')),
                    action: null
                },
                {
                    code: 'Langkah 5 dari 5',
                    title: 'Tanya Asisten AI Kapan Saja',
                    desc: 'Masih bingung membaca angka atau butuh ide promosi TikTok/Instagram?',
                    bullets: [
                        'Klik tombol ungu "Tanya Asisten AI" di pojok kanan bawah kapan saja.',
                        'AI sudah mengenal data bisnis, daftar produk, dan stok barangmu secara otomatis.'
                    ],
                    ctaLabel: 'Buka Asisten AI Sekarang',
                    ctaUrl: null,
                    action: 'open-copilot'
                }
            ],
            get current() {
                return this.steps[this.step - 1];
            },
            next() {
                if (this.step < this.totalSteps) {
                    this.step++;
                } else {
                    this.finish();
                }
            },
            prev() {
                if (this.step > 1) {
                    this.step--;
                }
            },
            async markComplete() {
                if (this.completed) return;
                this.saving = true;
                try {
                    await fetch(@js(route('onboarding.complete')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify({})
                    });
                    this.completed = true;
                } catch (e) {
                    // ignore transient network errors
                } finally {
                    this.saving = false;
                }
            },
            async finish() {
                await this.markComplete();
                this.open = false;
            },
            async triggerAction(item) {
                await this.markComplete();
                this.open = false;
                if (item.action === 'open-copilot') {
                    window.dispatchEvent(new CustomEvent('open-copilot'));
                } else if (item.ctaUrl) {
                    window.location.href = item.ctaUrl;
                }
            }
        }));
    });
</script>
