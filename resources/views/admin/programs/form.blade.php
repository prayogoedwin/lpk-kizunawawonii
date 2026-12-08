<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.programs.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Program</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $program->exists ? $program->title_id : 'Program baru' }}</h1>
    </div>

    <form method="POST" action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" class="space-y-6">
        @csrf
        @if ($program->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'program-title',
                'label' => 'Judul',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $program->title_id),
                'valueJa' => old('title_ja', $program->title_ja),
            ])
            @error('title_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Slug</span>
                <input type="text" name="slug" value="{{ old('slug', $program->slug) }}" placeholder="otomatis dari judul jika kosong"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $program->is_published))>
                Tampil di situs
            </label>
        </div>

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'program-excerpt',
                'label' => 'Ringkasan kartu',
                'nameId' => 'excerpt_id',
                'nameJa' => 'excerpt_ja',
                'valueId' => old('excerpt_id', $program->excerpt_id),
                'valueJa' => old('excerpt_ja', $program->excerpt_ja),
                'textarea' => true,
                'rows' => 3,
            ])
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'program-note',
                'label' => 'Catatan singkat',
                'nameId' => 'note_id',
                'nameJa' => 'note_ja',
                'valueId' => old('note_id', $program->note_id),
                'valueJa' => old('note_ja', $program->note_ja),
            ])
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'program-body',
                'label' => 'Isi detail',
                'nameId' => 'body_id',
                'nameJa' => 'body_ja',
                'valueId' => old('body_id', $program->body_id),
                'valueJa' => old('body_ja', $program->body_ja),
                'textarea' => true,
                'rows' => 14,
            ])
            <p class="text-xs text-gray-500">Pisahkan paragraf dengan baris kosong. Baris yang diawali # menjadi judul. Baris yang diawali - menjadi daftar. Baris yang diawali angka dan titik, misalnya 1. , menjadi daftar bernomor.</p>
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">URL gambar</span>
                <input type="text" name="image_url" value="{{ old('image_url', $program->image_url) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Teks alternatif gambar</span>
                <input type="text" name="image_alt" value="{{ old('image_alt', $program->image_alt) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
