<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class HreflangHelper
{
    public static function generateHreflangTags()
    {
        $locales = config('app.locales');
        $routeName = Route::currentRouteName();
        $hreflangTags = '';

        foreach ($locales as $locale) {
            try {
                // Generate URL with the locale
                $url = route($routeName, ['locale' => $locale] + self::getRouteParameters());
                $hreflangTags .= "<link rel=\"alternate\" hreflang=\"$locale\" href=\"$url\" />\n";
            } catch (\Exception $e) {
                // Handle exception if route cannot be generated
                // For example, you could log the error or provide fallback logic
                continue;
            }
        }

        // Add x-default
        $defaultLocale = config('app.fallback_locale');
        try {
            $defaultUrl = route($routeName, ['locale' => $defaultLocale] + self::getRouteParameters());
            $hreflangTags .= "<link rel=\"alternate\" hreflang=\"x-default\" href=\"$defaultUrl\" />\n";
        } catch (\Exception $e) {
            // Handle exception if route cannot be generated
        }

        return $hreflangTags;
    }

    private static function getRouteParameters()
    {
        // Define your default or current route parameters here
        // Example for 'front.offer.product.index': return ['offer' => 1];
        // Customize as per your route parameters needs

        // Return an empty array if no default parameters are needed
        return [];
    }
}
