<?php

namespace App\Studio;

/**
 * Finds the human-readable texts in a rendered page by byte offset.
 *
 * The page is never parsed into a DOM and written back out, so everything that
 * is not explicitly replaced stays exactly as Blade rendered it.
 *
 * A segment is [offset, length, encoding, kind, text, anchor]; encoding is
 * text|attr|json, text is decoded and normalized, and anchor is the offset just
 * after the tag name of the element that holds it (null for JSON).
 */
final class HtmlSegments
{
    private const ATTRIBUTES = '/^(?:alt|title|placeholder|label|aria-(?:label|description|roledescription|valuetext)'
        . '|data-(?:afternoon|busy|cc-name|city|copied|copy|dock-label|done|empty|evening|inside|label(?:-[a-z]+)?|less|more'
        . '|morning|pd-title|pd-type|readout|text|title|tpl|try))$/';

    private const META = '/^(?:title|description|keywords|author|application-name|apple-mobile-web-app-title'
        . '|og:(?:title|description|site_name|image:alt)|twitter:(?:title|description|image:alt))$/i';

    /** JSON-LD keys that hold identifiers rather than wording. */
    private const JSON_SKIP = '/^(?:@.*|url|sameAs|image|logo|contentUrl|embedUrl|thumbnailUrl|inLanguage|item|target'
        . '|date.*|uploadDate|foundingDate|priceCurrency|availability|query-input)$/';

    private const VOID = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'source', 'track', 'wbr'];

    /** Elements whose closing tag may be omitted before a sibling of the same name. */
    private const IMPLIED_END = ['p', 'li', 'option', 'tr', 'td', 'th', 'dt', 'dd'];

    public static function find(string $html): array
    {
        $segments = [];
        $length = strlen($html);
        $pos = 0;
        $tag = 'body';
        $stack = [];

        while ($pos < $length) {
            $open = strpos($html, '<', $pos);
            // A "<" that does not start markup is ordinary text.
            while ($open !== false && ! preg_match('/\G<[a-zA-Z\/!?]/', $html, $x, 0, $open)) {
                $open = strpos($html, '<', $open + 1);
            }
            $end = $open === false ? $length : $open;
            if ($end > $pos) {
                self::add($segments, $html, $pos, $end - $pos, 'text', 'text:' . $tag, end($stack)[1] ?? null);
            }
            if ($open === false) {
                break;
            }

            if (substr_compare($html, '<!--', $open, 4) === 0) {
                $close = strpos($html, '-->', $open + 4);
                $pos = $close === false ? $length : $close + 3;
                continue;
            }

            if (! preg_match('/\G<(\/?)([a-zA-Z][^\s\/>]*)((?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+)>/', $html, $m, PREG_OFFSET_CAPTURE, $open)) {
                $close = strpos($html, '>', $open);
                $pos = $close === false ? $length : $close + 1;
                continue;
            }

            $pos = $open + strlen($m[0][0]);
            $name = strtolower($m[2][0]);
            if ($m[1][0] === '/') {
                for ($i = count($stack) - 1; $i >= 0; $i--) {
                    if ($stack[$i][0] === $name) {
                        array_splice($stack, $i);
                        break;
                    }
                }
                continue;
            }
            $tag = substr($name, 0, 40);
            $attributes = self::attributes($m[3][0], $m[3][1]);
            self::addAttributes($segments, $html, $name, $attributes, $m[3][1]);

            if (in_array($name, ['script', 'style', 'textarea'], true)) {
                $close = stripos($html, '</' . $name, $pos);
                $close = $close === false ? $length : $close;
                if ($name === 'script' && stripos($attributes['type'][2] ?? '', 'ld+json') !== false) {
                    self::addJson($segments, $html, $pos, $close);
                }
                $pos = $close;
            }
            if (! in_array($name, self::VOID, true) && ! str_ends_with($m[3][0], '/')) {
                if (in_array($name, self::IMPLIED_END, true) && (end($stack)[0] ?? null) === $name) {
                    array_pop($stack);
                }
                $stack[] = [$name, $m[3][1]];
            }
        }

        return $segments;
    }

    /** @return array<string, array{int, int, string}> name => [offset, length, raw value] */
    private static function attributes(string $source, int $base): array
    {
        $found = [];
        preg_match_all('/([^\s=\/"\'>]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/', $source, $all, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($all as $a) {
            $value = isset($a[3]) && $a[3][1] >= 0 ? $a[3] : $a[2];
            $found[strtolower($a[1][0])] ??= [$base + $value[1], strlen($value[0]), $value[0]];
        }

        return $found;
    }

    private static function addAttributes(array &$segments, string $html, string $tag, array $attributes, int $anchor): void
    {
        foreach ($attributes as $name => [$offset, $size]) {
            $wanted = preg_match(self::ATTRIBUTES, $name)
                || ($name === 'content' && $tag === 'meta'
                    && preg_match(self::META, $attributes['name'][2] ?? $attributes['property'][2] ?? ''))
                || ($name === 'value' && $tag === 'input'
                    && preg_match('/^(?:submit|button|reset)$/i', $attributes['type'][2] ?? ''));
            if ($wanted) {
                $label = $tag === 'meta' ? ($attributes['name'][2] ?? $attributes['property'][2]) : $name;
                self::add($segments, $html, $offset, $size, 'attr', 'attr:' . strtolower(substr($label, 0, 40)), $anchor);
            }
        }
    }

    private static function addJson(array &$segments, string $html, int $from, int $to): void
    {
        $json = substr($html, $from, $to - $from);
        $key = '';
        preg_match_all('/"((?:[^"\\\\]++|\\\\.)*+)"(\s*:)?/s', $json, $all, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($all as $s) {
            if (isset($s[2])) {
                $key = $s[1][0];
            } elseif (! preg_match(self::JSON_SKIP, $key)) {
                self::add($segments, $html, $from + $s[1][1], strlen($s[1][0]), 'json', 'json:' . substr($key, 0, 40));
            }
        }
    }

    private static function add(array &$segments, string $html, int $offset, int $size, string $encoding, string $kind, ?int $anchor = null): void
    {
        $raw = substr($html, $offset, $size);
        if ($encoding === 'json') {
            $decoded = json_decode('"' . $raw . '"');
            if (! is_string($decoded)) {
                return;
            }
        } else {
            // Leave surrounding whitespace out of the segment so it is preserved.
            $size = strlen(rtrim($raw));
            $lead = strlen($raw) - strlen(ltrim($raw));
            if ($size <= $lead) {
                return;
            }
            $offset += $lead;
            $size -= $lead;
            $decoded = html_entity_decode(substr($raw, $lead, $size), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $text = TextKey::normalize($decoded);
        // Bare links and pure punctuation are not texts.
        if ($text === '' || ! preg_match('/[\p{L}\p{N}]/u', $text) || preg_match('~^(?:https?:)?//\S+$~i', $text)) {
            return;
        }
        $segments[] = [$offset, $size, $encoding, $kind, $text, $anchor];
    }

    /** Escapes a plain-text replacement for the place it is going into. */
    public static function encode(string $value, string $encoding): string
    {
        return match ($encoding) {
            'json' => substr(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR), 1, -1),
            'attr' => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            default => htmlspecialchars($value, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        };
    }
}
