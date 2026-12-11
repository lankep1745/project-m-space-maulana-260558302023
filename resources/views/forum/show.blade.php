<x-app-layout>
    <x-slot name="title">FORUM // {{ strtoupper($post->title) }}</x-slot>

    <div class="space-y-4">
        <div class="hud-panel p-6 sm:p-6 flex items-center justify-between gap-3">
            <a href="{{ route('forum.index') }}" class="font-sans text-xs uppercase text-violet-600 dark:text-violet-400 hover:underline">
                ← KEMBALI KE FORUM &amp; PITCHING WALL
            </a>
            <span class="font-sans text-[10px] text-slate-500">{{ $post->comments->count() }} KOMENTAR</span>
        </div>

        {{-- Thread Detail --}}
        <div class="hud-panel p-6 space-y-4">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 dark:border-white/10 pb-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="font-sans text-[10px] px-2 py-0.5 border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400 uppercase font-bold">
                            {{ $post->tag }}
                        </span>
                        <span class="font-sans text-[10px] text-slate-500">
                            {{ $post->user?->name }} ({{ $post->user?->business_name ?: strtoupper($post->user?->role ?? 'USER') }})
                        </span>
                    </div>
                    <h1 class="text-xl font-extrabold tracking-tight">{{ $post->title }}</h1>
                </div>

                <form method="POST" action="{{ route('forum.upvote', $post) }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 hud-border hover:border-violet-500 bg-[#F8F7FC] dark:bg-[#0F0E17] font-sans text-xs font-bold flex items-center gap-2">
                        <span class="text-violet-600 dark:text-violet-400">▲</span>
                        <span>{{ $post->upvotes }} UPVOTE</span>
                    </button>
                </form>
            </div>

            <div class="text-sm leading-relaxed whitespace-pre-line text-slate-700 dark:text-slate-300">
                {{ $post->body }}
            </div>
        </div>

        {{-- Comments & Reply Form --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <div class="xl:col-span-7 hud-panel p-6 space-y-3">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2">
                    <span class="hud-label">DISCUSSION STREAM</span>
                    <h2 class="text-sm font-bold">Komentar ({{ $post->comments->count() }})</h2>
                </div>

                <div class="space-y-2.5">
                    @forelse($post->comments as $c)
                        <div class="p-3 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border space-y-1.5">
                            <div class="flex items-center justify-between font-sans text-[10px]">
                                <span class="font-bold text-violet-600 dark:text-violet-400">
                                    {{ $c->user?->name }}
                                    @if($c->user?->isAdmin())
                                        <span class="ml-1 px-1 bg-violet-600 text-white text-[9px]">MENTOR</span>
                                    @endif
                                </span>
                                <span class="text-slate-500">{{ $c->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs leading-relaxed text-slate-700 dark:text-slate-300">{{ $c->comment }}</p>
                        </div>
                    @empty
                        <div class="p-4 text-center font-sans text-xs text-slate-500 hud-border">
                            BELUM ADA KOMENTAR. JADI YANG PERTAMA MEMBERI MASUKAN.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="xl:col-span-5 hud-panel p-6 h-fit space-y-3">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2">
                    <span class="hud-label">ADD REPLY</span>
                    <h2 class="text-sm font-bold">Tulis Komentar / Feedback</h2>
                </div>

                <form method="POST" action="{{ route('forum.comments.store', $post) }}" class="space-y-3">
                    @csrf
                    <textarea name="comment" rows="4" required placeholder="Tulis masukan taktis, validasi, atau tawaran kolaborasi..." class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        KIRIM KOMENTAR
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
