<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlurStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlurStepController extends Controller
{
    public function index(): View
    {
        $steps = AlurStep::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.alur.index', compact('steps'));
    }

    public function create(): View
    {
        return view('admin.alur.form', ['step' => new AlurStep(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'body_id' => ['nullable', 'string'],
            'body_ja' => ['nullable', 'string'],
        ]);

        AlurStep::query()->create([
            'slug' => AlurStep::uniqueSlug($validated['title_id']),
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'body_id' => $validated['body_id'] ?? null,
            'body_ja' => $validated['body_ja'] ?? null,
            'sort' => (int) AlurStep::query()->max('sort') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.alur.index')->with('status', 'Langkah ditambahkan.');
    }

    public function edit(AlurStep $alur): View
    {
        return view('admin.alur.form', ['step' => $alur]);
    }

    public function update(Request $request, AlurStep $alur): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'body_id' => ['nullable', 'string'],
            'body_ja' => ['nullable', 'string'],
        ]);

        $alur->update([
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'body_id' => $validated['body_id'] ?? null,
            'body_ja' => $validated['body_ja'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.alur.index')->with('status', 'Langkah disimpan.');
    }

    public function destroy(AlurStep $alur): RedirectResponse
    {
        $alur->delete();

        return redirect()->route('admin.alur.index')->with('status', 'Langkah dihapus.');
    }

    public function move(AlurStep $alur, string $direction): RedirectResponse
    {
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        $alur->moveSort($direction);

        return back();
    }
}
