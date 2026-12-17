<?php

namespace App\Http\Controllers\Frontend\Categories;


use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\CategoryStoreRequest;
use App\Http\Requests\Categories\CategoryUpdateRequest;
use App\Models\Category;
use App\Repositories\Categories\CategoriesRepositories;
use Illuminate\Http\RedirectResponse;

class CategoriesController extends Controller
{
    
        public function index()
    {
        $categories = Category::with(['articles' => function($query) {
            $query->where('is_published', 1);
        }])->get();
    
        return view('frontend.your_view', compact('categories'));
    }
    public function show($slug)
    {
        $isAr = app()->getLocale() === 'ar';

        // Fetch the category by its own language slug (or by ID for legacy Arabic URLs)
        $category = is_numeric($slug)
            ? Category::find($slug)
            : Category::where($isAr ? 'slug_ar' : 'slug_en', $slug)->first();

        if (!$category) {
            // The slug belongs to the other language -> permanent redirect to the right URL
            $other = is_numeric($slug)
                ? null
                : Category::where($isAr ? 'slug_en' : 'slug_ar', $slug)->first();

            if ($other) {
                $target = $isAr
                    ? url('/ar/portfolio/' . rawurlencode($other->slug_ar ?: $other->id))
                    : url('/portfolio/' . rawurlencode($other->slug_en));

                return redirect()->to($target, 301);
            }

            abort(404);
        }

        // Get all articles related to this category where is_published = 1
        $articles = $category->articles()->where('is_published', 1)->orderByDesc('id')->paginate(10);

        // Pass the category and its articles to the view
        return view('frontend.categories.show', compact('category', 'articles'));
    }
}