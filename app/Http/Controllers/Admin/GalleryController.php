<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::query()
            ->with('cover')
            ->withCount('photos')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => new Gallery(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $gallery = Gallery::query()->create([
            'slug' => Gallery::uniqueSlug($validated['title_id']),
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'sort' => (int) Gallery::query()->max('sort') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->storeUploads($gallery, $request->file('photos', []) ?? [], true);
        $gallery->ensureCover();

        return redirect()->route('admin.galleries.edit', $gallery)->with('status', 'Galeri ditambahkan. Pilih satu foto sebagai cover.');
    }

    public function edit(Gallery $gallery): View
    {
        $gallery->load('photos');

        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $this->validated($request);

        $gallery->update([
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        $remove = collect($request->input('remove', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->all();

        if ($remove !== []) {
            $gallery->photos()->whereIn('id', $remove)->get()->each(function (GalleryPhoto $photo): void {
                $photo->deleteStoredFile();
                $photo->delete();
            });
        }

        $uploads = $this->storeUploads($gallery, $request->file('photos', []) ?? [], false);

        if ($request->boolean('cover_upload') && $uploads !== []) {
            $this->setCover($gallery, $uploads[0]->id);
        } elseif ($request->filled('cover')) {
            $this->setCover($gallery, (int) $request->input('cover'));
        }

        $gallery->ensureCover();

        return redirect()->route('admin.galleries.edit', $gallery)->with('status', 'Galeri disimpan.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->photos()->get()->each(fn (GalleryPhoto $photo) => $photo->deleteStoredFile());
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('status', 'Galeri dihapus.');
    }

    public function move(Gallery $gallery, string $direction): RedirectResponse
    {
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        $gallery->moveSort($direction);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'photos' => ['nullable', 'array', 'max:40'],
            'photos.*' => ['image', 'max:8192'],
            'cover' => ['nullable', 'integer'],
            'remove' => ['nullable', 'array'],
            'remove.*' => ['integer'],
        ]);
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @return list<GalleryPhoto>
     */
    private function storeUploads(Gallery $gallery, array $files, bool $firstIsCover): array
    {
        $created = [];
        $sort = (int) $gallery->photos()->max('sort');

        foreach (array_values($files) as $index => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $sort++;
            $created[] = $gallery->photos()->create([
                'path' => $file->store('galleries/'.$gallery->id, 'public'),
                'sort' => $sort,
                'is_cover' => $firstIsCover && $index === 0,
            ]);
        }

        return $created;
    }

    private function setCover(Gallery $gallery, int $photoId): void
    {
        $photo = $gallery->photos()->whereKey($photoId)->first();

        if (! $photo) {
            return;
        }

        $gallery->photos()->where('is_cover', true)->update(['is_cover' => false]);
        $photo->update(['is_cover' => true]);
    }
}
