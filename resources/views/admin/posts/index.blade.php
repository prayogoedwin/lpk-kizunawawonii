<x-layouts.app>
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Blog</h1>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Daftar post. Detail baru dibuka saat edit. Post bisa ditambah terus.</p>
        </div>
        @if (auth()->user()->hasPermission('create-pages'))
            <a href="{{ route('admin.posts.create') }}">
                <x-button type="primary" tag="span">Post baru</x-button>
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
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">
                            {{ $post->title_id }}
                            @if ($post->title_ja)
                                <span class="mt-0.5 block text-xs font-normal text-gray-500">{{ $post->title_ja }}</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $post->dateLabelId() }}</td>
                        <td class="px-4 py-3">
                            @if ($post->is_published)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Terbit</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">Draf</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if (auth()->user()->hasPermission('edit-pages'))
                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:underline dark:text-blue-400">Edit</a>
                            @endif
                            <a href="{{ route('home') }}#{{ $post->dialogId() }}" class="ml-3 text-gray-600 hover:underline dark:text-gray-300" target="_blank">Lihat</a>
                            @if (auth()->user()->hasPermission('delete-pages'))
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="ml-3 inline" onsubmit="return confirm('Hapus post ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada post.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
