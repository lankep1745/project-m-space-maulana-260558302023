<x-app-layout>
    <x-slot name="title">MOD-20 // COMMUNITY FORUM & PITCHING WALL</x-slot>

    <div class="space-y-4" x-data="{ createOpen: false }">
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-04 // MOD-20 FOUNDER NETWORK</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Community Forum &amp; Pitching Wall</h1>
            </div>
            <button
                type="button"
                @click="createOpen = true"
                class="px-3.5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[11px] font-bold uppercase tracking-wider"
            >
                + BUAT THREAD BARU
            </button>
        </div>

        {{-- Tag Filter --}}
        <div class="hud-panel p-2.5 flex flex-wrap items-center gap-1.5">
            <a
                href="{{ route('forum.index') }}"
                class="px-2.5 py-1 font-sans text-[10px] uppercase border {{ $activeTag === 'all' ? 'bg-violet-600 text-white border-violet-500 font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] border-slate-200 dark:border-white/10' }}"
            >ALL THREADS</a>
            @foreach($tags as $tag)
                <a
                    href="{{ route('forum.index', ['tag' => $tag]) }}"
                    class="px-2.5 py-1 font-sans text-[10px] uppercase border {{ $activeTag === $tag ? 'bg-violet-600 text-white border-violet-500 font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] border-slate-200 dark:border-white/10' }}"
                >{{ $tag }}</a>
            @endforeach
        </div>

        {{-- Threads List --}}
        <div class="space-y-3">
            @forelse($posts as $post)
                <div class="hud-panel p-6 flex items-start gap-4">
                    {{-- Upvote Column --}}
                    <form method="POST" action="{{ route('forum.upvote', $post) }}" class="shrink-0">
                        @csrf
                        <button
                            type="submit"
                            class="w-14 py-2 hud-border hover:border-violet-500 bg-[#F8F7FC] dark:bg-[#0F0E17] flex flex-col items-center justify-center transition-colors group"
                            title="Upvote thread ini"
                        >
                            <span class="font-sans text-xs text-violet-600 dark:text-violet-400">▲</span>
                            <span class="hud-metric text-sm font-extrabold">{{ $post->upvotes }}</span>
                        </button>
                    </form>

                    {{-- Content Column --}}
                    <div class="flex-1 min-w-0 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-sans text-[10px] px-2 py-0.5 border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400 uppercase font-bold">
                                {{ $post->tag }}
                            </span>
                            <span class="font-sans text-[10px] text-slate-500">
                                {{ $post->user?->name }} ({{ $post->user?->business_name ?: strtoupper($post->user?->role ?? 'USER') }}) &bull; {{ $post->created_at?->diffForHumans() }}
                            </span>
                        </div>

                        <h2 class="text-base font-extrabold leading-snug">
                            <a href="{{ route('forum.show', $post) }}" class="hover:text-violet-600 dark:text-violet-400 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">{{ $post->body }}</p>

                        <div class="pt-1 flex items-center justify-between font-sans text-[10px]">
                            <a href="{{ route('forum.show', $post) }}" class="text-violet-600 dark:text-violet-400 font-bold uppercase hover:underline">
                                BUKA DISKUSI ({{ $post->comments_count }} KOMENTAR) →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="hud-panel p-8 text-center font-sans text-xs text-slate-500">
                    BELUM ADA THREAD DISKUSI DI TAG INI.
                </div>
            @endforelse
        </div>

        {{-- Create Thread Modal --}}
        <div x-show="createOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="createOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">POST NEW THREAD / PITCH</span>
                    <button type="button" @click="createOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" action="{{ route('forum.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">JUDUL THREAD</label>
                        <input type="text" name="title" required placeholder="[PITCHING] Cari partner distro streetwear Bandung" class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TAG KATEGORI</label>
                        <select name="tag" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            <option value="Pitching Wall">Pitching Wall</option>
                            <option value="Pricing Strategy">Pricing Strategy</option>
                            <option value="Founder Audit">Founder Audit</option>
                            <option value="Co-Founder Talk">Co-Founder Talk</option>
                            <option value="Marketing & TikTok">Marketing &amp; TikTok</option>
                        </select>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">ISI DISKUSI / PROPOSAL PITCHING</label>
                        <textarea name="body" rows="5" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-violet-600 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        PUBLISH THREAD
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
