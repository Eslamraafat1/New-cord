<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/admin';

    

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // The site's style files in the colours and fonts chosen in the dashboard
            Route::get('themed/{version}/{file}', \App\Http\Controllers\ThemeController::class)->where('file', '.+\.css');

            Route::middleware('web', 'set_local_arabic')
                ->group(base_path('routes/web.php'));

            Route::middleware(['web', 'auth', 'admin.language'])
                ->prefix('admin/studio')
                ->name('studio.')
                ->group(base_path('routes/studio.php'));
            Route::redirect('studio', '/admin/studio');

            Route::middleware(['web', 'admin.language', 'admin.search'])
                ->prefix('/admin')
                ->namespace($this->namespace)
                ->group(base_path('routes/dashboard.php'));
        });


    // Route::model('categoriesblog', Categoryblog::class);
    }
}
