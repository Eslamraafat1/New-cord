<?php
namespace App\Http\Controllers\Frontend\MarketingNews;

use App\Http\Controllers\Controller;
use App\Models\MarketingNews;
use App\Repositories\MarketingNews\MarketingNewsRepository;
use App\Models\PageSetting;


class MarketingNewsController extends Controller
{
    public function index()
    {
        $marketingNews = MarketingNews::where('is_published', 1)
        ->orderBy('created_at', 'desc')
        ->paginate(9);
        $pageSetting = PageSetting::where('page_name', 'marketingnews')->firstOrFail();
   $metaTitleEn = $news->meta_title_en ?? 'Our Board'; // Default value
    $metaTitleAr = $news->meta_title_ar ?? 'الإدارة';   // Default value
    $metaDescriptionEn = $news->meta_description_en ?? 'Default meta description in English';
    $metaDescriptionAr = $news->meta_description_ar ?? 'الوصف الافتراضي بالعربية';
        return view('frontend.marketing_news.index', compact('marketingNews','pageSetting','metaDescriptionEn','metaDescriptionAr','metaTitleEn', 'metaTitleAr'));
    }


    public function show($slug)
{
    $isAr = app()->getLocale() === 'ar';

    // Match only this language's slug, so every article has exactly one URL per language
    $marketingNews = MarketingNews::where($isAr ? 'slug_ar' : 'slug_en', $slug)->first();

    if (!$marketingNews) {
        // The slug belongs to the other language -> permanent redirect to the right URL
        $other = MarketingNews::where($isAr ? 'slug_en' : 'slug_ar', $slug)->first();

        if ($other) {
            $target = $isAr
                ? url('/ar/marketing_news/' . rawurlencode($other->slug_ar))
                : url('/marketing_news/' . rawurlencode($other->slug_en));

            return redirect()->to($target, 301);
        }

        abort(404);
    }

    if (!$marketingNews->is_published) {
        abort(404);
    }
        $pageSetting = PageSetting::where('page_name', 'marketingnews')->firstOrFail();

    $relatedNews = MarketingNews::where('is_published', 1)
                        ->where('category_id', $marketingNews->category_id)
                        ->where('id', '!=', $marketingNews->id)
                        ->orderBy('created_at', 'desc')
                        ->take(4)
                        ->get();
 
        $metaTitleEn = $marketingNews->meta_title_en ?? 'Our Board';
    $metaTitleAr = $marketingNews->meta_title_ar ?? 'الإدارة';
    $metaDescriptionEn = $marketingNews->meta_description_en ?? 'Default meta description in English';
    $metaDescriptionAr = $marketingNews->meta_description_ar ?? 'الوصف الافتراضي بالعربية';
    return view('frontend.marketing_news.show', ['metaTitleEn' => $marketingNews->meta_title_en ?? 'Our Board',
            'metaTitleAr' => $marketingNews->meta_title_ar ?? 'الإدارة',
            'metaDescriptionEn' => $marketingNews->meta_description_en ?? 'Default meta description in English',
            'metaDescriptionAr' => $marketingNews->meta_description_ar ?? 'الوصف الافتراضي بالعربية',
            ],  compact('marketingNews', 'relatedNews','metaTitleEn', 'metaTitleAr','pageSetting'));
}

}
