<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$startDate, $endDate, $transactions, $summary] = $this->resolveReportData($request);

        return view('reports.export', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'summary' => $summary,
        ]);
    }

    public function downloadPdf(Request $request): Response
    {
        [$startDate, $endDate, $transactions, $summary] = $this->resolveReportData($request);

        $pdf = Pdf::loadView('reports.pdf', [
            'user' => $request->user(),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'summary' => $summary,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("M-Space-Laporan-Keuangan-{$startDate}-sd-{$endDate}.pdf");
    }

    public function downloadExcel(Request $request): BinaryFileResponse
    {
        [$startDate, $endDate, $transactions] = $this->resolveReportData($request);

        return Excel::download(
            new TransactionsExport($transactions),
            "M-Space-Laporan-Keuangan-{$startDate}-sd-{$endDate}.xlsx"
        );
    }

    /**
     * @return array{0: string, 1: string, 2: Collection, 3: array<string, float|int>}
     */
    private function resolveReportData(Request $request): array
    {
        $startDate = $request->query('start_date', Carbon::today()->subDays(89)->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $transactions = Transaction::query()
            ->where('user_id', $request->user()->id)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalIncome = (float) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (float) $transactions->where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        return [
            $startDate,
            $endDate,
            $transactions,
            [
                'income' => $totalIncome,
                'expense' => $totalExpense,
                'net_profit' => $netProfit,
                'count' => $transactions->count(),
            ],
        ];
    }
}
