<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleTranslateService
{
    public function translate(string $text, string $source = 'id', string $target = 'ja'): string
    {
        $text = trim($text);

        if ($text === '') {
            return '';
        }

        $key = config('services.google.translate_key');

        if (is_string($key) && $key !== '') {
            return $this->official($text, $source, $target, $key);
        }

        return $this->publicEndpoint($text, $source, $target);
    }

    private function official(string $text, string $source, string $target, string $key): string
    {
        $response = Http::timeout(20)
            ->acceptJson()
            ->post('https://translation.googleapis.com/language/translate/v2?key='.$key, [
                'q' => $text,
                'source' => $source,
                'target' => $target,
                'format' => 'text',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Google Translate menolak permintaan.');
        }

        $translated = $response->json('data.translations.0.translatedText');

        if (! is_string($translated) || $translated === '') {
            throw new RuntimeException('Google Translate tidak mengembalikan teks.');
        }

        return html_entity_decode($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    private function publicEndpoint(string $text, string $source, string $target): string
    {
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'application/json',
        ];

        $clients = Http::timeout(20)
            ->withHeaders($headers)
            ->get('https://clients5.google.com/translate_a/t', [
                'client' => 'dict-chrome-ex',
                'sl' => $source,
                'tl' => $target,
                'q' => $text,
            ]);

        $translated = $clients->successful() ? $this->readPublicBody($clients->json()) : '';

        if ($translated === '') {
            $fallback = Http::timeout(20)
                ->withHeaders($headers)
                ->get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => $source,
                    'tl' => $target,
                    'dt' => 't',
                    'q' => $text,
                ]);

            $translated = $fallback->successful() ? $this->readPublicBody($fallback->json()) : '';
        }

        if ($translated === '') {
            throw new RuntimeException('Google Translate sedang tidak bisa dihubungi.');
        }

        return $translated;
    }

    private function readPublicBody(mixed $json): string
    {
        if (is_array($json) && isset($json[0]) && is_string($json[0])) {
            return $json[0];
        }

        if (! is_array($json) || ! isset($json[0]) || ! is_array($json[0])) {
            return '';
        }

        $translated = '';

        foreach ($json[0] as $chunk) {
            if (is_array($chunk) && isset($chunk[0]) && is_string($chunk[0])) {
                $translated .= $chunk[0];
            }
        }

        return $translated;
    }
}
