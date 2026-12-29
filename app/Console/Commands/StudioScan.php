<?php

namespace App\Console\Commands;

use App\Studio\HtmlSegments;
use App\Studio\OverrideStore;
use App\Studio\SourceIndex;
use App\Studio\TextKey;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Renders the public site and records every text on it. Reads content; changes only studio_* tables. */
class StudioScan extends Command
{
    protected $signature = 'studio:scan {--shard=1/1 : Scan part i of n, e.g. 2/6} {--list : Only print the pages}';

    protected $description = 'Take an inventory of every text shown on the public site';

    private const STATIC_PAGES = [
        '', 'About', 'our-team', 'clients', 'methodology', 'news', 'marketing_news', 'careers', 'packages',
        'Contact', 'privacy-policy', 'case-study', 'depuzzle', 'product/categories', 'offers', 'articles',
        'galleries', 'certifications', 'page/landing-page', 'page-that-does-not-exist',
    ];

    /** @var array<string, array{string, string, ?string}> path => [locale, title, counterpart hash] */
    private array $pages = [];

    public function handle(Kernel $kernel): int
    {
        [$shard, $of] = array_map('intval', explode('/', $this->option('shard')) + [1, 1]);
        $pages = array_values(array_filter($this->pages(), fn ($i) => $i % $of === $shard - 1, ARRAY_FILTER_USE_KEY));
        if ($this->option('list')) {
            $this->line(implode("\n", $pages));

            return self::SUCCESS;
        }

        config(['session.driver' => 'array']);
        // The inventory records the site's own texts, not the edited ones.
        $this->laravel->instance(OverrideStore::class, new class extends OverrideStore {
            public function map(bool $withDrafts = false): array
            {
                return [];
            }
        });

        $texts = [];
        $occurrences = [];
        $problems = [];
        foreach ($pages as $path) {
            $url = '/' . implode('/', array_map('rawurlencode', explode('/', $path)));
            // Visiting a page can write (the game opens a session); undo that.
            DB::beginTransaction();
            try {
                $response = $kernel->handle(Request::create($url));
            } finally {
                DB::rollBack();
            }
            $status = $response->getStatusCode();
            if ($status !== 200 && ! str_contains($path, 'page-that-does-not-exist')) {
                $problems[] = "$status /$path";
                continue;
            }
            $locale = $path === 'ar' || str_starts_with($path, 'ar/') ? 'ar' : 'en';
            $html = $response->getContent();
            $this->pages[$path] = [$locale, $this->title($html, $path), $this->counterpart($html, $locale, $path)];
            $seen = [];
            $occurrences[$path] = [];
            foreach (HtmlSegments::find($html) as $position => [, , , $kind, $text]) {
                $hash = TextKey::hash($text);
                $texts["$locale|$hash"] ??= $text;
                $nth = $seen[$hash] = ($seen[$hash] ?? 0) + 1;
                $occurrences[$path][] = ["$locale|$hash", $nth, $position, $kind];
            }
        }

        $this->save($texts, $occurrences);
        $this->info(sprintf('shard %d/%d: %d pages, %d texts', $shard, $of, count($occurrences), count($texts)));
        foreach ($problems as $problem) {
            $this->warn($problem);
        }

        return self::SUCCESS;
    }

    private function save(array $texts, array $occurrences): void
    {
        $index = new SourceIndex();
        $now = now();
        $rows = [];
        foreach ($texts as $key => $text) {
            [$locale, $hash] = explode('|', $key);
            [$source, $refs] = $index->locate($locale, $text);
            $rows[] = [
                'locale' => $locale, 'hash' => $hash, 'original' => $text, 'source' => $source,
                'source_ref' => $refs ? json_encode($refs, JSON_UNESCAPED_UNICODE) : null,
                'created_at' => $now, 'updated_at' => $now,
            ];
        }
        usort($rows, fn ($a, $b) => [$a['locale'], $a['hash']] <=> [$b['locale'], $b['hash']]);
        foreach (array_chunk($rows, 300) as $chunk) {
            DB::transaction(fn () => DB::table('studio_texts')->upsert($chunk, ['locale', 'hash'], ['source', 'source_ref', 'updated_at']), 10);
        }

        $ids = [];
        foreach (array_chunk($rows, 500) as $chunk) {
            foreach (DB::table('studio_texts')->whereIn('hash', array_column($chunk, 'hash'))->get(['id', 'locale', 'hash']) as $row) {
                $ids["$row->locale|$row->hash"] = $row->id;
            }
        }
        foreach ($occurrences as $path => $items) {
            $pathHash = TextKey::pathHash((string) $path);
            DB::transaction(function () use ($items, $path, $pathHash, $ids) {
                DB::table('studio_occurrences')->where('path_hash', $pathHash)->delete();
                [$locale, $title, $pair] = $this->pages[$path];
                DB::table('studio_pages')->upsert(
                    ['path_hash' => $pathHash, 'path' => TextKey::path((string) $path), 'locale' => $locale, 'title' => $title, 'pair_hash' => $pair],
                    ['path_hash']
                );
                foreach (array_chunk($items, 500) as $chunk) {
                    DB::table('studio_occurrences')->insert(array_map(fn ($o) => [
                        'text_id' => $ids[$o[0]], 'path_hash' => $pathHash, 'path' => TextKey::path((string) $path),
                        'nth' => $o[1], 'position' => $o[2], 'kind' => $o[3],
                    ], $chunk));
                }
            }, 10);
        }
    }

    private function title(string $html, string $path): string
    {
        preg_match('/<title>(.*?)<\/title>/s', $html, $m);
        $title = TextKey::normalize(html_entity_decode($m[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $title === '' ? '/' . $path : $title;
    }

    private function counterpart(string $html, string $locale, string $path): ?string
    {
        $other = $locale === 'ar' ? 'en' : 'ar';
        if (preg_match('/hreflang="' . $other . '"\s+href="https?:\/\/[^\/"]+([^"]*)"/', $html, $m)) {
            return TextKey::pathHash(html_entity_decode($m[1]));
        }

        return TextKey::pathHash($locale === 'ar' ? preg_replace('/^ar(\/|$)/', '', $path) : "ar/$path");
    }

    /** @return array<int, string> */
    private function pages(): array
    {
        $pages = [];
        foreach (self::STATIC_PAGES as $page) {
            array_push($pages, $page, rtrim("ar/$page", '/'));
        }
        $sets = [
            'news' => DB::table('news')->where('is_published', 1),
            'marketing_news' => DB::table('marketing_news')->where('is_published', 1),
            'case-study' => DB::table('case_study')->where('is_published', 1),
            'Services' => DB::table('offers'),
        ];
        foreach ($sets as $prefix => $query) {
            foreach ($query->orderBy('id')->get(['slug_en', 'slug_ar']) as $row) {
                array_push($pages, "$prefix/$row->slug_en", "ar/$prefix/$row->slug_ar");
            }
        }
        foreach (DB::table('categories')->orderBy('id')->get(['id', 'slug_en']) as $row) {
            array_push($pages, "portfolio/$row->slug_en", "ar/portfolio/$row->id");
        }
        $articles = DB::table('articles')->join('categories', 'categories.id', '=', 'articles.category_id')
            ->where('articles.is_published', 1)->orderBy('articles.id')
            ->get(['categories.slug_en as category', 'articles.slug_en', 'articles.slug_ar']);
        foreach ($articles as $row) {
            array_push($pages, "portfolio/$row->category/$row->slug_en", "ar/portfolio/$row->slug_ar");
        }

        return array_values(array_unique($pages));
    }
}
