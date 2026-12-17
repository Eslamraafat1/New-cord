<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Repositories\Categories\CategoriesRepositories;
// use App\Repositories\Categoriesblog\CategoriesblogRepositories;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('frontend.*', function ($view) {
            $categories = app(CategoriesRepositories::class)->list();
            $view->with('categories', $categories);

            // $categoriesblog = app(CategoriesblogRepositories::class)->list();
            // $view->with('categoriesblogs', $categoriesblog);
        });
        
        // DashboardServiceProvider.php
        View::composer('dashboard.*', function ($view) {
            // If categories are needed, load them differently or skip this if not needed.
        });
    }
}

