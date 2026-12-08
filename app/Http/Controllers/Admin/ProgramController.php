<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort'] = (int) Program::query()->max('sort') + 1;

        Program::query()->create($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $program->update($this->validated($request, $program));

        return redirect()->route('admin.programs.index')->with('status', 'Program disimpan.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Program dihapus.');
    }

    public function move(Program $program, string $direction): RedirectResponse
    {
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        $program->moveSort($direction);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Program $program = null): array
    {
        $request->merge([
            'slug' => $request->filled('slug') ? $request->string('slug')->toString() : null,
        ]);

        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('programs', 'slug')->ignore($program?->id)],
            'excerpt_id' => ['nullable', 'string'],
            'excerpt_ja' => ['nullable', 'string'],
            'note_id' => ['nullable', 'string', 'max:255'],
            'note_ja' => ['nullable', 'string', 'max:255'],
            'body_id' => ['nullable', 'string'],
            'body_ja' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = $validated['slug'] ?? '';

        if ($slug === '' || Program::query()->where('slug', $slug)->when($program, fn ($query) => $query->where('id', '!=', $program->id))->exists()) {
            $slug = Program::uniqueSlug($validated['title_id'], $program?->id);
        }

        return [
            'slug' => $slug,
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'excerpt_id' => $validated['excerpt_id'] ?? null,
            'excerpt_ja' => $validated['excerpt_ja'] ?? null,
            'note_id' => $validated['note_id'] ?? null,
            'note_ja' => $validated['note_ja'] ?? null,
            'body_id' => $validated['body_id'] ?? null,
            'body_ja' => $validated['body_ja'] ?? null,
            'image_url' => $validated['image_url'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
