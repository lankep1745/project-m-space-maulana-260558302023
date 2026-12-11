<?php

namespace App\Http\Controllers;

use App\Models\AiHistory;
use App\Models\Product;
use App\Models\Target;
use App\Models\User;
use App\Services\AiGatewayService;
use App\Services\TelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AiAssistantController extends Controller
{
    public const ENGINE_GROQ = AiGatewayService::ENGINE_GROQ;
    public const ENGINE_GEMINI = AiGatewayService::ENGINE_GEMINI;
    public const ENGINE_OLLAMA = AiGatewayService::ENGINE_OLLAMA;
    public const ENGINE_OFFLINE = AiGatewayService::ENGINE_OFFLINE;

    public function __construct(
        private readonly TelemetryService $telemetryService,
        private readonly AiGatewayService $aiGateway
    ) {
    }

    /**
     * Context-aware, page-aware, multi-turn AI Copilot endpoint.
     */
    public function copilotChat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant'],
            'history.*.text' => ['required_with:history', 'string', 'max:4000'],
            'current_url' => ['nullable', 'string', 'max:255'],
            'current_page' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $message = trim($validated['message']);
        $history = array_slice($validated['history'] ?? [], -6);
        $currentUrl = $validated['current_url'] ?? '/dashboard';
        $currentPage = $validated['current_page'] ?? 'Command Dashboard';

        $context = $this->buildBusinessContext($user);
        $systemPrompt = $this->formatChiefStrategyInstruction(
            $user,
            $context,
            $currentUrl,
            $currentPage
        );

        $result = $this->aiGateway->generate($systemPrompt, $message, $history);
        $reply = $result['text'] ?? $this->buildOfflineDatabaseReply($user, $context, $message, $currentUrl);
        $engine = $result['engine'];

        $record = AiHistory::create([
            'user_id' => $user->id,
            'feature_type' => 'copilot_chat',
            'prompt_input' => "[{$currentUrl}] {$message}",
            'ai_response' => $reply,
        ]);

        return response()->json([
            'reply' => $reply,
            'engine' => $engine,
            'history_id' => $record->id,
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Collect live business telemetry & catalog snapshot for System Instruction injection.
     *
     * @return array<string, mixed>
     */
    private function buildBusinessContext(User $user): array
    {
        $snapshot = $this->telemetryService->getSnapshot($user);

        $products = Product::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $targets = Target::query()
            ->where('user_id', $user->id)
            ->orderBy('deadline')
            ->get();

        return [
            'snapshot' => $snapshot,
            'products' => $products,
            'targets' => $targets,
        ];
    }

    /**
     * Format the "M-Space Chief Strategy Officer" System Instruction with page + DB context.
     *
     * @param  array<string, mixed>  $context
     */
    private function formatChiefStrategyInstruction(
        User $user,
        array $context,
        string $currentUrl,
        string $currentPage
    ): string {
        $s = $context['snapshot'];
        $products = $context['products'];
        $targets = $context['targets'];

        $pageModuleDescription = $this->resolvePageContext($currentUrl);

        $productLines = $products->isNotEmpty()
            ? $products->take(8)->map(function (Product $p) {
                $sell = (float) $p->selling_price;
                $fee = $sell * ((float) $p->marketplace_fee_percent / 100);
                $margin = $sell > 0 ? round((($sell - $fee - (float) $p->hpp_price) / $sell) * 100, 1) : 0;
                $alert = $p->stock <= $p->min_stock_alert ? '[LOW]' : '';

                return "{$p->sku} {$p->name} (Stok {$p->stock}{$alert}, HPP Rp" . $this->idr((float) $p->hpp_price) . ", Jual Rp" . $this->idr($sell) . ", Margin {$margin}%)";
            })->implode('; ')
            : 'Belum ada produk.';

        $targetLines = $targets->isNotEmpty()
            ? $targets->take(3)->map(function (Target $t) {
                $pct = (float) $t->target_amount > 0 ? round(((float) $t->current_amount / (float) $t->target_amount) * 100, 1) : 0;

                return "{$t->title} ({$pct}%)";
            })->implode('; ')
            : 'Belum ada target.';

        return <<<PROMPT
Kamu adalah M-Space Chief Strategy Officer, mentor bisnis Gen Z yang tajam & praktis.
Halaman aktif: {$currentUrl} ({$pageModuleDescription}).
Bisnis: {$user->business_name} ({$user->business_category}) | Operator: {$user->name}.
Keuangan: Income Rp{$this->idr($s['total_income'])}, Expense Rp{$this->idr($s['total_expense'])}, Net Rp{$this->idr($s['net_profit'])} ({$s['profit_margin_pct']}%), Health {$s['health_score']}/100 ({$s['health_status']}), Stok Kritis {$s['low_stock_count']}, Unpaid {$s['unpaid_invoices_count']}.
Produk: {$productLines}
Target: {$targetLines}

Aturan: Jawab maksimal 3-4 kalimat padat atau 3-4 poin singkat langsung ke inti. Hitung dari angka nyata di atas jika relevan, pandu langkah sesuai {$currentUrl} jika ditanya cara pakai, dan lanjutkan konteks obrolan sebelumnya.
PROMPT;
    }

    private function resolvePageContext(string $currentUrl): string
    {
        return match (true) {
            str_contains($currentUrl, '/calculators/') => 'Modul 1 Smart Financial Calculators (HPP, Pricing, BEP, Budgeting, Promo, Co-Founder Split)',
            str_contains($currentUrl, '/ai/') => 'Modul 2 AI Co-Pilot Studio (Idea Generator, Copywriting, Financial Roaster, SWOT, Brand Maker)',
            str_contains($currentUrl, '/operations/') => 'Modul 3 Operational Engines (Cashflow, Inventory, Invoices, Targets, Mini CRM)',
            str_contains($currentUrl, '/reports/') => 'Modul 4 Export Laporan Keuangan PDF & Excel',
            str_contains($currentUrl, '/academy') => 'Modul 4 Gen-Z Bite-Sized Business Academy',
            str_contains($currentUrl, '/forum') => 'Modul 4 Community Forum & Pitching Wall',
            str_contains($currentUrl, '/admin') => 'Admin Command Panel (Manajemen User, Academy, Moderasi Forum)',
            default => 'MOD-00 Command Dashboard (Business Health Score, 4 KPI, Grafik Cashflow Chart.js 30/60/90D, Target Omzet, Low-Stock Alert)',
        };
    }

    /**
     * Intelligent database-backed diagnostic response when both Gemini & Ollama are unreachable.
     *
     * @param  array<string, mixed>  $context
     */
    private function buildOfflineDatabaseReply(User $user, array $context, string $message, string $currentUrl): string
    {
        $s = $context['snapshot'];
        $products = $context['products'];
        $lowStock = $s['low_stock_products'];
        $biz = $user->business_name ?: $user->name;
        $pageInfo = $this->resolvePageContext($currentUrl);
        $q = Str::lower($message);

        $lowStockNames = $lowStock->isNotEmpty()
            ? $lowStock->map(fn ($p) => "`{$p->sku}` {$p->name} (sisa **{$p->stock}** / min {$p->min_stock_alert})")->implode(', ')
            : 'Semua stok SKU aman di atas batas minimum.';

        $topProduct = $products->sortByDesc(function (Product $p) {
            $sell = (float) $p->selling_price;
            if ($sell <= 0) {
                return -999;
            }
            $net = $sell * (1 - ((float) $p->marketplace_fee_percent / 100)) - (float) $p->hpp_price;

            return ($net / $sell) * 100;
        })->first();

        $topInfo = $topProduct
            ? "**{$topProduct->name}** (`{$topProduct->sku}`, HPP Rp {$this->idr((float) $topProduct->hpp_price)}, Jual Rp {$this->idr((float) $topProduct->selling_price)})"
            : 'Belum ada produk terdaftar.';

        if (Str::contains($q, ['cara pakai', 'mulai', 'awal', 'panduan', 'guide', 'halaman ini'])) {
            return <<<MD
### Panduan Halaman Aktif — {$biz}

Kamu sedang berada di **{$pageInfo}**.

1. **Hitung Modal Asli di `C-01 Kalkulator HPP`** — masukkan bahan baku, kemasan, tenaga kerja, dan overhead agar HPP per unit tidak meleset.
2. **Kunci Harga Aman di `C-02 Smart Pricing`** — pilih kanal jual (`Shopee`, `TikTok Shop`, `GoFood`) supaya fee platform tidak memakan marginmu.
3. **Cek Target Balik Modal di `C-03 Kalkulator BEP`** — pastikan volume jual harian realistis menutup biaya tetap.
4. **Pantau Kesehatan Harian di Dashboard** — skor **{$biz}** saat ini **{$s['health_score']}/100 ({$s['health_status']})** dengan {$s['active_alerts']} alert aktif.

---
*Saat ini `LOCAL TELEMETRY // OFFLINE` aktif (isi `GEMINI_API_KEY` di `.env` atau nyalakan `ollama serve` untuk mode Chief Strategy Officer penuh).*
MD;
        }

        if (Str::contains($q, ['bep', 'break even', 'balik modal'])) {
            $sampleUnit = $topProduct && (float) $topProduct->selling_price > (float) $topProduct->hpp_price
                ? (int) ceil(10000000 / ((float) $topProduct->selling_price - (float) $topProduct->hpp_price))
                : 0;

            return <<<MD
### Rumus & Simulasi Cepat BEP (`C-03`)

- **Rumus:** `BEP (Unit) = Fixed Cost ÷ (Harga Jual - HPP per Unit)`
- **Margin Kontribusi:** Selisih harga jual dikurangi biaya variabel/HPP per unit.
- **Simulasi Data Produkmu ({$biz}):** Dengan {$topInfo}, asumsi biaya tetap bulanan Rp 10.000.000 butuh sekitar **{$sampleUnit} unit** untuk balik modal.

---
*Mode `LOCAL TELEMETRY // OFFLINE`. Tambahkan `GEMINI_API_KEY` di `.env` atau nyalakan Ollama untuk diskusi skenario bebas.*
MD;
        }

        return <<<MD
### Audit Telemetri Real-Time — {$biz}

- **Halaman Aktif:** `{$currentUrl}`
- **Business Health Score:** **{$s['health_score']}/100** (`{$s['health_status']}`)
- **Arus Kas:** Pemasukan **Rp {$this->idr($s['total_income'])}** vs Pengeluaran **Rp {$this->idr($s['total_expense'])}** → Laba Bersih **Rp {$this->idr($s['net_profit'])}** (Margin **{$s['profit_margin_pct']}%**, status `{$s['bep_status']}`).
- **Produk Margin Tertinggi:** {$topInfo}
- **Radar Stok Menipis:** {$lowStockNames}
- **Tagihan Unpaid:** **{$s['unpaid_invoices_count']} invoice** menunggu pelunasan.

---
*Mode `LOCAL TELEMETRY // OFFLINE` aktif karena `GEMINI_API_KEY` belum terisi & Ollama tidak terhubung. Aktifkan salah satunya untuk jawaban Chief Strategy Officer tanpa batas.*
MD;
    }

    private function idr(float|int $val): string
    {
        return number_format((float) $val, 0, ',', '.');
    }
}
