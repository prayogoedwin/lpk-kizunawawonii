<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.slides.index', compact('slides'));
    }

    public function create(): View
    {
        return view('admin.slides.form', ['slide' => new HeroSlide(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request, true);

        HeroSlide::query()->create([
            ...$this->fields($request, $validated),
            'image_path' => $request->file('image')->store('slides', 'public'),
            'sort' => (int) HeroSlide::query()->max('sort') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.slides.index')->with('status', 'Slide ditambahkan.');
    }

    public function edit(HeroSlide $slide): View
    {
        return view('admin.slides.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide): RedirectResponse
    {
        $validated = $this->validated($request, false);

        $fields = $this->fields($request, $validated);
        $fields['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $slide->deleteStoredFile();
            $fields['image_path'] = $request->file('image')->store('slides', 'public');
        }

        $slide->update($fields);

        return redirect()->route('admin.slides.edit', $slide)->with('status', 'Slide disimpan.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        $slide->deleteStoredFile();
        $slide->delete();

        return redirect()->route('admin.slides.index')->with('status', 'Slide dihapus.');
    }

    public function move(HeroSlide $slide, string $direction): RedirectResponse
    {
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        $slide->moveSort($direction);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:8192'],
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_ja' => ['nullable', 'string', 'max:2000'],
            'button_label_id' => ['nullable', 'string', 'max:255'],
            'button_label_ja' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', 'string', 'max:2048'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function fields(Request $request, array $validated): array
    {
        $label = $validated['button_label_id'] ?? null;
        $url = $validated['button_url'] ?? null;
        $hasButton = filled($label) && filled($url);

        return [
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'description_id' => $validated['description_id'] ?? null,
            'description_ja' => $validated['description_ja'] ?? null,
            'button_label_id' => $hasButton ? $label : null,
            'button_label_ja' => $hasButton ? ($validated['button_label_ja'] ?? null) : null,
            'button_url' => $hasButton ? $url : null,
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
