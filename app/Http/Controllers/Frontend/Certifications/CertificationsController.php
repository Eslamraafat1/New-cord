<?php

namespace App\Http\Controllers\Frontend\Certifications;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Repositories\Categories\CategoriesRepositories;
use App\Repositories\Certifications\CertificationsRepositories;

class CertificationsController extends Controller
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

        return view('frontend.certifications.categories', compact('categories'));
    }

    /**
     * Get certifications page.
     *
     * @param Category $category
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Category $category)
    {
        # Repository to list certifications.
        $certifications = app(CertificationsRepositories::class)->list(['category' => $category->id], 12);

        return view('frontend.certifications.index', compact('certifications', 'category'));
    }
}
