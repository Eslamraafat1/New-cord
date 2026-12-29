<?php

namespace App\Studio;

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\MarketingNews;
use App\Models\News;
use App\Models\Offer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Every page whose Google title and description can be edited. Services, articles and news keep
 * them in their own record (the same fields as their edit form); the main pages use PageMeta.
 */
final class SeoPages
{
    public const TITLE_MAX = 150;

    /** English address => name. The Arabic page is the same address under /ar. */
    private const MAIN = [
        '' => 'Home', 'About' => 'About us', 'our-team' => 'Our team', 'clients' => 'Clients', 'methodology' => 'Methodology',
        'offers' => 'All services', 'product/categories' => 'Portfolio', 'articles' => 'All projects', 'case-study' => 'All case studies',
        'packages' => 'Packages', 'news' => 'Our news', 'marketing_news' => 'Marketing news', 'careers' => 'Careers', 'Contact' => 'Contact us',
        'certifications' => 'Certifications', 'galleries' => 'Gallery', 'depuzzle' => 'Puzzle game', 'privacy-policy' => 'Privacy policy',
        'page/landing-page' => 'Landing page',
    ];

    private const RECORDS = [
        'services' => ['model' => Offer::class, 'name' => 'name', 'description' => 'meta_description'],
        'portfolio' => ['model' => Article::class, 'name' => 'title', 'description' => 'meta_description', 'with' => ['media', 'category']],
        'news' => ['model' => News::class, 'name' => 'title', 'description' => 'meta_description'],
        'marketing' => ['model' => MarketingNews::class, 'name' => 'title', 'description' => 'meta_description'],
        'cases' => ['model' => CaseStudy::class, 'name' => 'title', 'description' => 'meta_description'],
        'categories' => ['model' => Category::class, 'name' => 'name', 'description' => 'meta_desc'],
    ];

    public static function all(): array
    {
        $items = self::main();
        $serviceItems = DB::table('offer_products')->get(['offer_id', 'name_en', 'name_ar'])->groupBy('offer_id');
        foreach (self::RECORDS as $group => $spec) {
            foreach ($spec['model']::query()->with($spec['with'] ?? [])->orderByDesc('id')->get() as $row) {
                $items[] = self::record($group, $row, $serviceItems);
            }
        }

        return $items;
    }

    public static function find(string $key): ?array
    {
        [$group, $id] = explode(':', $key, 2) + [1 => ''];
        if ($group === 'main') {
            return collect(self::main())->firstWhere('key', $key);
        }
        $row = isset(self::RECORDS[$group]) ? self::RECORDS[$group]['model']::find($id) : null;

        return $row ? self::record($group, $row, DB::table('offer_products')->where('offer_id', $id)->get()->groupBy('offer_id')) : null;
    }

    /** @param array{title?: ?string, description?: ?string} $values null = back to the page's own wording (main pages only) */
    public static function save(string $key, string $locale, array $values, ?int $userId): void
    {
        $item = self::find($key);
        $side = $item[$locale];
        [$group, $id] = explode(':', $key, 2);

        DB::transaction(function () use ($group, $id, $locale, $values, $userId, $side) {
            if ($group === 'main') {
                $now = PageMeta::map()[TextKey::pathHash($side['path'])] ?? ['title' => null, 'description' => null];
                $new = array_replace($now, $values);
                PageMeta::save($side['path'], $new['title'], $new['description'], $userId);
            } else {
                $spec = self::RECORDS[$group];
                $columns = ['title' => "meta_title_$locale", 'description' => "$spec[description]_$locale"];
                $data = [];
                foreach ($values as $field => $value) {
                    $data[$columns[$field]] = $value;
                }
                DB::table((new $spec['model'])->getTable())->where('id', $id)->update($data + ['updated_at' => now()]);
            }
            foreach ($values as $field => $value) {
                DB::table('studio_revisions')->insert([
                    'locale' => $locale, 'hash' => sha1("meta:$field"), 'path_hash' => TextKey::pathHash($side['path']), 'nth' => 0,
                    'action' => "meta_$field", 'before' => $side[$field], 'after' => $value, 'user_id' => $userId, 'created_at' => now(),
                ]);
            }
        });
    }

    private static function main(): array
    {
        $set = PageMeta::map();
        $written = [];
        $rows = DB::table('studio_occurrences as o')->join('studio_texts as t', 't.id', '=', 'o.text_id')
            ->whereIn('o.path_hash', collect(self::MAIN)->keys()->flatMap(fn ($p) => [TextKey::pathHash($p), TextKey::pathHash("ar/$p")]))
            ->whereIn('o.kind', ['text:title', 'attr:description'])->orderByDesc('o.position')->get(['o.path_hash', 'o.kind', 't.original']);
        foreach ($rows as $row) {
            $written[$row->path_hash][$row->kind] = $row->original; // the first on the page wins
        }

        $items = [];
        foreach (self::MAIN as $path => $name) {
            $item = ['key' => "main:$path", 'group' => 'main', 'name' => $name, 'published' => true, 'image' => null, 'edit' => null];
            foreach (['en' => $path, 'ar' => trim("ar/$path", '/')] as $locale => $address) {
                $hash = TextKey::pathHash($address);
                $item[$locale] = [
                    'path' => $address, 'name' => null, 'excerpt' => null,
                    'title' => $set[$hash]['title'] ?? $written[$hash]['text:title'] ?? '',
                    'description' => $set[$hash]['description'] ?? $written[$hash]['attr:description'] ?? '',
                    'edited' => isset($set[$hash]['title']) || isset($set[$hash]['description']),
                ];
            }
            $items[] = $item;
        }

        return $items;
    }

    private static function record(string $group, object $row, $serviceItems): array
    {
        $spec = self::RECORDS[$group];
        $item = [
            'key' => "$group:$row->id", 'group' => $group, 'name' => null,
            'published' => ! isset($row->is_published) || (bool) $row->is_published,
            'image' => self::image($group, $row),
            'edit' => match ($group) {
                'services' => route('offers.edit', $row->id),
                'portfolio' => route('articles.edit', $row->id),
                'news' => route('news.edit', $row->slug_en),
                'marketing' => route('marketing-news.edit', $row->slug_en),
                'cases' => route('dashboard.case-study.edit', $row->id),
                'categories' => route('categories.edit', $row->id),
            },
        ];
        foreach (['en', 'ar'] as $l) {
            $slug = $row->{"slug_$l"};
            $prefix = $l === 'ar' ? 'ar/' : '';
            $text = $row->{"content_$l"} ?? $row->{"description_$l"} ?? '';
            if ($group === 'services') {
                $text = ($serviceItems[$row->id] ?? collect())->pluck("name_$l")->filter()->implode($l === 'ar' ? '، ' : ', ');
            }
            $item[$l] = [
                'path' => $prefix . match ($group) {
                    'services' => "Services/$slug",
                    'portfolio' => $l === 'ar' ? "portfolio/$slug" : 'portfolio/' . $row->category?->slug_en . "/$slug",
                    'news' => "news/$slug",
                    'marketing' => "marketing_news/$slug",
                    'cases' => "case-study/$slug",
                    'categories' => 'portfolio/' . ($slug ?: $row->id),
                },
                'name' => $row->{"$spec[name]_$l"},
                'excerpt' => Str::limit(TextKey::normalize(html_entity_decode(strip_tags(str_replace('<', ' <', $text)), ENT_QUOTES, 'UTF-8')), 420),
                'title' => (string) $row->{"meta_title_$l"},
                'description' => (string) $row->{"$spec[description]_$l"},
                'edited' => false,
            ];
        }

        return $item;
    }

    private static function image(string $group, object $row): ?string
    {
        $url = match ($group) {
            'services' => $row->image,
            'portfolio' => $row->article_image,
            'news', 'marketing' => $row->image_url,
            'cases' => $row->header_image ? asset('storage/' . $row->header_image) : null,
            default => null,
        };

        return $url === null || str_contains($url, 'default-image') || str_ends_with($url, '/storage') ? null : $url;
    }
}
