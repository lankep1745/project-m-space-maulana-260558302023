<?php

namespace App\Http\Controllers;

use App\Models\AcademyModule;
use App\Models\ForumPost;
use App\Models\Product;
use App\Models\Target;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TelemetryService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly TelemetryService $telemetryService)
    {
    }

    /**
     * Render the M-Space Command Center dashboard with real database telemetry.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $telemetry = $this->telemetryService->getSnapshot($user);

        // Build 90-day daily cashflow time-series for Chart.js (30D / 60D / 90D toggle)
        $endDate = Carbon::today();
        $startDate = $endDate->copy()->subDays(89);

        $rawTransactions = Transaction::query()
            ->where('user_id', $user->id)
            ->whereBetween('transaction_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('transaction_date')
            ->get();

        $groupedByDate = $rawTransactions->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'));

        $chartDates = [];
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($cursor = $startDate->copy(); $cursor->lte($endDate); $cursor->addDay()) {
            $dateKey = $cursor->format('Y-m-d');
            $dayRows = $groupedByDate->get($dateKey, collect());

            $chartDates[] = $dateKey;
            $chartLabels[] = $cursor->format('d M');
            $chartIncome[] = (float) $dayRows->where('type', 'income')->sum('amount');
            $chartExpense[] = (float) $dayRows->where('type', 'expense')->sum('amount');
        }

        // Revenue targets with progress percentage
        $targets = Target::query()
            ->where('user_id', $user->id)
            ->orderBy('deadline')
            ->get()
            ->map(function (Target $target) {
                $targetAmt = (float) $target->target_amount;
                $currentAmt = (float) $target->current_amount;
                $progress = $targetAmt > 0 ? min(100, round(($currentAmt / $targetAmt) * 100, 1)) : 0.0;
                $daysLeft = (int) Carbon::today()->diffInDays($target->deadline, false);

                return [
                    'id' => $target->id,
                    'title' => $target->title,
                    'target_amount' => $targetAmt,
                    'current_amount' => $currentAmt,
                    'deadline' => $target->deadline,
                    'progress' => $progress,
                    'days_left' => $daysLeft,
                ];
            });

        // Low-stock alert products
        $lowStockProducts = Product::query()
            ->where('user_id', $user->id)
            ->whereColumn('stock', '<=', 'min_stock_alert')
            ->orderByRaw('(stock - min_stock_alert) ASC')
            ->get();

        // Latest 5 transactions
        $recentTransactions = Transaction::query()
            ->where('user_id', $user->id)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Optional ecosystem telemetry when signed in as Admin
        $adminStats = null;
        if ($user->isAdmin()) {
            $adminStats = [
                'total_entrepreneurs' => User::where('role', 'user')->count(),
                'total_modules' => AcademyModule::count(),
                'total_forum_posts' => ForumPost::count(),
                'platform_tx_volume' => (float) Transaction::sum('amount'),
            ];
        }

        return view('dashboard', [
            'telemetry' => $telemetry,
            'chartSeries' => [
                'dates' => $chartDates,
                'labels' => $chartLabels,
                'income' => $chartIncome,
                'expense' => $chartExpense,
            ],
            'targets' => $targets,
            'lowStockProducts' => $lowStockProducts,
            'recentTransactions' => $recentTransactions,
            'adminStats' => $adminStats,
        ]);
    }

    /**
     * Mark the authenticated user's interactive onboarding tour as completed.
     */
    public function completeOnboarding(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['has_seen_onboarding' => true]);

        return response()->json([
            'status' => 'ok',
            'has_seen_onboarding' => true,
        ]);
    }
}
