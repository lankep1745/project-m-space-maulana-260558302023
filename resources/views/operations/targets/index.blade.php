<x-app-layout>
    <x-slot name="title">OP-4 // TARGET OMZET & MILESTONE TRACKER</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div
        class="space-y-4"
        x-data="{
            editOpen: false,
            editAction: '',
            editForm: { title: '', target_amount: 0, current_amount: 0, deadline: '' },
            openEdit(t) {
                this.editAction = '{{ url('/operations/targets') }}/' + t.id;
                this.editForm = {
                    title: t.title,
                    target_amount: Number(t.target_amount),
                    current_amount: Number(t.current_amount),
                    deadline: t.deadline
                };
                this.editOpen = true;
            }
        }"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">MOD-03 // OP-4 MILESTONE TELEMETRY</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Target Omzet &amp; Milestone Tracker</h1>
            </div>
            <div class="font-sans text-[10px] text-slate-500 uppercase">
                DAILY RUN-RATE ESTIMATOR
            </div>
        </div>

        <x-operations-nav active="targets" />

        @if($errors->any())
            <div class="hud-panel border-l-4 border-l-rose-500 p-3 font-sans text-xs text-rose-600 dark:text-rose-400">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {{-- LEFT: CREATE TARGET --}}
            <div class="xl:col-span-4 hud-panel p-6 space-y-4">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">NEW MILESTONE</span>
                    <h2 class="text-sm font-bold">Tambah Target Penjualan</h2>
                </div>

                <form method="POST" action="{{ route('operations.targets.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">JUDUL TARGET</label>
                        <input type="text" name="title" required placeholder="Target Omzet Q1 2027" class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TARGET NOMINAL (RP)</label>
                        <input type="number" name="target_amount" min="1000" step="10000" required placeholder="25000000" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TERCAPAI SAAT INI (RP)</label>
                        <input type="number" name="current_amount" min="0" step="10000" value="0" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">DEADLINE</label>
                        <input type="date" name="deadline" value="{{ now()->addDays(30)->toDateString() }}" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        + BUAT TARGET OMZET
                    </button>
                </form>
            </div>

            {{-- RIGHT: TARGETS GRID --}}
            <div class="xl:col-span-8 space-y-3">
                @forelse($targets as $item)
                    @php
                        $t = $item['model'];
                        $badgeCls = match($item['status']) {
                            'ACHIEVED' => 'border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
                            'OVERDUE' => 'border-rose-500/40 bg-rose-500/10 text-rose-500',
                            default => 'border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/15 text-violet-600 dark:text-violet-400',
                        };
                    @endphp
                    <div class="hud-panel p-6 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-sans text-[10px] font-bold px-2 py-0.5 border uppercase {{ $badgeCls }}">
                                        {{ $item['status'] }}
                                    </span>
                                    <span class="font-sans text-[10px] text-slate-500">
                                        DEADLINE: {{ $t->deadline->format('Y-m-d') }}
                                        ({{ $item['days_left'] >= 0 ? 'SISA ' . $item['days_left'] . ' HARI' : 'LEWAT ' . abs($item['days_left']) . ' HARI' }})
                                    </span>
                                </div>
                                <h3 class="text-base font-extrabold mt-1">{{ $t->title }}</h3>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                @php
                                    $targetEditPayload = [
                                        'id' => $t->id,
                                        'title' => $t->title,
                                        'target_amount' => (float) $t->target_amount,
                                        'current_amount' => (float) $t->current_amount,
                                        'deadline' => $t->deadline->format('Y-m-d'),
                                    ];
                                @endphp
                                <button
                                    type="button"
                                    @click="openEdit(@js($targetEditPayload))"
                                    class="px-2.5 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase"
                                >UPDATE PROGRES</button>
                                <form method="POST" action="{{ route('operations.targets.destroy', $t) }}" onsubmit="return confirm('Hapus target ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[10px] uppercase">DEL</button>
                                </form>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div>
                            <div class="flex justify-between font-sans text-xs mb-1">
                                <span>
                                    <strong class="text-slate-900 dark:text-white">{{ $idr((float) $t->current_amount) }}</strong>
                                    <span class="text-slate-500">/ {{ $idr((float) $t->target_amount) }}</span>
                                </span>
                                <span class="font-extrabold text-violet-600 dark:text-violet-400">{{ number_format($item['progress'], 1) }}%</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 dark:bg-white/10 border border-slate-200 dark:border-white/10">
                                <div class="h-full bg-violet-600 transition-all" style="width: {{ $item['progress'] }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 font-sans text-[11px]">
                            <div class="p-2 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border flex justify-between">
                                <span class="text-slate-500">KEKURANGAN TARGET:</span>
                                <strong>{{ $idr($item['remaining_amount']) }}</strong>
                            </div>
                            <div class="p-2 bg-[#F8F7FC] dark:bg-[#0F0E17] hud-border flex justify-between">
                                <span class="text-slate-500">EST. OMZET HARIAN DIBUTUHKAN:</span>
                                <strong class="text-violet-600 dark:text-violet-400">{{ $idr($item['daily_needed']) }} / HARI</strong>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="hud-panel p-8 text-center font-sans text-xs text-slate-500">
                        BELUM ADA TARGET OMZET TERDAFTAR.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- EDIT TARGET MODAL --}}
        <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="editOpen = false" class="w-full max-w-md hud-panel p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label text-violet-600 dark:text-violet-400">UPDATE MILESTONE PROGRES</span>
                    <button type="button" @click="editOpen = false" class="font-sans text-xs text-slate-500">CLOSE [×]</button>
                </div>

                <form method="POST" :action="editAction" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="hud-label block mb-1">JUDUL TARGET</label>
                        <input type="text" name="title" x-model="editForm.title" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TARGET NOMINAL (RP)</label>
                        <input type="number" name="target_amount" min="1000" step="10000" x-model="editForm.target_amount" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">TERCAPAI SAAT INI (RP)</label>
                        <input type="number" name="current_amount" min="0" step="10000" x-model="editForm.current_amount" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">DEADLINE</label>
                        <input type="date" name="deadline" x-model="editForm.deadline" required class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-wider">
                        SIMPAN PERUBAHAN
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
