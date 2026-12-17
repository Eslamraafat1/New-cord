<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @param string $locale
     * @return mixed
     */
   public function handle($request, Closure $next)
{
    $locale = $request->segment(1); // Get the first segment of the URL

    if (in_array($locale, ['ar', 'en'])) {
        app()->setLocale($locale); // Set the locale
    } else {
        app()->setLocale('en'); // Default to English
    }

    return $next($request);
}

}
