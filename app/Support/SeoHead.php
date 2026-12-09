<?php

namespace App\Support;

use App\Models\SeoSetting;

class SeoHead
{
    public static function apply(string $html, ?string $pageTitle = null): string
    {
        $seo = SeoSetting::cached();
        $documentTitle = filled($pageTitle) ? $pageTitle.' | '.$seo->site_name : $seo->title;

        $html = preg_replace(
            '/<title\b[^>]*>.*?<\/title>/is',
            '<title>'.self::text($documentTitle).'</title>',
            $html,
            1,
        ) ?? $html;

        $titles = json_encode(['id' => $documentTitle, 'ja' => $documentTitle], JSON_UNESCAPED_UNICODE);
        $html = preg_replace('/var TITLES=\{.*?\};/s', 'var TITLES='.$titles.';', $html, 1) ?? $html;

        $html = self::meta($html, 'name', 'description', $seo->description);
        $html = self::meta($html, 'name', 'keywords', $seo->keywords);
        $html = self::meta($html, 'property', 'og:locale', 'id_ID');
        $html = self::meta($html, 'property', 'og:type', 'website');
        $html = self::meta($html, 'property', 'og:site_name', $seo->site_name);
        $html = self::meta($html, 'property', 'og:title', $documentTitle);
        $html = self::meta($html, 'property', 'og:description', $seo->description);
        $html = self::meta($html, 'name', 'twitter:card', 'summary');
        $html = self::meta($html, 'name', 'twitter:title', $documentTitle);
        $html = self::meta($html, 'name', 'twitter:description', $seo->description);

        return $html;
    }

    private static function meta(string $html, string $attribute, string $key, ?string $content): string
    {
        $pattern = '/<meta\s+'.preg_quote($attribute, '/').'="'.preg_quote($key, '/').'"[^>]*>/i';

        if (blank($content)) {
            return preg_replace($pattern, '', $html, 1) ?? $html;
        }

        $tag = '<meta '.$attribute.'="'.self::text($key).'" content="'.self::text($content).'">';

        if (preg_match($pattern, $html)) {
            return preg_replace($pattern, $tag, $html, 1) ?? $html;
        }

        return preg_replace('/<\/head>/i', $tag."\n</head>", $html, 1) ?? $html;
    }

    private static function text(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
