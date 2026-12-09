<x-layouts.app>
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.pages.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Halaman</a>
            <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $page->title_id }}</h1>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Halaman dinamis. Bagian bisa ditambah atau dihapus.</p>
        </div>
        @if (auth()->user()->hasPermission('delete-pages'))
            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman ini?')">
                @csrf
                @method('DELETE')
                <x-button type="danger">Hapus</x-button>
            </form>
        @endif
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="space-y-6">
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
            <label class="block">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Slug</span>
                <input type="text" name="slug" value="{{ old('slug', $page->slug) }}"
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
                Tampil di situs
            </label>
        </div>

        @foreach ($page->sections as $section)
            <fieldset class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <legend class="text-sm font-semibold text-gray-500">Bagian</legend>
                    @unless ($section->is_locked)
                        <label class="text-sm text-red-600">
                            <input type="checkbox" name="remove_sections[]" value="{{ $section->id }}"> Hapus bagian ini
                        </label>
                    @endunless
                </div>
                @include('admin.pages.partials.bilingual', [
                    'idPrefix' => 's'.$section->id.'-heading',
                    'label' => 'Judul bagian',
                    'nameId' => 'sections['.$section->id.'][heading_id]',
                    'nameJa' => 'sections['.$section->id.'][heading_ja]',
                    'valueId' => old('sections.'.$section->id.'.heading_id', $section->heading_id),
                    'valueJa' => old('sections.'.$section->id.'.heading_ja', $section->heading_ja),
                ])
                @include('admin.pages.partials.bilingual', [
                    'idPrefix' => 's'.$section->id.'-body',
                    'label' => 'Isi',
                    'nameId' => 'sections['.$section->id.'][body_id]',
                    'nameJa' => 'sections['.$section->id.'][body_ja]',
                    'valueId' => old('sections.'.$section->id.'.body_id', $section->body_id),
                    'valueJa' => old('sections.'.$section->id.'.body_ja', $section->body_ja),
                    'textarea' => true,
                ])
                <label class="block">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Berkas</span>
                    <input type="file" name="sections[{{ $section->id }}][file]" accept=".pdf,.jpg,.jpeg,.png,.webp"
                        class="mt-1 block w-full text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-700 dark:text-gray-300">
                    <span class="mt-1 block text-xs text-gray-500">PDF atau gambar, maksimal 20 MB. PDF ditampilkan di halaman publik.</span>
                    @error('sections.'.$section->id.'.file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>
                @if ($section->fileUrl())
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-gray-200 px-3 py-2 text-sm dark:border-gray-600">
                        <a href="{{ $section->fileUrl() }}" target="_blank" rel="noopener noreferrer" class="font-medium text-blue-600 hover:underline">Berkas saat ini</a>
                        <label class="text-red-600">
                            <input type="checkbox" name="sections[{{ $section->id }}][remove_file]" value="1"> Hapus berkas
                        </label>
                    </div>
                @endif
            </fieldset>
        @endforeach

        <div class="space-y-4 rounded-lg border border-dashed border-gray-300 p-6 dark:border-gray-600" x-data="{ rows: 1 }">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100">Bagian baru</h2>
                <button type="button" class="text-sm font-semibold text-blue-600" @click="rows++">Tambah baris</button>
            </div>
            <template x-for="i in rows" :key="i">
                <div class="grid gap-4 border-t border-gray-200 pt-4 md:grid-cols-2 dark:border-gray-700">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Judul bagian (Indonesia)</span>
                        <input type="text" :id="'new-heading-id-'+i" :name="'new_sections['+(i-1)+'][heading_id]'" placeholder="Judul Indonesia"
                            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    </label>
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Judul bagian (Jepang)</span>
                            <button type="button" data-translate :data-from="'new-heading-id-'+i" :data-to="'new-heading-ja-'+i"
                                class="rounded border border-blue-200 px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50 dark:border-blue-800 dark:text-blue-300">
                                Generate Google Translate
                            </button>
                        </div>
                        <input type="text" :id="'new-heading-ja-'+i" :name="'new_sections['+(i-1)+'][heading_ja]'" placeholder="Judul Jepang"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    </div>
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Isi (Indonesia)</span>
                        <textarea :id="'new-body-id-'+i" :name="'new_sections['+(i-1)+'][body_id]'" rows="3" placeholder="Isi Indonesia"
                            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900"></textarea>
                    </label>
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Isi (Jepang)</span>
                            <button type="button" data-translate :data-from="'new-body-id-'+i" :data-to="'new-body-ja-'+i"
                                class="rounded border border-blue-200 px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50 dark:border-blue-800 dark:text-blue-300">
                                Generate Google Translate
                            </button>
                        </div>
                        <textarea :id="'new-body-ja-'+i" :name="'new_sections['+(i-1)+'][body_ja]'" rows="3" placeholder="Isi Jepang"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900"></textarea>
                    </div>
                    <label class="text-sm text-gray-600 md:col-span-2 dark:text-gray-300">
                        Berkas
                        <input type="file" :name="'new_sections['+(i-1)+'][file]'" accept=".pdf,.jpg,.jpeg,.png,.webp" class="mt-1 block w-full text-sm">
                    </label>
                </div>
            </template>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
