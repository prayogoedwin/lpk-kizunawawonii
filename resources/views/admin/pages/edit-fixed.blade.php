<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.pages.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Halaman</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $page->title_id }}</h1>
        <p class="mt-2 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900 dark:border-blue-900 dark:bg-blue-950 dark:text-blue-100">
            Halaman tetap tipe <strong>{{ $page->typeLabel() }}</strong>. Tidak bisa dihapus. Slug <code>{{ $page->slug }}</code> dikunci. Isi tiap bagian bisa diubah di sini, termasuk hasil terjemahan Jepang.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'page-title',
                'label' => 'Judul halaman',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $page->title_id),
                'valueJa' => old('title_ja', $page->title_ja),
            ])
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
                Tampil di situs
            </label>
        </div>

        @foreach ($page->sections as $section)
            <fieldset class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="px-2 text-sm font-semibold uppercase tracking-wide text-gray-500">Bagian {{ $section->key }}</legend>
                @include('admin.pages.partials.bilingual', [
                    'idPrefix' => 's'.$section->id.'-heading',
                    'label' => 'Judul bagian',
                    'nameId' => 'sections['.$section->id.'][heading_id]',
                    'nameJa' => 'sections['.$section->id.'][heading_ja]',
                    'valueId' => old('sections.'.$section->id.'.heading_id', $section->heading_id),
                    'valueJa' => old('sections.'.$section->id.'.heading_ja', $section->heading_ja),
                ])
                @include('admin.pages.partials.bilingual', [
                    'idPrefix' => 's'.$section->id.'-note',
                    'label' => 'Catatan singkat',
                    'nameId' => 'sections['.$section->id.'][note_id]',
                    'nameJa' => 'sections['.$section->id.'][note_ja]',
                    'valueId' => old('sections.'.$section->id.'.note_id', $section->note_id),
                    'valueJa' => old('sections.'.$section->id.'.note_ja', $section->note_ja),
                ])
                @include('admin.pages.partials.bilingual', [
                    'idPrefix' => 's'.$section->id.'-body',
                    'label' => 'Isi',
                    'nameId' => 'sections['.$section->id.'][body_id]',
                    'nameJa' => 'sections['.$section->id.'][body_ja]',
                    'valueId' => old('sections.'.$section->id.'.body_id', $section->body_id),
                    'valueJa' => old('sections.'.$section->id.'.body_ja', $section->body_ja),
                    'textarea' => true,
                    'rows' => 6,
                ])
                <label class="block">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">URL gambar</span>
                    <input type="text" name="sections[{{ $section->id }}][image_url]" value="{{ old('sections.'.$section->id.'.image_url', $section->image_url) }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                </label>
            </fieldset>
        @endforeach

        <x-button type="primary">Simpan halaman tetap</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
