<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Studio\SeoPages;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SeoController extends Controller
{
    public function index()
    {
        // The opening text of each page is only sent when that page is opened.
        $pages = array_map(function ($page) {
            unset($page['en']['excerpt'], $page['ar']['excerpt']);

            return $page;
        }, SeoPages::all());

        return response()->json(['pages' => $pages], 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function show(Request $request)
    {
        abort_unless($page = SeoPages::find((string) $request->query('key')), 404);

        return ['page' => $page];
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|max:80',
            'sides' => 'required|array:en,ar',
            'sides.*' => 'array:title,description',
            'sides.*.title' => 'nullable|string|max:' . SeoPages::TITLE_MAX,
            'sides.*.description' => 'nullable|string|max:' . (str_starts_with($request->input('key', ''), 'portfolio:') ? 191 : 320),
        ], [], ['sides.*.title' => 'title', 'sides.*.description' => 'description']);
        abort_unless($item = SeoPages::find($data['key']), 404);

        foreach ($data['sides'] as $side) {
            // Main pages may go back to their own wording; a record has nothing to go back to.
            if ($item['group'] !== 'main' && in_array(null, $side, true)) {
                throw ValidationException::withMessages(['title' => 'The Google title and description cannot be empty.']);
            }
        }
        foreach ($data['sides'] as $locale => $values) {
            SeoPages::save($data['key'], $locale, $values, $request->user()->id);
        }

        return ['page' => SeoPages::find($data['key'])];
    }
}
