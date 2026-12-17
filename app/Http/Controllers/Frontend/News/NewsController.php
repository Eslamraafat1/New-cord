<?php

namespace App\Http\Controllers\Frontend\News;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\PageSetting;


class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', 1)
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
        $pageSetting = PageSetting::where('page_name', 'news')->firstOrFail();
   $metaTitleEn = $news->meta_title_en ?? 'Our Board'; // Default value
    $metaTitleAr = $news->meta_title_ar ?? 'الإدارة';   // Default value
    $metaDescriptionEn = $news->meta_description_en ?? 'Default meta description in English';
    $metaDescriptionAr = $news->meta_description_ar ?? 'الوصف الافتراضي بالعربية';
        return view('frontend.news.index', compact('news','pageSetting','metaDescriptionEn','metaDescriptionAr','metaTitleEn', 'metaTitleAr'));
    }
    
    public function show($slug)
{
        $isAr = app()->getLocale() === 'ar';

        // Match only this language's slug, so every article has exactly one URL per language
        $news = News::where($isAr ? 'slug_ar' : 'slug_en', $slug)->first();

        if (!$news) {
            // The slug belongs to the other language -> permanent redirect to the right URL
            $other = News::where($isAr ? 'slug_en' : 'slug_ar', $slug)->first();

            if ($other) {
                $target = $isAr
                    ? url('/ar/news/' . rawurlencode($other->slug_ar))
                    : url('/news/' . rawurlencode($other->slug_en));

                return redirect()->to($target, 301);
            }

            abort(404);
        }

    if (!$news->is_published) {
    abort(404);
}
        $pageSetting = PageSetting::where('page_name', 'news')->firstOrFail();

    $relatedNews = News::where('is_published', 1)
                        ->where('category_id', $news->category_id)
                        ->where('id', '!=', $news->id)
                        ->orderBy('created_at', 'desc')
                        ->take(4)
                        ->get();
 
         $metaTitleEn = $news->meta_title_en ?? 'Our Board'; // Default value
    $metaTitleAr = $news->meta_title_ar ?? 'الإدارة';   // Default value
    $metaDescriptionEn = $news->meta_description_en ?? 'Default meta description in English';
    $metaDescriptionAr = $news->meta_description_ar ?? 'الوصف الافتراضي بالعربية';
    return view('frontend.news.show', ['metaTitleEn' => $news->meta_title_en ?? 'Our Board',
            'metaTitleAr' => $news->meta_title_ar ?? 'الإدارة',
            'metaDescriptionEn' => $news->meta_description_en ?? 'Default meta description in English',
            'metaDescriptionAr' => $news->meta_description_ar ?? 'الوصف الافتراضي بالعربية',
            ],  compact('news', 'relatedNews','metaDescriptionEn','metaDescriptionAr','metaTitleEn', 'metaTitleAr','pageSetting'));
}

}
