<?php

namespace App\Http\Controllers\Frontend\Sitemap;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Article;
use App\Models\Product;
use App\Models\Category;
use App\Models\PageSetting;
use App\Models\Package;
use App\Models\MarketingNews;
use App\Models\CaseStudy;
use App\Models\Offer;


class SitemapGenerator extends Controller
{
       protected $sitemapContent = '';

    public function addUrlToSitemap($link, $lastmod = null, $priority = '0.80')
    {
        // Default to the current timestamp if no lastmod is provided
        $lastmod = $lastmod ?? now()->toAtomString();

        $urlTemplate = '<url>
            <loc>'.htmlspecialchars($link, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>
            <lastmod>'.$lastmod.'</lastmod>
            <priority>'.$priority.'</priority>
        </url>';

        $this->sitemapContent .= $urlTemplate . PHP_EOL;
    }

    public function generateSitemap()
    {
        // Start the sitemap file
        $startFile = '<?xml version="1.0" encoding="UTF-8"?>
        <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';

        $endFile = '</urlset>';
        
        
        
        // Add static routes
        $this->addStaticRoutes();

        // Add dynamic routes
        $this->addDynamicRoutes();
        
        
        

        // Combine the start, content, and end
        $sitemap = $startFile . PHP_EOL . $this->sitemapContent . $endFile;

        
        // Save the sitemap to a file or return it directly
        return response($sitemap, 200, ['Content-Type' => 'application/xml']);
        
    }
    
    
     /**
     * Add static routes to the sitemap.
     *
     * @return void
     */
    protected function addStaticRoutes()
    {
        $staticRoutes = [
            route('front.home'),
            route('front.about_us.page'),
            route('case.study'),
            route('front.contact.us.page'),
            route('privacyPolicy.page'),
        ];

        foreach ($staticRoutes as $route) {
            $this->addUrlToSitemap($route);
        }
    }
    
    
     /**
     * Add dynamic routes to the sitemap.
     *
     * @return void
     */
    protected function addDynamicRoutes()
    {
        // Add News
        $news = News::where('is_published', 1)->get(['id', 'slug_en', 'updated_at']);
        foreach ($news as $item) {
            $this->addUrlToSitemap(route('front.news.show', $item->slug_en), $item->updated_at->toAtomString());
        }

        // Add Articles
        // Only published articles; the URL needs the category slug and the article slug
        $articles = Article::where('is_published', 1)->with('category:id,slug_en')->get(['id', 'slug_en', 'category_id', 'updated_at']);
        foreach ($articles as $article) {
            if (!$article->category || trim((string) $article->category->slug_en) === '' || trim((string) $article->slug_en) === '') {
                continue;
            }
            $this->addUrlToSitemap(route('front.article.show', [$article->category->slug_en, $article->slug_en]), optional($article->updated_at)->toAtomString());
        }

        // Product categories index (the per-category product pages redirect to the home page, so they are not listed)
        $this->addUrlToSitemap(route('front.product_categories.list'));

        // Case studies
        $caseStudies = CaseStudy::where('is_published', 1)->whereNotNull('slug_en')->where('slug_en', '!=', '')->get(['id', 'slug_en', 'updated_at']);
        foreach ($caseStudies as $caseStudy) {
            $this->addUrlToSitemap(route('case.study.show', $caseStudy->slug_en), optional($caseStudy->updated_at)->toAtomString());
        }
        
        // Add Packages
        // $this->addUrlToSitemap(route('front.pages.packages'));
        
        
        
        // Add Certifications
        $this->addUrlToSitemap(route('front.certifications.list'));
        
        
        // Add Offers
        $this->addUrlToSitemap(route('front.offers.index'));
        foreach (Offer::whereNotNull('slug_en')->where('slug_en', '!=', '')->get(['id', 'slug_en', 'updated_at']) as $service) {
            $this->addUrlToSitemap(route('front.offer.product.index', ['slug' => $service->slug_en]), optional($service->updated_at)->toAtomString());
        }

        // Portfolio sections
        foreach (Category::whereNotNull('slug_en')->where('slug_en', '!=', '')->get(['id', 'slug_en', 'slug_ar', 'updated_at']) as $category) {
            $this->addUrlToSitemap(url('portfolio/' . rawurlencode($category->slug_en)), optional($category->updated_at)->toAtomString());
        }

        // Main pages
        foreach (['news', 'our-team', 'clients', 'methodology', 'careers'] as $page) {
            $this->addUrlToSitemap(url($page));
        }
        
        
        // Add marketing_news
        $this->addUrlToSitemap(route('front.marketing_news.index'));
        $news = MarketingNews::where('is_published', 1)->get(['id', 'slug_en', 'updated_at']);
        foreach ($news as $new) {
            $this->addUrlToSitemap(route('front.marketing_news.show', $new->slug_en), $new->updated_at->toAtomString());
        }
    }
}
