@php
    $fieldId = $idPrefix;
    $isArea = $textarea ?? false;
@endphp
<div class="grid gap-4 md:grid-cols-2">
    <label class="block">
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }} (Indonesia)</span>
        @if ($isArea)
            <textarea id="{{ $fieldId }}-id" name="{{ $nameId }}" rows="{{ $rows ?? 5 }}"
                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">{{ $valueId }}</textarea>
        @else
            <input id="{{ $fieldId }}-id" type="text" name="{{ $nameId }}" value="{{ $valueId }}"
                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
        @endif
    </label>
    <div>
        <div class="mb-1 flex items-center justify-between gap-2">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }} (Jepang)</span>
            <button type="button" data-translate data-from="{{ $fieldId }}-id" data-to="{{ $fieldId }}-ja"
                class="rounded border border-blue-200 px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50 dark:border-blue-800 dark:text-blue-300 dark:hover:bg-blue-950">
                Generate Google Translate
            </button>
        </div>
        @if ($isArea)
            <textarea id="{{ $fieldId }}-ja" name="{{ $nameJa }}" rows="{{ $rows ?? 5 }}"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">{{ $valueJa }}</textarea>
        @else
            <input id="{{ $fieldId }}-ja" type="text" name="{{ $nameJa }}" value="{{ $valueJa }}"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
        @endif
    </div>
</div>
