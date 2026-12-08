<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.galleries.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Galeri</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $gallery->exists ? $gallery->title_id : 'Galeri baru' }}</h1>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($gallery->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'gallery-title',
                'label' => 'Judul galeri',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $gallery->title_id),
                'valueJa' => old('title_ja', $gallery->title_ja),
            ])
            @error('title_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $gallery->is_published))>
                Tampil di situs
            </label>
        </div>

        @if ($gallery->exists && $gallery->photos->isNotEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Foto</h2>
                <p class="mt-1 text-sm text-gray-500">Pilih satu foto sebagai cover. Centang hapus untuk membuang foto saat disimpan.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($gallery->photos as $photo)
                        <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <img src="{{ $photo->url }}" alt="" class="h-40 w-full object-cover">
                            <div class="space-y-2 p-3 text-sm">
                                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
                                    <input type="radio" name="cover" value="{{ $photo->id }}" @checked(old('cover', $photo->is_cover ? $photo->id : null) == $photo->id)>
                                    Cover
                                </label>
                                <label class="flex items-center gap-2 text-red-600">
                                    <input type="checkbox" name="remove[]" value="{{ $photo->id }}">
                                    Hapus
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="space-y-3 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Unggah foto</span>
                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple
                    class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-700">
            </label>
            <p class="text-xs text-gray-500">Bisa satu foto atau banyak sekaligus. JPG, PNG, WebP, atau GIF, maksimal 8 MB per foto.</p>
            @error('photos')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @error('photos.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @if ($gallery->exists)
                <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                    <input type="checkbox" name="cover_upload" value="1">
                    Jadikan foto baru yang pertama sebagai cover
                </label>
            @endif
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
