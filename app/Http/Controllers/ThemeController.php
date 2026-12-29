<?php

namespace App\Http\Controllers;

use App\Support\SiteParts;
use App\Support\SiteTheme;

class ThemeController extends Controller
{
    public function __invoke(string $version, string $file)
    {
        $theme = SiteParts::saved('theme');
        $css = SiteTheme::sheet($file, $theme);
        abort_if($css === null, 404);
        // Pages opened before the last change still ask for the old version.
        $keep = $version === SiteTheme::version($theme) ? 'public, max-age=31536000, immutable' : 'no-store';

        return response($css, 200, ['Content-Type' => 'text/css; charset=utf-8', 'Cache-Control' => $keep]);
    }
}
