<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.alur.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Alur</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $step->exists ? $step->title_id : 'Langkah baru' }}</h1>
    </div>

    <form method="POST" action="{{ $step->exists ? route('admin.alur.update', $step) : route('admin.alur.store') }}" class="space-y-6">
        @csrf
        @if ($step->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'alur-title',
                'label' => 'Judul langkah',
                'nameId' => 'title_id',
                'nameJa' => 'title_ja',
                'valueId' => old('title_id', $step->title_id),
                'valueJa' => old('title_ja', $step->title_ja),
            ])
            @error('title_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'alur-body',
                'label' => 'Keterangan',
                'nameId' => 'body_id',
                'nameJa' => 'body_ja',
                'valueId' => old('body_id', $step->body_id),
                'valueJa' => old('body_ja', $step->body_ja),
                'textarea' => true,
                'rows' => 4,
            ])
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $step->is_published))>
                Tampil di situs
            </label>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
