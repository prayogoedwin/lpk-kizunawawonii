<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->orderByDesc('published_at')->orderByDesc('id')->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post([
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = Post::query()->create($this->validated($request));

        return redirect()->route('admin.posts.index')->with('status', 'Post "'.$post->title_id.'" ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.index')->with('status', 'Post disimpan.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Post dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Post $post = null): array
    {
        $request->merge([
            'slug' => $request->filled('slug') ? $request->string('slug')->toString() : null,
        ]);

        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_ja' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'excerpt_id' => ['nullable', 'string'],
            'excerpt_ja' => ['nullable', 'string'],
            'body_id' => ['nullable', 'string'],
            'body_ja' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'published_at' => ['required', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = $validated['slug'] ?? '';

        if ($slug === '' || Post::query()->where('slug', $slug)->when($post, fn ($query) => $query->where('id', '!=', $post->id))->exists()) {
            $slug = Post::uniqueSlug($validated['title_id'], $post?->id);
        }

        return [
            'slug' => $slug,
            'title_id' => $validated['title_id'],
            'title_ja' => $validated['title_ja'] ?? null,
            'excerpt_id' => $validated['excerpt_id'] ?? null,
            'excerpt_ja' => $validated['excerpt_ja'] ?? null,
            'body_id' => $validated['body_id'] ?? null,
            'body_ja' => $validated['body_ja'] ?? null,
            'image_url' => $validated['image_url'] ?? null,
            'published_at' => $validated['published_at'],
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
