<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $tag = trim((string) $request->query('tag', 'all'));

        $tags = ForumPost::query()
            ->select('tag')
            ->distinct()
            ->orderBy('tag')
            ->pluck('tag');

        $query = ForumPost::query()
            ->with('user')
            ->withCount('comments')
            ->orderByDesc('upvotes')
            ->latest();

        if ($tag !== '' && $tag !== 'all') {
            $query->where('tag', $tag);
        }

        $posts = $query->get();

        return view('forum.index', [
            'posts' => $posts,
            'tags' => $tags,
            'activeTag' => $tag,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tag' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post = ForumPost::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'tag' => $validated['tag'],
            'body' => $validated['body'],
            'upvotes' => 1,
        ]);

        return redirect()
            ->route('forum.show', $post)
            ->with('status', 'THREAD PUBLISHED // ' . $post->title);
    }

    public function show(ForumPost $post): View
    {
        $post->load(['user', 'comments' => fn ($q) => $q->with('user')->oldest()]);

        return view('forum.show', [
            'post' => $post,
        ]);
    }

    public function upvote(ForumPost $post): RedirectResponse
    {
        $post->increment('upvotes');

        return back()->with('status', 'UPVOTED THREAD #' . $post->id);
    }

    public function storeComment(Request $request, ForumPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        ForumComment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('forum.show', $post)
            ->with('status', 'COMMENT POSTED');
    }
}
