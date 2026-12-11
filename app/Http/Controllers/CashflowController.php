<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CashflowController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $typeFilter = $request->query('type', 'all');
        $monthFilter = $request->query('month', '');

        $query = Transaction::query()
            ->where('user_id', $user->id);

        if (in_array($typeFilter, ['income', 'expense'], true)) {
            $query->where('type', $typeFilter);
        }

        if (preg_match('/^\d{4}-\d{2}$/', (string) $monthFilter)) {
            [$year, $month] = explode('-', $monthFilter);
            $query->whereYear('transaction_date', (int) $year)
                ->whereMonth('transaction_date', (int) $month);
        }

        $transactions = (clone $query)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Totals reflecting active month filter (or overall if no month selected)
        $summaryQuery = Transaction::query()->where('user_id', $user->id);
        if (preg_match('/^\d{4}-\d{2}$/', (string) $monthFilter)) {
            [$year, $month] = explode('-', $monthFilter);
            $summaryQuery->whereYear('transaction_date', (int) $year)
                ->whereMonth('transaction_date', (int) $month);
        }

        $allMatching = $summaryQuery->get();
        $totalIncome = (float) $allMatching->where('type', 'income')->sum('amount');
        $totalExpense = (float) $allMatching->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        return view('operations.cashflow.index', [
            'transactions' => $transactions,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netBalance' => $netBalance,
            'typeFilter' => $typeFilter,
            'monthFilter' => $monthFilter,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        Transaction::create([
            'user_id' => $request->user()->id,
            'type' => $validated['type'],
            'category' => $validated['category'],
            'amount' => round((float) $validated['amount'], 2),
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('operations.cashflow.index')
            ->with('status', 'LEDGER RECORDED // ' . strtoupper($validated['type']) . ' Rp ' . number_format((float) $validated['amount'], 0, ',', '.'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $transaction->update([
            'type' => $validated['type'],
            'category' => $validated['category'],
            'amount' => round((float) $validated['amount'], 2),
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('operations.cashflow.index')
            ->with('status', 'LEDGER UPDATED // TX #' . $transaction->id);
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $id = $transaction->id;
        $transaction->delete();

        return redirect()
            ->route('operations.cashflow.index')
            ->with('status', 'LEDGER DELETED // TX #' . $id);
    }
}
