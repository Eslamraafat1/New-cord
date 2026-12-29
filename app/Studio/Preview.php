<?php

namespace App\Studio;

/**
 * The page as the studio's visual editor sees it: drafts applied, and every
 * element that holds a text marked so a click can be traced back to it.
 * Only ever served to a signed-in studio user.
 */
final class Preview
{
    public const QUERY = '__studio';

    public static function render(string $html, string $locale, string $path, array $map): string
    {
        $changes = [];
        $anchors = [];
        $texts = [];
        foreach (PageTexts::resolve($html, $locale, $path, $map) as [$segment, $hash, $nth, $value]) {
            [$offset, $size, $encoding, $kind, $text, $anchor] = $segment;
            $id = count($texts);
            if ($value !== null) {
                $changes[] = [$offset, $size, HtmlSegments::encode($value, $encoding)];
            }
            if ($anchor !== null) {
                $anchors[$anchor][] = $id;
            }
            $texts[] = ['id' => $id, 'kind' => $kind, 'hash' => $hash, 'nth' => $nth, 'original' => $text, 'text' => $value ?? $text];
        }
        foreach ($anchors as $anchor => $ids) {
            $changes[] = [$anchor, 0, ' data-studio="' . implode(' ', $ids) . '"'];
        }
        usort($changes, fn ($a, $b) => $a[0] <=> $b[0]);
        $html = PageTexts::splice($html, $changes);

        $data = json_encode(
            ['path' => TextKey::path($path), 'locale' => $locale, 'texts' => $texts],
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE
        );
        $data = '<script type="application/json" id="studio-data">' . $data . '</script>';
        $end = strripos($html, '</body>');
        $html = $end === false ? $html . $data : substr_replace($html, $data, $end, 0);

        if (preg_match('/<head\b[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE)) {
            $script = '<script>' . file_get_contents(resource_path('studio/preview.js')) . '</script>';
            $html = substr_replace($html, $script, $m[0][1] + strlen($m[0][0]), 0);
        }

        return $html;
    }
}
