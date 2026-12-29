<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Offer;

/** Order, names, hidden and added links of the menu and the footer, and the order of the home page's sections. */
class SiteMenu
{
    /** list => [id => [English, Arabic]], in the order the site's files have them */
    public const LISTS = [
        'main' => ['home' => ['Home', 'الرئيسية'], 'company' => ['Company', 'الشركة'], 'services' => ['Services', 'خدمات'], 'news' => ['News', 'الأخبار'], 'work' => ['Portfolio', 'سابقة الأعمال']],
        'company' => ['about' => ['About', 'عن الشركة'], 'team' => ['Top Management', 'الإدارة'], 'cases' => ['Case Studies', 'دراسات الحالة'], 'method' => ['Methodology', 'منهجية']],
        'news' => ['our' => ['Our News', 'اخبار كورد'], 'marketing' => ['Marketing News', 'اخبار التسويق']],
        'footer' => ['about' => ['Company', 'الشركة'], 'team' => ['Top Management', 'الإدارة'], 'news' => ['Our News', 'أخبار كورد'], 'cases' => ['Case Studies', 'دراسات الحالة'], 'careers' => ['Careers', 'وظائف'], 'contact' => ['Contact', 'اتصل بنا'], 'art' => ['Our Art', 'أعمالنا الفنية'], 'music' => ['Exclusive Music', 'موسيقى حصرية'], 'cordiana' => ['Cordiana System', 'Cordiana System']],
        'home' => ['slider' => ['Slider', 'السلايدر'], 'manifesto' => ['Big statement', 'الجملة الكبيرة'], 'about' => ['About and numbers', 'عن الشركة والأرقام'], 'services' => ['Benefits', 'المزايا'], 'news' => ['Our news', 'أخبار كورد'], 'faq' => ['Questions', 'الأسئلة'], 'marketing-news' => ['Marketing news', 'أخبار التسويق'], 'portfolio' => ['Gallery', 'المعرض'], 'partners' => ['Clients', 'العملاء'], 'contact' => ['Contact and map', 'اتصل بنا والخريطة']],
    ];

    /** Lists whose names cannot be changed here (they have their own page), and lists that take no new links */
    public const ORDER_ONLY = ['services', 'work', 'home'];

    /** Everything that can be arranged now, services and portfolio categories included. */
    public static function lists(): array
    {
        $names = fn ($rows) => $rows->mapWithKeys(fn ($row) => ["i$row->id" => [$row->name_en, $row->name_ar]])->all();

        return self::LISTS + [
            'services' => $names(Offer::where('id', '!=', 7)->orderByRaw('id = 11 DESC, id ASC')->get()),
            'work' => $names(app(\App\Repositories\Categories\CategoriesRepositories::class)->list()),
        ];
    }

    /** Rows of the form => what differs from the site's files; null when nothing does. */
    public static function clean(string $list, array $rows, array $own): ?array
    {
        $out = [];
        foreach ($rows as $row) {
            $id = is_string($row['id'] ?? null) ? $row['id'] : '';
            $item = ['id' => $id] + (empty($row['on']) ? ['hide' => true] : []);
            if (isset($own[$id])) {
                foreach (in_array($list, self::ORDER_ONLY, true) || $id === 'cordiana' ? [] : ['en', 'ar'] as $i => $side) {
                    $name = mb_substr(trim((string) ($row[$side] ?? '')), 0, 80);
                    if ($name !== '' && $name !== $own[$id][$i]) {
                        $item[$side] = $name;
                    }
                }
            } elseif (str_starts_with($id, 'x') && ! in_array($list, self::ORDER_ONLY, true)) {
                $en = mb_substr(trim((string) ($row['en'] ?? '')), 0, 80);
                $ar = mb_substr(trim((string) ($row['ar'] ?? '')), 0, 80);
                $url = SiteParts::url($row['url_en'] ?? '') ?? SiteParts::url($row['url_ar'] ?? '');
                if (($en === '' && $ar === '') || $url === null) {
                    continue;
                }
                $item = ['id' => preg_match('~^x[0-9a-f]{8}$~', $id) ? $id : 'x' . substr(md5(uniqid($id)), 0, 8), 'en' => $en ?: $ar, 'ar' => $ar ?: $en, 'url_en' => $url, 'url_ar' => SiteParts::url($row['url_ar'] ?? '') ?? $url] + $item;
            } else {
                continue;
            }
            $out[] = $item;
        }
        // The slider stays first: the top bar is drawn over it.
        if ($list === 'home') {
            usort($out, fn ($a, $b) => ($b['id'] === 'slider') <=> ($a['id'] === 'slider'));
        }

        return $out === array_map(fn ($id) => ['id' => (string) $id], array_keys($own)) ? null : $out;
    }

    public static function apply(string $html, string $path, string $locale, array $lists): string
    {
        if (! $lists) {
            return $html;
        }
        $html = self::between($html, '<div class="cx-nav__list">', '<div class="cx-nav__foot">', function ($nav) use ($lists, $locale) {
            foreach (['company', 'services', 'news', 'work'] as $group) {
                if (isset($lists[$group])) {
                    $nav = self::between($nav, "data-cx-group=\"$group\">", '</div>', fn ($grid) => self::panel($grid, $group, $lists[$group], $locale));
                }
            }

            return isset($lists['main']) ? self::main($nav, $lists['main'], $locale) : $nav;
        });
        if (isset($lists['footer'])) {
            $html = self::between($html, '<nav class="agency-footer__nav"', '</nav>', fn ($nav) => self::footer($nav, $lists['footer'], $locale));
        }

        return isset($lists['home']) && in_array(trim($path, '/'), ['', 'ar'], true) ? self::home($html, $lists['home']) : $html;
    }

    private static function main(string $nav, array $rows, string $locale): string
    {
        $parts = preg_split('~(?=<a class="cx-link"|<div class="cx-item")~', $nav);
        $lead = array_shift($parts);
        // The last piece carries the end of the list with it.
        $last = array_pop($parts);
        $cut = strrpos($last, '</div>');
        $parts[] = substr($last, 0, $cut);
        $tail = substr($last, $cut);
        if (count($parts) !== count(self::LISTS['main'])) {
            return $nav;
        }
        $pieces = self::arrange(array_combine(array_keys(self::LISTS['main']), $parts), $rows, self::LISTS['main'], $locale, fn ($name, $link) => '<a class="cx-link" ' . $link . ' style="--n: 0">
                    <b class="cx-num" aria-hidden="true">00</b><span class="cx-roll" data-text="' . $name . '">' . $name . '</span>
                </a>

                ');
        foreach ($pieces as $i => $piece) {
            $piece = preg_replace('~--n: \d+~', "--n: $i", $piece, 1);
            $pieces[$i] = preg_replace('~(<b class="cx-num" aria-hidden="true">)\d+~', '${1}' . sprintf('%02d', $i + 1), $piece, 1);
        }

        return $lead . implode('', $pieces) . $tail;
    }

    private static function panel(string $grid, string $list, array $rows, string $locale): string
    {
        if (! preg_match_all('~<a href.*?</a>~s', $grid, $m)) {
            return $grid;
        }
        $ids = array_keys(self::LISTS[$list] ?? []);
        if (in_array($list, ['services', 'work'], true)) {
            $slugs = [];
            foreach (($list === 'services' ? Offer::query() : Category::query())->get(['id', 'slug_en', 'slug_ar']) as $row) {
                $slugs += [$row->slug_en => "i$row->id", $row->slug_ar => "i$row->id", $row->id => "i$row->id"];
            }
            $ids = array_map(fn ($a) => preg_match('~/([^/"?]*)"~', $a, $slug) ? $slugs[rawurldecode(html_entity_decode($slug[1]))] ?? $a : $a, $m[0]);
        }
        if (count($ids) !== count($m[0]) || count(array_unique($ids)) !== count($ids)) {
            return $grid;
        }
        $pieces = self::arrange(array_combine($ids, $m[0]), $rows, self::LISTS[$list] ?? [], $locale, fn ($name, $link) => "<a $link><b>00</b>$name<i aria-hidden=\"true\">↗</i></a>");
        foreach ($pieces as $i => $piece) {
            $pieces[$i] = preg_replace('~<b>\d+</b>~', '<b>' . sprintf('%02d', $i + 1) . '</b>', $piece, 1);
        }

        return self::put($grid, $m[0], $pieces);
    }

    private static function footer(string $nav, array $rows, string $locale): string
    {
        preg_match_all('~<a\b.*?</a>~s', $nav, $m);
        if (count($m[0]) !== count(self::LISTS['footer'])) {
            return $nav;
        }
        $pieces = self::arrange(array_combine(array_keys(self::LISTS['footer']), $m[0]), $rows, self::LISTS['footer'], $locale, fn ($name, $link) => "<a $link>$name</a>");

        return self::put($nav, $m[0], $pieces);
    }

    private static function home(string $html, array $rows): string
    {
        $from = strpos($html, '<div id="page-content"');
        $to = strpos($html, '<footer class="agency-footer"');
        if ($from === false || ! $to) {
            return $html;
        }
        // Whole sections, the ones inside another section left where they are
        $found = [];
        $depth = 0;
        preg_match_all('~<section\b[^>]*>|</section>~', $html, $tags, PREG_OFFSET_CAPTURE, $from);
        foreach ($tags[0] as [$tag, $at]) {
            if ($at > $to) {
                break;
            }
            if ($tag !== '</section>') {
                if ($depth++ === 0) {
                    $open = [$at, preg_match('~\sid="([^"]+)"~', $tag, $id) ? $id[1] : (str_contains($tag, 'home-manifesto') ? 'manifesto' : "at$at")];
                }
            } elseif (--$depth === 0) {
                $found[$open[1]] = substr($html, $open[0], $at + 10 - $open[0]);
            }
        }
        $page = substr($html, $from, $to - $from);

        $html = substr_replace($html, self::put($page, array_values($found), self::arrange($found, $rows, [], 'en', fn () => '')), $from, $to - $from);
        // The same copy of the library the page itself uses
        if (! preg_match('~(?:href|src)="([^"]*/build/assets/gsap-vendor-[\w-]+\.js)"~', $html, $gsap)) {
            $file = glob(public_path('build/assets/gsap-vendor-*.js'))[0] ?? null;
            $gsap = [1 => $file ? asset('build/assets/' . basename($file)) : ''];
        }
        $script = asset('assets/admin/modern/order.js') . '?v=' . @filemtime(public_path('assets/admin/modern/order.js')) . '&gsap=' . urlencode($gsap[1]);

        return $gsap[1] === '' ? $html : preg_replace('~</body>~', '<script type="module" src="' . e($script) . "\"></script>\n</body>", $html, 1);
    }

    /** @param array<string, string> $pieces id => markup */
    private static function arrange(array $pieces, array $rows, array $names, string $locale, callable $make): array
    {
        $side = $locale === 'ar' ? 'ar' : 'en';
        $out = [];
        foreach ($rows as $row) {
            $id = $row['id'];
            $piece = $pieces[$id] ?? null;
            unset($pieces[$id]);
            if (! empty($row['hide'])) {
                continue;
            }
            if ($piece !== null) {
                if (isset($row[$side], $names[$id])) {
                    $old = preg_quote(e($names[$id][$side === 'ar' ? 1 : 0]), '~');
                    $head = strpos($piece, '<div class="cx-panel__grid">') ?: strlen($piece);
                    $piece = preg_replace_callback("~(?<=[\">])$old(?=[\"<]| ↗)~u", fn () => e($row[$side]), substr($piece, 0, $head)) . substr($piece, $head);
                }
                $out[] = $piece;
            } elseif (isset($row["url_$side"])) {
                $url = $row["url_$side"];
                $here = ! preg_match('~^https?://~i', $url) || parse_url($url, PHP_URL_HOST) === request()->getHost();
                $out[] = $make(e($row[$side]), 'href="' . e(str_starts_with($url, '/') ? url($url) : $url) . '"' . ($here ? '' : ' target="_blank" rel="noopener"'));
            }
        }

        // What was added to the site after the list was saved
        return [...$out, ...array_values($pieces)];
    }

    /** Puts the new pieces where the old ones were. */
    private static function put(string $html, array $old, array $new): string
    {
        $out = '';
        $at = 0;
        foreach ($old as $i => $piece) {
            $next = strpos($html, $piece, $at);
            $out .= substr($html, $at, $next - $at) . ($i === count($old) - 1 ? implode("\n", array_slice($new, $i)) : $new[$i] ?? '');
            $at = $next + strlen($piece);
        }

        return $out . substr($html, $at);
    }

    private static function between(string $html, string $open, string $close, callable $change): string
    {
        $from = strpos($html, $open);
        if ($from === false) {
            return $html;
        }
        // A panel's list ends where its grid does.
        $from += strlen($open);
        $to = strpos($html, $close, $from);

        return $to === false ? $html : substr_replace($html, $change(substr($html, $from, $to - $from)), $from, $to - $from);
    }
}
