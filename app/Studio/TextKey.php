<?php

namespace App\Studio;

/** Turns a rendered text into a stable key, ignoring entity encoding and whitespace. */
final class TextKey
{
    public static function normalize(string $decoded): string
    {
        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $decoded) ?? '');
    }

    public static function hash(string $normalized): string
    {
        return sha1($normalized);
    }

    /** "147 ARTICLES" => "{1} ARTICLES", so an edit survives a changing number. */
    public static function pattern(string $normalized): string
    {
        $i = 0;

        return preg_replace_callback('/\d+/', function () use (&$i) {
            return '{' . ++$i . '}';
        }, $normalized);
    }

    /** Puts the numbers currently on the page back into an edited pattern. */
    public static function fill(string $value, string $normalized): string
    {
        preg_match_all('/\d+/', $normalized, $m);

        return preg_replace_callback('/\{(\d+)\}/', fn ($p) => $m[0][$p[1] - 1] ?? $p[0], $value);
    }

    public static function path(string $path): string
    {
        return trim(rawurldecode($path), '/');
    }

    public static function pathHash(string $path): string
    {
        return sha1(self::path($path));
    }
}
