<x-layouts.app>
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Halaman dinamis baru</h1>
    <p class="mt-1 mb-6 text-gray-600 dark:text-gray-400">Tipe halaman ini dinamis. Isinya tetap satu tabel dengan halaman tetap.</p>

    <form method="POST" action="{{ route('admin.pages.store') }}" class="max-w-3xl space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
        @csrf
        @include('admin.pages.partials.bilingual', [
            'idPrefix' => 'page-title',
            'label' => 'Judul',
            'nameId' => 'title_id',
            'nameJa' => 'title_ja',
            'valueId' => old('title_id'),
            'valueJa' => old('title_ja'),
        ])
        <label class="block">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Slug</span>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="otomatis dari judul jika kosong"
                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
            Terbitkan
        </label>
        <x-button type="primary">Simpan dan lanjut isi</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
