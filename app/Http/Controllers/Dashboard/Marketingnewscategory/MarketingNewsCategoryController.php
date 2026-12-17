<?php

namespace App\Http\Controllers\Dashboard\Marketingnewscategory;

use App\Http\Controllers\Controller;
use App\Models\MarketingNewsCategory;
use App\Http\Requests\Marketingnewscategory\StoreMarketingNewsCategoryRequest;
use App\Http\Requests\Marketingnewscategory\UpdateMarketingNewsCategoryRequest;

class MarketingNewsCategoryController extends Controller
{
    public function index()
    {
        $categories = MarketingNewsCategory::paginate(10);
        return view('dashboard.marketing_news_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('dashboard.marketing_news_categories.create');
    }

    public function store(StoreMarketingNewsCategoryRequest $request)
    {
        MarketingNewsCategory::create($request->validated());
        return redirect()->route('marketing_news_categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(MarketingNewsCategory $marketing_news_category)
{
    return view('dashboard.marketing_news_categories.edit', compact('marketing_news_category'));
}


    public function update(UpdateMarketingNewsCategoryRequest $request, MarketingNewsCategory $marketing_news_category)
    {
        $marketing_news_category->update($request->validated());
        return redirect()->route('marketing_news_categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(MarketingNewsCategory $marketing_news_category)
    {
        $marketing_news_category->delete();
        return redirect()->route('marketing_news_categories.index')->with('success', 'Category deleted successfully.');
    }
}
