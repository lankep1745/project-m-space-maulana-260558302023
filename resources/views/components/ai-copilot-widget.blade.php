@php
    $user = Auth::user();
    $groqKey = trim((string) config('services.groq.api_key', ''));
    $geminiKey = trim((string) config('services.gemini.api_key', ''));
    $initialEngine = match (true) {
        $groqKey !== '' => 'GROQ LLAMA 3.3 // READY',
        $geminiKey !== '' && ! str_contains($geminiKey, 'TempelKey') => 'GEMINI 2.5 FLASH // READY',
        default => 'OLLAMA LOCAL // STANDBY',
    };
@endphp

<div
    x-data="aiCopilotWidget"
    @open-copilot.window="open = true; scrollToBottom();"
    class="fixed bottom-5 right-4 sm:right-6 z-50"
>
    {{-- Floating Purple Gradient Capsule (Tertutup Default) --}}
    <button
        type="button"
        x-show="!open"
        @click="open = true; scrollToBottom();"
        class="flex items-center gap-2.5 px-5 py-3 rounded-full bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white shadow-lg shadow-violet-500/30 text-xs font-bold tracking-wide transition-all hover:-translate-y-0.5"
    >
        <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse-dot"></span>
        <span>Tanya Asisten AI</span>
        <span class="sr-only">[ AI // COPILOT ]</span>
    </button>

    {{-- Floating Modern Chat Panel --}}
    <div
        x-show="open"
        x-transition
        style="display: none;"
        :class="expanded ? 'w-[calc(100vw-2rem)] sm:w-[680px] lg:w-[760px] h-[82vh]' : 'w-[calc(100vw-2rem)] sm:w-[420px] h-[540px]'"
        class="bg-white dark:bg-[#181626] border border-slate-200 dark:border-white/10 rounded-3xl flex flex-col shadow-2xl overflow-hidden transition-all duration-150"
    >
        {{-- Header --}}
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-white/10 bg-gradient-to-r from-violet-600 to-indigo-600 text-white flex items-center justify-between gap-2">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse-dot"></span>
                    <span class="text-sm font-bold">Asisten Bisnis AI</span>
                </div>
                <div class="mt-0.5 flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-semibold">
                        <span x-text="engineBadge"></span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                <button
                    type="button"
                    @click="clearHistory()"
                    class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-[11px] font-semibold"
                    title="Mulai obrolan baru"
                >Reset</button>
                <button
                    type="button"
                    @click="expanded = !expanded"
                    class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-[11px] font-semibold"
                    x-text="expanded ? 'Kecilkan' : 'Perluas'"
                ></button>
                <button
                    type="button"
                    @click="open = false"
                    class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-bold"
                    title="Tutup obrolan"
                >×</button>
            </div>
        </div>

        {{-- Context Pill --}}
        <div class="px-4 py-2 border-b border-slate-100 dark:border-white/10 bg-slate-50 dark:bg-white/5 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span class="truncate">Bisnis: <strong class="text-slate-800 dark:text-slate-200">{{ $user?->business_name ?: $user?->name }}</strong></span>
            <span class="text-emerald-600 dark:text-emerald-400 font-semibold shrink-0">Data Terhubung</span>
        </div>

        {{-- Messages Feed --}}
        <div x-ref="chatScroll" class="flex-1 overflow-y-auto p-4 space-y-3 bg-[#F8F7FC] dark:bg-[#0F0E17]">
            <template x-for="(m, idx) in messages" :key="idx">
                <div :class="m.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        class="p-3.5 text-xs leading-relaxed rounded-2xl shadow-xs"
                        :class="[
                            expanded ? 'max-w-[85%]' : 'max-w-[90%]',
                            m.role === 'user'
                                ? 'bg-violet-600 text-white rounded-br-sm'
                                : 'bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 text-slate-700 dark:text-slate-200 rounded-bl-sm'
                        ]"
                    >
                        <div class="flex items-center justify-between gap-3 mb-1 text-[10px]" :class="m.role === 'user' ? 'text-violet-200' : 'text-slate-400'">
                            <span class="font-semibold" x-text="m.role === 'user' ? 'Kamu' : (m.engine || 'Asisten AI')"></span>
                            <span x-text="m.time"></span>
                        </div>
                        <div x-show="m.role === 'user'" class="whitespace-pre-wrap" x-text="m.text"></div>
                        <div x-show="m.role === 'assistant'" class="space-y-1.5" x-html="renderMarkdown(m.text)"></div>
                    </div>
                </div>
            </template>

            <div x-show="loading" style="display: none;" class="flex justify-start">
                <div class="px-3.5 py-2.5 rounded-2xl bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 text-xs font-medium text-violet-600 dark:text-violet-300 flex items-center gap-2 shadow-xs">
                    <span class="inline-block w-2 h-2 rounded-full bg-violet-600 animate-ping"></span>
                    <span>Asisten AI sedang mengetik...</span>
                </div>
            </div>
        </div>

        {{-- Quick Prompt Chips --}}
        <div class="px-3.5 py-2.5 border-t border-slate-100 dark:border-white/10 bg-white dark:bg-[#181626] flex flex-wrap gap-1.5">
            <template x-for="(chip, cIdx) in quickPrompts" :key="cIdx">
                <button
                    type="button"
                    @click="send(chip)"
                    :disabled="loading"
                    class="px-2.5 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 hover:bg-violet-100 dark:hover:bg-violet-500/25 text-violet-700 dark:text-violet-300 text-[11px] font-medium transition-colors text-left"
                    x-text="chip"
                ></button>
            </template>
        </div>

        {{-- Input Form --}}
        <form @submit.prevent="send()" class="p-3 border-t border-slate-100 dark:border-white/10 bg-white dark:bg-[#181626] flex items-center gap-2">
            <input
                type="text"
                x-model="input"
                :disabled="loading"
                placeholder="Tanya ide bisnis, cara hitung HPP, atau saran..."
                class="flex-1 px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20 focus:outline-none"
            >
            <button
                type="submit"
                :disabled="loading || !input.trim()"
                class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 disabled:bg-slate-300 dark:disabled:bg-slate-700 text-white text-xs font-bold transition-colors"
            >
                Kirim
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        const userName = @js($user?->name ?? 'Teman');
        const bizName = @js($user?->business_name ?: 'Bisnismu');

        Alpine.data('aiCopilotWidget', () => ({
            open: false,
            expanded: false,
            loading: false,
            input: '',
            engineBadge: @js($initialEngine),
            quickPrompts: [
                'Cara pakai halaman ini dari awal?',
                'Audit kesehatan keuanganku sekarang',
                'Ide konten TikTok buat produkku',
                'Bagaimana cara cepat balik modal?'
            ],
            messages: [
                {
                    id: 'boot',
                    role: 'assistant',
                    time: 'Siap',
                    engine: 'Asisten AI',
                    text: 'Halo **' + userName + '**! Saya Asisten Bisnis M-Space yang sudah terhubung dengan data **' + bizName + '**.\n\nTanyakan apa saja — mulai dari cara pakai halaman ini, hitung untung rugi, sampai ide konten jualan!'
                }
            ],
            escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            },
            formatInline(text) {
                return text
                    .replace(/`([^`]+)`/g, '<code class="px-1.5 py-0.5 rounded bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-300 text-[11px]">$1</code>')
                    .replace(/\*\*([^*]+)\*\*/g, '<strong class="font-bold text-slate-900 dark:text-white">$1</strong>')
                    .replace(/\*([^*]+)\*/g, '<em class="italic text-slate-600 dark:text-slate-300">$1</em>');
            },
            renderMarkdown(raw) {
                const escaped = this.escapeHtml(raw || '');
                const lines = escaped.split('\n');
                const out = [];
                let listType = null;

                const closeList = () => {
                    if (listType) {
                        out.push(listType === 'ol' ? '</ol>' : '</ul>');
                        listType = null;
                    }
                };

                for (const rawLine of lines) {
                    const trimmed = rawLine.trim();

                    if (trimmed === '---') {
                        closeList();
                        out.push('<hr class="my-2.5 border-slate-200 dark:border-white/10">');
                    } else if (trimmed.startsWith('### ') || trimmed.startsWith('## ')) {
                        closeList();
                        const headingText = this.formatInline(trimmed.replace(/^#{2,3}\s+/, ''));
                        out.push('<div class="text-xs font-bold text-violet-700 dark:text-violet-300 mt-3 mb-1">' + headingText + '</div>');
                    } else if (/^[-*]\s+/.test(trimmed)) {
                        if (listType !== 'ul') {
                            closeList();
                            out.push('<ul class="space-y-1 my-1.5 pl-4 list-disc">');
                            listType = 'ul';
                        }
                        out.push('<li>' + this.formatInline(trimmed.replace(/^[-*]\s+/, '')) + '</li>');
                    } else if (/^\d+\.\s+/.test(trimmed)) {
                        if (listType !== 'ol') {
                            closeList();
                            out.push('<ol class="space-y-1 my-1.5 pl-4 list-decimal">');
                            listType = 'ol';
                        }
                        out.push('<li>' + this.formatInline(trimmed.replace(/^\d+\.\s+/, '')) + '</li>');
                    } else if (trimmed === '') {
                        closeList();
                        out.push('<div class="h-1.5"></div>');
                    } else {
                        closeList();
                        out.push('<p class="leading-relaxed">' + this.formatInline(trimmed) + '</p>');
                    }
                }

                closeList();
                return out.join('');
            },
            clearHistory() {
                this.messages = [this.messages[0]];
            },
            scrollToBottom() {
                this.$nextTick(() => {
                    if (this.$refs.chatScroll) {
                        this.$refs.chatScroll.scrollTop = this.$refs.chatScroll.scrollHeight;
                    }
                });
            },
            async send(customText = null) {
                const msg = (customText ?? this.input).trim();
                if (!msg || this.loading) return;

                if (!customText) this.input = '';

                const now = new Date();
                const pad = (n) => String(n).padStart(2, '0');
                const timeStr = pad(now.getHours()) + ':' + pad(now.getMinutes());

                const historyPayload = this.messages
                    .filter(m => m.id !== 'boot')
                    .slice(-6)
                    .map(m => ({ role: m.role, text: m.text }));

                this.messages.push({ role: 'user', time: timeStr, text: msg });
                this.loading = true;
                this.scrollToBottom();

                try {
                    const res = await fetch(@js(route('ai.copilot.chat')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify({
                            message: msg,
                            history: historyPayload,
                            current_url: window.location.pathname,
                            current_page: document.title
                        })
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error(data.message || 'Gagal menghubungi Asisten AI.');
                    }

                    this.engineBadge = data.engine || 'LOCAL TELEMETRY // OFFLINE';
                    this.messages.push({
                        role: 'assistant',
                        time: data.timestamp || timeStr,
                        engine: data.engine,
                        text: data.reply || 'Tidak ada respons dari server.'
                    });
                } catch (err) {
                    this.messages.push({
                        role: 'assistant',
                        time: timeStr,
                        engine: 'Gangguan Koneksi',
                        text: '**Koneksi Terganggu:** ' + (err.message || 'Coba kirim ulang pertanyaanmu.')
                    });
                } finally {
                    this.loading = false;
                    this.scrollToBottom();
                }
            }
        }));
    });
</script>
