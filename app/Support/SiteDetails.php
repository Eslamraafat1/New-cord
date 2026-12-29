<?php

namespace App\Support;

use App\Models\PageSetting;

/** Dashboard fields the site's own pages do not read: site name, footer text and the canonical link of four pages. */
class SiteDetails
{
    /** Path of the page => its row in "Canonical links" */
    public const CANONICAL = ['news' => 'news', 'marketing_news' => 'marketingnews', 'packages' => 'packages', 'privacy-policy' => 'privacy-policy'];

    public static function apply(string $html, string $path, string $locale, array $settings): string
    {
        $html = self::name($html, $locale, (array) ($settings['website_name'] ?? []));
        $html = self::footer($html, (array) ($settings['footer_text'] ?? []));

        return self::canonical($html, trim(rawurldecode($path), '/'), $locale);
    }

    /** The footer text written in the site, until another is saved from the dashboard. */
    public static function footerText(string $side): string
    {
        preg_match_all(self::paragraphs($side), file_get_contents(resource_path('views/frontend/partials/site-footer.blade.php')), $m);

        return implode("\n", array_map(fn ($text) => "<p>$text</p>", $m[1]));
    }

    private static function paragraphs(string $side): string
    {
        return '~<p class="show-' . $side . '"[^>]*>(.*?)</p>~s';
    }

    private static function footer(string $html, array $texts): string
    {
        $start = strpos($html, '<section class="agency-footer__brand">');
        if ($start === false || ! ($end = strpos($html, '</section>', $start))) {
            return $html;
        }
        $part = substr($html, $start, $end - $start);
        foreach ($texts as $side => $text) {
            if (trim((string) $text) === '' || ! in_array($side, ['en', 'ar'], true) || self::same($text, self::footerText($side))) {
                continue;
            }
            $open = '<p class="show-' . $side . '"' . ($side === 'ar' ? ' dir="RTL"' : '');
            $new = preg_match('~^\s*(<p\b[^>]*>((?!</?(p|div|ul|ol|h\d|table)\b).)*</p>\s*)+$~is', $text)
                ? preg_replace('~<p\b(?:\s+(?:class|dir)="[^"]*")*~i', $open, $text)
                : str_replace('<p', '<div', $open) . '>' . $text . '</div>';
            $first = true;
            $part = preg_replace_callback(self::paragraphs($side), function () use (&$first, $new) {
                $out = $first ? $new : '';
                $first = false;

                return $out;
            }, $part);
        }

        return substr_replace($html, $part, $start, $end - $start);
    }

    private static function name(string $html, string $locale, array $names): string
    {
        $written = 'Cord Digital';
        $name = trim((string) ($names[$locale] ?? ''));
        if ($name !== '' && strcasecmp($name, $written) !== 0) {
            $html = str_replace('<meta property="og:site_name" content="' . $written . '">', '<meta property="og:site_name" content="' . e($name) . '">', $html);
        }
        $company = trim((string) ($names['en'] ?? ''));
        if ($company !== '' && strcasecmp($company, $written) !== 0) {
            $html = str_replace('#organization","name":"' . $written . '"', '#organization","name":' . json_encode($company, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG), $html);
        }

        return $html;
    }

    private static function canonical(string $html, string $path, string $locale): string
    {
        $row = self::CANONICAL[$locale === 'ar' ? preg_replace('~^ar/~', '', $path) : $path] ?? null;
        if ($row === null || request()->query('page') > 1) {
            return $html;
        }
        $url = trim((string) PageSetting::where('page_name', $row)->value("canonical_url_$locale"));
        // The page already points to itself.
        if ($url === '' || rtrim($url, '/') === "https://corddigital.com/$path") {
            return $html;
        }

        return preg_replace_callback('~<link rel="canonical" href="[^"]*">~', fn () => '<link rel="canonical" href="' . e($url) . '">', $html, 1);
    }

    private static function same(string $a, string $b): bool
    {
        $plain = fn ($text) => preg_replace('~[\s\x{00a0}]+~u', '', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $plain($a) === $plain($b);
    }
}
