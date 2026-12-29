<?php

namespace App\Http\Middleware;

use App\Studio\HtmlSegments;
use App\Studio\PageTexts;
use Closure;
use Illuminate\Http\Request;
use Throwable;

/**
 * Shows the dashboard in English, or in Arabic for whoever chose it. Only labels change,
 * on the way out: the application locale stays as it was, because records are looked up by it.
 */
class AdminLanguage
{
    public const COOKIE = 'admin_lang';

    private const SIDES = [
        'ar' => ['ar' => 'عربي', 'arabic' => 'عربي', 'en' => 'إنجليزي', 'english' => 'إنجليزي'],
        'en' => ['ar' => 'Arabic', 'arabic' => 'Arabic', 'en' => 'English', 'english' => 'English'],
    ];

    private string $lang = 'en';

    public function handle(Request $request, Closure $next)
    {
        $this->lang = $request->cookie(self::COOKIE) === 'ar' ? 'ar' : 'en';
        $translator = app('translator');
        $translator->setLocale($this->lang);
        if ($this->lang === 'en') {
            // The site's English file has Arabic wording for some of these. Corrected for the dashboard only.
            $translator->load('*', 'system', 'en');
            $translator->addLines(require resource_path('lang/admin-english.php'), 'en');
        }
        $response = $next($request);

        try {
            $html = $response->getContent();
            if (is_string($html) && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
                $response->setContent($this->translate($html));
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function translate(string $html): string
    {
        $labels = require resource_path($this->lang === 'ar' ? 'lang/admin-labels.php' : 'lang/admin-labels-en.php');
        $changes = [];
        foreach (HtmlSegments::find($html) as [$offset, $size, $encoding, $kind, $text]) {
            // Plain table cells and <bdi> hold records and names, not labels.
            if (! in_array($kind, ['text:td', 'text:bdi'], true) && ($label = $this->label($text, $labels)) !== null) {
                $changes[] = [$offset, $size, HtmlSegments::encode($label, $encoding)];
            }
        }

        return PageTexts::splice($html, $changes);
    }

    private function label(string $text, array $labels): ?string
    {
        $key = mb_strtolower(trim($text, " :*\u{2190}+"));
        // Translation keys the language files never had, e.g. "system.slug_en"
        if (preg_match('/^system\.([a-z_-]+?)(?:_(ar|en))?( \((?:ar|en)\))?$/', $key, $m)) {
            $name = strtr($m[1], '_-', '  ');
            $labels += $this->lang === 'en' ? [$name => ucfirst($name)] : [];
            $key = $name . ($m[3] ?? (empty($m[2]) ? '' : " ($m[2])"));
        }
        // "Title (EN)", "Title (Arabic) *", "Title | site name"
        if (preg_match('/^(.+?)\s*\((ar|en|arabic|english)\)$/u', $key, $m)) {
            $name = $labels[trim($m[1], ' :')] ?? null;
            // Already-translated names keep their wording: "عنوان (EN)", "Title (EN)"
            if ($name === null && ($this->lang === 'en' || preg_match('/\p{Arabic}/u', $m[1]))) {
                $name = ucfirst(trim(preg_replace('/\([^()]*\)[\s*:]*$/', '', $text), ' :*'));
            }

            return $name === null ? null : $name . ' (' . self::SIDES[$this->lang][$m[2]] . ')';
        }
        if (isset($labels[$key])) {
            return $labels[$key];
        }
        // "News created successfully.", "Piece removed."
        if ($this->lang === 'ar' && preg_match('/^[\w\s-]{2,40} (created|added|updated|saved|deleted|removed)(?: successfully)?[.!]?$/', $key, $m)) {
            return ['created' => 'اتضاف بنجاح.', 'added' => 'اتضاف بنجاح.', 'deleted' => 'اتمسح بنجاح.', 'removed' => 'اتمسح بنجاح.'][$m[1]] ?? 'التعديلات اتحفظت.';
        }
        if (preg_match('/^(.+?) \| (.+)$/u', $text, $m)) {
            $title = $this->label($m[1], $labels);
            $site = $this->label($m[2], $labels);

            return $title === null && $site === null ? null : ($title ?? $m[1]) . ' | ' . ($site ?? $m[2]);
        }

        return null;
    }
}
