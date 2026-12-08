<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleTranslateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TranslateController extends Controller
{
    public function __invoke(Request $request, GoogleTranslateService $translator): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:8000'],
            'source' => ['nullable', 'in:id,ja'],
            'target' => ['nullable', 'in:id,ja'],
        ]);

        try {
            $translation = $translator->translate(
                $validated['text'],
                $validated['source'] ?? 'id',
                $validated['target'] ?? 'ja',
            );
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['translation' => $translation]);
    }
}
