<?php

namespace App\Http\Controllers;

use App\Models\AcademyModule;
use App\Models\ForumPost;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function panel(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_entrepreneurs' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_transactions' => Transaction::count(),
            'platform_tx_volume' => (float) Transaction::sum('amount'),
            'total_products' => Product::count(),
            'total_invoices' => Invoice::count(),
            'total_academy_modules' => AcademyModule::count(),
            'total_forum_posts' => ForumPost::count(),
        ];

        $users = User::query()
            ->withCount(['products', 'transactions', 'invoices'])
            ->latest()
            ->get();

        $forumPosts = ForumPost::query()
            ->with('user')
            ->withCount('comments')
            ->latest()
            ->get();

        return view('admin.panel', [
            'stats' => $stats,
            'users' => $users,
            'forumPosts' => $forumPosts,
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()->with('status', 'GUARDRAIL // TIDAK DAPAT MENURUNKAN ROLE AKUN SENDIRI.');
        }

        $user->update(['role' => $validated['role']]);

        return redirect()
            ->route('admin.panel')
            ->with('status', "USER ROLE UPDATED // {$user->email} → " . strtoupper($validated['role']));
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('status', 'GUARDRAIL // TIDAK DAPAT MENGHAPUS AKUN ADMIN YANG SEDANG LOGIN.');
        }

        $email = $user->email;
        $user->delete();

        return redirect()
            ->route('admin.panel')
            ->with('status', "USER TERMINATED // {$email}");
    }

    public function destroyForumPost(ForumPost $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();

        return redirect()
            ->route('admin.panel')
            ->with('status', "FORUM MODERATION // THREAD DELETED: {$title}");
    }
}
