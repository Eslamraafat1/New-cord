<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Studio\OverrideStore;
use App\Studio\TextKey;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TextsController extends Controller
{
    private const PER_PAGE = 40;

    public function __construct(private OverrideStore $store)
    {
    }

    public function pages()
    {
        $pages = DB::table('studio_pages as p')->leftJoin('studio_pages as q', 'q.path_hash', '=', 'p.pair_hash')
            ->orderByRaw('CHAR_LENGTH(p.path) - CHAR_LENGTH(REPLACE(p.path, "/", ""))')->orderBy('p.path')
            ->get(['p.path', 'p.locale', 'p.title', 'q.path as pair']);

        return ['pages' => $pages];
    }

    /** The "all texts" screen: every text with its counterpart in the other language. */
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:200',
            'locale' => 'nullable|in:ar,en',
            'source' => 'nullable|in:interface,db,all',
            'state' => 'nullable|in:edited,draft',
        ]);
        $query = DB::table('studio_texts as t')->leftJoin('studio_texts as p', 'p.id', '=', 't.pair_id')
            ->where('t.locale', $filter['locale'] ?? 'ar');

        match ($filter['source'] ?? 'interface') {
            'interface' => $query->whereIn('t.source', ['code', 'lang']),
            'db' => $query->where('t.source', 'db'),
            default => null,
        };
        if ($q = trim($filter['q'] ?? '')) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(fn (Builder $w) => $w->where('t.original', 'like', $like)->orWhere('p.original', 'like', $like)
                ->orWhereExists(fn (Builder $e) => $this->overridesOf($e, 't')
                    ->where(fn ($v) => $v->where('o.draft', 'like', $like)->orWhere('o.published', 'like', $like))));
        }
        if ($state = $filter['state'] ?? null) {
            $query->where(function (Builder $w) use ($state) {
                foreach (['t', 'p'] as $side) {
                    $w->orWhereExists(function (Builder $e) use ($side, $state) {
                        $this->overridesOf($e, $side);
                        $state === 'draft' && $e->whereNotNull('o.draft');
                    });
                }
            });
        }

        $page = $query->orderBy('t.id')->select('t.id', 't.pair_id')->paginate(self::PER_PAGE);
        $texts = $this->describe($page->getCollection()->flatMap(fn ($r) => [$r->id, $r->pair_id])->filter()->unique());

        return [
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
            'rows' => $page->getCollection()->map(fn ($r) => ['text' => $texts[$r->id], 'pair' => $texts[$r->pair_id] ?? null])->values(),
        ];
    }

    /** Everything the edit panel needs about one text on one page. */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'locale' => 'required|in:ar,en',
            'original' => 'required|string',
            'path' => 'nullable|string',
            'nth' => 'nullable|integer|min:1',
        ]);
        $hash = TextKey::hash(TextKey::normalize($data['original']));
        $text = DB::table('studio_texts')->where(['locale' => $data['locale'], 'hash' => $hash])->first();
        $path = $data['path'] ?? null;
        $nth = $data['nth'] ?? null;

        $pair = null;
        $pairPath = null;
        $pairNth = null;
        if ($text && $path !== null && $nth) {
            $found = DB::table('studio_occurrences as o')->join('studio_pairs as p', 'p.occurrence_id', '=', 'o.id')
                ->join('studio_occurrences as c', 'c.id', '=', 'p.pair_occurrence_id')
                ->where(['o.path_hash' => TextKey::pathHash($path), 'o.text_id' => $text->id, 'o.nth' => $nth])
                ->first(['c.text_id', 'c.path', 'c.nth']);
            [$pair, $pairPath, $pairNth] = $found ? [$found->text_id, $found->path, $found->nth] : [null, null, null];
        }
        $pair ??= $path === null ? $text?->pair_id : null;
        $texts = $this->describe(collect([$text?->id, $pair])->filter());

        $main = $text ? $texts[$text->id] : [
            'id' => null, 'locale' => $data['locale'], 'original' => TextKey::normalize($data['original']),
            'source' => 'new', 'refs' => [], 'pages' => 0,
            'overrides' => $this->overrides($data['locale'], [TextKey::normalize($data['original'])])->values(),
        ];

        return [
            'text' => $main + ['path' => $path, 'nth' => $nth],
            'pair' => $pair ? $texts[$pair] + ['path' => $pairPath, 'nth' => $pairNth] : null,
        ];
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'publish' => 'boolean',
            'items' => 'required|array|max:10',
            'items.*.locale' => 'required|in:ar,en',
            'items.*.original' => 'required|string',
            'items.*.value' => 'required|string',
            'items.*.path' => 'nullable|string',
            'items.*.nth' => 'nullable|integer|min:0',
        ], ['items.*.value.required' => 'النص مينفعش يبقى فاضي.']);

        DB::transaction(function () use ($data, $request) {
            foreach ($data['items'] as $item) {
                // TrimStrings and ConvertEmptyStringsToNull turn the home page's "" into null.
                $target = [$item['locale'], $item['original'], $this->path($item['path'] ?? null), (int) ($item['nth'] ?? 0)];
                $this->store->saveDraft($target[0], $target[1], $item['value'], $target[2], $target[3], $request->user()->id);
                if ($data['publish'] ?? false) {
                    $this->store->publish(...[...$target, $request->user()->id]);
                }
            }
        });
        $this->store->forget();

        return ['ok' => true, 'drafts' => $this->draftCount()];
    }

    public function restore(Request $request)
    {
        $id = $request->validate(['id' => 'required|integer'])['id'];
        if ($row = DB::table('studio_overrides')->find($id)) {
            $this->store->restore($row->locale, $row->original, $row->path, $row->nth, $request->user()->id);
        }

        return ['ok' => true, 'drafts' => $this->draftCount()];
    }

    public function changes()
    {
        $rows = DB::table('studio_overrides as o')->leftJoin('users as u', 'u.id', '=', 'o.updated_by')
            ->orderByRaw('o.draft IS NULL')->orderByDesc('o.updated_at')->limit(500)
            ->get(['o.id', 'o.locale', 'o.original', 'o.path', 'o.nth', 'o.draft', 'o.published', 'o.updated_at', 'u.name as user']);

        return ['changes' => $rows, 'drafts' => $this->draftCount()];
    }

    public function publish(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'];
        foreach (DB::table('studio_overrides')->whereIn('id', $ids)->whereNotNull('draft')->get() as $row) {
            $this->store->publish($row->locale, $row->original, $row->path, $row->nth, $request->user()->id);
        }

        return ['ok' => true, 'drafts' => $this->draftCount()];
    }

    public function discard(Request $request)
    {
        $this->store->discardDraft($request->validate(['id' => 'required|integer'])['id'], $request->user()->id);

        return ['ok' => true, 'drafts' => $this->draftCount()];
    }

    public function history()
    {
        $rows = DB::table('studio_revisions as r')->leftJoin('users as u', 'u.id', '=', 'r.user_id')
            ->orderByDesc('r.id')->limit(200)
            ->get(['r.id', 'r.locale', 'r.action', 'r.before', 'r.after', 'r.created_at', 'u.name as user']);

        return ['history' => $rows];
    }

    private function path(?string $path): ?string
    {
        // "/" is the English home page; null means the whole site.
        return $path === null ? null : TextKey::path($path);
    }

    private function draftCount(): int
    {
        return DB::table('studio_overrides')->whereNotNull('draft')->count();
    }

    private function overridesOf(Builder $query, string $alias): Builder
    {
        return $query->from('studio_overrides as o')->whereColumn('o.hash', "$alias.hash")->whereColumn('o.locale', "$alias.locale");
    }

    /** @return Collection<int, array> keyed by text id */
    private function describe(Collection $ids): Collection
    {
        $pages = DB::table('studio_occurrences')->whereIn('text_id', $ids)->groupBy('text_id')
            ->get(['text_id', DB::raw('COUNT(DISTINCT path_hash) as pages'), DB::raw('MIN(path) as sample')])->keyBy('text_id');
        $rows = DB::table('studio_texts')->whereIn('id', $ids)->get()->keyBy('id');
        $overrides = collect(['ar', 'en'])->mapWithKeys(fn ($locale) => [
            $locale => $this->overrides($locale, $rows->where('locale', $locale)->pluck('original')->all()),
        ]);

        return $rows->map(fn ($row) => [
            'id' => $row->id,
            'locale' => $row->locale,
            'original' => $row->original,
            'source' => $row->source,
            'refs' => json_decode($row->source_ref ?? '[]'),
            'pages' => $pages[$row->id]->pages ?? 0,
            'sample' => $pages[$row->id]->sample ?? null,
            'overrides' => $overrides[$row->locale]->whereIn('hash', $this->hashes($row->original))->values(),
        ]);
    }

    /** Edits made to these exact texts or to their number patterns. */
    private function overrides(string $locale, array $originals): Collection
    {
        $hashes = array_merge([], ...array_map(fn ($o) => $this->hashes($o), $originals));

        return DB::table('studio_overrides')->where('locale', $locale)->whereIn('hash', $hashes)
            ->get(['id', 'hash', 'original', 'path', 'nth', 'draft', 'published']);
    }

    private function hashes(string $original): array
    {
        return array_values(array_unique([TextKey::hash($original), TextKey::hash(TextKey::pattern($original))]));
    }
}
