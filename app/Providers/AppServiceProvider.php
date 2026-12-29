<?php

namespace App\Providers;

use App\Repositories\Settings\SettingRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Offer;
use App\Repositories\MarketingNews\MarketingNewsRepository;
use App\Models\MarketingNews;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(MarketingNewsRepository::class, function ($app) {
            return new MarketingNewsRepository(new MarketingNews());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultstringLength(191);

        Paginator::useBootstrap();

        # Settings repository
        $settings = app(SettingRepository::class)->list();

        View::share(['settings' => $settings]);
        \App\Support\SiteParts::translate();
        
        view()->composer(['frontend.layouts.master', 'frontend.offers.products'], function ($view) {

        $offers = Offer::whereNotIn("id", [7])->orderByRaw("id = 11 DESC, id ASC")->get(); // Fetch or filter offers as needed
        $view->with('offers', $offers);
    });
    }
}
