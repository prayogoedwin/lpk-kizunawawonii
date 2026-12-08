<x-layouts.app>
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Slider</h1>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Foto, judul, deskripsi, dan tombol di hero beranda. Tombol kosong tidak ditampilkan.</p>
        </div>
        @if (auth()->user()->hasPermission('create-pages'))
            <a href="{{ route('admin.slides.create') }}">
                <x-button type="primary" tag="span">Slide baru</x-button>
            </a>
        @endif
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tombol</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($slides as $slide)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3"><img src="{{ $slide->image_url }}" alt="" class="h-14 w-24 rounded object-cover"></td>
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">
                            {{ $slide->title_id }}
                            @if ($slide->title_ja)
                                <span class="mt-0.5 block text-xs font-normal text-gray-500">{{ $slide->title_ja }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $slide->hasButton() ? $slide->button_label_id : 'Tidak ada' }}</td>
                        <td class="px-4 py-3">
                            @if ($slide->is_published)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Terbit</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">Draf</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if (auth()->user()->hasPermission('edit-pages'))
                                <form method="POST" action="{{ route('admin.slides.move', [$slide, 'up']) }}" class="inline">@csrf<button type="submit" class="text-gray-500 hover:underline">Naik</button></form>
                                <form method="POST" action="{{ route('admin.slides.move', [$slide, 'down']) }}" class="ml-3 inline">@csrf<button type="submit" class="text-gray-500 hover:underline">Turun</button></form>
                                <a href="{{ route('admin.slides.edit', $slide) }}" class="ml-3 text-blue-600 hover:underline dark:text-blue-400">Edit</a>
                            @endif
                            @if (auth()->user()->hasPermission('delete-pages'))
                                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" class="ml-3 inline" onsubmit="return confirm('Hapus slide ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada slide.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
