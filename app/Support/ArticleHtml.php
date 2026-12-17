<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Normalises article HTML that was pasted from Word / Google Docs
 * (Summernote "Word like" editor) so it renders on the website exactly
 * the way it looks inside the dashboard editor.
 *
 * What it fixes:
 *  - pt font sizes (11pt, 13pt ...)  -> readable px values
 *  - white-space: pre / pre-wrap     -> normal (no random line breaks)
 *  - font-family: Calibri / Arial    -> removed (site font is used)
 *  - tight line-height: 1.38         -> comfortable 1.8
 *  - text-indent / letter-spacing / mso-* leftovers -> removed
 *  - <h1>..<h6> that wrap paragraphs or lists -> converted to <div>
 *  - images get loading="lazy" / decoding="async"
 */
class ArticleHtml
{
    /** Minimum font size (px) we allow in article bodies. */
    private const MIN_FONT_PX = 16;

    private static array $cache = [];

    public static function normalize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return (string) $html;
        }

        $key = md5($html);
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $doc = new DOMDocument('1.0', 'UTF-8');

        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div data-article-root="1">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementsByTagName('div')->item(0);
        if (!$root) {
            return $html;
        }

        // Snapshot, because we mutate the tree while walking it.
        $elements = [];
        $xpath = new DOMXPath($doc);
        foreach ($xpath->query('.//*', $root) as $node) {
            $elements[] = $node;
        }

        foreach ($elements as $el) {
            if (!$el instanceof DOMElement) {
                continue;
            }
            self::cleanInlineStyle($el);
            self::demoteHeadingWithBlocks($doc, $el);
            if (strtolower($el->nodeName) === 'img') {
                $el->setAttribute('loading', 'lazy');
                $el->setAttribute('decoding', 'async');
            }
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        $out = trim($out);

        if (count(self::$cache) > 50) {
            self::$cache = [];
        }
        self::$cache[$key] = $out;

        return $out;
    }

    private static function cleanInlineStyle(DOMElement $el): void
    {
        $style = $el->getAttribute('style');
        if ($style === '') {
            return;
        }

        $drop = [
            'white-space', 'font-variant', 'font-variant-ligatures',
            'letter-spacing', 'text-indent', 'tab-size', 'font-family',
            'mso-line-height-rule', 'mso-margin-top-alt', 'mso-pagination',
            'word-spacing', 'text-size-adjust',
        ];

        $isHeading = (bool) preg_match('/^h[1-6]$/i', $el->nodeName);

        $out = [];

        foreach (explode(';', $style) as $declaration) {
            if (strpos($declaration, ':') === false) {
                continue;
            }
            [$prop, $value] = array_map('trim', explode(':', $declaration, 2));
            $prop = strtolower($prop);
            $value = trim($value);

            if ($prop === '' || $value === '' || in_array($prop, $drop, true)) {
                continue;
            }
            if (str_starts_with($prop, 'mso-') || str_starts_with($prop, '-webkit-')) {
                continue;
            }
            if ($prop === 'background-color' && in_array(strtolower($value), ['transparent', 'initial', 'inherit'], true)) {
                continue;
            }

            // Word/Docs hanging indents on headings look broken once the
            // text-indent is removed, so drop the padding they come with.
            if ($isHeading && ($prop === 'padding' || str_starts_with($prop, 'padding-'))) {
                continue;
            }
            if ($isHeading && str_starts_with($prop, 'margin-') && in_array($prop, ['margin-left', 'margin-right'], true)) {
                continue;
            }
            if ($isHeading && $prop === 'margin') {
                $parts = preg_split('/\s+/', $value);
                $top = $parts[0] ?? '0';
                $bottom = count($parts) >= 3 ? $parts[2] : (count($parts) === 2 ? $parts[1] : $top);
                $value = $top . ' 0 ' . $bottom . ' 0';
            }

            if ($prop === 'font-size') {
                $value = self::normalizeFontSize($value);
                if ($value === null) {
                    continue;
                }
            }

            if ($prop === 'line-height') {
                $value = self::normalizeLineHeight($value);
                if ($value === null) {
                    continue;
                }
            }

            $out[] = $prop . ': ' . $value;
        }

        if ($out === []) {
            $el->removeAttribute('style');
            return;
        }

        $el->setAttribute('style', implode('; ', $out) . ';');
    }

    private static function normalizeFontSize(string $value): ?string
    {
        $value = strtolower(trim($value));

        // pt -> px (1pt = 1.3333px)
        if (preg_match('/^([0-9.]+)\s*pt$/', $value, $m)) {
            $px = (float) $m[1] * 4 / 3;
        } elseif (preg_match('/^([0-9.]+)\s*(px)?$/', $value, $m)) {
            $px = (float) $m[1];
        } elseif (preg_match('/^([0-9.]+)\s*(rem|em)$/', $value, $m)) {
            $px = (float) $m[1] * 16;
        } else {
            // percentages, keywords ... leave them alone
            return $value;
        }

        $px = (int) round($px);

        if ($px < self::MIN_FONT_PX) {
            $px = self::MIN_FONT_PX;
        }
        if ($px > 34) {
            $px = 34;
        }

        return $px . 'px';
    }

    private static function normalizeLineHeight(string $value): ?string
    {
        $value = trim(strtolower($value));

        if (is_numeric($value)) {
            $lh = (float) $value;
            if ($lh < 1.6) {
                return '1.8';
            }

            return (string) $lh;
        }

        // 110%, 138% ... -> unit less
        if (preg_match('/^([0-9.]+)\s*%$/', $value, $m)) {
            $lh = (float) $m[1] / 100;
            return $lh < 1.6 ? '1.8' : (string) round($lh, 2);
        }

        return null;
    }

    /**
     * <h1><p>..</p></h1> or <h1><ul>..</ul></h1> are Word/Docs artefacts.
     * Turn such headings into plain blocks so the nested content keeps
     * normal body text sizes.
     */
    private static function demoteHeadingWithBlocks(DOMDocument $doc, DOMElement $el): void
    {
        if (!preg_match('/^h[1-6]$/i', $el->nodeName)) {
            return;
        }

        $hasBlock = false;
        foreach ($el->childNodes as $child) {
            if ($child instanceof DOMElement && in_array(strtolower($child->nodeName), ['p', 'ul', 'ol', 'div', 'table', 'blockquote'], true)) {
                $hasBlock = true;
                break;
            }
        }

        // Google Docs exports whole paragraphs as <h1>…</h1>; a real heading
        // is short, so anything long (or empty) becomes a plain block.
        $textLength = mb_strlen(trim(preg_replace('/\s+/u', ' ', $el->textContent)));
        $hasImage = $el->getElementsByTagName('img')->length > 0;
        $tooLong = $textLength > 120;
        $isEmpty = $textLength === 0 && !$hasImage;

        if (!$hasBlock && !$tooLong && !$isEmpty) {
            return;
        }

        $div = $doc->createElement('div');
        foreach (iterator_to_array($el->attributes) as $attr) {
            $div->setAttribute($attr->nodeName, $attr->nodeValue);
        }
        while ($el->firstChild) {
            $div->appendChild($el->firstChild);
        }
        $el->parentNode->replaceChild($div, $el);
    }
}
