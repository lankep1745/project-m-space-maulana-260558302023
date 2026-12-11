<div
    x-data="{
        visible: true,
        progress: 0,
        statusText: 'INITIALIZING TELEMETRY BUS...',
        dismiss() {
            this.visible = false;
        },
        boot() {
            const steps = [
                { p: 32, t: 'SYNCING LEDGER & INVENTORY NODES...' },
                { p: 74, t: 'CALIBRATING MARGIN & HEALTH TELEMETRY...' },
                { p: 100, t: 'HUD LINK ESTABLISHED // SYS: ONLINE' }
            ];
            let idx = 0;
            const timer = setInterval(() => {
                if (!this.visible || idx >= steps.length) {
                    clearInterval(timer);
                    setTimeout(() => { this.visible = false; }, 160);
                    return;
                }
                this.progress = steps[idx].p;
                this.statusText = steps[idx].t;
                idx++;
            }, 120);
        }
    }"
    x-init="boot()"
    x-show="visible"
    x-transition:leave="transition ease-out duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @keydown.escape.window="dismiss()"
    @click="dismiss()"
    @hud-loading.window="visible = true; progress = 25; statusText = $event.detail?.label || 'EXECUTING MODULE SEQUENCE...'; setTimeout(() => { progress = 100; setTimeout(() => visible = false, 200); }, 280);"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-[#F4F5F7]/95 dark:bg-[#0A0B0E]/95 backdrop-blur-sm cursor-pointer select-none"
    role="status"
    aria-label="Telemetry Loading Overlay"
>
    {{-- Technical Scanline --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-[#FF4F00]/40 animate-scanline"></div>

    <div class="w-full max-w-md mx-4 hud-panel p-6 relative overflow-hidden">
        {{-- Corner brackets --}}
        <span class="absolute top-0 left-0 w-2.5 h-2.5 border-t-2 border-l-2 border-[#FF4F00]"></span>
        <span class="absolute top-0 right-0 w-2.5 h-2.5 border-t-2 border-r-2 border-[#FF4F00]"></span>
        <span class="absolute bottom-0 left-0 w-2.5 h-2.5 border-b-2 border-l-2 border-[#FF4F00]"></span>
        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 border-b-2 border-r-2 border-[#FF4F00]"></span>

        <div class="flex items-center justify-between border-b border-[#D4D4D8] dark:border-[#27272A] pb-3 mb-5">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 bg-[#FF4F00] animate-pulse-dot"></span>
                <span class="font-mono text-xs font-semibold tracking-widest uppercase">M-SPACE // OS v1.0</span>
            </div>
            <span class="font-mono text-[10px] tracking-widest text-zinc-500 uppercase">CLICK TO SKIP [ESC]</span>
        </div>

        <div class="flex items-center gap-5">
            {{-- Animated Radar Reticle --}}
            <div class="relative w-16 h-16 shrink-0 flex items-center justify-center border border-[#D4D4D8] dark:border-[#27272A] rounded-full">
                <div class="absolute inset-2 border border-dashed border-zinc-400/50 dark:border-zinc-600/60 rounded-full"></div>
                <div class="w-full h-full rounded-full animate-radar relative">
                    <div class="absolute top-1/2 left-1/2 w-1/2 h-[1.5px] bg-gradient-to-r from-[#FF4F00] to-transparent origin-left"></div>
                </div>
                <span class="absolute w-1.5 h-1.5 bg-[#FF4F00] rounded-full"></span>
            </div>

            <div class="flex-1 min-w-0">
                <div class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#FF4F00] mb-1">
                    TELEMETRY BOOT SEQUENCE
                </div>
                <div class="font-mono text-xs truncate text-[#09090B] dark:text-[#F4F4F5]" x-text="statusText"></div>
                <div class="mt-3 flex items-center justify-between font-mono text-[10px] text-zinc-500">
                    <span>LAT: -6.2088 // LON: 106.8456</span>
                    <span class="font-semibold text-[#09090B] dark:text-[#F4F4F5]" x-text="progress + '%'"></span>
                </div>
                <div class="mt-1.5 h-1 w-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-[#FF4F00] transition-all duration-150" :style="'width:' + progress + '%'"></div>
                </div>
            </div>
        </div>
    </div>
</div>
