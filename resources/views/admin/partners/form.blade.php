<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.partners.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Kampus mitra</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $campus->exists ? $campus->name_id : 'Kampus baru' }}</h1>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ $campus->exists ? route('admin.partners.update', $campus) : route('admin.partners.store') }}" class="max-w-3xl space-y-6">
        @csrf
        @if ($campus->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'campus-name',
                'label' => 'Nama kampus',
                'nameId' => 'name_id',
                'nameJa' => 'name_ja',
                'valueId' => old('name_id', $campus->name_id),
                'valueJa' => old('name_ja', $campus->name_ja),
            ])
            @error('name_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'campus-city',
                'label' => 'Kota',
                'nameId' => 'city_id',
                'nameJa' => 'city_ja',
                'valueId' => old('city_id', $campus->city_id),
                'valueJa' => old('city_ja', $campus->city_ja),
            ])
            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $campus->is_published))>
                Tampil di situs
            </label>
        </div>
        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
