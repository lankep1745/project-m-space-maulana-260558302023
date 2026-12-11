<x-app-layout>
    <x-slot name="title">ACADEMY // {{ strtoupper($module->title) }}</x-slot>

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex items-center justify-between gap-3">
            <a href="{{ route('academy.index') }}" class="font-sans text-xs uppercase text-violet-600 dark:text-violet-400 hover:underline">
                ← KEMBALI KE ACADEMY
            </a>
            <span class="font-sans text-[10px] text-slate-500">{{ $module->read_time_minutes }} MENIT BACA</span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <article class="xl:col-span-8 hud-panel p-6 sm:p-7 space-y-4">
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 dark:border-white/10 pb-4">
                    <span class="font-sans text-[10px] px-2 py-0.5 border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400 uppercase font-bold">
                        {{ $module->category }}
                    </span>
                    <span class="font-sans text-[10px] text-slate-500">
                        BY {{ strtoupper($module->admin?->name ?? 'MENTOR M-SPACE') }} // {{ $module->created_at?->format('Y-m-d') }}
                    </span>
                </div>

                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ $module->title }}</h1>

                <div class="text-sm leading-relaxed whitespace-pre-line text-slate-700 dark:text-slate-300 pt-2">
                    {{ $module->content }}
                </div>
            </article>

            <aside class="xl:col-span-4 space-y-4">
                <div class="hud-panel p-6 space-y-3">
                    <div class="border-b border-slate-200 dark:border-white/10 pb-2">
                        <span class="hud-label">NEXT MODULES</span>
                        <h2 class="text-sm font-bold">Lanjutkan Belajar</h2>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($related as $item)
                            <a href="{{ route('academy.show', $item->slug) }}" class="block p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border hover:border-violet-500 transition-colors">
                                <div class="font-sans text-[9px] text-violet-600 dark:text-violet-400 uppercase">{{ $item->category }} // {{ $item->read_time_minutes }}M</div>
                                <div class="text-xs font-bold mt-0.5">{{ $item->title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
