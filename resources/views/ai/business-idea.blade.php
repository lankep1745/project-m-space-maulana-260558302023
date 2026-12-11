<x-app-layout>
    <x-slot name="title">AI-1 // BUSINESS IDEA GENERATOR</x-slot>

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Asisten AI</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Generator Ide Bisnis</h1>
            </div>
            <div class="text-xs text-slate-500">Buat 3 konsep bisnis sesuai modal &amp; minatmu</div>
        </div>

        <x-ai-nav active="idea" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <div class="xl:col-span-5 hud-panel p-6 space-y-4 h-fit">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">VENTURE CONSTRAINTS</span>
                    <h2 class="text-sm font-bold">Generate 3 Konsep Bisnis Gen Z</h2>
                </div>

                <form method="POST" action="{{ route('ai.idea.generate') }}" @submit="$dispatch('hud-loading', { label: 'GENERATING 3 GEN-Z VENTURE CONCEPTS...' })" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">MODAL AWAL (RP)</label>
                        <input type="number" name="capital" min="100000" step="100000" value="{{ old('capital', 5000000) }}" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">MINAT / HOBI / BIDANG</label>
                        <input type="text" name="interest" value="{{ old('interest', 'Kopi Spesialti & Apparel Streetwear') }}" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TARGET PASAR</label>
                        <input type="text" name="target_market" value="{{ old('target_market', 'Mahasiswa & Pekerja Kreatif 18-26 Tahun') }}" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">KOTA / LOKASI</label>
                        <input type="text" name="city" value="{{ old('city', 'Bandung / Jakarta Selatan') }}" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em]">
                        GENERATE 3 IDE BISNIS
                    </button>
                </form>
            </div>

            <div class="xl:col-span-7">
                <x-ai-output-panel :latest-result="$latestResult" :engine-used="$engineUsed" :histories="$histories" />
            </div>
        </div>
    </div>
</x-app-layout>
