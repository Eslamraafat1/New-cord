<?php

namespace App\Studio;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Saves, publishes and restores text edits. Every change is recorded in studio_revisions. */
class OverrideStore
{
    private const CACHE_KEY = 'studio.overrides.published';

    /** @return array<string, string> "locale|hash|pathHash|nth" => value */
    public function map(bool $withDrafts = false): array
    {
        if ($withDrafts) {
            return $this->load(true);
        }

        return Cache::rememberForever(self::CACHE_KEY, fn () => $this->load(false));
    }

    /**
     * @param string      $original text (or TextKey::pattern of it) being replaced
     * @param string|null $path     null = everywhere on the site
     * @param int         $nth      0 = every occurrence on that page
     */
    public function saveDraft(string $locale, string $original, string $value, ?string $path = null, int $nth = 0, ?int $userId = null): void
    {
        $value = trim($value);
        if ($value === '') {
            throw new InvalidArgumentException('A text cannot be emptied.');
        }
        if ($path === null && $nth !== 0) {
            throw new InvalidArgumentException('A single occurrence needs a page.');
        }

        DB::transaction(function () use ($locale, $original, $value, $path, $nth, $userId) {
            $original = TextKey::normalize($original);
            $target = $this->target($locale, $original, $path, $nth);
            $row = DB::table('studio_overrides')->where($target)->lockForUpdate()->first();
            $data = ['draft' => $value, 'updated_by' => $userId, 'updated_at' => now()];
            if ($row) {
                DB::table('studio_overrides')->where('id', $row->id)->update($data);
            } else {
                DB::table('studio_overrides')->insert($target + $data + [
                    'path' => $path === null ? null : TextKey::path($path), 'original' => $original, 'created_at' => now(),
                ]);
            }
            $this->record($target, 'draft', $row->draft ?? $row->published ?? $original, $value, $userId);
        });
    }

    public function publish(string $locale, string $original, ?string $path = null, int $nth = 0, ?int $userId = null): void
    {
        DB::transaction(function () use ($locale, $original, $path, $nth, $userId) {
            $target = $this->target($locale, $original, $path, $nth);
            $row = DB::table('studio_overrides')->where($target)->lockForUpdate()->first();
            if (! $row || $row->draft === null) {
                return;
            }
            DB::table('studio_overrides')->where('id', $row->id)
                ->update(['published' => $row->draft, 'draft' => null, 'updated_by' => $userId, 'updated_at' => now()]);
            $this->record($target, 'publish', $row->published ?? $row->original, $row->draft, $userId);
        });
        $this->forget();
    }

    /** Drops an unpublished draft; whatever is live stays live. */
    public function discardDraft(int $id, ?int $userId = null): void
    {
        DB::transaction(function () use ($id, $userId) {
            $row = DB::table('studio_overrides')->where('id', $id)->lockForUpdate()->first();
            if (! $row || $row->draft === null) {
                return;
            }
            $target = ['locale' => $row->locale, 'hash' => $row->hash, 'path_hash' => $row->path_hash, 'nth' => $row->nth];
            $this->record($target, 'discard', $row->draft, $row->published ?? $row->original, $userId);
            if ($row->published === null) {
                DB::table('studio_overrides')->where('id', $id)->delete();
            } else {
                DB::table('studio_overrides')->where('id', $id)->update(['draft' => null, 'updated_at' => now()]);
            }
        });
    }

    /** Back to the text written in the code. */
    public function restore(string $locale, string $original, ?string $path = null, int $nth = 0, ?int $userId = null): void
    {
        DB::transaction(function () use ($locale, $original, $path, $nth, $userId) {
            $target = $this->target($locale, $original, $path, $nth);
            $row = DB::table('studio_overrides')->where($target)->lockForUpdate()->first();
            if (! $row) {
                return;
            }
            $this->record($target, 'restore', $row->draft ?? $row->published, $row->original, $userId);
            DB::table('studio_overrides')->where('id', $row->id)->delete();
        });
        $this->forget();
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function load(bool $withDrafts): array
    {
        $map = [];
        foreach (DB::table('studio_overrides')->get() as $row) {
            $value = $withDrafts ? ($row->draft ?? $row->published) : $row->published;
            if ($value !== null) {
                $map["$row->locale|$row->hash|$row->path_hash|$row->nth"] = $value;
            }
        }

        return $map;
    }

    private function target(string $locale, string $original, ?string $path, int $nth): array
    {
        return [
            'locale' => $locale,
            'hash' => TextKey::hash(TextKey::normalize($original)),
            'path_hash' => $path === null ? '*' : TextKey::pathHash($path),
            'nth' => $nth,
        ];
    }

    private function record(array $target, string $action, ?string $before, ?string $after, ?int $userId): void
    {
        DB::table('studio_revisions')->insert($target + [
            'action' => $action, 'before' => $before, 'after' => $after, 'user_id' => $userId, 'created_at' => now(),
        ]);
    }
}
