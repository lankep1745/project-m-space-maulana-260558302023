<?php

namespace App\Http\Controllers;

use App\Models\Target;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetController extends Controller
{
    public function index(Request $request): View
    {
        $targets = Target::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('deadline')
            ->get()
            ->map(function (Target $target): array {
                $targetAmt = (float) $target->target_amount;
                $currentAmt = (float) $target->current_amount;
                $remainingAmt = max(0.0, $targetAmt - $currentAmt);
                $progress = $targetAmt > 0 ? min(100.0, round(($currentAmt / $targetAmt) * 100, 1)) : 0.0;
                $daysLeft = (int) Carbon::today()->diffInDays($target->deadline, false);
                $dailyNeeded = $remainingAmt > 0
                    ? round($remainingAmt / max(1, $daysLeft), 0)
                    : 0.0;

                $status = match (true) {
                    $progress >= 100 => 'ACHIEVED',
                    $daysLeft < 0 => 'OVERDUE',
                    default => 'ACTIVE',
                };

                return [
                    'model' => $target,
                    'progress' => $progress,
                    'remaining_amount' => $remainingAmt,
                    'days_left' => $daysLeft,
                    'daily_needed' => $dailyNeeded,
                    'status' => $status,
                ];
            });

        return view('operations.targets.index', [
            'targets' => $targets,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric', 'min:1000'],
            'current_amount' => ['required', 'numeric', 'min:0'],
            'deadline' => ['required', 'date'],
        ]);

        $target = Target::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'target_amount' => round((float) $validated['target_amount'], 2),
            'current_amount' => round((float) $validated['current_amount'], 2),
            'deadline' => $validated['deadline'],
        ]);

        return redirect()
            ->route('operations.targets.index')
            ->with('status', 'TARGET CREATED // ' . $target->title);
    }

    public function update(Request $request, Target $target): RedirectResponse
    {
        abort_if($target->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric', 'min:1000'],
            'current_amount' => ['required', 'numeric', 'min:0'],
            'deadline' => ['required', 'date'],
        ]);

        $target->update([
            'title' => $validated['title'],
            'target_amount' => round((float) $validated['target_amount'], 2),
            'current_amount' => round((float) $validated['current_amount'], 2),
            'deadline' => $validated['deadline'],
        ]);

        return redirect()
            ->route('operations.targets.index')
            ->with('status', 'TARGET UPDATED // ' . $target->title);
    }

    public function destroy(Request $request, Target $target): RedirectResponse
    {
        abort_if($target->user_id !== $request->user()->id, 403);

        $title = $target->title;
        $target->delete();

        return redirect()
            ->route('operations.targets.index')
            ->with('status', 'TARGET DELETED // ' . $title);
    }
}
