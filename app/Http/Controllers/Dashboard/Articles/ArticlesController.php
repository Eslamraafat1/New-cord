<?php

namespace App\Http\Controllers\Dashboard\Articles;

use App\Http\Controllers\Controller;
use App\Http\Requests\Articles\ArticleStoreRequest;
use App\Http\Requests\Articles\ArticleUpdateRequest;
use App\Models\Article;
use App\Models\Category;
use App\Repositories\Articles\ArticlesRepositories;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class ArticlesController extends Controller
{
    protected $model;
    

    public function __construct(ArticlesRepositories $articlesRepositories)
    {
        $this->model = $articlesRepositories;
    }

    public function index()
    {
        $articles = $this->model->get();
        return view('dashboard.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('dashboard.articles.create', compact('categories'));
    }

    public function store(ArticleStoreRequest $request)
    {
        $data = $request->validated();
        $data['category_id'] = $request->input('category_id');
        $data['is_published'] = $request->has('status') ? 1 : 0;

        if (!$this->model->create($data))
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('articles.index')->with('success', __('system.created'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('dashboard.articles.edit', compact('article', 'categories'));
    }

    public function update(ArticleUpdateRequest $request, Article $article)
    {
        $data = $request->validated();
        $data['category_id'] = $request->input('category_id');
        $data['is_published'] = $request->has('status') ? 1 : 0;

        if (!$this->model->update($article, $data))
            return redirect()->back()->with('warning', __('messages.field_process'));
    
        return redirect()->route('articles.index')->with('success', __('system.updated'));
    }

    public function destroy(Article $article)
    {
        if (!$this->model->delete($article))
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('articles.index')->with('success', __('system.deleted'));
    }
     /**
     * Display the dashboard with recent articles.
     *
     * @return View
     */
    public function dashboard(): View
    {
        // Fetch the latest 5 articles
        $articles = $this->model->get(5);

        // Pass the articles to the dashboard view
        return view('dashboard.home.home', compact('articles'));
    }
}
