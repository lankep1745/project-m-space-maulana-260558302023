<?php

namespace App\Http\Controllers;

use App\Models\HppComponent;
use App\Models\Product;
use App\Services\TelemetryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    /**
     * Fitur #1: Kalkulator HPP Otomatis.
     */
    public function hpp(Request $request): View
    {
        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->with('hppComponents')
            ->orderBy('name')
            ->get();

        return view('calculators.hpp', [
            'products' => $products,
        ]);
    }

    /**
     * Simpan atau perbarui Produk & Komponen HPP ke MySQL.
     */
    public function saveHpp(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'mode' => ['required', Rule::in(['new', 'update'])],
            'product_id' => [
                'nullable',
                'required_if:mode,update',
                Rule::exists('products', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_alert' => ['nullable', 'integer', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'batch_units' => ['required', 'integer', 'min:1'],
            'components' => ['required', 'array', 'min:1'],
            'components.*.component_name' => ['required', 'string', 'max:255'],
            'components.*.category' => ['required', Rule::in(['bahan_baku', 'kemasan', 'tenaga_kerja', 'overhead'])],
            'components.*.batch_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $batchUnits = (int) $validated['batch_units'];
        $computedComponents = collect($validated['components'])->map(function (array $row) use ($batchUnits): array {
            $perUnit = round(((float) $row['batch_cost']) / $batchUnits, 2);

            return [
                'component_name' => $row['component_name'],
                'category' => $row['category'],
                'cost_per_unit' => $perUnit,
            ];
        });

        $totalHpp = round((float) $computedComponents->sum('cost_per_unit'), 2);
        $suggestedSelling = round($totalHpp * 1.45, -2);
        $sellingPrice = isset($validated['selling_price']) && (float) $validated['selling_price'] > 0
            ? (float) $validated['selling_price']
            : $suggestedSelling;

        $product = DB::transaction(function () use ($user, $validated, $computedComponents, $totalHpp, $sellingPrice): Product {
            if ($validated['mode'] === 'update' && ! empty($validated['product_id'])) {
                $product = Product::where('user_id', $user->id)
                    ->findOrFail($validated['product_id']);

                $product->update([
                    'name' => $validated['name'],
                    'sku' => strtoupper($validated['sku']),
                    'stock' => (int) $validated['stock'],
                    'min_stock_alert' => (int) ($validated['min_stock_alert'] ?? $product->min_stock_alert),
                    'hpp_price' => $totalHpp,
                    'selling_price' => $sellingPrice,
                ]);

                $product->hppComponents()->delete();
            } else {
                $product = Product::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'sku' => strtoupper($validated['sku']),
                    'stock' => (int) $validated['stock'],
                    'min_stock_alert' => (int) ($validated['min_stock_alert'] ?? 5),
                    'hpp_price' => $totalHpp,
                    'selling_price' => $sellingPrice,
                    'marketplace_platform' => 'direct',
                    'marketplace_fee_percent' => 0,
                ]);
            }

            foreach ($computedComponents as $component) {
                HppComponent::create([
                    'product_id' => $product->id,
                    'component_name' => $component['component_name'],
                    'category' => $component['category'],
                    'cost_per_unit' => $component['cost_per_unit'],
                ]);
            }

            return $product;
        });

        return redirect()
            ->route('calculators.hpp')
            ->with('status', 'HPP SAVED // ' . $product->sku . ' (' . $product->name . ') = Rp ' . number_format($totalHpp, 0, ',', '.'));
    }

    /**
     * Fitur #2: Smart Pricing & Margin Simulator.
     */
    public function pricing(Request $request): View
    {
        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('calculators.pricing', [
            'products' => $products,
        ]);
    }

    /**
     * Terapkan harga jual & kanal marketplace hasil simulasi ke produk di database.
     */
    public function applyPricing(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'selling_price' => ['required', 'numeric', 'min:1'],
            'marketplace_platform' => ['required', Rule::in(['direct', 'shopee', 'tiktok_shop', 'gofood'])],
            'marketplace_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $product = Product::where('user_id', $user->id)->findOrFail($validated['product_id']);

        $product->update([
            'selling_price' => round((float) $validated['selling_price'], 2),
            'marketplace_platform' => $validated['marketplace_platform'],
            'marketplace_fee_percent' => round((float) $validated['marketplace_fee_percent'], 2),
        ]);

        return redirect()
            ->route('calculators.pricing')
            ->with('status', 'PRICING APPLIED // ' . $product->sku . ' UPDATED TO Rp ' . number_format((float) $product->selling_price, 0, ',', '.'));
    }

    /**
     * Fitur #3: Kalkulator BEP (Break-Even Point).
     */
    public function bep(Request $request): View
    {
        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('calculators.bep', [
            'products' => $products,
        ]);
    }

    /**
     * Fitur #4: Budgeting & Modal Awal Planner.
     */
    public function budgeting(): View
    {
        return view('calculators.budgeting');
    }

    /**
     * Fitur #5: Kalkulator Promo & Diskon.
     */
    public function promo(Request $request): View
    {
        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('calculators.promo', [
            'products' => $products,
        ]);
    }

    /**
     * Fitur #6: Kalkulator Gaji & Profit Sharing Co-Founder.
     */
    public function profitSharing(Request $request, TelemetryService $telemetryService): View
    {
        $snapshot = $telemetryService->getSnapshot($request->user());
        $defaultProfit = max(5000000, round((float) ($snapshot['net_profit'] ?? 0) / 3, -4));

        return view('calculators.profit-sharing', [
            'defaultMonthlyProfit' => $defaultProfit,
        ]);
    }
}
