<x-app-layout>
    <x-slot name="title">MOD-19 // GEN-Z BUSINESS ACADEMY</x-slot>

    <div
        class="space-y-4"
        x-data="{
            createOpen: false,
            editOpen: false,
            editAction: '',
            editForm: { title: '', category: '', read_time_minutes: 5, content: '' },
            openEdit(m) {
                this.editAction = '{{ url('/academy') }}/' + m.id;
                this.editForm = {
                    title: m.title,
                    category: m.category,
                    read_time_minutes: m.read_time_minutes,
                    content: m.content
                };
                this.editOpen = true;
            }
        }"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-04 // MOD-19 BITE-SIZED LEARNING</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Gen-Z Bite-Sized Business Academy</h1>
            </div>

            @if(Auth::user()->isAdmin())
                <button
                    type="button"
                    @click="createOpen = true"
                    class="px-3.5 py-2 bg-violet-600 hover:bg-violet-700 text-white font-sans text-[11px] font-bold uppercase tracking-wider"
                >
                    + TAMBAH MODUL ACADEMY (ADMIN)
                </button>
            @endif
        </div>

        {{-- Category Filter Chips --}}
        <div class="hud-panel p-2.5 flex flex-wrap items-center gap-1.5">
            <a
                href="{{ route('academy.index') }}"
                class="px-2.5 py-1 font-sans text-[10px] uppercase border {{ $activeCategory === 'all' ? 'bg-violet-600 text-white border-violet-500 font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] border-slate-200 dark:border-white/10' }}"
            >ALL MODULES</a>
            @foreach($categories as $cat)
                <a
                    href="{{ route('academy.index', ['category' => $cat]) }}"
                    class="px-2.5 py-1 font-sans text-[10px] uppercase border {{ $activeCategory === $cat ? 'bg-violet-600 text-white border-violet-500 font-bold' : 'bg-[#F8F7FC] dark:bg-[#0F0E17] border-slate-200 dark:border-white/10' }}"
                >{{ $cat }}</a>
            @endforeach
        </div>

        {{-- Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($modules as $module)
                <div class="hud-panel p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-sans text-[10px] px-2 py-0.5 border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400 uppercase font-bold">
                                {{ $module->category }}
                            </span>
                            <span class="font-sans text-[10px] text-slate-500">
                                {{ $module->read_time_minutes }} MIN READ
                            </span>
                        </div>

                        <h2 class="text-base font-extrabold leading-snug">
                            <a href="{{ route('academy.show', $module->slug) }}" class="hover:text-violet-600 dark:text-violet-400 transition-colors">
                                {{ $module->title }}
                            </a>
                        </h2>

                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags($module->content), 140) }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-200 dark:border-white/10 flex items-center justify-between gap-2">
                        <a
                            href="{{ route('academy.show', $module->slug) }}"
                            class="font-sans text-[11px] font-bold uppercase text-violet-600 dark:text-violet-400 hover:underline"
                        >
                            BACA MODUL →
                        </a>

                        @if(Auth::user()->isAdmin())
                            @php
                                $modulePayload = [
                                    'id' => $module->id,
                                    'title' => $module->title,
                                    'category' => $module->category,
                                    'read_time_minutes' => $module->read_time_minutes,
                                    'content' => $module->content,
                                ];
                            @endphp
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="openEdit(@js($modulePayload))"
                                    class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[9px] uppercase"
                                >EDIT</button>
                                <form method="POST" action="{{ route('academy.destroy', $module) }}" onsubmit="return confirm('Hapus modul ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[9px] uppercase">DEL</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full hud-panel p-8 text-center font-sans text-xs text-slate-500">
                    BELUM ADA MODUL EDUKASI DI KATEGORI INI.
                </div>
            @endforelse
        </div>

        {{-- Admin CRUD Modals --}}
        @if(Auth::user()->isAdmin())
            <div x-show="createOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
                <div @click.outside="createOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                        <span class="hud-label text-violet-600 dark:text-violet-400">PUBLISH NEW ACADEMY MODULE</span>
                        <button type="button" @click="createOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                    </div>
                    <form method="POST" action="{{ route('academy.store') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="hud-label block mb-1">JUDUL MODUL</label>
                            <input type="text" name="title" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="hud-label block mb-1">KATEGORI</label>
                                <input type="text" name="category" placeholder="Pricing & Margin / Pajak UMKM" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                            <div>
                                <label class="hud-label block mb-1">WAKTU BACA (MENIT)</label>
                                <input type="number" name="read_time_minutes" min="1" max="60" value="4" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                        </div>
                        <div>
                            <label class="hud-label block mb-1">KONTEN MODUL</label>
                            <textarea name="content" rows="6" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-violet-600 text-white font-sans text-xs font-bold uppercase tracking-wider">
                            TERBITKAN MODUL
                        </button>
                    </form>
                </div>
            </div>

            <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
                <div @click.outside="editOpen = false" class="w-full max-w-lg hud-panel p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                        <span class="hud-label text-violet-600 dark:text-violet-400">EDIT ACADEMY MODULE</span>
                        <button type="button" @click="editOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                    </div>
                    <form method="POST" :action="editAction" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="hud-label block mb-1">JUDUL MODUL</label>
                            <input type="text" name="title" x-model="editForm.title" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="hud-label block mb-1">KATEGORI</label>
                                <input type="text" name="category" x-model="editForm.category" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                            <div>
                                <label class="hud-label block mb-1">WAKTU BACA (MENIT)</label>
                                <input type="number" name="read_time_minutes" min="1" max="60" x-model="editForm.read_time_minutes" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>
                        </div>
                        <div>
                            <label class="hud-label block mb-1">KONTEN MODUL</label>
                            <textarea name="content" rows="6" x-model="editForm.content" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-violet-600 text-white font-sans text-xs font-bold uppercase tracking-wider">
                            SIMPAN PERUBAHAN
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
