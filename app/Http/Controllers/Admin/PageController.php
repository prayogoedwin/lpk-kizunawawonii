<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->withCount('sections')->orderBy('sort')->orderBy('id')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('admin.pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::notIn(Page::RESERVED_SLUGS), 'unique:pages,slug'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = $validated['slug'] ?? Page::uniqueSlug($validated['title_id']);

        if (in_array($slug, Page::RESERVED_SLUGS, true) || Page::query()->where('slug', $slug)->exists()) {
            $slug = Page::uniqueSlug($validated['title_id']);
        }

        $page = Page::query()->create([
            'type' => Page::TYPE_CUSTOM,
            'slug' => $slug,
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'is_locked' => false,
            'is_published' => $request->boolean('is_published'),
            'sort' => (int) Page::query()->max('sort') + 1,
        ]);

        PageSection::query()->create([
            'page_id' => $page->id,
            'key' => 'isi',
            'sort' => 0,
            'is_locked' => false,
            'heading_id' => $validated['title_id'],
            'heading_ja' => $validated['title_ja'] ?? null,
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Halaman dinamis dibuat.');
    }

    public function edit(Page $page): View|RedirectResponse
    {
        $list = match ($page->type) {
            'blog' => 'admin.posts.index',
            'program' => 'admin.programs.index',
            'alur' => 'admin.alur.index',
            'galeri' => 'admin.galleries.index',
            default => null,
        };

        if ($list) {
            return redirect()->route($list);
        }

        $page->load('sections');

        $view = $page->is_locked ? 'admin.pages.edit-fixed' : 'admin.pages.edit';

        return view($view, compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $rules = [
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'sections' => ['nullable', 'array'],
            'sections.*.heading_id' => ['nullable', 'string', 'max:255'],
            'sections.*.heading_ja' => ['nullable', 'string', 'max:255'],
            'sections.*.note_id' => ['nullable', 'string', 'max:255'],
            'sections.*.note_ja' => ['nullable', 'string', 'max:255'],
            'sections.*.body_id' => ['nullable', 'string'],
            'sections.*.body_ja' => ['nullable', 'string'],
            'sections.*.image_url' => ['nullable', 'string', 'max:2048'],
        ];

        if (! $page->is_locked) {
            $rules['slug'] = ['required', 'string', 'max:255', 'alpha_dash', Rule::notIn(Page::RESERVED_SLUGS), Rule::unique('pages', 'slug')->ignore($page->id)];
            $rules['new_sections'] = ['nullable', 'array'];
            $rules['new_sections.*.heading_id'] = ['nullable', 'string', 'max:255'];
            $rules['new_sections.*.heading_ja'] = ['nullable', 'string', 'max:255'];
            $rules['new_sections.*.body_id'] = ['nullable', 'string'];
            $rules['new_sections.*.body_ja'] = ['nullable', 'string'];
            $rules['new_sections.*.file'] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:20480'];
            $rules['sections.*.file'] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:20480'];
            $rules['sections.*.remove_file'] = ['nullable', 'boolean'];
            $rules['remove_sections'] = ['nullable', 'array'];
            $rules['remove_sections.*'] = ['integer'];
        }

        $validated = $request->validate($rules);

        $page->fill([
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        if (! $page->is_locked) {
            $page->slug = $validated['slug'];
        }

        $page->save();

        foreach ($validated['sections'] ?? [] as $id => $fields) {
            $section = $page->sections()->whereKey($id)->first();

            if (! $section) {
                continue;
            }

            $section->update([
                'heading_id' => $fields['heading_id'] ?? null,
                'heading_ja' => $fields['heading_ja'] ?? null,
                'note_id' => $fields['note_id'] ?? null,
                'note_ja' => $fields['note_ja'] ?? null,
                'body_id' => $fields['body_id'] ?? null,
                'body_ja' => $fields['body_ja'] ?? null,
                'image_url' => $fields['image_url'] ?? null,
            ]);

            if (! $page->is_locked) {
                $this->syncSectionFile($request, $section, 'sections.'.$id);
            }
        }

        if (! $page->is_locked) {
            $remove = collect($validated['remove_sections'] ?? [])
                ->map(fn ($id) => (int) $id)
                ->all();

            if ($remove !== []) {
                $page->sections()
                    ->where('is_locked', false)
                    ->whereIn('id', $remove)
                    ->get()
                    ->each(function (PageSection $section): void {
                        $section->deleteStoredFile();
                        $section->delete();
                    });
            }

            $nextSort = (int) $page->sections()->max('sort') + 1;

            foreach ($validated['new_sections'] ?? [] as $index => $fields) {
                $heading = trim((string) ($fields['heading_id'] ?? ''));
                $body = trim((string) ($fields['body_id'] ?? ''));
                $uploaded = $request->file('new_sections.'.$index.'.file');

                if ($heading === '' && $body === '' && $uploaded === null) {
                    continue;
                }

                $page->sections()->create([
                    'key' => 'bagian-'.Str::lower(Str::random(8)),
                    'sort' => $nextSort,
                    'is_locked' => false,
                    'heading_id' => $fields['heading_id'] ?? null,
                    'heading_ja' => $fields['heading_ja'] ?? null,
                    'body_id' => $fields['body_id'] ?? null,
                    'body_ja' => $fields['body_ja'] ?? null,
                    'file_path' => $uploaded?->store('pages/'.$page->id, 'public'),
                ]);
                $nextSort++;
            }
        }

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Halaman disimpan.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_locked) {
            return back()->with('status', 'Halaman tetap tidak bisa dihapus.');
        }

        $page->load('sections');

        foreach ($page->sections as $section) {
            $section->deleteStoredFile();
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Halaman dihapus.');
    }

    private function syncSectionFile(Request $request, PageSection $section, string $key): void
    {
        $uploaded = $request->file($key.'.file');

        if ($request->boolean($key.'.remove_file') && $uploaded === null) {
            $section->deleteStoredFile();
            $section->file_path = null;
            $section->save();

            return;
        }

        if ($uploaded === null) {
            return;
        }

        $section->deleteStoredFile();
        $section->file_path = $uploaded->store('pages/'.$section->page_id, 'public');
        $section->save();
    }
}
