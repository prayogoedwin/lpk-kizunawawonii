<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = $this->tree();

        return view('admin.menus.index', compact('menus'));
    }

    public function create(): View
    {
        return view('admin.menus.form', [
            'menu' => new Menu(['is_visible' => true]),
            'pages' => $this->pages(),
            'parents' => $this->parentChoices(),
        ]);
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.form', [
            'menu' => $menu,
            'pages' => $this->pages(),
            'parents' => $this->parentChoices($menu),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $parentId = $validated['parent_id'] ?? null;
        $pageId = $validated['page_id'] ?? null;

        Menu::query()->create([
            'parent_id' => $parentId,
            'page_id' => $pageId,
            'url' => $pageId ? null : ($validated['url'] ?? null),
            'label_id' => $validated['label_id'],
            'label_ja' => $validated['label_ja'] ?? null,
            'is_visible' => $request->boolean('is_visible'),
            'is_locked' => false,
            'sort' => (int) Menu::query()->where('parent_id', $parentId)->max('sort') + 1,
        ]);

        return redirect()->route('admin.menus.index')->with('status', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $this->validated($request, $menu);

        $parentId = $validated['parent_id'] ?? null;
        $pageId = $validated['page_id'] ?? null;

        if ($parentId) {
            $parent = Menu::query()->with('children')->find($parentId);

            if (! $parent || $menu->contains($parent) || $parent->id === $menu->id) {
                return back()->with('status', 'Submenu tidak bisa diletakkan di dalam dirinya sendiri.');
            }
        }

        $menu->update([
            'parent_id' => $parentId,
            'page_id' => $pageId,
            'url' => $pageId ? null : ($validated['url'] ?? null),
            'label_id' => $validated['label_id'],
            'label_ja' => $validated['label_ja'] ?? null,
            'is_visible' => $request->boolean('is_visible'),
        ]);

        return redirect()->route('admin.menus.edit', $menu)->with('status', 'Menu disimpan.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->is_locked) {
            return back()->with('status', 'Menu bawaan tidak bisa dihapus.');
        }

        $menu->children()->update(['parent_id' => $menu->parent_id]);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('status', 'Menu dihapus.');
    }

    public function move(Menu $menu, string $direction): RedirectResponse
    {
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(404);
        }

        $sibling = Menu::query()
            ->where('parent_id', $menu->parent_id)
            ->where('sort', $direction === 'up' ? '<' : '>', $menu->sort)
            ->orderBy('sort', $direction === 'up' ? 'desc' : 'asc')
            ->orderBy('id', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if ($sibling) {
            $current = $menu->sort;
            $menu->update(['sort' => $sibling->sort]);
            $sibling->update(['sort' => $current]);
        }

        return back();
    }

    /**
     * @return Collection<int, Menu>
     */
    private function tree(): Collection
    {
        $all = Menu::query()->with('page')->orderBy('sort')->orderBy('id')->get();
        $byParent = $all->groupBy(fn (Menu $menu) => $menu->parent_id ?? 'root');

        $attach = function (Collection $nodes) use (&$attach, $byParent): Collection {
            return $nodes->values()->each(function (Menu $menu) use ($attach, $byParent): void {
                $menu->setRelation('children', $attach($byParent->get($menu->id, collect())));
            });
        };

        return $attach($byParent->get('root', collect()));
    }

    /**
     * @return Collection<int, Page>
     */
    private function pages(): Collection
    {
        return Page::query()->orderBy('sort')->orderBy('title_id')->get();
    }

    /**
     * @return Collection<int, array{id: int, label: string}>
     */
    private function parentChoices(?Menu $except = null): Collection
    {
        $excluded = $except?->subtreeIds() ?? [];
        $all = Menu::query()->orderBy('sort')->orderBy('id')->get();
        $byParent = $all->groupBy(fn (Menu $menu) => $menu->parent_id ?? 'root');
        $rows = collect();

        $walk = function (int|string $parentKey, int $depth) use (&$walk, $byParent, $excluded, $rows): void {
            foreach ($byParent->get($parentKey, collect()) as $item) {
                if (! in_array($item->id, $excluded, true)) {
                    $rows->push([
                        'id' => $item->id,
                        'label' => str_repeat('— ', $depth).$item->label_id,
                    ]);
                }

                $walk($item->id, $depth + 1);
            }
        };

        $walk('root', 0);

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Menu $menu = null): array
    {
        return $request->validate([
            'label_id' => ['required', 'string', 'max:255'],
            'label_ja' => ['nullable', 'string', 'max:255'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'url' => ['nullable', 'string', 'max:2048', Rule::when(! $request->filled('page_id'), ['regex:/^(#|\/|https?:\/\/).+/'])],
            'parent_id' => ['nullable', 'integer', Rule::exists('menus', 'id'), Rule::notIn($menu ? [$menu->id] : [])],
            'is_visible' => ['nullable', 'boolean'],
        ], [
            'url.regex' => 'URL harus diawali #, /, atau http.',
        ]);
    }
}
