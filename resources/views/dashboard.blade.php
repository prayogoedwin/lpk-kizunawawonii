<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Ringkasan situs</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total pengguna</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ number_format($userCount) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Akun yang terdaftar</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 dark:text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total blog</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ number_format($postCount) }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        @if ($draftCount > 0)
                            {{ number_format($draftCount) }} draf
                        @else
                            Semua tulisan terbit
                        @endif
                    </p>
                </div>
                <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500 dark:text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 4v6h6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total pengunjung</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ number_format($visitorCount) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Hari ini {{ number_format($visitorsToday) }}</p>
                </div>
                <div class="bg-orange-100 dark:bg-orange-900 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500 dark:text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Update blog</h2>
            @if (auth()->user()->hasPermission('view-pages'))
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400">Semua tulisan</a>
            @endif
        </div>
        @if ($posts->isEmpty())
            <p class="px-6 py-8 text-sm text-gray-500">Belum ada tulisan.</p>
        @else
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($posts as $post)
                    <li class="flex items-center justify-between gap-4 px-6 py-4">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-gray-800 dark:text-gray-100">{{ $post->title_id }}</p>
                            <p class="text-xs text-gray-500 mt-1">Diubah {{ $post->updated_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $post->is_published ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                                {{ $post->is_published ? 'Terbit' : 'Draf' }}
                            </span>
                            @if (auth()->user()->hasPermission('edit-pages'))
                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400">Edit</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

</x-layouts.app>
