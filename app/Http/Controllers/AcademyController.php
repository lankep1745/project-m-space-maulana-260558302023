<?php

namespace App\Http\Controllers;

use App\Models\AcademyModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AcademyController extends Controller
{
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('category', 'all'));

        $categories = AcademyModule::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $query = AcademyModule::query()->with('admin')->latest();
        if ($category !== '' && $category !== 'all') {
            $query->where('category', $category);
        }

        $modules = $query->get();

        return view('academy.index', [
            'modules' => $modules,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $module = AcademyModule::with('admin')->where('slug', $slug)->firstOrFail();

        $related = AcademyModule::query()
            ->where('id', '!=', $module->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('academy.show', [
            'module' => $module,
            'related' => $related,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'read_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'content' => ['required', 'string'],
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'modul-edukasi';
        $slug = $baseSlug;
        $counter = 1;
        while (AcademyModule::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        AcademyModule::create([
            'admin_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'read_time_minutes' => (int) $validated['read_time_minutes'],
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('academy.index')
            ->with('status', 'ACADEMY MODULE PUBLISHED // ' . $validated['title']);
    }

    public function update(Request $request, AcademyModule $module): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'read_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'content' => ['required', 'string'],
        ]);

        $module->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'read_time_minutes' => (int) $validated['read_time_minutes'],
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('academy.index')
            ->with('status', 'ACADEMY MODULE UPDATED // ' . $module->title);
    }

    public function destroy(AcademyModule $module): RedirectResponse
    {
        $title = $module->title;
        $module->delete();

        return redirect()
            ->route('academy.index')
            ->with('status', 'ACADEMY MODULE DELETED // ' . $title);
    }
}
