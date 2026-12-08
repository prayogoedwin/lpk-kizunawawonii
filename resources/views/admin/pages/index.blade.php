<x-layouts.app>
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Halaman</h1>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Halaman tetap dari beranda tidak bisa dihapus. Halaman baru memakai tabel yang sama.</p>
        </div>
        @if (auth()->user()->hasPermission('create-pages'))
            <a href="{{ route('admin.pages.create') }}">
                <x-button type="primary" tag="span">Halaman baru</x-button>
            </a>
        @endif
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">URL</th>
                    <th class="px-4 py-3">Bagian</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($pages as $page)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">
                            {{ $page->title_id }}
                            @unless ($page->is_published)
                                <span class="ml-2 text-xs text-gray-500">Draf</span>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            @if ($page->is_locked)
                                <span class="rounded bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-950 dark:text-blue-200">Tetap · {{ $page->typeLabel() }}</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">Dinamis</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $page->slug }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2" x-data="{ copied: false }">
                                <input type="text" readonly value="{{ $page->publicUrl() }}"
                                    class="w-56 rounded border border-gray-200 bg-gray-50 px-2 py-1 text-xs text-gray-700 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200"
                                    onclick="this.select()">
                                <button type="button" class="shrink-0 text-xs font-semibold text-blue-600 hover:underline dark:text-blue-400"
                                    @click="navigator.clipboard.writeText(@js($page->publicUrl())); copied = true; setTimeout(() => copied = false, 1500)">
                                    <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $page->sections_count }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($page->type === 'blog' && auth()->user()->hasPermission('view-pages'))
                                <a href="{{ route('admin.posts.index') }}" class="text-blue-600 hover:underline dark:text-blue-400">Kelola post</a>
                            @elseif ($page->type === 'program' && auth()->user()->hasPermission('view-pages'))
                                <a href="{{ route('admin.programs.index') }}" class="text-blue-600 hover:underline dark:text-blue-400">Kelola program</a>
                            @elseif ($page->type === 'alur' && auth()->user()->hasPermission('view-pages'))
                                <a href="{{ route('admin.alur.index') }}" class="text-blue-600 hover:underline dark:text-blue-400">Kelola alur</a>
                            @elseif ($page->type === 'galeri' && auth()->user()->hasPermission('view-pages'))
                                <a href="{{ route('admin.galleries.index') }}" class="text-blue-600 hover:underline dark:text-blue-400">Kelola galeri</a>
                            @elseif (auth()->user()->hasPermission('edit-pages'))
                                <a href="{{ route('admin.pages.edit', $page) }}" class="text-blue-600 hover:underline dark:text-blue-400">Edit</a>
                            @endif
                            <a href="{{ $page->publicUrl() }}" class="ml-3 text-gray-600 hover:underline dark:text-gray-300" target="_blank">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
