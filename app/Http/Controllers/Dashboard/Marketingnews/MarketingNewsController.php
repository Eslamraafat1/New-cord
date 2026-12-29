<?php

namespace App\Http\Controllers\Dashboard\Marketingnews;

use App\Http\Controllers\Controller;
use App\Http\Requests\MarketingNews\MarketingNewsStoreRequest;
use App\Http\Requests\MarketingNews\MarketingNewsUpdateRequest;
use App\Models\MarketingNews;
use App\Models\MarketingNewsCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MarketingNewsController extends Controller
{
    public function index()
    {
        $marketingNews = MarketingNews::with('category')->paginate(10);
        return view('dashboard.marketing_news.index', compact('marketingNews'));
    }

    public function create()
    {
        $categories = MarketingNewsCategory::all();
        return view('dashboard.marketing_news.create', compact('categories'));
    }

    public function store(MarketingNewsStoreRequest $request)
    {
        $data = $request->validated();
        $data['is_published'] = $request->has('status') ? 1 : 0;

        if ($request->has('created_at')) {
            $data['created_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $request->input('created_at'))->format('Y-m-d H:i:s');
        } else {
            $data['created_at'] = now();
        }

        $data['slug_en'] = $request->input('slug_en') ?? Str::slug($data['title_en']);
        $data['slug_ar'] = $request->input('slug_ar') ?? Str::slug($data['title_ar'], '-');
        // Left empty, the page points to its own address.
        $data['canonical_en'] = $request->input('canonical_en');
        $data['canonical_ar'] = $request->input('canonical_ar');


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('marketing_news', 'public');
        }

        MarketingNews::create($data);

        return redirect()->route('marketing-news.index')->with('success', 'Marketing News created successfully.');
    }

    public function edit($slug)
    {
        $marketingNews = MarketingNews::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();
        $categories = MarketingNewsCategory::all();
        return view('dashboard.marketing_news.edit', compact('marketingNews', 'categories'));
    }

    public function update(MarketingNewsUpdateRequest $request, $slug)
    {
        $marketingNews = MarketingNews::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();

        $data = $request->validated();
        $data['is_published'] = $request->has('status') ? 1 : 0;

        if ($request->has('created_at')) {
            $data['created_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $request->input('created_at'))->format('Y-m-d H:i:s');
        }

        // Left empty, the page points to its own address. A new address drops the canonical of the old one.
        foreach (['en', 'ar'] as $lang) {
            $canonical = $request->input("canonical_$lang");
            $moved = $data["slug_$lang"] !== $marketingNews->{"slug_$lang"} && $canonical === $marketingNews->{"canonical_$lang"};
            $data["canonical_$lang"] = $moved ? null : $canonical;
        }

        if ($request->hasFile('image')) {
            if ($marketingNews->image) {
                Storage::delete('public/' . $marketingNews->image);
            }
            $data['image'] = $request->file('image')->store('marketing_news', 'public');
        }

        $marketingNews->update($data);

        return redirect()->route('marketing-news.index')->with('success', 'Marketing News updated successfully.');
    }

    public function destroy(MarketingNews $marketingNews)
    {
        if ($marketingNews->image) {
            Storage::delete('public/' . $marketingNews->image);
        }

        $marketingNews->delete();
        return redirect()->route('marketing-news.index')->with('success', 'Marketing News deleted successfully.');
    }
}
