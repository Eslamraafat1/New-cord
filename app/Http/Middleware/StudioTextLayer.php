<?php

namespace App\Http\Middleware;

use App\Studio\OverrideStore;
use App\Studio\PageMeta;
use App\Studio\PageTexts;
use App\Studio\Preview;
use App\Support\PackagesPage;
use App\Support\SiteDetails;
use App\Support\SiteParts;
use App\Support\SocialLinks;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Throwable;

/**
 * Shows texts, social accounts, packages and site details edited in the dashboard on the public site. With no matching edit, or
 * on any failure, the response is returned untouched.
 */
class StudioTextLayer
{
    private const ADMIN = ['admin', 'admin/*', 'dashboard', 'dashboard/*', 'studio', 'faqs', 'faqs/*', 'faqs-section', '_debugbar/*'];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            $html = $request->is(...self::ADMIN) ? null : $response->getContent();
            if (! is_string($html) || $html === '') {
                return $response;
            }
            // Error pages reach this point before their content type has been set.
            $type = $response->headers->get('Content-Type');
            if ($type === null ? ! preg_match('/^\s*<(?:!doctype\s+html|html)\b/i', $html) : ! str_contains($type, 'text/html')) {
                return $response;
            }
            $path = $request->path();
            $locale = $request->segment(1) === 'ar' ? 'ar' : 'en';
            $settings = (array) (View::getShared()['settings'] ?? []);
            $parts = SiteParts::apply($html, $path, $locale, $settings);
            $linked = SocialLinks::apply($parts, $settings);
            $linked = SiteDetails::apply($linked, $path, $locale, $settings);
            if (in_array($path, ['packages', 'ar/packages'], true)) {
                $linked = PackagesPage::apply($linked, $locale);
            }
            $titled = PageMeta::apply($linked, $path);
            if ($request->query(Preview::QUERY) && auth()->check()) {
                $response->setContent(Preview::render($titled, $locale, $path, app(OverrideStore::class)->map(true)));
                $response->headers->set('Cache-Control', 'no-store, private');

                return $response;
            }
            $edited = PageTexts::apply($titled, $locale, $path, app(OverrideStore::class)->map());
            if ($edited !== $html) {
                $original = $response->original ?? null;
                $response->setContent($edited);
                if ($original !== null) {
                    $response->original = $original;
                }
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $response;
    }
}
