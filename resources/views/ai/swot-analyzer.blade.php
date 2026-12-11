<x-app-layout>
    <x-slot name="title">AI-4 // COMPETITOR & SWOT ANALYZER</x-slot>

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Asisten AI</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Analisis SWOT &amp; Kompetitor</h1>
            </div>
            <div class="text-xs text-slate-500">Matriks 4 Kuadran &amp; Strategi Menang</div>
        </div>

        <x-ai-nav active="swot" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <div class="xl:col-span-5 hud-panel p-6 space-y-4 h-fit">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">TARGET &amp; RIVAL INPUT</span>
                    <h2 class="text-sm font-bold">Bandingkan Brand vs Kompetitor Utama</h2>
                </div>

                <form method="POST" action="{{ route('ai.swot.generate') }}" @submit="$dispatch('hud-loading', { label: 'MAPPING 4-QUADRANT SWOT TELEMETRY...' })" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">NAMA BISNIS / PRODUK KITA</label>
                        <input type="text" name="business_or_product" value="{{ old('business_or_product', Auth::user()->business_name ?: 'Kopi Skena & Thrift Lab') }}" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">DESKRIPSI KOMPETITOR UTAMA</label>
                        <textarea name="competitor_description" rows="4" required placeholder="Contoh: Franchise kopi kekinian harga Rp18.000 dengan puluhan cabang dan promo diskon harian di GoFood..." class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">{{ old('competitor_description', 'Franchise kopi mass-market harga Rp18.000 dengan outlet di tiap sudut kampus dan promo diskon aplikasi harian.') }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em]">
                        ANALISIS SWOT 4 KUADRAN
                    </button>
                </form>
            </div>

            <div class="xl:col-span-7 space-y-4">
                {{-- 4-Quadrant Matrix View if generated --}}
                @if(is_array($latestMatrix))
                    <div class="hud-panel p-6 space-y-3 border-l-4 border-l-violet-600">
                        <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2">
                            <span class="hud-label text-violet-600 dark:text-violet-400">SWOT 4-QUADRANT HUD MATRIX</span>
                            @if($engineUsed)
                                <span class="font-sans text-[10px] text-emerald-600 dark:text-emerald-400">{{ $engineUsed }}</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-emerald-500/40">
                                <div class="font-sans text-[10px] font-bold text-emerald-600 dark:text-emerald-400 mb-1.5">KEKUATAN (STRENGTHS)</div>
                                <ul class="list-disc list-inside space-y-1.5">
                                    @foreach($latestMatrix['strengths'] ?? [] as $item)
                                        <li>{!! \Illuminate\Support\Str::inlineMarkdown((string) $item, ['html_input' => 'strip']) !!}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-violet-200 dark:border-violet-500/30">
                                <div class="font-sans text-[10px] font-bold text-violet-600 dark:text-violet-400 mb-1.5">KELEMAHAN (WEAKNESSES)</div>
                                <ul class="list-disc list-inside space-y-1.5">
                                    @foreach($latestMatrix['weaknesses'] ?? [] as $item)
                                        <li>{!! \Illuminate\Support\Str::inlineMarkdown((string) $item, ['html_input' => 'strip']) !!}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-sky-500/40">
                                <div class="font-sans text-[10px] font-bold text-sky-600 dark:text-sky-400 mb-1.5">PELUANG (OPPORTUNITIES)</div>
                                <ul class="list-disc list-inside space-y-1.5">
                                    @foreach($latestMatrix['opportunities'] ?? [] as $item)
                                        <li>{!! \Illuminate\Support\Str::inlineMarkdown((string) $item, ['html_input' => 'strip']) !!}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] border border-rose-500/40">
                                <div class="font-sans text-[10px] font-bold text-rose-500 mb-1.5">ANCAMAN (THREATS)</div>
                                <ul class="list-disc list-inside space-y-1.5">
                                    @foreach($latestMatrix['threats'] ?? [] as $item)
                                        <li>{!! \Illuminate\Support\Str::inlineMarkdown((string) $item, ['html_input' => 'strip']) !!}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        @if(!empty($latestMatrix['winning_strategy']))
                            <div class="p-3.5 bg-violet-50 dark:bg-violet-500/15 border border-violet-200 dark:border-violet-500/30 text-xs leading-relaxed">
                                <div class="font-sans text-[10px] font-bold text-violet-600 dark:text-violet-400 mb-1">STRATEGI MENANG</div>
                                <div class="[&_strong]:font-bold">
                                    {!! \Illuminate\Support\Str::markdown((string) $latestMatrix['winning_strategy'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <x-ai-output-panel :latest-result="$latestMatrix ? null : $latestResult" :engine-used="$engineUsed" :histories="$histories" />
            </div>
        </div>
    </div>
</x-app-layout>
