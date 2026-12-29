<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use App\Repositories\Settings\SettingRepository;
use App\Support\SiteMenu;
use App\Support\SiteParts;
use App\Support\SiteTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SitePartsController extends Controller
{
    public function index()
    {
        return view('dashboard.site-parts.index', ['saved' => SiteParts::saved(), 'lists' => SiteMenu::lists()]);
    }

    public function store(Request $request, SettingRepository $settings)
    {
        $arabic = app('translator')->getLocale() === 'ar';
        $request->validate(['files.*' => 'nullable|file|max:30720']);
        $wrong = [];
        $new = [];

        foreach (SiteMenu::lists() as $list => $own) {
            $rows = SiteMenu::clean($list, array_values((array) $request->input("lists.$list", [])), $own);
            if ($rows !== null && $request->has("lists.$list")) {
                $new['lists'][$list] = $rows;
            }
            foreach ((array) $request->input("lists.$list", []) as $row) {
                if (str_starts_with((string) ($row['id'] ?? ''), 'x') && ! SiteParts::url($row['url_en'] ?? '') && ! SiteParts::url($row['url_ar'] ?? '') && trim(($row['en'] ?? '') . ($row['ar'] ?? '')) !== '') {
                    $wrong[] = $row['en'] ?? $row['ar'];
                }
            }
        }
        foreach (SiteParts::LINKS as $key => [, $en, $ar, $old]) {
            $typed = trim((string) $request->input("links.$key"));
            $scheme = strtok($old[0], ':');
            if (in_array($scheme, ['tel', 'mailto'], true) && $typed !== '') {
                $typed = $scheme . ':' . preg_replace('~^(tel|mailto):|\s~i', '', $typed);
            }
            if ($typed === '' || in_array($typed, $old, true)) {
                continue;
            }
            $url = SiteParts::url($typed);
            $url === null ? $wrong[] = $arabic ? $ar : $en : $new['links'][$key] = $url;
        }
        foreach (SiteParts::FILES as $key => [$kind, $en, $ar]) {
            $file = $request->file("files.$key");
            $good = $file && ($kind === 'pdf' ? $file->extension() === 'pdf' : in_array($file->extension(), ['png', 'jpg', 'jpeg', 'webp', 'gif'], true));
            if ($good) {
                $new['files'][$key] = Storage::url($file->store($kind === 'pdf' ? 'public/files' : 'public/settings'));
            } else {
                $file && $wrong[] = $arabic ? $ar : $en;
                $old = SiteParts::saved('files')[$key] ?? null;
                if ($old && ! $request->boolean("files_back.$key")) {
                    $new['files'][$key] = $old;
                }
            }
        }
        foreach (SiteParts::MESSAGES as $key => [, , $en, $ar]) {
            $this->texts($new, $wrong, 'messages', $key, ['en' => $en, 'ar' => $ar], $request);
        }
        foreach (['finder' => SiteParts::finder(), 'game' => SiteParts::game()] as $part => $texts) {
            foreach ($texts as $key => $sides) {
                $this->texts($new, $wrong, $part, $key, $sides, $request);
            }
        }
        foreach (SiteParts::EMAIL as $text) {
            $typed = trim((string) $request->input('email.' . md5($text)));
            if ($typed !== '' && $typed !== $text) {
                $new['email'][md5($text)] = $typed;
            }
        }
        $to = trim((string) $request->input('email_to'));
        if ($to !== '') {
            filter_var($to, FILTER_VALIDATE_EMAIL) ? $new['email_to'] = $to : $wrong[] = $to;
        }
        foreach (SiteParts::CODES as $name => [$label, $code]) {
            $typed = trim((string) $request->input('codes.' . md5($name)));
            // The whole tag may be pasted.
            $typed = preg_match('~content=["\']([^"\']+)~', $typed, $m) ? $m[1] : $typed;
            if ($typed !== '' && $typed !== $code) {
                preg_match('~^[\w.=-]+$~', $typed) ? $new['codes'][$name] = $typed : $wrong[] = $label;
            }
        }
        if ($theme = SiteTheme::clean((array) $request->input('colors', []), (array) $request->input('fonts', []))) {
            $new['theme'] = $theme;
        }

        $robots = trim(str_replace("\r\n", "\n", (string) $request->input('robots')));
        if (preg_match('~^\s*Disallow:\s*/\s*$~mi', $robots)) {
            $wrong[] = $arabic ? 'robots.txt: سطر "Disallow: /" بيشيل الموقع كله من جوجل' : 'robots.txt: the line "Disallow: /" takes the whole site off Google';
            $robots = SiteParts::robots();
        }
        if ($robots !== '' && $robots !== SiteParts::ROBOTS) {
            $new['robots'] = $robots;
        }
        // The web server answers with this file by itself, so the file has to change too.
        if (($new['robots'] ?? SiteParts::ROBOTS) !== SiteParts::robots() && @file_put_contents(public_path('robots.txt'), ($new['robots'] ?? SiteParts::ROBOTS) . "\n") === false) {
            $wrong[] = $arabic ? 'robots.txt: السيرفر مش سامح بالكتابة على الملف' : 'robots.txt: the server does not allow writing the file';
        }

        $settings->store([SiteParts::KEY => $new]);
        $back = redirect()->route('site-parts.index');

        return $wrong
            ? $back->with('warning', ($arabic ? 'باقي التعديلات اتحفظت. راجع دول: ' : 'The rest was saved. Check these: ') . implode($arabic ? '، ' : ', ', array_unique($wrong)))
            : $back->with('success', $arabic ? 'التعديلات اتحفظت وظهرت على الموقع.' : 'Saved. The changes are on the site.');
    }

    /** Keeps a text that differs from the site's own, unless a part the page fills in (:percent, {q}) was lost. */
    private function texts(array &$new, array &$wrong, string $part, string $key, array $sides, Request $request): void
    {
        foreach ($sides as $side => $text) {
            $typed = trim((string) ($request->input($part)[$key][$side] ?? ''));
            if ($typed === '' || $typed === $text) {
                continue;
            }
            preg_match_all('~:[a-z]+\b|\{\w+\}~', $text, $spots);
            $lost = array_filter($spots[0], fn ($spot) => ! str_contains($typed, $spot));
            $lost ? $wrong[] = "$text (" . implode(' ', $lost) . ')' : $new[$part][$key][$side] = $typed;
        }
    }
}
