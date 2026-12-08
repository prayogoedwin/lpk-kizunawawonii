<?php

namespace App\Support;

class BilingualMarkup
{
    public static function html(?string $indonesian, ?string $japanese): string
    {
        $idBlocks = self::blocks($indonesian);
        $jaBlocks = self::blocks($japanese);
        $count = max(count($idBlocks), count($jaBlocks));
        $html = '';

        for ($i = 0; $i < $count; $i++) {
            $id = $idBlocks[$i] ?? ['type' => 'p', 'lines' => []];
            $ja = $jaBlocks[$i] ?? ['type' => 'p', 'lines' => []];
            $type = $id['lines'] !== [] ? $id['type'] : $ja['type'];

            if ($type === 'h3') {
                $html .= '<h3>'.self::pair($id['lines'][0] ?? '', $ja['lines'][0] ?? '').'</h3>';

                continue;
            }

            if ($type === 'ul' || $type === 'ol') {
                $items = max(count($id['lines']), count($ja['lines']));
                $html .= $type === 'ol' ? '<ol>' : '<ul>';

                for ($n = 0; $n < $items; $n++) {
                    $html .= '<li>'.self::pair($id['lines'][$n] ?? '', $ja['lines'][$n] ?? '').'</li>';
                }

                $html .= $type === 'ol' ? '</ol>' : '</ul>';

                continue;
            }

            $html .= '<p>'.self::pair(implode(' ', $id['lines']), implode(' ', $ja['lines'])).'</p>';
        }

        return $html;
    }

    public static function pair(?string $indonesian, ?string $japanese): string
    {
        return '<span class="t" lang="id">'.self::inline($indonesian).'</span><span class="t" lang="ja">'.self::inline($japanese).'</span>';
    }

    public static function replaceDiv(string $html, string $open, string $replacement): string
    {
        $start = strpos($html, $open);

        if ($start === false) {
            return $html;
        }

        $cursor = $start + strlen($open);
        $depth = 1;
        $length = strlen($html);

        while ($cursor < $length && $depth > 0) {
            $nextOpen = strpos($html, '<div', $cursor);
            $nextClose = strpos($html, '</div>', $cursor);

            if ($nextClose === false) {
                return $html;
            }

            if ($nextOpen !== false && $nextOpen < $nextClose) {
                $depth++;
                $cursor = $nextOpen + 4;

                continue;
            }

            $depth--;
            $cursor = $nextClose + 6;
        }

        return substr($html, 0, $start).$replacement.substr($html, $cursor);
    }

    /**
     * @return list<array{type: string, lines: list<string>}>
     */
    private static function blocks(?string $text): array
    {
        $text = trim(str_replace("\r\n", "\n", (string) $text));

        if ($text === '') {
            return [];
        }

        $blocks = [];

        foreach (preg_split("/\n\s*\n/", $text) ?: [] as $chunk) {
            $lines = array_values(array_filter(array_map(trim(...), explode("\n", $chunk)), fn (string $line) => $line !== ''));

            if ($lines === []) {
                continue;
            }

            if (count($lines) === 1 && str_starts_with($lines[0], '# ')) {
                $blocks[] = ['type' => 'h3', 'lines' => [substr($lines[0], 2)]];

                continue;
            }

            if (collect($lines)->every(fn (string $line) => str_starts_with($line, '- '))) {
                $blocks[] = ['type' => 'ul', 'lines' => array_map(fn (string $line) => substr($line, 2), $lines)];

                continue;
            }

            if (collect($lines)->every(fn (string $line) => preg_match('/^\d+\.\s+/', $line) === 1)) {
                $blocks[] = ['type' => 'ol', 'lines' => array_map(fn (string $line) => (string) preg_replace('/^\d+\.\s+/', '', $line), $lines)];

                continue;
            }

            $blocks[] = ['type' => 'p', 'lines' => [implode(' ', $lines)]];
        }

        return $blocks;
    }

    private static function inline(?string $text): string
    {
        $safe = strip_tags((string) $text, '<b>');
        $safe = (string) preg_replace('/<b\b[^>]*>/i', '<b>', $safe);
        $marked = str_replace(['<b>', '</b>'], ["\x1e", "\x1f"], $safe);

        return str_replace(["\x1e", "\x1f"], ['<b>', '</b>'], e($marked));
    }
}
