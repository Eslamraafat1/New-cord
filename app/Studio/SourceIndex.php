<?php

namespace App\Studio;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/** Tells whether a rendered text comes from the database, a language file or the code. */
class SourceIndex
{
    public const TABLES = [
        'articles', 'news', 'marketing_news', 'case_study', 'categories', 'clients', 'faqs', 'faq_sections',
        'methodologies', 'offers', 'offer_products', 'partners', 'sliders', 'settings', 'page_settings',
        'news_categories', 'marketing_news_categories', 'packages', 'package_categories', 'benefits',
        'certifications', 'galleries', 'products', 'depuzzle_campaigns', 'depuzzle_pieces',
    ];

    private const PREFIX = 24;

    private array $exact = [];
    private array $prefix = [];
    private array $lang = [];

    public function __construct()
    {
        foreach (self::TABLES as $table) {
            foreach (DB::table($table)->cursor() as $row) {
                foreach ((array) $row as $column => $value) {
                    if (is_string($value) && $value !== '' && ! in_array($column, ['created_at', 'updated_at'], true)) {
                        $this->addField("$table:$row->id:$column", $value);
                    }
                }
            }
        }
        foreach (['en', 'ar'] as $locale) {
            foreach (glob(resource_path("lang/$locale/*.php")) as $file) {
                $group = basename($file, '.php');
                foreach (Arr::dot(trans($group, [], $locale)) as $key => $value) {
                    if (is_string($value)) {
                        $this->lang["$locale|" . TextKey::normalize($value)][] = "$group.$key";
                    }
                }
            }
        }
    }

    /** @return array{string, array<int, string>} [source, references] */
    public function locate(string $locale, string $text): array
    {
        if ($refs = $this->exact[md5($text)] ?? null) {
            return ['db', array_slice(array_values(array_unique($refs)), 0, 20)];
        }
        if ($refs = $this->lang["$locale|$text"] ?? null) {
            return ['lang', $refs];
        }
        // Excerpts: the page shows the beginning of a longer field, usually with "...".
        $needle = rtrim($text, ' .…');
        if (mb_strlen($needle) >= self::PREFIX) {
            foreach ($this->prefix[md5(mb_substr($needle, 0, self::PREFIX))] ?? [] as [$ref, $plain]) {
                if (str_starts_with($plain, $needle)) {
                    return ['db', [$ref]];
                }
            }
        }

        return ['code', []];
    }

    private function addField(string $ref, string $value): void
    {
        $json = json_decode($value, true);
        if (is_array($json)) {
            foreach (Arr::dot($json) as $key => $item) {
                if (is_string($item) && $item !== '') {
                    $this->addText("$ref:$key", $item);
                }
            }

            return;
        }
        $this->addText($ref, is_string($json) ? $json : $value);
    }

    private function addText(string $ref, string $value): void
    {
        $value = preg_replace('/data:[a-z]+\/[a-z0-9.+-]+;base64,[A-Za-z0-9+\/=\s]+/i', '', $value) ?? $value;
        $plain = TextKey::normalize(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $this->exact[md5($plain)][] = $ref;
        if (mb_strlen($plain) > self::PREFIX) {
            $this->prefix[md5(mb_substr($plain, 0, self::PREFIX))][] = [$ref, mb_substr($plain, 0, 1000)];
        }
        if (str_contains($value, '<')) {
            foreach (HtmlSegments::find($value) as $segment) {
                $this->exact[md5($segment[4])][] = $ref;
            }
        }
        foreach (preg_split('/\R/u', strip_tags($value)) ?: [] as $line) {
            $line = TextKey::normalize(html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($line !== '') {
                $this->exact[md5($line)][] = $ref;
            }
        }
    }
}
