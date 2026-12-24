<?php

namespace App\Support;

use App\Models\Offer;

/**
 * Builds a safe URL for the opposite language of the current frontend page.
 *
 * The old implementation stripped the first three characters of the path when
 * the app was in Arabic. Any Arabic-looking page without the "ar/" prefix (for
 * example /depuzzle, which used to be forced to Arabic) produced /uzzle and a
 * 404. This class only removes a real "ar/" prefix and keeps query strings.
 */
class LocaleUrl
{
    public static function alternate(): string
    {
        $isArabic = app()->getLocale() === 'ar';
        $path = trim(request()->path(), '/');
        $query = request()->getQueryString();

        // Service slugs are different in each language and must be translated.
        if (preg_match('#^(?:ar/)?Services/([^/]+)$#u', $path, $matches)) {
            $slug = urldecode($matches[1]);
            $column = $isArabic ? 'slug_ar' : 'slug_en';
            $offer = Offer::where($column, $slug)->first();

            if ($offer) {
                $targetSlug = rawurlencode($isArabic ? $offer->slug_en : $offer->slug_ar);
                $targetPath = $isArabic ? 'Services/' . $targetSlug : 'ar/Services/' . $targetSlug;

                return self::withQuery(url($targetPath), $query);
            }
        }

        if ($isArabic) {
            $targetPath = $path === 'ar' ? '' : preg_replace('#^ar/#', '', $path);
            $url = $targetPath === '' ? url('/') : url($targetPath);
        } else {
            $url = $path === '' ? url('ar') : url('ar/' . $path);
        }

        return self::withQuery($url, $query);
    }

    private static function withQuery(string $url, ?string $query): string
    {
        return $query ? $url . '?' . $query : $url;
    }
}
