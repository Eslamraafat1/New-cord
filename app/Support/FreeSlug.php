<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** A page address made from a name, not used yet in that column. */
class FreeSlug
{
    public static function make(string $table, string $column, ?string $name): string
    {
        $slug = Str::slug((string) $name, '-', str_ends_with($column, '_ar') ? null : 'en') ?: 'item';
        $free = $slug;
        for ($n = 2; DB::table($table)->where($column, $free)->exists(); $n++) {
            $free = "$slug-$n";
        }

        return $free;
    }
}
