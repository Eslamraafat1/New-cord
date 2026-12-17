<?php

namespace App\Http\Controllers\Dashboard\News;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsCategory\NewsCategoryStoreRequest;
use App\Http\Requests\NewsCategory\NewsCategoryUpdateRequest;
use App\Models\NewsCategory;

class NewsCategoryController extends Controller
{
    public function index()
    {
        $categories = NewsCategory::paginate(10);
        return view('dashboard.news_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('dashboard.news_categories.create');
    }

    public function store(NewsCategoryStoreRequest $request)
    {
        NewsCategory::create($request->validated());
        return redirect()->route('news-categories.index')->with('success', 'News Category created successfully.');
    }

    public function edit(NewsCategory $newsCategory)
    {
        return view('dashboard.news_categories.edit', compact('newsCategory'));
    }

    public function update(NewsCategoryUpdateRequest $request, NewsCategory $newsCategory)
    {
        $newsCategory->update($request->validated());
        return redirect()->route('news-categories.index')->with('success', 'News Category updated successfully.');
    }

    public function destroy(NewsCategory $newsCategory)
    {
        $newsCategory->delete();
        return redirect()->route('news-categories.index')->with('success', 'News Category deleted successfully.');
    }

    
}
