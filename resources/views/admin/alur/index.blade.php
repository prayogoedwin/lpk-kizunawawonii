<x-layouts.app>
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Alur</h1>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Langkah keberangkatan. Jumlahnya tidak dibatasi, dan urutannya bisa diubah.</p>
        </div>
        @if (auth()->user()->hasPermission('create-pages'))
            <a href="{{ route('admin.alur.create') }}">
                <x-button type="primary" tag="span">Langkah baru</x-button>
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
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Langkah</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($steps as $step)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">
                            {{ $step->title_id }}
                            @if ($step->title_ja)
                                <span class="mt-0.5 block text-xs font-normal text-gray-500">{{ $step->title_ja }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($step->is_published)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Terbit</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">Draf</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if (auth()->user()->hasPermission('edit-pages'))
                                <form method="POST" action="{{ route('admin.alur.move', [$step, 'up']) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-500 hover:underline">Naik</button>
                                </form>
                                <form method="POST" action="{{ route('admin.alur.move', [$step, 'down']) }}" class="ml-3 inline">
                                    @csrf
                                    <button type="submit" class="text-gray-500 hover:underline">Turun</button>
                                </form>
                                <a href="{{ route('admin.alur.edit', $step) }}" class="ml-3 text-blue-600 hover:underline dark:text-blue-400">Edit</a>
                            @endif
                            @if (auth()->user()->hasPermission('delete-pages'))
                                <form method="POST" action="{{ route('admin.alur.destroy', $step) }}" class="ml-3 inline" onsubmit="return confirm('Hapus langkah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada langkah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
