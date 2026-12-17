<?php

namespace App\Http\Controllers\Frontend\Galleries;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Repositories\Categories\CategoriesRepositories;
use App\Repositories\Galleries\GalleriesRepositories;
use App\Repositories\Partners\PartnersRepositories;
use Illuminate\Http\Request;

class GalleriesController extends Controller
{
    /**
     * Get certification categories page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function categories()
    {
        # Repository to list categories.
        $categories = app(CategoriesRepositories::class)->list();

        return view('frontend.galleries.categories', compact('categories'));
    }

    public function index(Category $category)
    {
        # List partners.
        $partners = app(PartnersRepositories::class)->list();

        # Repository to list galleries.
        $galleries = app(GalleriesRepositories::class)->list(['category' => $category->id], 12);

        return view('frontend.galleries.index', compact('galleries', 'category', 'partners'));
    }
}
