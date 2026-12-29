<?php

namespace App\Studio;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Text pairs the project itself declares to be the same thing in both languages:
 * *_en / *_ar columns, {en, ar} settings, language files, and Arabic / English
 * alternatives written side by side in the views.
 */
class Translations
{
    /** @var array<string, array<string, true>> md5(en) => [md5(ar) => true] */
    private array $known = [];

    public function __construct()
    {
        foreach (SourceIndex::TABLES as $table) {
            foreach (DB::table($table)->cursor() as $row) {
                $row = (array) $row;
                foreach ($row as $column => $en) {
                    $ar = str_ends_with($column, '_en') ? ($row[substr($column, 0, -2) . 'ar'] ?? null) : null;
                    if (is_string($en) && is_string($ar) && strlen($en) < 5000) {
                        $this->add($en, $ar);
                    }
                    if (is_string($en) && is_array($json = json_decode($en, true))) {
                        $this->addJson($json);
                    }
                }
            }
        }
        foreach (glob(resource_path('lang/en/*.php')) as $file) {
            $group = basename($file, '.php');
            $ar = Arr::dot(trans($group, [], 'ar'));
            foreach (Arr::dot(trans($group, [], 'en')) as $key => $en) {
                if (is_string($en) && is_string($ar[$key] ?? null)) {
                    $this->add($en, $ar[$key]);
                }
            }
        }
        $views = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views/frontend'), \FilesystemIterator::SKIP_DOTS));
        $string = "'((?:[^'\\\\]|\\\\.)*)'";
        foreach ($views as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            $source = file_get_contents($file->getPathname());
            preg_match_all("/\\?\\s*$string\\s*:\\s*$string/u", $source, $ternaries, PREG_SET_ORDER);
            preg_match_all("/\\[\\s*$string\\s*,\\s*$string/u", $source, $lists, PREG_SET_ORDER);
            foreach ([...$ternaries, ...$lists] as [, $a, $b]) {
                $a = stripslashes($a);
                $b = stripslashes($b);
                if ($this->isArabic($a) !== $this->isArabic($b)) {
                    $this->isArabic($a) ? $this->add($b, $a) : $this->add($a, $b);
                }
            }
        }
    }

    /** @return array<string, true> Arabic keys declared as translations of an English key */
    public function of(string $enKey): array
    {
        return $this->known[$enKey] ?? [];
    }

    private function isArabic(string $text): bool
    {
        return (bool) preg_match('/\p{Arabic}/u', $text);
    }

    private function addJson(array $json): void
    {
        if (is_string($json['en'] ?? null) && is_string($json['ar'] ?? null)) {
            $this->add($json['en'], $json['ar']);
        }
        foreach ($json as $item) {
            if (is_array($item)) {
                $this->addJson($item);
            }
        }
    }

    private function add(string $en, string $ar): void
    {
        $plain = fn (string $s) => md5(TextKey::normalize(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if (trim($en) !== '' && trim($ar) !== '') {
            $this->known[$plain($en)][$plain($ar)] = true;
        }
    }
}
