@props([
    'latestResult' => null,
    'engineUsed' => null,
    'histories' => collect(),
])

@php
    $renderAiMarkdown = static function (?string $raw): string {
        $text = trim((string) $raw);
        if ($text === '') {
            return '';
        }

        return \Illuminate\Support\Str::markdown($text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    };

    $proseClasses = 'text-xs sm:text-sm leading-relaxed font-sans text-slate-700 dark:text-slate-200 '
        . '[&_h2]:text-sm [&_h2]:font-extrabold [&_h2]:text-violet-700 dark:[&_h2]:text-violet-300 [&_h2]:mt-4 [&_h2]:mb-2 '
        . '[&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-violet-700 dark:[&_h3]:text-violet-300 [&_h3]:mt-4 [&_h3]:mb-1.5 '
        . '[&_p]:mb-3 [&_p:last-child]:mb-0 '
        . '[&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1.5 [&_ul]:mb-3 '
        . '[&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1.5 [&_ol]:mb-3 '
        . '[&_strong]:font-bold [&_strong]:text-slate-900 dark:[&_strong]:text-white '
        . '[&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_code]:bg-violet-50 dark:[&_code]:bg-violet-500/20 [&_code]:text-violet-700 dark:[&_code]:text-violet-300 [&_code]:text-xs '
        . '[&_hr]:my-3 [&_hr]:border-slate-200 dark:[&_hr]:border-white/10';
@endphp

<div
    class="space-y-5"
    x-data="{
        copiedId: null,
        copyText(text, id) {
            navigator.clipboard.writeText(text);
            this.copiedId = id;
            setTimeout(() => { if (this.copiedId === id) this.copiedId = null; }, 1800);
        }
    }"
>
    {{-- Latest Output --}}
    @if($latestResult)
        <div class="bg-white dark:bg-[#181626] border-2 border-violet-500/30 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 dark:border-white/10 pb-3.5">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-[11px] font-bold">
                        Hasil Rekomendasi AI
                    </span>
                    @if($engineUsed)
                        <div class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400 mt-1">Mesin Aktif: {{ $engineUsed }}</div>
                    @endif
                </div>
                <button
                    type="button"
                    @click="copyText(@js($latestResult), 'latest')"
                    class="px-3.5 py-1.5 rounded-xl bg-slate-100 dark:bg-white/10 hover:bg-violet-600 hover:text-white text-xs font-bold transition-colors"
                    x-text="copiedId === 'latest' ? 'Tersalin ✓' : 'COPY TEXT'"
                ></button>
            </div>
            <div class="{{ $proseClasses }}">
                {!! $renderAiMarkdown($latestResult) !!}
            </div>
        </div>
    @endif

    {{-- History Log from ai_histories --}}
    <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3.5">
            <div>
                <span class="text-xs font-semibold text-slate-500">Arsip Tersimpan</span>
                <h2 class="text-base font-bold">Riwayat Hasil Sebelumnya ({{ $histories->count() }})</h2>
            </div>
        </div>

        <div class="space-y-4 max-h-[580px] overflow-y-auto pr-1">
            @forelse($histories as $item)
                <div class="p-4 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-100 dark:border-white/10 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-violet-700 dark:text-violet-300 truncate">{{ $item->prompt_input }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at?->format('d M Y, H:i') }}</div>
                        </div>
                        <button
                            type="button"
                            @click="copyText(@js($item->ai_response), 'hist-{{ $item->id }}')"
                            class="px-3 py-1 rounded-xl bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 hover:border-violet-500 text-[11px] font-bold shrink-0 transition-colors"
                            x-text="copiedId === 'hist-{{ $item->id }}' ? 'Tersalin ✓' : 'COPY TEXT'"
                        ></button>
                    </div>
                    <div class="{{ $proseClasses }} border-t border-slate-200/70 dark:border-white/10 pt-3">
                        {!! $renderAiMarkdown($item->ai_response) !!}
                    </div>
                </div>
            @empty
                <div class="p-8 rounded-2xl bg-[#F8F7FC] dark:bg-[#0F0E17] text-center text-xs text-slate-500">
                    Belum ada riwayat hasil. Isi formulir di sebelah kiri lalu tekan tombol proses untuk memulai.
                </div>
            @endforelse
        </div>
    </div>
</div>
