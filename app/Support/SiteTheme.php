<?php

namespace App\Support;

/** Colours and fonts. The site's own style files stay as they are; a copy with the chosen ones is served instead. */
class SiteTheme
{
    /** key => [English label, Arabic label, shades that go together (the first is the one shown)] */
    public const COLORS = [
        'accent' => ['Main colour: buttons and links', 'اللون الأساسي: الزراير واللينكات', ['c3622a']],
        'light' => ['Light accent, on dark areas', 'الفاتح منه فوق الأماكن الغامقة', ['f0a46c', 'f0ae80', 'ffb077']],
        'navy' => ['Dark areas and headings', 'الأماكن الغامقة والعناوين', ['062842']],
        'deep' => ['Darkest areas: footer and top bar', 'الأغمق: الفوتر والشريط اللي فوق', ['041b2d', '031a2b']],
        'blue' => ['Blue inside dark areas', 'الأزرق جوه الأماكن الغامقة', ['12435b']],
        'paper' => ['Page background', 'خلفية الصفحات', ['f3f1ed']],
    ];

    /** key => [English label, Arabic label, font in the style files, side] */
    public const FONTS = [
        'display_en' => ['Headings in English', 'العناوين بالإنجليزي', 'Bricolage Grotesque', 'en'],
        'body_en' => ['Text in English', 'الكلام بالإنجليزي', 'Inter', 'en'],
        'display_ar' => ['Headings in Arabic', 'العناوين بالعربي', 'Alexandria', 'ar'],
        'body_ar' => ['Text in Arabic', 'الكلام بالعربي', 'IBM Plex Sans Arabic', 'ar'],
    ];

    /** Fonts to choose from, all with regular and bold on Google Fonts */
    public const CHOICES = [
        'en' => ['Poppins', 'Montserrat', 'Manrope', 'DM Sans', 'Outfit', 'Plus Jakarta Sans', 'Sora', 'Space Grotesk', 'Work Sans', 'Playfair Display'],
        'ar' => ['Cairo', 'Tajawal', 'Almarai', 'Readex Pro', 'Noto Kufi Arabic', 'Noto Sans Arabic', 'El Messiri', 'Changa', 'Rubik', 'Amiri'],
    ];

    /** Rows of the form => only what differs */
    public static function clean(array $colors, array $fonts): array
    {
        $theme = [];
        foreach (self::COLORS as $key => [, , $shades]) {
            $color = strtolower(ltrim((string) ($colors[$key] ?? ''), '#'));
            if (preg_match('~^[0-9a-f]{6}$~', $color) && $color !== $shades[0]) {
                $theme['colors'][$key] = $color;
            }
        }
        foreach (self::FONTS as $key => [, , , $side]) {
            if (in_array($fonts[$key] ?? '', self::CHOICES[$side], true)) {
                $theme['fonts'][$key] = $fonts[$key];
            }
        }

        return $theme;
    }

    public static function apply(string $html, array $theme): string
    {
        if (! $theme) {
            return $html;
        }
        $base = '/themed/' . self::version($theme);
        $html = preg_replace('~(?<=[a-z0-9])(/)(assets/frontend/css/[\w.-]+\.css|build/assets/[\w-]+\.css)~i', "$base/$2", $html) ?? $html;
        // The night theme builds its addresses from this one.
        $html = preg_replace_callback('~(base = ")([^"]*?)\\\\/assets\\\\/frontend\\\\/css"~', fn ($m) => $m[1] . $m[2] . str_replace('/', '\\/', "$base/assets/frontend/css") . '"', $html, 1) ?? $html;
        $html = self::colors($html, $theme);
        $fonts = array_unique($theme['fonts'] ?? []);
        if ($fonts) {
            $families = implode('&amp;', array_map(fn ($font) => 'family=' . str_replace(' ', '+', $font) . ':wght@400;700', $fonts));
            $html = preg_replace('~</head>~', '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?' . $families . '&amp;display=swap">' . "\n</head>", $html, 1) ?? $html;
        }

        return $html;
    }

    public static function version(array $theme): string
    {
        return substr(md5(json_encode($theme)), 0, 10);
    }

    /** One of the site's style files in the chosen colours and fonts; null when there is no such file. */
    public static function sheet(string $file, array $theme): ?string
    {
        $path = public_path($file);
        if (! preg_match('~^(assets/frontend/css/[\w.-]+|build/assets/[\w-]+)\.css$~', $file) || ! is_file($path)) {
            return null;
        }
        $css = self::colors(file_get_contents($path), $theme);
        $folder = dirname($file);
        // Quoted addresses are taken whole: a drawing written inside one may hold url() of its own.
        $css = preg_replace_callback('~url\(\s*(?:"([^"]*)"|\'([^\']*)\'|([^"\')\s]+))\s*\)~i', function ($m) use ($folder) {
            $url = end($m);

            return preg_match('~^([a-z][a-z+.-]*:|/|#|%23)~i', $url) || $url === '' ? $m[0] : 'url("' . asset("$folder/$url") . '")';
        }, $css) ?? $css;
        if (basename($file) !== 'cord-fonts.css') {
            foreach ($theme['fonts'] ?? [] as $key => $font) {
                $css = preg_replace('~(["\'])' . preg_quote(self::FONTS[$key][2], '~') . '\1~', "$1$font$1,$0", $css) ?? $css;
            }
        }

        return $css;
    }

    private static function colors(string $text, array $theme): string
    {
        foreach ($theme['colors'] ?? [] as $key => $new) {
            [$r, $g, $b] = array_map('hexdec', str_split($new, 2));
            foreach (self::COLORS[$key][2] as $old) {
                [$or, $og, $ob] = array_map('hexdec', str_split($old, 2));
                $text = preg_replace("~(?<=#|%23)$old(?=(?:[0-9a-f]{2})?(?![0-9a-z]))~i", $new, $text) ?? $text;
                $text = preg_replace("~(rgba?\\(\\s*)$or(\\s*,\\s*|\\s+)$og(\\s*,\\s*|\\s+)$ob(?!\\d)~i", "\${1}$r\${2}$g\${3}$b", $text) ?? $text;
            }
        }

        return $text;
    }
}
