<?php

namespace App\Http\Controllers;

use App\Models\AiHistory;
use App\Models\Product;
use App\Services\AiGatewayService;
use App\Services\TelemetryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiToolsController extends Controller
{
    public function __construct(
        private readonly AiGatewayService $aiGateway,
        private readonly TelemetryService $telemetryService
    ) {
    }

    /**
     * Fitur #7: AI Business Idea Generator.
     */
    public function businessIdea(Request $request): View
    {
        $histories = AiHistory::query()
            ->where('user_id', $request->user()->id)
            ->where('feature_type', 'business_idea')
            ->latest()
            ->limit(8)
            ->get();

        return view('ai.business-idea', [
            'histories' => $histories,
            'latestResult' => session('ai_result'),
            'engineUsed' => session('ai_engine'),
        ]);
    }

    public function generateBusinessIdea(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'capital' => ['required', 'numeric', 'min:100000'],
            'interest' => ['required', 'string', 'max:255'],
            'target_market' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:150'],
        ]);

        $capitalFormatted = 'Rp ' . number_format((float) $validated['capital'], 0, ',', '.');
        $systemPrompt = 'Kamu adalah Business Venture Architect untuk Gen Z Indonesia. Berikan jawaban tajam, langsung ke inti, dan terstruktur dalam poin-poin singkat (maksimal 250 kata).';
        $userPrompt = <<<PROMPT
Buatkan tepat 3 konsep bisnis Gen Z yang siap dieksekusi dengan parameter:
- Modal Awal: {$capitalFormatted}
- Minat / Hobi: {$validated['interest']}
- Target Pasar: {$validated['target_market']}
- Kota / Lokasi: {$validated['city']}

Untuk setiap konsep wajib cantumkan:
1. Nama Konsep & Positioning Unik
2. Rincian Alokasi Modal Awal (sesuai {$capitalFormatted})
3. Estimasi HPP, Harga Jual, dan Potensi Net Margin (%)
4. Strategi Eksekusi 14 Hari Pertama (TikTok/Komunitas Lokal)
PROMPT;

        $result = $this->aiGateway->generate($systemPrompt, $userPrompt);
        $reply = $result['text'] ?? $this->offlineBusinessIdea($validated, $capitalFormatted);

        AiHistory::create([
            'user_id' => $request->user()->id,
            'feature_type' => 'business_idea',
            'prompt_input' => "Modal: {$capitalFormatted} | Minat: {$validated['interest']} | Pasar: {$validated['target_market']} | Kota: {$validated['city']}",
            'ai_response' => $reply,
        ]);

        return redirect()
            ->route('ai.idea')
            ->with('ai_result', $reply)
            ->with('ai_engine', $result['engine'])
            ->with('status', 'AI-1 COMPLETE // 3 KONSEP BISNIS GENERATED (' . $result['engine'] . ')');
    }

    /**
     * Fitur #8: AI Copywriting & Caption Generator.
     */
    public function copywriting(Request $request): View
    {
        $user = $request->user();
        $products = Product::where('user_id', $user->id)->orderBy('name')->get();
        $histories = AiHistory::query()
            ->where('user_id', $user->id)
            ->where('feature_type', 'copywriting_generator')
            ->latest()
            ->limit(8)
            ->get();

        return view('ai.copywriting', [
            'products' => $products,
            'histories' => $histories,
            'latestResult' => session('ai_result'),
            'engineUsed' => session('ai_engine'),
        ]);
    }

    public function generateCopywriting(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer'],
            'product_name' => ['required', 'string', 'max:255'],
            'product_usp' => ['nullable', 'string', 'max:500'],
            'platform' => ['required', 'string', 'in:TikTok Script,Instagram Caption,Shopee/Tokopedia SEO Description'],
            'tone' => ['required', 'string', 'in:Santai Gen Z,Hard-Selling,Storytelling'],
        ]);

        $usp = $validated['product_usp'] ?: 'Kualitas premium dengan harga ramah kantong Gen Z';
        $systemPrompt = 'Kamu adalah Senior Creative Copywriter untuk brand Gen Z Indonesia. Tulis copywriting tajam dan terstruktur dalam poin-poin singkat siap pakai (maksimal 250 kata).';
        $userPrompt = <<<PROMPT
Buatkan copywriting siap publish:
- Produk: {$validated['product_name']}
- Keunggulan / Detail: {$usp}
- Platform: {$validated['platform']}
- Gaya Bahasa: {$validated['tone']}

Berikan 2 variasi yang kuat dengan struktur Hook 3 Detik, Body Copy, CTA Konversi, dan Hashtags/SEO Keywords.
PROMPT;

        $result = $this->aiGateway->generate($systemPrompt, $userPrompt);
        $reply = $result['text'] ?? $this->offlineCopywriting($validated, $usp);

        AiHistory::create([
            'user_id' => $request->user()->id,
            'feature_type' => 'copywriting_generator',
            'prompt_input' => "{$validated['platform']} ({$validated['tone']}) — {$validated['product_name']}",
            'ai_response' => $reply,
        ]);

        return redirect()
            ->route('ai.copywriting')
            ->with('ai_result', $reply)
            ->with('ai_engine', $result['engine'])
            ->with('status', 'AI-2 COMPLETE // COPYWRITING GENERATED (' . $result['engine'] . ')');
    }

    /**
     * Fitur #9: AI Financial Roaster & Advisor.
     */
    public function financialRoaster(Request $request): View
    {
        $user = $request->user();
        $snapshot = $this->telemetryService->getSnapshot($user);
        $histories = AiHistory::query()
            ->where('user_id', $user->id)
            ->where('feature_type', 'financial_roaster')
            ->latest()
            ->limit(8)
            ->get();

        return view('ai.financial-roaster', [
            'snapshot' => $snapshot,
            'histories' => $histories,
            'latestResult' => session('ai_result'),
            'engineUsed' => session('ai_engine'),
        ]);
    }

    public function generateFinancialRoaster(Request $request): RedirectResponse
    {
        $user = $request->user();
        $snapshot = $this->telemetryService->getSnapshot($user);
        $products = Product::where('user_id', $user->id)->get();

        $lowStockList = $snapshot['low_stock_products']
            ->map(fn ($p) => "{$p->sku} ({$p->name}: sisa {$p->stock}/min {$p->min_stock_alert})")
            ->implode(', ') ?: 'Tidak ada';

        $catalogSummary = $products->map(function (Product $p) {
            $sell = (float) $p->selling_price;
            $fee = $sell * ((float) $p->marketplace_fee_percent / 100);
            $margin = $sell > 0 ? round((($sell - $fee - (float) $p->hpp_price) / $sell) * 100, 1) : 0;

            return "- {$p->sku} {$p->name}: HPP Rp" . number_format((float) $p->hpp_price, 0, ',', '.') . ", Jual Rp" . number_format($sell, 0, ',', '.') . ", Fee {$p->marketplace_fee_percent}%, Net Margin {$margin}%, Stok {$p->stock}";
        })->implode("\n") ?: '- Belum ada SKU produk.';

        $systemPrompt = 'Kamu adalah CFO & Mentor Bisnis Gen Z yang jujur dan tajam. Berikan audit pedas serta solusi dalam poin-poin singkat yang langsung bisa dieksekusi (maksimal 250 kata).';
        $userPrompt = <<<PROMPT
Lakukan ROASTING & AUDIT KEUANGAN pada bisnis "{$user->business_name}" ({$user->business_category}):
- Total Pemasukan: Rp {$this->idr($snapshot['total_income'])}
- Total Pengeluaran: Rp {$this->idr($snapshot['total_expense'])}
- Laba Bersih: Rp {$this->idr($snapshot['net_profit'])} (Margin: {$snapshot['profit_margin_pct']}%)
- Nilai Aset Stok: Rp {$this->idr($snapshot['stock_asset_value'])}
- Business Health Score: {$snapshot['health_score']}/100 ({$snapshot['health_status']})
- Invoice Unpaid: {$snapshot['unpaid_invoices_count']}
- Produk Stok Kritis: {$lowStockList}

Katalog SKU:
{$catalogSummary}

Output wajib punya:
1. **VERDICT ROAST** (kritik pedas tapi akurat berdasarkan angka di atas)
2. **TITIK BOCOR TERBESAR**
3. **3 LANGKAH PERBAIKAN TAKTIS** (langsung bisa dieksekusi minggu ini)
PROMPT;

        $result = $this->aiGateway->generate($systemPrompt, $userPrompt);
        $reply = $result['text'] ?? $this->offlineRoaster($user->business_name ?: $user->name, $snapshot, $lowStockList);

        AiHistory::create([
            'user_id' => $user->id,
            'feature_type' => 'financial_roaster',
            'prompt_input' => "Audit & Roast {$user->business_name} (Score {$snapshot['health_score']}/100)",
            'ai_response' => $reply,
        ]);

        return redirect()
            ->route('ai.roaster')
            ->with('ai_result', $reply)
            ->with('ai_engine', $result['engine'])
            ->with('status', 'AI-3 COMPLETE // FINANCIAL ROAST EXECUTED (' . $result['engine'] . ')');
    }

    /**
     * Fitur #10: AI Competitor & SWOT Analyzer.
     */
    public function swotAnalyzer(Request $request): View
    {
        $histories = AiHistory::query()
            ->where('user_id', $request->user()->id)
            ->where('feature_type', 'swot_analyzer')
            ->latest()
            ->limit(8)
            ->get();

        return view('ai.swot-analyzer', [
            'histories' => $histories,
            'latestResult' => session('ai_result'),
            'latestMatrix' => session('ai_swot_matrix'),
            'engineUsed' => session('ai_engine'),
        ]);
    }

    public function generateSwotAnalyzer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_or_product' => ['required', 'string', 'max:255'],
            'competitor_description' => ['required', 'string', 'max:1000'],
        ]);

        $systemPrompt = 'Kamu adalah Competitive Strategy Analyst. Berikan analisis SWOT tajam dan ringkas (maksimal 250 kata total) dalam format JSON VALID SAJA (tanpa markdown codefence) dengan keys: strengths (array 3 string singkat), weaknesses (array 3 string singkat), opportunities (array 3 string singkat), threats (array 3 string singkat), winning_strategy (string 2 kalimat taktis).';
        $userPrompt = <<<PROMPT
Analisis kompetitor dan SWOT untuk:
- Bisnis/Produk Kita: {$validated['business_or_product']}
- Kompetitor Utama: {$validated['competitor_description']}
PROMPT;

        $result = $this->aiGateway->generate($systemPrompt, $userPrompt);
        $matrix = $this->parseSwotJson($result['text']);

        if ($matrix === null) {
            $matrix = $this->offlineSwotMatrix($validated['business_or_product'], $validated['competitor_description']);
        }

        $markdownReport = $this->formatSwotMarkdown($validated['business_or_product'], $matrix);

        AiHistory::create([
            'user_id' => $request->user()->id,
            'feature_type' => 'swot_analyzer',
            'prompt_input' => "{$validated['business_or_product']} vs {$validated['competitor_description']}",
            'ai_response' => $markdownReport,
        ]);

        return redirect()
            ->route('ai.swot')
            ->with('ai_result', $markdownReport)
            ->with('ai_swot_matrix', $matrix)
            ->with('ai_engine', $result['engine'])
            ->with('status', 'AI-4 COMPLETE // SWOT 4-QUADRANT MATRIX READY (' . $result['engine'] . ')');
    }

    /**
     * Fitur #11: AI Brand Name & Slogan Maker.
     */
    public function brandMaker(Request $request): View
    {
        $histories = AiHistory::query()
            ->where('user_id', $request->user()->id)
            ->where('feature_type', 'brand_maker')
            ->latest()
            ->limit(8)
            ->get();

        return view('ai.brand-maker', [
            'histories' => $histories,
            'latestResult' => session('ai_result'),
            'engineUsed' => session('ai_engine'),
        ]);
    }

    public function generateBrandMaker(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'niche' => ['required', 'string', 'max:255'],
            'vibe' => ['required', 'string', 'max:150'],
        ]);

        $systemPrompt = 'Kamu adalah Brand Naming Director untuk brand Gen Z modern. Berikan jawaban tajam dan terstruktur dalam poin-poin singkat (maksimal 250 kata).';
        $userPrompt = <<<PROMPT
Buatkan tepat 5 rekomendasi nama brand unik untuk:
- Niche Bisnis: {$validated['niche']}
- Vibe / Karakter Brand: {$validated['vibe']}

Untuk setiap nama brand sertakan:
1. Nama Brand + Ide Handle IG/TikTok (@...)
2. Filosofi Singkat (1-2 kalimat)
3. Tagline / Slogan Siap Pakai
PROMPT;

        $result = $this->aiGateway->generate($systemPrompt, $userPrompt);
        $reply = $result['text'] ?? $this->offlineBrandMaker($validated['niche'], $validated['vibe']);

        AiHistory::create([
            'user_id' => $request->user()->id,
            'feature_type' => 'brand_maker',
            'prompt_input' => "Niche: {$validated['niche']} | Vibe: {$validated['vibe']}",
            'ai_response' => $reply,
        ]);

        return redirect()
            ->route('ai.brand')
            ->with('ai_result', $reply)
            ->with('ai_engine', $result['engine'])
            ->with('status', 'AI-5 COMPLETE // 5 BRAND IDENTITIES GENERATED (' . $result['engine'] . ')');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function parseSwotJson(?string $raw): ?array
    {
        if ($raw === null) {
            return null;
        }

        $clean = trim(preg_replace('/^```json|```$/m', '', $raw) ?? '');
        $decoded = json_decode($clean, true);
        if (! is_array($decoded)) {
            return null;
        }

        if (! isset($decoded['strengths'], $decoded['weaknesses'], $decoded['opportunities'], $decoded['threats'])) {
            return null;
        }

        return $decoded;
    }

    private function formatSwotMarkdown(string $subject, array $matrix): string
    {
        $s = collect($matrix['strengths'])->map(fn ($i) => "- {$i}")->implode("\n");
        $w = collect($matrix['weaknesses'])->map(fn ($i) => "- {$i}")->implode("\n");
        $o = collect($matrix['opportunities'])->map(fn ($i) => "- {$i}")->implode("\n");
        $t = collect($matrix['threats'])->map(fn ($i) => "- {$i}")->implode("\n");
        $win = $matrix['winning_strategy'] ?? '';

        return "### SWOT Analysis — {$subject}\n\n**STRENGTHS:**\n{$s}\n\n**WEAKNESSES:**\n{$w}\n\n**OPPORTUNITIES:**\n{$o}\n\n**THREATS:**\n{$t}\n\n**STRATEGI MENANG:**\n{$win}";
    }

    private function offlineBusinessIdea(array $v, string $capitalFormatted): string
    {
        $cap = (float) $v['capital'];
        $prod = $this->idr($cap * 0.45);
        $brand = $this->idr($cap * 0.15);
        $mkt = $this->idr($cap * 0.25);
        $res = $this->idr($cap * 0.15);

        return <<<MD
### 3 Konsep Bisnis Gen Z ({$v['city']} — Modal {$capitalFormatted})

### 1. Micro-Brand "{$v['interest']} Collective" (Pre-Order + Drop Model)
- **Target:** {$v['target_market']} di {$v['city']}
- **Alokasi Modal:** Produksi batch 1 (Rp {$prod}), Packaging estetik (Rp {$brand}), TikTok Spark Ads & micro-KOL (Rp {$mkt}), Kas cadangan (Rp {$res}).
- **Potensi Margin:** **38% – 48%** dengan sistem *limited drop* anti stok mati.

### 2. Subscription / Bundling Starter Kit "{$v['interest']} Box"
- **Target:** Pembeli repeat mingguan/bulanan segmen {$v['target_market']}.
- **Keunggulan:** Ticket size lebih tinggi sehingga menekan biaya ongkir dan fee marketplace.
- **Potensi Margin:** **32% – 40%** dengan retensi pelanggan lewat WhatsApp VIP club.

### 3. Pop-Up Booth & Community Collab di {$v['city']}
- **Eksekusi 14 Hari:** Validasi rasa/produk di event kampus atau *coffee shop* lokal sebelum sewa tempat permanen.
- **Potensi Margin:** **42% – 55%** karena bebas potongan komisi delivery 20%.
MD;
    }

    private function offlineCopywriting(array $v, string $usp): string
    {
        return <<<MD
### Variasi 1 — {$v['platform']} ({$v['tone']})

- **Hook 3 Detik:** "Jujurly nyesel baru tahu ada **{$v['product_name']}** dengan kualitas begini!"
- **Body:** {$usp}. Cocok banget buat aktivitas harianmu tanpa bikin saldo rekening menjerit. Stok batch minggu ini terbatas banget.
- **CTA:** Klik keranjang sekarang atau chat WhatsApp sebelum kehabisan slot pengiriman hari ini!
- **Tags:** `#MSpaceFinds #GenZBrand #LokalKualitas`

---

### Variasi 2 — Angle Problem-Solution ({$v['platform']})

- **Hook 3 Detik:** "Capek beli produk serupa tapi cepat rusak/rasanya zonk?"
- **Body:** Kenalan sama **{$v['product_name']}** — {$usp}. Dibuat khusus untuk standar anak muda yang detail sama kualitas & estetika.
- **CTA:** Checkout hari ini dan rasakan bedanya sejak pemakaian pertama!
MD;
    }

    private function offlineRoaster(string $biz, array $s, string $lowStockList): string
    {
        return <<<MD
### VERDICT ROAST — {$biz}

Skor kesehatan bisnismu saat ini **{$s['health_score']}/100 ({$s['health_status']})**. Laba bersihmu memang tercatat **Rp {$this->idr($s['net_profit'])}** (margin **{$s['profit_margin_pct']}%**), tapi jangan lengah: ada **{$s['low_stock_count']} SKU kritis** dan **{$s['unpaid_invoices_count']} invoice belum dibayar** yang menahan putaran kasmu!

### TITIK BOCOR TERBESAR
- Stok menipis pada: **{$lowStockList}** — kalau produk andalan habis pas traffic lagi naik, kamu kehilangan omzet gratis.
- Rata-rata margin produk saat ini **{$s['avg_product_margin']}%**; pastikan harga marketplace sudah menghitung fee admin platform.

### 3 LANGKAH PERBAIKAN TAKTIS
1. **Restock Prioritas Hari Ini:** Tambah stok SKU kritis via `OP-2 Inventory` sebelum kehabisan total.
2. **Tagih Piutang Invoice:** Kirim reminder WhatsApp 1-klik dari `OP-3 Invoice Digital` untuk seluruh tagihan `UNPAID`.
3. **Kalibrasi Harga Marketplace:** Cek ulang harga Shopee/TikTok/GoFood di `C-02 Smart Pricing` agar net margin di atas 30%.
MD;
    }

    private function offlineSwotMatrix(string $biz, string $comp): array
    {
        return [
            'strengths' => [
                "Branding {$biz} lebih dekat dengan kultur & selera visual Gen Z.",
                'Struktur operasional ramping sehingga cepat beradaptasi dengan tren.',
                'Kontrol HPP dan unit economics lebih transparan.',
            ],
            'weaknesses' => [
                'Kapasitas produksi awal & budget iklan masih terbatas dibanding pemain besar.',
                'Ketergantungan pada kanal digital/marketplace dengan fee admin tinggi.',
                'Kesadaran merek (brand awareness) masih dalam tahap ekspansi.',
            ],
            'opportunities' => [
                "Celah diferensiasi terhadap kelemahan kompetitor ({$comp}).",
                'Cross-selling bundling produk via TikTok Live & WhatsApp CRM.',
                'Kolaborasi komunitas kampus/skena lokal berbiaya rendah.',
            ],
            'threats' => [
                'Perang harga & diskon bakar uang dari kompetitor serupa.',
                'Kenaikan biaya bahan baku dan komisi platform marketplace.',
                'Perubahan tren konsumen Gen Z yang bergerak cepat.',
            ],
            'winning_strategy' => "Jangan ikut perang harga melawan {$comp}. Menangkan pasar lewat bundling eksklusif, storytelling proses produksi di TikTok/Reels, dan konversi repeat buyer ke WhatsApp direct order.",
        ];
    }

    private function offlineBrandMaker(string $niche, string $vibe): string
    {
        return <<<MD
### 5 Rekomendasi Identitas Brand — {$niche} ({$vibe})

1. **Kinetik Lab** (`@kinetiklab.id`) — *Filosofi:* Menggambarkan eksperimen kreatif yang terus bergerak cepat. — *Tagline:* **"Crafted for the Next Wave."**
2. **Skena Studio** (`@skenastudio.co`) — *Filosofi:* Menangkap energi komunitas urban & kultur anak muda lokal. — *Tagline:* **"Not Just a Trend, It's a Culture."**
3. **Nusa Craft Co.** (`@nusacraft.id`) — *Filosofi:* Kebanggaan lokal berpadu dengan estetika modern minimalis. — *Tagline:* **"Local Roots, Tactical Precision."**
4. **Velox Goods** (`@veloxgoods`) — *Filosofi:* Kecepatan, ketepatan, dan kualitas tanpa kompromi di kelas {$niche}. — *Tagline:* **"Built Sharp. Worn Daily."**
5. **Aura Atelier** (`@aura.atelier`) — *Filosofi:* Menonjolkan karakter {$vibe} yang elegan dan berkarakter kuat. — *Tagline:* **"Elevate Your Everyday Signal."**
MD;
    }

    private function idr(float|int $val): string
    {
        return number_format((float) $val, 0, ',', '.');
    }
}
