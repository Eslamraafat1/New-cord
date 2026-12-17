<?php

namespace App\Http\Controllers\Frontend\Articles;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Repositories\Articles\ArticlesRepositories;

class ArticlesController extends Controller
{
    /**
     * Get articles page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # Repository to list articles.
        $articles = app(ArticlesRepositories::class)->list(9);

        return view('frontend.articles.index', compact('articles'));
    }

    /**
     * Get page to display articles details.
     *
     * @param Article $article
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show($slug_en, $articles = null)
    {
        if ($articles) {
            $article = Article::where('slug_en', $articles)->first();

            if (!$article && ($alt = Article::where('slug_ar', $articles)->first())) {
                return redirect()->to(route('front.article.show.ar', [$alt->slug_ar]), 301);
            }
        } else {
            $article = Article::where('slug_ar', $slug_en)->first();

            if (!$article && ($alt = Article::where('slug_en', $slug_en)->first())) {
                $target = $alt->category
                    ? route('front.article.show', [$alt->category->slug_en, $alt->slug_en])
                    : route('front.article.show.ar', [$alt->slug_ar]);

                return redirect()->to($target, 301);
            }
        }

        if(!$article){
            // Arabic single-param: fall back to category lookup
            if (!$articles) {
                $category = is_numeric($slug_en)
                    ? Category::find($slug_en)
                    : Category::where('slug_ar', $slug_en)->first();

                if (!$category && !is_numeric($slug_en)) {
                    $category = Category::where('slug_en', $slug_en)->first();
                }

                if ($category) {
                    $articles = $category->articles()->where('is_published', 1)->paginate(10);
                    return view('frontend.categories.show', compact('category', 'articles'));
                }
            }
            abort(404);
        }
        // Fetch related articles
        $relatedArticles = Article::where('category_id', $article->category_id)
                                  ->where('id', '!=', $article->id)
                                  ->orderBy('created_at', 'desc')
                                  ->take(4)
                                  ->get();

        return view('frontend.articles.show', compact('article', 'relatedArticles'));
    }

    public function showcat($id)
    {
        // Fetch the article by its ID
        $article = Article::where('id', $id)->where('is_published', 1)->firstOrFail();
    
        // Get the category associated with the article
        $category = $article->category;
    
        // Get other published articles in the same category
        $articles = $category->articles()->where('is_published', 1)->paginate(9);
    
        return view('frontend.articles.showcat', compact('article', 'articles'));
    }
    
}
