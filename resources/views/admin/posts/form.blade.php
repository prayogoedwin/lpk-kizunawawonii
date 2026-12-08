<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Blog</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $post->exists ? $post->title_id : 'Post baru' }}</h1>
    </div>

    <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="space-y-6">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'post-title',
                'label' => 'Judul',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $post->title_id),
                'valueJa' => old('title_ja', $post->title_ja),
            ])
            @error('title_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</span>
                    <input type="date" name="published_at" value="{{ old('published_at', $post->published_at?->toDateString()) }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    @error('published_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Slug</span>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="otomatis dari judul jika kosong"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
                Tampil di situs
            </label>
        </div>

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'post-excerpt',
                'label' => 'Ringkasan',
                'nameId' => 'excerpt_id',
                'nameJa' => 'excerpt_ja',
                'valueId' => old('excerpt_id', $post->excerpt_id),
                'valueJa' => old('excerpt_ja', $post->excerpt_ja),
                'textarea' => true,
                'rows' => 3,
            ])
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'post-body',
                'label' => 'Isi',
                'nameId' => 'body_id',
                'nameJa' => 'body_ja',
                'valueId' => old('body_id', $post->body_id),
                'valueJa' => old('body_ja', $post->body_ja),
                'textarea' => true,
                'rows' => 14,
            ])
            <p class="text-xs text-gray-500">Pisahkan paragraf dengan baris kosong. Baris yang diawali # menjadi judul. Baris yang diawali - menjadi daftar.</p>
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">URL gambar</span>
                <input type="text" name="image_url" value="{{ old('image_url', $post->image_url) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
