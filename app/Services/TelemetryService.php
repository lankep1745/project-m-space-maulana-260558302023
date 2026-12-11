<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;

class TelemetryService
{
    /**
     * Compute live business telemetry and Business Health Score (0-100) for a user.
     *
     * @return array<string, mixed>
     */
    public function getSnapshot(User $user): array
    {
        $products = Product::query()
            ->where('user_id', $user->id)
            ->get();

        $transactions = Transaction::query()
            ->where('user_id', $user->id)
            ->get();

        $invoices = Invoice::query()
            ->where('user_id', $user->id)
            ->get();

        // Financial totals (overall)
        $totalIncome = (float) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (float) $transactions->where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpense;
        $profitMarginPct = $totalIncome > 0 ? round(($netProfit / $totalIncome) * 100, 1) : 0.0;

        // 30-day vs previous 30-day comparison for KPI delta badges
        $now = Carbon::today();
        $currentStart = $now->copy()->subDays(29);
        $prevStart = $now->copy()->subDays(59);
        $prevEnd = $now->copy()->subDays(30);

        $current30 = $transactions->filter(fn ($t) => $t->transaction_date && $t->transaction_date->betweenIncluded($currentStart, $now));
        $prev30 = $transactions->filter(fn ($t) => $t->transaction_date && $t->transaction_date->betweenIncluded($prevStart, $prevEnd));

        $curIncome = (float) $current30->where('type', 'income')->sum('amount');
        $prevIncome = (float) $prev30->where('type', 'income')->sum('amount');
        $curExpense = (float) $current30->where('type', 'expense')->sum('amount');
        $prevExpense = (float) $prev30->where('type', 'expense')->sum('amount');
        $curNet = $curIncome - $curExpense;
        $prevNet = $prevIncome - $prevExpense;

        $incomeDelta = $this->percentDelta($curIncome, $prevIncome);
        $expenseDelta = $this->percentDelta($curExpense, $prevExpense);
        $netDelta = $this->percentDelta($curNet, $prevNet);

        // Product metrics & inventory value
        $stockAssetValue = (float) $products->sum(fn ($p) => (float) $p->stock * (float) $p->hpp_price);
        $lowStockProducts = $products->filter(fn ($p) => (int) $p->stock <= (int) $p->min_stock_alert)->values();
        $lowStockCount = $lowStockProducts->count();
        $totalProducts = $products->count();

        $avgProductMargin = 0.0;
        if ($totalProducts > 0) {
            $margins = $products->map(function ($product) {
                $sell = (float) $product->selling_price;
                if ($sell <= 0) {
                    return 0.0;
                }
                $netAfterFee = $sell * (1 - ((float) $product->marketplace_fee_percent / 100));

                return (($netAfterFee - (float) $product->hpp_price) / $sell) * 100;
            });
            $avgProductMargin = round((float) $margins->avg(), 1);
        }

        // Invoice metrics
        $totalInvoices = $invoices->count();
        $paidInvoices = $invoices->where('status', 'paid')->count();
        $unpaidInvoices = $invoices->where('status', 'unpaid')->count();

        // Business Health Score (0 - 100)
        // 1) Cashflow Margin (0 - 40)
        $cashflowScore = $totalIncome > 0
            ? (int) round(max(0, min(40, ($profitMarginPct / 50) * 40)))
            : 10;

        // 2) Product Margin Quality (0 - 30)
        $productMarginScore = $totalProducts > 0
            ? (int) round(max(0, min(30, ($avgProductMargin / 45) * 30)))
            : 15;

        // 3) Inventory Readiness (0 - 20)
        $inventoryScore = $totalProducts > 0
            ? (int) round((($totalProducts - $lowStockCount) / $totalProducts) * 20)
            : 15;

        // 4) Receivable / Invoice Settlement (0 - 10)
        $invoiceScore = $totalInvoices > 0
            ? (int) round(($paidInvoices / $totalInvoices) * 10)
            : 10;

        $healthScore = max(0, min(100, $cashflowScore + $productMarginScore + $inventoryScore + $invoiceScore));

        $healthStatus = match (true) {
            $healthScore >= 75 => 'OPTIMAL',
            $healthScore >= 45 => 'WARNING',
            default => 'CRITICAL',
        };

        $bepStatus = match (true) {
            $totalIncome <= 0 => 'STANDBY',
            $netProfit >= 0 => 'ABOVE BEP',
            default => 'BELOW BEP',
        };

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_profit' => $netProfit,
            'profit_margin_pct' => $profitMarginPct,
            'income_delta' => $incomeDelta,
            'expense_delta' => $expenseDelta,
            'net_delta' => $netDelta,
            'stock_asset_value' => $stockAssetValue,
            'total_products' => $totalProducts,
            'low_stock_count' => $lowStockCount,
            'low_stock_products' => $lowStockProducts,
            'avg_product_margin' => $avgProductMargin,
            'unpaid_invoices_count' => $unpaidInvoices,
            'active_alerts' => $lowStockCount + $unpaidInvoices,
            'health_score' => $healthScore,
            'health_status' => $healthStatus,
            'health_breakdown' => [
                'cashflow' => $cashflowScore,
                'margin' => $productMarginScore,
                'inventory' => $inventoryScore,
                'invoices' => $invoiceScore,
            ],
            'bep_status' => $bepStatus,
        ];
    }

    private function percentDelta(float $current, float $previous): float
    {
        if (abs($previous) < 0.01) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / abs($previous)) * 100, 1);
    }
}
