<?php

namespace App\Support;

/**
 * Social accounts. The site's own pages know eight of them, each in its own setting. Accounts beyond
 * those are kept in the "social_extra" setting and added to the finished page; an emptied one of the
 * eight is taken out of the footer. With nothing added or emptied, the page is returned as it was.
 */
class SocialLinks
{
    /** The eight the site's pages know. */
    public const OWN = ['facebook', 'instagram', 'twitter', 'linkedin', 'youtube', 'tiktok', 'pinterest', 'behance'];

    /** key => [name, icon on the site, icon in the dashboard, colour] */
    public const NETWORKS = [
        'facebook' => ['Facebook', 'fab fa-facebook-f', 'facebook', '#1877f2'],
        'instagram' => ['Instagram', 'fab fa-instagram', 'instagram', '#c4326b'],
        'twitter' => ['X (Twitter)', 'fab fa-x-twitter', '', '#0f1419'],
        'linkedin' => ['LinkedIn', 'fab fa-linkedin-in', 'linkedin', '#0a66c2'],
        'youtube' => ['YouTube', 'fab fa-youtube', 'youtube-play', '#e00000'],
        'tiktok' => ['TikTok', 'fab fa-tiktok', '', '#0f1419'],
        'pinterest' => ['Pinterest', 'fab fa-pinterest', 'pinterest-p', '#bd081c'],
        'behance' => ['Behance', 'fab fa-behance', 'behance', '#0057ff'],
        'whatsapp' => ['WhatsApp', 'fab fa-whatsapp', 'whatsapp', '#128c4a'],
        'telegram' => ['Telegram', 'fab fa-telegram', 'telegram', '#1f7fb8'],
        'snapchat' => ['Snapchat', 'fab fa-snapchat', 'snapchat-ghost', '#7a7400'],
        'threads' => ['Threads', 'fab fa-threads', 'at', '#0f1419'],
        'soundcloud' => ['SoundCloud', 'fab fa-soundcloud', 'soundcloud', '#c74300'],
        'spotify' => ['Spotify', 'fab fa-spotify', 'spotify', '#14833b'],
        'vimeo' => ['Vimeo', 'fab fa-vimeo-v', 'vimeo', '#0f7ba6'],
        'dribbble' => ['Dribbble', 'fab fa-dribbble', 'dribbble', '#c32361'],
        'medium' => ['Medium', 'fab fa-medium', 'medium', '#0f1419'],
        'google' => ['Google', 'fab fa-google', 'google', '#2f6fdb'],
        'other' => ['Another link', 'fas fa-globe', 'globe', '#566773'],
    ];

    /** Rows from the settings form, ready to store: known network, a real web address, no empty rows. */
    public static function clean(array $rows): array
    {
        $links = [];
        foreach ($rows as $row) {
            $network = is_array($row) ? ($row['network'] ?? '') : '';
            $url = is_array($row) && is_string($row['url'] ?? null) ? trim($row['url']) : '';
            if (! isset(self::NETWORKS[$network]) || $url === '') {
                continue;
            }
            $url = preg_match('~^https?://~i', $url) ? $url : 'https://' . ltrim($url, '/');
            if (preg_match('~^https?://[^\s"<>:/]+\.[^\s"<>]+$~iu', $url)) {
                $name = is_string($row['name'] ?? null) ? mb_substr(trim($row['name']), 0, 60) : '';
                $links[] = ['network' => $network, 'url' => $url, 'name' => $network === 'other' ? $name : ''];
            }
        }

        return $links;
    }

    public static function name(array $link): string
    {
        return ($link['name'] ?? '') ?: self::NETWORKS[$link['network']][0];
    }

    public static function apply(string $html, array $settings): string
    {
        $extra = self::clean((array) ($settings['social_extra'] ?? []));
        $gone = array_filter(self::OWN, fn ($key) => array_key_exists($key, $settings) && trim((string) $settings[$key]) === '');
        if (! $extra && ! $gone) {
            return $html;
        }

        // Footer of every page
        $out = preg_replace_callback('~(<div class="agency-footer__socials"[^>]*>)(.*?)(\s*</div>)~s', function ($m) use ($extra) {
            $links = preg_replace('~\s*<a\b[^>]*\shref="-?"[^>]*>.*?</a>~s', '', $m[2]);
            foreach ($extra as $link) {
                $links .= "\n                " . self::anchor($link, 'rel="nofollow" target="_blank"');
            }

            return $m[1] . $links . $m[3];
        }, $html) ?? $html;
        if (! $extra) {
            return $out;
        }

        // Contact page; its card is not there when all eight are empty
        if (str_contains($out, 'cf-card--messenger') && ! str_contains($out, '<ul class="cf-socials">')) {
            $label = app()->getLocale() === 'ar' ? 'تابعنا' : 'Follow the studio';
            $card = "\n" . '<div class="cf-card cf-card--social"><span class="cf-card__label">' . $label . '</span><ul class="cf-socials"></ul></div>';
            $out = preg_replace('~<a class="cf-card cf-card--messenger".*?</a>~s', '$0' . $card, $out, 1) ?? $out;
        }
        $out = preg_replace_callback('~(<ul class="cf-socials">.*?)(\s*</ul>)~s', function ($m) use ($extra) {
            $items = array_map(fn ($link) => "\n<li>" . self::anchor($link, 'target="_blank" rel="noopener noreferrer nofollow"') . '</li>', $extra);

            return $m[1] . implode('', $items) . $m[2];
        }, $out) ?? $out;

        // What search engines read about the company
        return preg_replace_callback('~"sameAs":\[([^\]]*)\]~', function ($m) use ($extra) {
            $urls = array_map(fn ($link) => json_encode($link['url'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), $extra);

            return '"sameAs":[' . implode(',', array_filter([$m[1], ...$urls])) . ']';
        }, $out, 1) ?? $out;
    }

    private static function anchor(array $link, string $attributes): string
    {
        return '<a ' . $attributes . ' href="' . e($link['url']) . '" aria-label="' . e(self::name($link)) . '"><i class="' . self::NETWORKS[$link['network']][1] . '" aria-hidden="true"></i></a>';
    }
}
