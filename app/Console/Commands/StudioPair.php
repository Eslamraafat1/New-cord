<?php

namespace App\Console\Commands;

use App\Studio\Translations;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Lines up each English page with its Arabic version, text by text. Run after studio:scan. */
class StudioPair extends Command
{
    protected $signature = 'studio:pair {--shard=1/1 : Match part i of n, e.g. 2/6} {--finish : Only pick each text\'s usual counterpart, after all parts are done}';

    protected $description = 'Match English texts with their Arabic counterparts';

    public function handle(): int
    {
        [$shard, $of] = array_map('intval', explode('/', $this->option('shard')) + [1, 1]);
        if (! $this->option('finish')) {
            $this->match($shard, $of);
        }
        if ($of === 1 || $this->option('finish')) {
            $this->finish();
        }

        return self::SUCCESS;
    }

    private function match(int $shard, int $of): void
    {
        // Some pages only name their counterpart from one side, so ask both.
        $links = [];
        $locales = DB::table('studio_pages')->pluck('locale', 'path_hash');
        foreach (DB::table('studio_pages')->orderBy('path_hash')->get(['path_hash', 'pair_hash', 'locale']) as $page) {
            if (($locales[$page->pair_hash] ?? $page->locale) !== $page->locale) {
                $page->locale === 'en' ? $links[$page->path_hash] = $page->pair_hash : $links[$page->pair_hash] ??= $page->path_hash;
            }
        }
        ksort($links);

        $translations = new Translations();
        $pages = $matched = 0;
        foreach (array_keys($links) as $index => $enHash) {
            if ($index % $of !== $shard - 1) {
                continue;
            }
            $en = $this->texts($enHash);
            $ar = $this->texts($links[$enHash]);
            $rows = [];
            foreach ($this->align($en, $ar, $translations) as [$i, $j]) {
                $rows[] = ['occurrence_id' => $en[$i]->id, 'pair_occurrence_id' => $ar[$j]->id];
                $rows[] = ['occurrence_id' => $ar[$j]->id, 'pair_occurrence_id' => $en[$i]->id];
            }
            DB::transaction(function () use ($rows, $enHash, $links) {
                foreach (array_chunk($rows, 2000) as $chunk) {
                    DB::table('studio_pairs')->upsert($chunk, ['occurrence_id'], ['pair_occurrence_id']);
                }
                foreach ([[$enHash, $links[$enHash]], [$links[$enHash], $enHash]] as [$page, $pair]) {
                    DB::table('studio_pages')->where('path_hash', $page)->update(['pair_hash' => $pair]);
                }
            }, 10);
            $pages++;
            $matched += count($rows) / 2;
        }
        $this->info("$pages page pairs, $matched matched texts");
    }

    private function finish(): void
    {
        // Counted here rather than in SQL: MariaDB takes minutes over this double join.
        $texts = DB::table('studio_occurrences')->pluck('text_id', 'id')->all();
        $votes = [];
        foreach (DB::table('studio_pairs')->cursor() as $pair) {
            $text = $texts[$pair->occurrence_id];
            $counterpart = $texts[$pair->pair_occurrence_id];
            $votes[$text][$counterpart] = ($votes[$text][$counterpart] ?? 0) + 1;
        }
        $best = array_map(fn ($v) => array_search(max($v), $v, true), $votes);

        DB::transaction(function () use ($best) {
            DB::table('studio_texts')->update(['pair_id' => null]);
            foreach (array_chunk($best, 500, true) as $chunk) {
                $cases = '';
                foreach ($chunk as $id => $pair) {
                    $cases .= sprintf(' WHEN %d THEN %d', $id, $pair);
                }
                DB::table('studio_texts')->whereIn('id', array_keys($chunk))->update(['pair_id' => DB::raw("CASE id$cases END")]);
            }
        });
        $this->info(count($best) . ' texts have a counterpart');
    }

    private function texts(string $pathHash): array
    {
        return DB::table('studio_occurrences as o')->join('studio_texts as t', 't.id', '=', 'o.text_id')
            ->where('o.path_hash', $pathHash)->orderBy('o.position')
            ->get(['o.id', 'o.text_id', 'o.kind', 't.original'])->all();
    }

    /** Longest-common-subsequence style alignment that prefers declared translations. */
    private function align(array $a, array $b, Translations $translations): array
    {
        $keysA = array_map(fn ($t) => md5($t->original), $a);
        $keysB = array_map(fn ($t) => md5($t->original), $b);
        $n = count($a);
        $m = count($b);
        $score = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));
        $weight = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $declared = $translations->of($keysA[$i]);
            for ($j = $m - 1; $j >= 0; $j--) {
                $w = 0;
                if ($a[$i]->kind === $b[$j]->kind) {
                    $w = isset($declared[$keysB[$j]]) ? 8 : ($keysA[$i] === $keysB[$j] ? 4 : 1);
                }
                $weight[$i][$j] = $w;
                $score[$i][$j] = max($score[$i + 1][$j], $score[$i][$j + 1], $w ? $score[$i + 1][$j + 1] + $w : 0);
            }
        }
        $pairs = [];
        for ($i = $j = 0; $i < $n && $j < $m;) {
            $w = $weight[$i][$j];
            if ($w && $score[$i][$j] === $score[$i + 1][$j + 1] + $w) {
                $pairs[] = [$i++, $j++, $w];
            } elseif ($score[$i][$j] === $score[$i + 1][$j]) {
                $i++;
            } else {
                $j++;
            }
        }

        return $pairs;
    }
}
