<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $allProducts = Product::query()
            ->where('user_id', $user->id)
            ->get();

        $query = Product::query()
            ->where('user_id', $user->id);

        if ($statusFilter === 'low_stock') {
            $query->whereColumn('stock', '<=', 'min_stock_alert');
        } elseif ($statusFilter === 'nominal') {
            $query->whereColumn('stock', '>', 'min_stock_alert');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderByRaw('(stock <= min_stock_alert) DESC')
            ->orderBy('name')
            ->get();

        $totalSkus = $allProducts->count();
        $lowStockCount = $allProducts->filter(fn ($p) => $p->stock <= $p->min_stock_alert)->count();
        $totalAssetValue = (float) $allProducts->sum(fn ($p) => (float) $p->stock * (float) $p->hpp_price);

        return view('operations.inventory.index', [
            'products' => $products,
            'totalSkus' => $totalSkus,
            'lowStockCount' => $lowStockCount,
            'totalAssetValue' => $totalAssetValue,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_alert' => ['required', 'integer', 'min:0'],
            'hpp_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'marketplace_platform' => ['required', Rule::in(['direct', 'shopee', 'tiktok_shop', 'gofood'])],
            'marketplace_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $product = Product::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'sku' => strtoupper($validated['sku']),
            'stock' => (int) $validated['stock'],
            'min_stock_alert' => (int) $validated['min_stock_alert'],
            'hpp_price' => round((float) $validated['hpp_price'], 2),
            'selling_price' => round((float) $validated['selling_price'], 2),
            'marketplace_platform' => $validated['marketplace_platform'],
            'marketplace_fee_percent' => round((float) $validated['marketplace_fee_percent'], 2),
        ]);

        return redirect()
            ->route('operations.inventory.index')
            ->with('status', 'SKU CREATED // ' . $product->sku . ' (' . $product->stock . ' UNIT)');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_alert' => ['required', 'integer', 'min:0'],
            'hpp_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'marketplace_platform' => ['required', Rule::in(['direct', 'shopee', 'tiktok_shop', 'gofood'])],
            'marketplace_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $product->update([
            'name' => $validated['name'],
            'sku' => strtoupper($validated['sku']),
            'stock' => (int) $validated['stock'],
            'min_stock_alert' => (int) $validated['min_stock_alert'],
            'hpp_price' => round((float) $validated['hpp_price'], 2),
            'selling_price' => round((float) $validated['selling_price'], 2),
            'marketplace_platform' => $validated['marketplace_platform'],
            'marketplace_fee_percent' => round((float) $validated['marketplace_fee_percent'], 2),
        ]);

        return redirect()
            ->route('operations.inventory.index')
            ->with('status', 'SKU UPDATED // ' . $product->sku);
    }

    public function adjust(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'delta' => ['required', 'integer', 'between:-1000,1000'],
        ]);

        $newStock = max(0, (int) $product->stock + (int) $validated['delta']);
        $product->update(['stock' => $newStock]);

        $actionLabel = $validated['delta'] > 0 ? 'RESTOCK +' . $validated['delta'] : 'TERJUAL ' . $validated['delta'];

        return redirect()
            ->route('operations.inventory.index')
            ->with('status', "STOCK ADJUSTED // {$product->sku} ({$actionLabel}) → {$newStock} UNIT");
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== $request->user()->id, 403);

        $sku = $product->sku;
        $product->delete();

        return redirect()
            ->route('operations.inventory.index')
            ->with('status', 'SKU REMOVED // ' . $sku);
    }
}
