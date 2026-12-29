<?php

namespace App\Studio;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Search-engine title and description set from the dashboard for a page, by its address. */
final class PageMeta
{
    private const CACHE_KEY = 'studio.meta';

    /** @return array<string, array{title: ?string, description: ?string}> keyed by path hash */
    public static function map(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => DB::table('studio_meta')->get()
            ->mapWithKeys(fn ($row) => [$row->path_hash => ['title' => $row->title, 'description' => $row->description]])->all());
    }

    public static function save(string $path, ?string $title, ?string $description, ?int $userId): void
    {
        $key = ['path_hash' => TextKey::pathHash($path)];
        $data = ['path' => TextKey::path($path), 'title' => $title, 'description' => $description, 'updated_by' => $userId, 'updated_at' => now()];
        if (! DB::table('studio_meta')->where($key)->exists()) {
            $data['created_at'] = now();
        }
        DB::table('studio_meta')->updateOrInsert($key, $data);
        Cache::forget(self::CACHE_KEY);
    }

    public static function apply(string $html, string $path): string
    {
        $meta = self::map()[TextKey::pathHash($path)] ?? null;
        $end = stripos($html, '</head>');
        if ($meta === null || $end === false || ($meta['title'] === null && $meta['description'] === null)) {
            return $html;
        }

        $head = substr($html, 0, $end);
        if ($meta['title'] !== null) {
            $title = e($meta['title']);
            $head = preg_replace_callback('~(<title\b[^>]*>).*?(</title>)~is', fn ($m) => $m[1] . $title . $m[2], $head, 1, $found);
            $head = $found ? $head : "$head<title>$title</title>\n";
            [$head] = self::content($head, 'title', $title);
        }
        if ($meta['description'] !== null) {
            $description = e($meta['description']);
            [$head, $names] = self::content($head, 'description', $description);
            $head = in_array('description', $names, true) ? $head : "$head<meta name=\"description\" content=\"$description\">\n";
        }

        return $head . substr($html, $end);
    }

    /** Sets the content of the plain, og: and twitter: tags of that name. @return array{string, string[]} */
    private static function content(string $head, string $name, string $value): array
    {
        $found = [];
        $head = preg_replace_callback('~<meta\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>~i', function ($m) use ($name, $value, &$found) {
            if (! preg_match('~\b(?:name|property)\s*=\s*["\']((?:og:|twitter:)?' . $name . ')["\']~i', $m[0], $tag)) {
                return $m[0];
            }
            $found[] = strtolower($tag[1]);

            return preg_replace_callback('~(\bcontent\s*=\s*)(?:"[^"]*"|\'[^\']*\')~i', fn ($c) => $c[1] . '"' . $value . '"', $m[0], 1);
        }, $head);

        return [$head, $found];
    }
}
