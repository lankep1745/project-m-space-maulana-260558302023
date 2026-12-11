<x-app-layout>
    <x-slot name="title">AI-2 // COPYWRITING & CAPTION GENERATOR</x-slot>

    @php
        $productOptions = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->selling_price,
            'platform' => $p->marketplace_platform,
        ])->values()->all();
    @endphp

    <div
        class="space-y-4"
        x-data="{
            products: @js($productOptions),
            selectedId: '',
            productName: '{{ old('product_name', $products->first()?->name ?? 'Es Kopi Susu Gula Aren Skena') }}',
            productUsp: '{{ old('product_usp', 'Espresso single origin + aren organik, kemasan botol kale 250ml praktis') }}',
            pickProduct() {
                const found = this.products.find(p => String(p.id) === String(this.selectedId));
                if (found) {
                    this.productName = found.name;
                    this.productUsp = 'Harga Rp ' + Math.round(found.price).toLocaleString('id-ID') + ' (kanal ' + found.platform + ')';
                }
            }
        }"
    >
        <div class="hud-panel p-6 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-violet-600"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Asisten AI</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight mt-1">Buat Caption &amp; Materi Promosi</h1>
            </div>
            <div class="text-xs text-slate-500">Naskah TikTok, Caption Instagram &amp; Deskripsi Produk</div>
        </div>

        <x-ai-nav active="copywriting" />

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
            <div class="xl:col-span-5 hud-panel p-6 space-y-4 h-fit">
                <div class="border-b border-slate-200 dark:border-white/10 pb-2.5">
                    <span class="hud-label">COPY BRIEF</span>
                    <h2 class="text-sm font-bold">Target Produk, Platform &amp; Tone</h2>
                </div>

                <form method="POST" action="{{ route('ai.copywriting.generate') }}" @submit="$dispatch('hud-loading', { label: 'SYNTHESIZING HIGH-CONVERTING COPY...' })" class="space-y-3">
                    @csrf
                    <div>
                        <label class="hud-label block mb-1">PILIH PRODUK DARI DB (OPTIONAL)</label>
                        <select name="product_id" x-model="selectedId" @change="pickProduct()" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            <option value="">-- Input Manual --</option>
                            <template x-for="p in products" :key="p.id">
                                <option :value="p.id" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="hud-label block mb-1">NAMA PRODUK</label>
                        <input type="text" name="product_name" x-model="productName" required class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>
                    <div>
                        <label class="hud-label block mb-1">KEUNGGULAN / USP PRODUK</label>
                        <textarea name="product_usp" rows="2" x-model="productUsp" class="w-full px-3 py-2 text-xs bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="hud-label block mb-1">PLATFORM</label>
                            <select name="platform" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                <option value="TikTok Script">TikTok Script</option>
                                <option value="Instagram Caption">Instagram Caption</option>
                                <option value="Shopee/Tokopedia SEO Description">Shopee/Tokopedia SEO Description</option>
                            </select>
                        </div>
                        <div>
                            <label class="hud-label block mb-1">GAYA BAHASA</label>
                            <select name="tone" class="w-full px-3 py-2 text-xs font-sans bg-[#F8F7FC] dark:bg-[#0F0E17] border border-slate-200 dark:border-white/10 rounded-xl focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                                <option value="Santai Gen Z">Santai Gen Z</option>
                                <option value="Hard-Selling">Hard-Selling</option>
                                <option value="Storytelling">Storytelling</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-sans text-xs font-bold uppercase tracking-[0.16em]">
                        GENERATE COPYWRITING
                    </button>
                </form>
            </div>

            <div class="xl:col-span-7">
                <x-ai-output-panel :latest-result="$latestResult" :engine-used="$engineUsed" :histories="$histories" />
            </div>
        </div>
    </div>
</x-app-layout>
