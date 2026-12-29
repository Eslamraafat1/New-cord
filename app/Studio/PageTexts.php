<?php

namespace App\Studio;

/** Applies edits to a rendered page. */
final class PageTexts
{
    public static function apply(string $html, string $locale, string $path, array $map): string
    {
        if ($map === []) {
            return $html;
        }

        $changes = [];
        foreach (self::resolve($html, $locale, $path, $map) as [$segment, , , $value]) {
            if ($value !== null) {
                $changes[] = [$segment[0], $segment[1], HtmlSegments::encode($value, $segment[2])];
            }
        }

        return self::splice($html, $changes);
    }

    /** @return iterable<array{array, string, int, ?string}> [segment, hash, nth, edited value] */
    public static function resolve(string $html, string $locale, string $path, array $map): iterable
    {
        $page = TextKey::pathHash($path);
        $seen = [];
        foreach (HtmlSegments::find($html) as $segment) {
            $text = $segment[4];
            $hash = TextKey::hash($text);
            $nth = $seen[$hash] = ($seen[$hash] ?? 0) + 1;
            $value = self::lookup($map, $locale, $hash, $page, $nth);
            if ($value === null) {
                $pattern = TextKey::pattern($text);
                if ($pattern !== $text) {
                    $value = self::lookup($map, $locale, TextKey::hash($pattern), $page, $nth);
                    $value = $value === null ? null : TextKey::fill($value, $text);
                }
            }
            yield [$segment, $hash, $nth, $value];
        }
    }

    /** @param array<int, array{int, int, string}> $changes [offset, length, replacement], in page order */
    public static function splice(string $html, array $changes): string
    {
        $out = '';
        $cursor = 0;
        foreach ($changes as [$offset, $size, $replacement]) {
            $out .= substr($html, $cursor, $offset - $cursor) . $replacement;
            $cursor = $offset + $size;
        }

        return $cursor === 0 ? $html : $out . substr($html, $cursor);
    }

    /** Most specific edit wins: this occurrence, then this page, then everywhere. */
    private static function lookup(array $map, string $locale, string $hash, string $page, int $nth): ?string
    {
        return $map["$locale|$hash|$page|$nth"] ?? $map["$locale|$hash|$page|0"] ?? $map["$locale|$hash|*|0"] ?? null;
    }
}
