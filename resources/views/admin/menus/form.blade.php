<x-layouts.app>
    <div class="mb-6">
        <a href="{{ route('admin.menus.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400">Menu</a>
        <h1 class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $menu->exists ? $menu->label_id : 'Menu baru' }}</h1>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" class="max-w-3xl space-y-6">
        @csrf
        @if ($menu->exists)
            @method('PUT')
        @endif

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800" x-data="{ pageId: @js((string) old('page_id', $menu->page_id ?? '')) }">
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'menu-label',
                'label' => 'Label',
                'nameId' => 'label_id',
                'nameJa' => 'label_ja',
                'valueId' => old('label_id', $menu->label_id),
                'valueJa' => old('label_ja', $menu->label_ja),
            ])
            @error('label_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Halaman</span>
                    <select name="page_id" x-model="pageId" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-900">
                        <option value="">Tanpa halaman</option>
                        @foreach ($pages as $page)
                            <option value="{{ $page->id }}" @selected(old('page_id', $menu->page_id) == $page->id)>{{ $page->title_id }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Induk</span>
                    <select name="parent_id" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-900">
                        <option value="">Menu utama</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent['id'] }}" @selected(old('parent_id', $menu->parent_id) == $parent['id'])>{{ $parent['label'] }}</option>
                        @endforeach
                    </select>
                    <span class="mt-1 block text-xs text-gray-500">Pilih menu utama supaya item ini menjadi submenu.</span>
                </label>
            </div>

            <label class="block text-sm" x-show="pageId === ''" x-cloak>
                <span class="font-medium text-gray-700 dark:text-gray-300">URL</span>
                <input type="text" name="url" value="{{ old('url', $menu->url) }}" placeholder="#galeri atau https://..."
                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-900">
                <span class="mt-1 block text-xs text-gray-500">Dipakai saat menu tidak menaut ke halaman. Boleh jangkar (#galeri), path (/coming-soon), atau tautan lengkap.</span>
                @error('url')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
            </label>

            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $menu->is_visible))>
                Tampil di situs
            </label>

            @if ($menu->exists && $menu->is_locked)
                <p class="text-xs text-gray-500">Menu bawaan tidak bisa dihapus. Label, urutan, dan induk tetap bisa diubah.</p>
            @endif
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    <style>[x-cloak]{display:none !important}</style>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
