<?php

namespace App\Http\Controllers\Dashboard\News;

use App\Http\Controllers\Controller;
use App\Http\Requests\News\NewsStoreRequest;
use App\Http\Requests\News\NewsUpdateRequest;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('category')->paginate(10);
        return view('dashboard.news.index', compact('news'));
    }

    public function create()
    {
        $categories = NewsCategory::all();
        return view('dashboard.news.create', compact('categories'));
    }

    public function store(NewsStoreRequest $request)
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
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('news.index')->with('success', 'News created successfully.');
    }

    public function edit($slug)
    {
        $news = News::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();
        $categories = NewsCategory::all();
        return view('dashboard.news.edit', compact('news', 'categories'));
    }

   public function update(Request $request, $slug)
{
    // Find the news item by slug
    $news = News::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();

    // Validate the incoming request
    $data = $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'content_en' => 'required|string',
        'content_ar' => 'required|string',
        'image' => 'nullable|image|max:2048',
        'slug_en' => 'required|string|max:255',
        'slug_ar' => 'required|string|max:255',
        'meta_title_en' => 'nullable|string|max:255',
        'meta_title_ar' => 'nullable|string|max:255',
        'meta_description_en' => 'nullable|string|max:255',
        'meta_description_ar' => 'nullable|string|max:255',
        'alt_image_en' => 'nullable|string|max:255',
        'alt_image_ar' => 'nullable|string|max:255',
        'category_id' => 'required|exists:news_categories,id',
        'is_published' => 'sometimes|boolean',
        'canonical_en' => 'nullable|url|max:768',
        'canonical_ar' => 'nullable|url|max:768',
        'created_at' => 'nullable|date',
    ]);

    // Handle 'is_published' field
$data['is_published'] = $request->input('is_published', 0);

    // Handle 'created_at' field
    if ($request->has('created_at')) {
        $data['created_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $request->input('created_at'))->format('Y-m-d H:i:s');
    }

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($news->image) {
            Storage::delete('public/' . $news->image);
        }
        // Store new image
        $data['image'] = $request->file('image')->store('news', 'public');
    }

    // Left empty, the page points to its own address. A new address drops the canonical of the old one.
    foreach (['en', 'ar'] as $lang) {
        $canonical = $request->input("canonical_$lang");
        $moved = $data["slug_$lang"] !== $news->{"slug_$lang"} && $canonical === $news->{"canonical_$lang"};
        $data["canonical_$lang"] = $moved ? null : $canonical;
    }

    // Update the news item with validated data
    $news->update($data);

    // Redirect with a success message
    return redirect()->route('news.index')->with('success', 'News updated successfully.');
}



    public function destroy($slug)
    {
        $news = News::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();

        if ($news->image) {
            Storage::delete('public/' . $news->image);
        }

        $news->delete();
        return redirect()->route('news.index')->with('success', 'News deleted successfully.');
    }
      public function show($slug)
    {
        $locale = app()->getLocale();
        $slugField = $locale === 'ar' ? 'slug_ar' : 'slug_en';

        $news = News::where('slug_en', $slug)->orWhere('slug_ar', $slug)->firstOrFail();


        if (!$news->is_published) {
    abort(404);
}

        $relatedNews = News::where('is_published', 1)
            ->where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('frontend.news.show', compact('news', 'relatedNews'));
    }
}
