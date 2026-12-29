<?php

namespace App\Support;

use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Support\Collection;

/**
 * The packages page has its plans written in it. import() copies them to the dashboard's tables once; after
 * that apply() makes the finished page follow the tables. Whatever is the same in both is left exactly as it was.
 */
class PackagesPage
{
    private const CHIP = '~<div class="col-md-2 service-show-drop">.*?</a>\s*</div>\s*</div>~s';
    private const SECTION = '~<section id="([^"]+)" class="price">.*?</section>~s';
    private const ITEM = '~<div class="pricing-item\b.*?</button>\s*</div>~s';

    private const NAME = '~(<h2>)(.*?)(</h2>)~s';
    private const CHIP_NAME = '~(<p>)(.*?)(</p>)~s';
    private const NUMBER = '~(<span class="pricing-currency"></span>)(.*?)(</div>)~s';
    private const TITLE = '~(<h3 class="pricing-title">)(.*?)(</h3>)~s';
    private const HEADER = '~(<i class="fa fa-check"></i>)(.*?)(</div>)~s';
    private const FEATURES = '~(<div class="pricing-feature pricing-feature-check">.*?</div>)(.*?)(</div>\s*<button)~s';
    private const FEATURE = '~<(li|p|h4)\b[^>]*>.*?</\1>~s';

    public static function apply(string $html, string $locale): string
    {
        if (! preg_match_all(self::SECTION, $html, $found)) {
            return $html;
        }
        $originals = array_combine($found[1], $found[0]);
        $categories = PackageCategory::with(['packages' => fn ($q) => $q->where('is_published', 1)->orderBy('number')->orderBy('id')])
            ->where('is_published', 1)->orderBy('id')->get();
        $pattern = reset($originals);

        $sections = $categories->map(fn ($c) => self::section($originals[$c->source] ?? null, $pattern, $c, $locale))->all();
        $chips = [];
        preg_match_all(self::CHIP, $html, $found);
        foreach ($categories as $category) {
            $own = current(array_filter($found[0], fn ($chip) => str_contains($chip, "href=\"#$category->source\"")));
            $before = isset($originals[$category->source]) ? self::text(self::read(self::NAME, $originals[$category->source])) : null;
            $chips[] = self::chip($own ?: null, $found[0][0], $category, $locale, $before);
        }

        return self::fill(self::CHIP, self::fill(self::SECTION, $html, $sections), $chips);
    }

    /** Copies the plans written in the page to the tables. */
    public static function import(): void
    {
        $locale = app()->getLocale();
        $pages = [];
        foreach (['en', 'ar'] as $side) {
            app()->setLocale($side);
            $html = view('frontend.pages.packages', ['packages' => new Collection()])->render();
            preg_match_all(self::SECTION, $html, $sections);
            preg_match_all(self::CHIP, $html, $chips);
            $pages[$side] = [array_combine($sections[1], $sections[0]), implode('', $chips[0])];
        }
        app()->setLocale($locale);

        foreach ($pages['en'][0] as $source => $section) {
            $sides = ['en' => $section, 'ar' => $pages['ar'][0][$source]];
            preg_match('~href="#' . preg_quote($source, '~') . '".*?<img src="([^"]+)"~s', $pages['en'][1], $image);
            $category = PackageCategory::create([
                'source' => $source,
                'name_en' => self::text(self::read(self::NAME, $sides['en'])),
                'name_ar' => self::text(self::read(self::NAME, $sides['ar'])),
                'image' => html_entity_decode($image[1] ?? '') ?: null,
            ]);
            preg_match_all(self::ITEM, $sides['en'], $en);
            preg_match_all(self::ITEM, $sides['ar'], $ar);
            foreach ($en[0] as $i => $item) {
                $row = ['source' => "$source/$i", 'number' => (int) self::text(self::read(self::NUMBER, $item)), 'is_featured' => str_contains($item, 'pricing__item--featured')];
                foreach (['en' => $item, 'ar' => $ar[0][$i]] as $side => $html) {
                    $row["title_$side"] = self::text(self::read(self::TITLE, $html));
                    $row["header_content_$side"] = self::text(self::read(self::HEADER, $html));
                    $row["features_$side"] = array_column(self::features(self::read(self::FEATURES, $html)), 0);
                }
                $category->packages()->create($row);
            }
        }
    }

    private static function chip(?string $own, string $pattern, PackageCategory $category, string $locale, ?string $before): string
    {
        $name = $category->{"name_$locale"};
        $chip = $own ?? $pattern;
        if ($own === null) {
            $chip = preg_replace('~href="#[^"]*"~', 'href="#' . e(self::id($category)) . '"', $chip, 1);
        }
        // The page may call the same section by a slightly different name here; that stays until the name is changed.
        if ($own === null || self::text($name, false) !== $before) {
            $chip = self::write(self::CHIP_NAME, $chip, $name);
            $chip = preg_replace_callback('~\balt="[^"]*"~', fn () => 'alt="' . e($name) . '"', $chip, 1);
        }
        $image = (string) $category->image_url;
        if ($image !== '' && ! str_contains($chip, 'src="' . e($image) . '"')) {
            $chip = preg_replace_callback('~\bsrc="[^"]*"~', fn () => 'src="' . e($image) . '"', $chip, 1);
        }

        return $chip;
    }

    private static function section(?string $own, string $pattern, PackageCategory $category, string $locale): string
    {
        $section = $own ?? preg_replace('~<section id="[^"]*"~', '<section id="' . e(self::id($category)) . '"', $pattern, 1);
        preg_match_all(self::ITEM, $section, $items);
        $written = $own === null ? [] : $items[0];
        $cards = $category->packages->map(function (Package $package) use ($category, $written, $items, $locale) {
            [$source, $i] = explode('/', $package->source . '/');

            return self::card($source === $category->source ? $written[$i] ?? null : null, $items[0][0], $package, $locale);
        })->all();
        $section = self::fill(self::ITEM, $section, $cards);
        $section = self::write(self::NAME, $section, $category->{"name_$locale"});
        $about = trim((string) $category->{"description_$locale"});

        return $about === '' ? $section : preg_replace_callback('~</h2>~', fn () => '</h2><p>' . nl2br(e($about)) . '</p>', $section, 1);
    }

    private static function card(?string $own, string $pattern, Package $package, string $locale): string
    {
        $card = $own ?? $pattern;
        if (str_contains($card, 'pricing__item--featured') !== (bool) $package->is_featured) {
            $class = $package->is_featured ? 'pricing-item pricing__item--featured' : 'pricing-item';
            $card = preg_replace('~<div class="pricing-item\b[^"]*"~', "<div class=\"$class\"", $card, 1);
        }
        $card = self::write(self::NUMBER, $card, (string) $package->number);
        $card = self::write(self::TITLE, $card, $package->{"title_$locale"});
        $card = self::write(self::HEADER, $card, $package->{"header_content_$locale"});

        return self::list($card, array_values(array_filter(array_map(fn ($line) => self::text((string) $line, false), (array) $package->{"features_$locale"}), 'strlen')));
    }

    /** Writes the feature lines. A line that was there before keeps its own look and links; a new one takes the look of its neighbour. */
    private static function list(string $card, array $lines): string
    {
        $written = self::features(self::read(self::FEATURES, $card));
        if (array_column($written, 0) === $lines) {
            return $card;
        }
        $left = $written;
        $out = '';
        $open = false;
        foreach ($lines as $i => $line) {
            $same = array_search($line, array_column($left, 0), true);
            if ($same !== false) {
                [[, $html]] = array_splice($left, $same, 1);
            } else {
                $look = $written[$i][1] ?? end($written)[1] ?? '<li style="text-align:center"><strong></strong></li>';
                $html = preg_match('~^<(\w+)[^>]*>\s*(?:<(strong|span)\b[^>]*>)?~', $look, $m) ? $m[0] . e($line) . (isset($m[2]) ? "</$m[2]>" : '') . "</$m[1]>" : '<li>' . e($line) . '</li>';
            }
            $item = str_starts_with($html, '<li');
            $out .= ($item && ! $open ? "<ul>\n" : (! $item && $open ? "</ul>\n" : '')) . $html . "\n";
            $open = $item;
        }

        return preg_replace_callback(self::FEATURES, fn ($m) => $m[1] . "\n" . $out . ($open ? "</ul>\n" : '') . $m[3], $card, 1);
    }

    /** @return array<array{string, string}> text and markup of each line that carries text */
    private static function features(string $html): array
    {
        preg_match_all(self::FEATURE, $html, $m);

        return array_values(array_filter(array_map(fn ($line) => [self::text($line), $line], $m[0]), fn ($line) => $line[0] !== ''));
    }

    /** Puts the pieces where the pattern's matches are, in order; more go after the last one, missing ones leave their place empty. */
    private static function fill(string $pattern, string $html, array $pieces): string
    {
        $places = preg_match_all($pattern, $html);
        $i = 0;

        return preg_replace_callback($pattern, function () use (&$i, $pieces, $places) {
            $here = ++$i === $places ? array_slice($pieces, $i - 1) : array_slice($pieces, $i - 1, 1);

            return implode("\n", $here);
        }, $html);
    }

    private static function id(PackageCategory $category): string
    {
        return $category->source ?: "packages-$category->id";
    }

    private static function read(string $pattern, string $html): string
    {
        return preg_match($pattern, $html, $m) ? $m[2] : '';
    }

    private static function write(string $pattern, string $html, ?string $text): string
    {
        return self::text(self::read($pattern, $html)) === self::text((string) $text, false) ? $html
            : preg_replace_callback($pattern, fn ($m) => $m[1] . ' ' . e($text) . ' ' . $m[3], $html, 1);
    }

    private static function text(string $html, bool $markup = true): string
    {
        $text = $markup ? html_entity_decode(strip_tags(preg_replace('~<!--.*?-->~s', '', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8') : $html;

        return trim(preg_replace('~[\s\x{00a0}]+~u', ' ', $text));
    }
}
