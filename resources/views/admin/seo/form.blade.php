<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Setting SEO</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">Judul dan meta situs, bahasa Indonesia. Nilai ini disimpan di cache.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.seo.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Nama situs</span>
                <input type="text" name="site_name" value="{{ old('site_name', $seo->site_name) }}" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                @error('site_name')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Judul</span>
                <input type="text" name="title" value="{{ old('title', $seo->title) }}" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                <span class="mt-1 block text-xs text-gray-500">Dipakai sebagai title beranda. Halaman lain memakai judul halamannya, lalu nama situs.</span>
                @error('title')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Deskripsi</span>
                <textarea name="description" rows="4" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">{{ old('description', $seo->description) }}</textarea>
                @error('description')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Kata kunci</span>
                <input type="text" name="keywords" value="{{ old('keywords', $seo->keywords) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                <span class="mt-1 block text-xs text-gray-500">Pisahkan dengan koma.</span>
                @error('keywords')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>

    @if (auth()->user()->hasPermission('edit-pages'))
        <form method="POST" action="{{ route('admin.seo.cache.clear') }}" class="mt-8 max-w-3xl" onsubmit="return confirm('Bersihkan cache situs?')">
            @csrf
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Cache</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Hapus cache aplikasi, lalu daftarkan ulang pengaturan SEO.</p>
                <div class="mt-4">
                    <x-button type="secondary">Bersihkan cache</x-button>
                </div>
            </div>
        </form>
    @endif
</x-layouts.app>
