<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\MarketingNews;
use DB;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $locale = app()->getLocale(); // Get current language

        // Build locale-specific fields
        $titleField = 'title_' . $locale;
        $descriptionField = 'description_' . $locale;
        $contentField = 'content_' . $locale;
        $slugField = 'slug_' . $locale;
        $altImageField = 'alt_image_' . $locale;

        // Search in News table with flexible LIKE conditions
        $newsResults = News::where($titleField, 'LIKE', '%' . $query . '%')
                        ->orWhere($descriptionField, 'LIKE', '%' . $query . '%')
                        ->orWhere($contentField, 'LIKE', '%' . $query . '%')
                        ->get([
                            $titleField . ' as title',
                            $descriptionField . ' as description',
                            $contentField . ' as content',
                            $slugField . ' as slug',
                            'image',
                            $altImageField . ' as alt_image',
                            DB::raw("'news' as type")
                        ]);

        // Search in MarketingNews table with flexible LIKE conditions
        $marketingNewsResults = MarketingNews::where($titleField, 'LIKE', '%' . $query . '%')
                        ->orWhere($descriptionField, 'LIKE', '%' . $query . '%')
                        ->orWhere($contentField, 'LIKE', '%' . $query . '%')
                        ->get([
                            $titleField . ' as title',
                            $descriptionField . ' as description',
                            $contentField . ' as content',
                            $slugField . ' as slug',
                            'image',
                            $altImageField . ' as alt_image',
                            DB::raw("'marketing_news' as type")
                        ]);

        // Merge results and set the URL for each item based on the type and language
        $results = $newsResults->merge($marketingNewsResults)->map(function ($item) use ($locale) {
            // Dynamically generate URLs for both languages
            $basePath = $locale === 'ar' ? '/ar' : '';
            $item->url = url($basePath . '/' . $item->type . '/' . $item->slug);
            return $item;
        });

        return view('search-results', ['results' => $results, 'query' => $query]);
    }
}
