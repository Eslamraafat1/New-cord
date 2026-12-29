<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Readable one-line preview of a formatted (HTML) field, for dashboard tables. */
class PlainText
{
    public static function preview(?string $html, int $limit = 50): string
    {
        $text = strip_tags(str_replace('<', ' <', (string) $html));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text) ?? $text), $limit);
    }
}
