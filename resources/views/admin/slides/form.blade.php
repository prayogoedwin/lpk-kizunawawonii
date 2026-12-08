<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.slides.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Slider</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $slide->exists ? $slide->title_id : 'Slide baru' }}</h1>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ $slide->exists ? route('admin.slides.update', $slide) : route('admin.slides.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @if ($slide->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Gambar</span>
                @if ($slide->exists)
                    <img src="{{ $slide->image_url }}" alt="" class="mt-2 h-36 w-full rounded object-cover">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="mt-2 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-700">
                <span class="mt-1 block text-xs text-gray-500">{{ $slide->exists ? 'Kosongkan jika gambar tidak diganti.' : 'Wajib. JPG, PNG, WebP, atau GIF, maksimal 8 MB.' }}</span>
            </label>
            @error('image')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'slide-title',
                'label' => 'Judul',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $slide->title_id),
                'valueJa' => old('title_ja', $slide->title_ja),
                'textarea' => true,
                'rows' => 2,
            ])
            <p class="-mt-2 text-xs text-gray-500">Judul Jepang bisa dipisah jadi dua baris dengan Enter.</p>
            @error('title_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'slide-desc',
                'label' => 'Deskripsi',
                'nameId' => 'description_id',
                'nameJa' => 'description_ja',
                'valueId' => old('description_id', $slide->description_id),
                'valueJa' => old('description_ja', $slide->description_ja),
                'textarea' => true,
                'rows' => 4,
            ])

            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'slide-button',
                'label' => 'Tombol',
                'nameId' => 'button_label_id',
                'nameJa' => 'button_label_ja',
                'valueId' => old('button_label_id', $slide->button_label_id),
                'valueJa' => old('button_label_ja', $slide->button_label_ja),
            ])
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Tautan tombol</span>
                <input type="text" name="button_url" value="{{ old('button_url', $slide->button_url) }}" placeholder="https://wa.me/... atau #kontak"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                <span class="mt-1 block text-xs text-gray-500">Kosongkan label atau tautan supaya tombol tidak muncul.</span>
            </label>

            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $slide->is_published))>
                Tampil di situs
            </label>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
