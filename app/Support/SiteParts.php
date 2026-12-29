<?php

namespace App\Support;

use Illuminate\Support\Facades\View;

/**
 * What the site's files hold in fixed form: links, a few pictures, messages, the search box, the game, the
 * menu, the colours. The setting "site_parts" keeps only what was changed; the rest stays as the files have it.
 */
class SiteParts
{
    public const KEY = 'site_parts';

    /** The tab icon the site shows, and the picture that was in the settings without ever being used. */
    public const TAB_ICON = 'https://corddigital.com/images/favicon.png';
    public const UNUSED_TAB_ICON = '/storage/settings/KCtoicvUGKrZTJhKQxOnx4xBNI25fapuxKP7hwYZ.png';

    private const PHONE = 'tel:+201022088753';

    /** key => [group, English label, Arabic label, address(es) in the site's files] */
    public const LINKS = [
        'art' => ['site', 'Our art samples', 'نماذج أعمالنا الفنية', ['https://art.corddigital.com/cord-art/public/']],
        'music' => ['site', 'Exclusive music', 'موسيقى حصرية', ['https://art.corddigital.com/cord-art/public/category/Composing-Soundtracks']],
        'cordiana' => ['site', 'Cordiana System', 'Cordiana System', ['https://cordiana-sys.com/']],
        'messenger' => ['site', 'Messenger button', 'زرار ماسنجر', ['https://m.me/corddigital']],
        'testat' => ['site', 'Testat app, on the packages page', 'تطبيق تستات في صفحة الباقات', ['https://testat-app.com/']],
        'map_egypt' => ['maps', 'Egypt office on Google Maps', 'مكتب مصر على خرائط جوجل', [
            'https://www.google.com/maps/place/Cord+Digital+%7C+%D8%B4%D8%B1%D9%83%D8%A9+%D8%AA%D8%B3%D9%88%D9%8A%D9%82+%D8%A7%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A+%7C+%D9%88%D9%83%D8%A7%D9%84%D8%A9+%D8%A7%D8%B9%D9%84%D8%A7%D9%86%D9%8A%E2%80%AD/@30.0603,31.192102,15z/data=!4m6!3m5!1s0x145840c792ed5471:0x2fce18eb7e30c90b!8m2!3d30.0603!4d31.192102!16s%2Fg%2F11c3tpq9np',
            'https://www.google.com/maps/place/Cord+Digital+%7C+%D8%B4%D8%B1%D9%83%D8%A9+%D8%AA%D8%B3%D9%88%D9%8A%D9%82+%D8%A7%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A+%7C+%D9%88%D9%83%D8%A7%D9%84%D8%A9+%D8%A7%D8%B9%D9%84%D8%A7%D9%86%D9%8A%E2%80%AD/@30.0603,31.192102,15z/data=!4m6!3m5!1s0x145840c792ed5471:0x2fce18eb7e30c90b!8m2!3d30.0603!4d31.192102!16s%2Fg%2F11c3tpq9np?entry=ttu&g_ep=EgoyMDI0MDkxOC4xIKXMDSoASAFQAw%3D%3D',
        ]],
        'way_egypt' => ['maps', 'Directions to the Egypt office', 'الاتجاهات لمكتب مصر', ['https://www.google.com/maps/dir/?api=1&destination=30.0603,31.192102']],
        'map_usa' => ['maps', 'USA office on Google Maps', 'مكتب أمريكا على خرائط جوجل', ['https://www.google.com/maps/place/Cord+Digital+US/@46.7699292,-130.1798503,3z/data=!4m6!3m5!1s0x8bc91092004c98c3:0x40f937c2fee093bb!8m2!3d46.423669!4d-129.9427086!16s%2Fg%2F11w9fj92n8?entry=ttu&g_ep=EgoyMDI0MDkxOC4xIKXMDSoASAFQAw%3D%3D']],
        'wan_phone' => ['landing', 'Phone', 'التليفون', ['tel:0112962599']],
        'wan_email' => ['landing', 'Email', 'الإيميل', ['mailto:info@wan.com.sa']],
        'wan_facebook' => ['landing', 'Facebook', 'Facebook', ['https://www.facebook.com/profile.php?id=61554500860586']],
        'wan_instagram' => ['landing', 'Instagram', 'Instagram', ['https://www.instagram.com/wanupvc/']],
        'wan_twitter' => ['landing', 'X (Twitter)', 'X (Twitter)', ['https://twitter.com/wan21477']],
    ];

    /** key => [kind, English label, Arabic label, address in the site's files (its end is enough)] */
    public const FILES = [
        'profile_en' => ['pdf', 'Company profile in English', 'بروفايل الشركة بالإنجليزي', 'https://corddigital.com/assets/Cord Digital Profile (En) (1)new.pdf'],
        'profile_ar' => ['pdf', 'Company profile in Arabic', 'بروفايل الشركة بالعربي', 'https://corddigital.com/assets/Cord Digital Profile (Ar) (2)new.pdf'],
        'partner' => ['image', 'Google Partner badge at the top', 'شارة جوجل بارتنر اللي فوق', 'https://corddigital.com/images/google-partner2.png'],
        'cordiana' => ['image', 'Cordiana logo in the footer', 'لوجو Cordiana في الفوتر', '/assets/frontend/images/cordiana.png'],
        'wan' => ['image', 'Logo of the landing page', 'لوجو صفحة الهبوط', '/assets/frontend/img/wan-logo.png'],
    ];

    /** What a visitor reads after sending a form */
    public const MESSAGES = [
        'success' => ['Sent', 'اتبعت', 'Your message was sent successfully.', 'تم إرسال الرسالة بنجاح'],
        'error' => ['Could not be sent', 'متبعتش', 'We could not send your message. Please try again later.', 'لم نتمكن من التعامل مع طلبك ، يرجى المحاولة مرة أخرى في وقت لاحق'],
        'invalid' => ['A field is wrong or empty', 'في خانة غلط أو فاضية', 'You have some errors, please re-check the added data', 'لديك بعض الأخطاء ، يرجى إعادة التحقق من البيانات المضافة'],
    ];

    /** The email that tells the team about a new game lead. {name} is the customer. */
    public const EMAIL = [
        'De-Puzzle: New lead — {name}', 'New Lead', 'De-Puzzle Game Submission', 'A customer just completed the game', 'Discount granted',
        'Coupon code:', 'Customer', 'Full name', 'Phone', 'Email', '— not provided', 'Game session', 'Campaign', 'Bonus',
        'Attempts used', 'Submitted', 'Cord Digital', 'De-Puzzle Game', 'Automated lead notification', 'Do not reply',
    ];

    public const CODES = [
        'google-site-verification' => ['Google Search Console', 'h9JGGasHT1tcOVMjF1RkMDgN12uu8E4fljHhf9MyQ6g'],
        'msvalidate.01' => ['Bing Webmaster Tools', '7FFD6D183C58B08AE72F7F5FFEA68C27'],
    ];

    public const ROBOTS = <<<'TXT'
User-agent: *
Disallow: /admin
Disallow: /public/*
Allow: /

Sitemap: https://corddigital.com/en/sitemap.xml
Sitemap: https://corddigital.com/ar/sitemap.xml

# Content Signals (RFC draft-romm-aipref-contentsignals)
Content-Signal: ai-train=no, search=yes, ai-input=yes
TXT;

    public static function saved(?string $part = null)
    {
        $all = (array) ((View::getShared()['settings'] ?? [])[self::KEY] ?? []);

        return $part === null ? $all : (array) ($all[$part] ?? []);
    }

    /** Texts of the search box, as written in the site's header. @return array<string, array{en: string, ar: string}> */
    public static function finder(): array
    {
        $blade = file_get_contents(resource_path('views/frontend/layouts/master.blade.php'));
        $from = strpos($blade, '$finderI18n = [');
        $list = substr($blade, $from, strpos($blade, '];', $from) - $from);
        preg_match_all("~'(\w+)' => \\\$finderT\('((?:[^'\\\\]|\\\\.)*)', '((?:[^'\\\\]|\\\\.)*)'\)|'groups' => \[|^\s*\],~m", $list, $rows, PREG_SET_ORDER);
        $texts = [];
        $group = '';
        foreach ($rows as $row) {
            if (! isset($row[1])) {
                $group = str_contains($row[0], 'groups') ? 'groups.' : '';
                continue;
            }
            $texts[$group . $row[1]] = ['en' => stripslashes($row[2]), 'ar' => stripslashes($row[3])];
        }

        return $texts;
    }

    /** Texts of the game, as its language files have them. @return array<string, array{en: string, ar: string}> */
    public static function game(): array
    {
        $sides = [];
        foreach (['en', 'ar'] as $side) {
            $sides[$side] = array_filter(\Illuminate\Support\Arr::dot(require resource_path("lang/$side/depuzzle.php")), fn ($text) => is_string($text) && $text !== '');
        }

        return collect($sides['en'])->map(fn ($text, $key) => ['en' => $text, 'ar' => $sides['ar'][$key] ?? ''])->all();
    }

    public static function message(string $key): string
    {
        $side = app()->getLocale() === 'ar' ? 'ar' : 'en';

        return self::saved('messages')[$key][$side] ?? self::MESSAGES[$key][$side === 'ar' ? 3 : 2];
    }

    public static function email(string $text): string
    {
        return self::saved('email')[md5($text)] ?? $text;
    }

    /** Where the game's email goes when no address was typed in the dashboard. */
    public static function mailbox(): string
    {
        return (string) (config('mail.depuzzle_notify') ?? env('DEPUZZLE_NOTIFY_EMAIL') ?? config('mail.from.address'));
    }

    public static function robots(): string
    {
        return self::saved()['robots'] ?? self::ROBOTS;
    }

    /** Game texts and the "fields are wrong" message come from the language files. */
    public static function translate(): void
    {
        $lines = [];
        foreach (self::saved('game') as $key => $sides) {
            foreach ((array) $sides as $side => $text) {
                $lines[$side]["depuzzle.$key"] = $text;
            }
        }
        foreach (self::saved('messages')['invalid'] ?? [] as $side => $text) {
            $lines[$side]['messages.have_some_errors'] = $text;
        }
        $translator = app('translator');
        foreach ($lines as $side => $texts) {
            $translator->load('*', 'depuzzle', $side);
            $translator->load('*', 'messages', $side);
            $translator->addLines($texts, $side);
        }
    }

    public static function apply(string $html, string $path, string $locale, array $settings): string
    {
        $html = self::addresses($html, $settings);
        if (! $saved = self::saved()) {
            return $html;
        }
        $html = self::finderTexts($html, $locale, (array) ($saved['finder'] ?? []));
        foreach ((array) ($saved['codes'] ?? []) as $name => $code) {
            $html = preg_replace_callback('~(<meta name="' . preg_quote($name, '~') . '" content=")[^"]*~', fn ($m) => $m[1] . e($code), $html, 1) ?? $html;
        }
        $html = SiteMenu::apply($html, $path, $locale, (array) ($saved['lists'] ?? []));

        return SiteTheme::apply($html, (array) ($saved['theme'] ?? []));
    }

    private static function addresses(string $html, array $settings): string
    {
        $new = [];
        foreach (self::saved('links') as $key => $url) {
            foreach (self::LINKS[$key][3] ?? [] as $old) {
                $new[$old] = $url;
            }
        }
        $ends = [];
        foreach (self::saved('files') as $key => $url) {
            if ($old = self::FILES[$key][3] ?? null) {
                $ends[$old] = asset($url);
            }
        }
        // The service pages have the phone written in them; it follows the one in the settings.
        $phone = 'tel:' . preg_replace('/[^\d+]/', '', (string) ($settings['phone'] ?? ''));
        if (strlen($phone) > 8 && $phone !== self::PHONE) {
            $new[self::PHONE] = $phone;
        }
        $icon = (string) ($settings['fav_image'] ?? '');
        if ($icon !== '' && $icon !== self::UNUSED_TAB_ICON) {
            $new[self::TAB_ICON] = asset($icon);
        }
        if (! $new && ! $ends) {
            return $html;
        }

        return preg_replace_callback('~(<(?:a|img|link)\b[^>]*?\s(?:href|src)=")([^"]*)"~', function ($m) use ($new, $ends) {
            $old = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5);
            $url = $new[$old] ?? null;
            foreach ($url === null ? $ends : [] as $end => $file) {
                $url = str_ends_with($old, $end) ? $file : $url;
            }

            return $url === null ? $m[0] : $m[1] . e($url) . '"';
        }, $html) ?? $html;
    }

    private static function finderTexts(string $html, string $locale, array $texts): string
    {
        $mine = array_filter(array_map(fn ($sides) => $sides[$locale] ?? null, $texts));

        return ! $mine ? $html : preg_replace_callback('~(<script type="application/json" data-finder-i18n>)(.*?)(</script>)~s', function ($m) use ($mine) {
            $all = json_decode($m[2], true);
            foreach ($mine as $key => $text) {
                data_set($all, $key, $text);
            }

            return $m[1] . json_encode($all, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . $m[3];
        }, $html, 1) ?? $html;
    }

    /** A link that is safe to put on the site, or null. */
    public static function url(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || preg_match('~[\s"<>]~u', $url)) {
            return null;
        }
        if (preg_match('~^(https?://[^/]+|/(?!/)|#|mailto:[^@]+@.|tel:\+?\d)~i', $url)) {
            return $url;
        }

        return preg_match('~^[^/:?#]+\.[^/:?#.]{2,}([/?#]|$)~u', $url) ? "https://$url" : null;
    }
}
