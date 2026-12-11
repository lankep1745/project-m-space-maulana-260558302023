<x-app-layout>
    <x-slot name="title">99 // ADMIN COMMAND PANEL</x-slot>

    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
    @endphp

    <div class="space-y-4">
        <div class="hud-panel border-l-4 border-l-violet-600 p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="hud-label text-violet-600 dark:text-violet-400">99 // ADMIN OVERRIDE COMMAND PANEL</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Platform Governance, User RBAC &amp; Forum Moderation</h1>
            </div>
            <a href="{{ route('academy.index') }}" class="px-3 py-1.5 bg-violet-600 text-white font-sans text-[11px] font-bold uppercase">
                KELOLA ACADEMY MODULES →
            </a>
        </div>

        {{-- Platform Telemetry KPIs --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL USER TERDAFTAR</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $stats['total_users'] }}</div>
                <div class="font-sans text-[10px] text-slate-500 mt-1">{{ $stats['total_entrepreneurs'] }} USER / {{ $stats['total_admins'] }} ADMIN</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">TOTAL TRANSAKSI PLATFORM</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $stats['total_transactions'] }} TX</div>
                <div class="font-sans text-[10px] text-violet-600 dark:text-violet-400 mt-1">{{ $idr($stats['platform_tx_volume']) }}</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">CATALOG &amp; INVOICES</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $stats['total_products'] }} SKU</div>
                <div class="font-sans text-[10px] text-slate-500 mt-1">{{ $stats['total_invoices'] }} INVOICES</div>
            </div>
            <div class="hud-panel p-6">
                <div class="hud-label">ECOSYSTEM CONTENT</div>
                <div class="hud-metric text-2xl font-extrabold mt-2">{{ $stats['total_academy_modules'] }} MODUL</div>
                <div class="font-sans text-[10px] text-slate-500 mt-1">{{ $stats['total_forum_posts'] }} FORUM THREADS</div>
            </div>
        </div>

        {{-- User Management Table --}}
        <div class="hud-panel p-6 space-y-3">
            <div class="border-b border-slate-200 dark:border-white/10 pb-2.5 flex items-center justify-between">
                <div>
                    <span class="hud-label">USER RBAC GOVERNANCE</span>
                    <h2 class="text-sm font-bold">Daftar Pengguna Terdaftar</h2>
                </div>
                <span class="font-sans text-[10px] text-slate-500">MIDDLEWARE: ROLE:ADMIN</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">OPERATOR</th>
                            <th class="py-2 pr-3">BISNIS</th>
                            <th class="py-2 pr-3 text-center">SKU / TX / INV</th>
                            <th class="py-2 pr-3">ROLE</th>
                            <th class="py-2 text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @foreach($users as $u)
                            <tr class="hover:bg-[#F8F7FC] dark:hover:bg-white/5">
                                <td class="py-2.5 pr-3">
                                    <div class="font-bold">{{ $u->name }}</div>
                                    <div class="font-sans text-[10px] text-slate-500">{{ $u->email }}</div>
                                </td>
                                <td class="py-2.5 pr-3">
                                    <div>{{ $u->business_name ?: '-' }}</div>
                                    <div class="font-sans text-[10px] text-slate-500">{{ $u->business_category ?: '-' }}</div>
                                </td>
                                <td class="py-2.5 pr-3 text-center font-sans text-[11px]">
                                    {{ $u->products_count }} / {{ $u->transactions_count }} / {{ $u->invoices_count }}
                                </td>
                                <td class="py-2.5 pr-3">
                                    <span class="font-sans text-[10px] px-2 py-0.5 uppercase font-bold {{ $u->isAdmin() ? 'bg-violet-600 text-white' : 'border border-slate-200 dark:border-white/10' }}">
                                        {{ strtoupper($u->role) }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-right whitespace-nowrap">
                                    @if($u->id !== Auth::id())
                                        <div class="inline-flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="role" value="{{ $u->isAdmin() ? 'user' : 'admin' }}">
                                                <button type="submit" class="px-2 py-1 hud-border hover:border-violet-500 font-sans text-[10px] uppercase">
                                                    SET {{ $u->isAdmin() ? 'USER' : 'ADMIN' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun user ini permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[10px] uppercase">DEL</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="font-sans text-[10px] text-slate-400">ACTIVE SESSION</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Forum Moderation Table --}}
        <div class="hud-panel p-6 space-y-3">
            <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                <span class="hud-label">FORUM MODERATION</span>
                <h2 class="text-sm font-bold">Moderasi Thread Diskusi &amp; Pitching Wall</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 font-sans text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">TAG</th>
                            <th class="py-2 pr-3">THREAD TITLE</th>
                            <th class="py-2 pr-3">AUTHOR</th>
                            <th class="py-2 pr-3 text-center">UPVOTES / COMMENTS</th>
                            <th class="py-2 text-right">MODERATION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10 text-xs">
                        @forelse($forumPosts as $post)
                            <tr>
                                <td class="py-2.5 pr-3 font-sans text-[10px] text-violet-600 dark:text-violet-400 uppercase whitespace-nowrap">{{ $post->tag }}</td>
                                <td class="py-2.5 pr-3 font-semibold">
                                    <a href="{{ route('forum.show', $post) }}" class="hover:text-violet-600 dark:text-violet-400">{{ $post->title }}</a>
                                </td>
                                <td class="py-2.5 pr-3 text-slate-500 whitespace-nowrap">{{ $post->user?->name }}</td>
                                <td class="py-2.5 pr-3 text-center font-sans text-[11px]">{{ $post->upvotes }} / {{ $post->comments_count }}</td>
                                <td class="py-2.5 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.forum.destroy', $post) }}" onsubmit="return confirm('Hapus thread forum ini sebagai moderator?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 hud-border hover:border-rose-500 text-rose-500 font-sans text-[10px] uppercase">
                                            HAPUS THREAD
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center font-sans text-xs text-slate-500">TIDAK ADA THREAD FORUM.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
