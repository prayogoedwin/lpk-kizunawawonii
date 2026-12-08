<tr>
    <td class="px-4 py-3" style="padding-left: {{ 1 + ($depth * 1.75) }}rem">
        <div class="font-medium text-gray-800 dark:text-gray-100">
            @if ($depth > 0)
                <span class="mr-1 text-gray-400">↳</span>
            @endif
            {{ $menu->label_id }}
        </div>
        @if ($menu->label_ja)
            <div class="text-xs text-gray-500">{{ $menu->label_ja }}</div>
        @endif
    </td>
    <td class="max-w-xs truncate px-4 py-3 text-gray-500">{{ $menu->page?->title_id ?? ($menu->url ?: '—') }}</td>
    <td class="whitespace-nowrap px-4 py-3">
        @if ($menu->is_visible)
            <span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Tampil</span>
        @else
            <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">Sembunyi</span>
        @endif
        @if ($menu->is_locked)
            <span class="ml-1 rounded bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">Tetap</span>
        @endif
    </td>
    <td class="whitespace-nowrap px-4 py-3 text-right">
        @if (auth()->user()->hasPermission('edit-menus'))
            <form method="POST" action="{{ route('admin.menus.move', [$menu, 'up']) }}" class="inline">
                @csrf
                <button type="submit" class="text-gray-500 hover:underline">Naik</button>
            </form>
            <form method="POST" action="{{ route('admin.menus.move', [$menu, 'down']) }}" class="ml-3 inline">
                @csrf
                <button type="submit" class="text-gray-500 hover:underline">Turun</button>
            </form>
            <a href="{{ route('admin.menus.edit', $menu) }}" class="ml-3 text-blue-600 hover:underline dark:text-blue-400">Edit</a>
            @unless ($menu->is_locked)
                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="ml-3 inline" onsubmit="return confirm('Hapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                </form>
            @endunless
        @endif
    </td>
</tr>
@foreach ($menu->children as $child)
    @include('admin.menus.row', ['menu' => $child, 'depth' => $depth + 1])
@endforeach
