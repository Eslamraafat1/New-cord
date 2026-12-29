<?php

use App\Http\Controllers\Dashboard\Faq\FaqController;
use App\Http\Controllers\Dashboard\Package\PackageController;
use App\Http\Controllers\Dashboard\PackageCategory\PackageCategoryController;
use App\Http\Controllers\Frontend\Articles\ArticlesController;
use App\Http\Controllers\Frontend\CaseStudy\CaseStudyController as FrontCaseStudyController;
use App\Http\Controllers\Dashboard\CaseStudy\CaseStudyController as DashboardCaseStudyController;use App\Http\Controllers\Frontend\Categories\CategoriesController;
use App\Http\Controllers\Frontend\Certifications\CertificationsController;
use App\Http\Controllers\Frontend\ContactUs\ContactUsController;
use App\Http\Controllers\Frontend\Galleries\GalleriesController;
use App\Http\Controllers\Frontend\Home\HomeController;
use App\Http\Controllers\Frontend\Leads\LeadsController;
use App\Http\Controllers\Frontend\MarketingNews\MarketingNewsController;
use App\Http\Controllers\Frontend\News\NewsController;
use App\Http\Controllers\Frontend\Offers\OffersController;
use App\Http\Controllers\Frontend\Pages\PagesController;
use App\Http\Controllers\Frontend\Products\ProductsController;
use App\Http\Controllers\Frontend\Reservation\ReservationsController;
use App\Http\Controllers\Frontend\Sitemap\SitemapArGenerator;
use App\Http\Controllers\Frontend\Sitemap\SitemapGenerator;
use App\Http\Controllers\RobotsController;

use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;






// Redirect to default locale
Route::get('ar/sitemap.xml', [SitemapArGenerator::class, 'generateSitemap']);
Route::get('en/sitemap.xml', [SitemapGenerator::class, 'generateSitemap']);
Route::get('/', function () {
   return redirect(app()->getLocale());
});
Route::get('/robots.txt', [RobotsController::class, 'index']);

// Sitemap index that points to the two language sitemaps
Route::get('sitemap.xml', function () {
    $now = now()->toAtomString();
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        . '<sitemap><loc>https://corddigital.com/en/sitemap.xml</loc><lastmod>' . $now . '</lastmod></sitemap>'
        . '<sitemap><loc>https://corddigital.com/ar/sitemap.xml</loc><lastmod>' . $now . '</lastmod></sitemap>'
        . '</sitemapindex>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

// Common lowercase / alternative URLs -> the real pages (GET only: the contact form POSTs to /contact-us)
foreach ([
    'about' => '/About',
    'contact' => '/Contact',
    'contact-us' => '/Contact',
    'contactus' => '/Contact',
    'products/categories' => '/product/categories',
    'ar/about' => '/ar/About',
    'ar/contact' => '/ar/Contact',
    'ar/contact-us' => '/ar/Contact',
    'ar/products/categories' => '/ar/product/categories',
] as $from => $to) {
    Route::get($from, function () use ($to) {
        return redirect($to, 301);
    });
}

 Route::get('the-house-short-video', function(){
       return redirect()->route('front.article.show', 82);
   });
   Route::get('_______corddigital', function(){
       return redirect()->route('front.home');
   });
Route::post('/search', [SearchController::class, 'search'])->middleware('locale:en')->name('search');

/*
|--------------------------------------------------------------------------
| De-Puzzle Game
|--------------------------------------------------------------------------
*/
Route::get('depuzzle', [\App\Http\Controllers\Frontend\Depuzzle\PageController::class, 'index'])
    ->middleware('locale:en')->name('depuzzle.play');
Route::get('ar/depuzzle', [\App\Http\Controllers\Frontend\Depuzzle\PageController::class, 'index'])
    ->middleware('locale:ar')->name('depuzzle.play.ar');

Route::prefix('depuzzle/api')->name('depuzzle.api.')->group(function () {
    Route::post('game/start',   [\App\Http\Controllers\Api\Depuzzle\GameController::class, 'start'])->name('start');
    Route::get('game/state',    [\App\Http\Controllers\Api\Depuzzle\GameController::class, 'state'])->name('state');
    Route::post('game/attempt', [\App\Http\Controllers\Api\Depuzzle\GameController::class, 'attempt'])->name('attempt');
    Route::post('game/decide',  [\App\Http\Controllers\Api\Depuzzle\GameController::class, 'decide'])->name('decide');
    Route::post('game/back',    [\App\Http\Controllers\Api\Depuzzle\GameController::class, 'back'])->name('back');
    Route::post('leads',        [\App\Http\Controllers\Api\Depuzzle\LeadController::class, 'store'])->name('leads.store');
});

Route::get('cord-art/public/category/Brand-Identity',function(){
    $url = 'https://art.corddigital.com/cord-art/public/category/Brand-Identity'; // The external URL
    $html = file_get_contents($url); // Fetch the HTML content
    return $html;
});


Route::get('cord-art/public/category/Printing-Packaging',function(){
    $url = 'https://art.corddigital.com/cord-art/public/category/Printing-Packaging'; // The external URL
    $html = file_get_contents($url); // Fetch the HTML content
    return $html;
});


Route::get('cord-art/public/category/Composing-Soundtracks',function(){
    $url = 'https://art.corddigital.com/cord-art/public/category/Composing-Soundtracks'; // The external URL
    $html = file_get_contents($url); // Fetch the HTML content
    return $html;
});


Route::get('cord-art/public/category/Commercial',function(){
    $url = 'https://art.corddigital.com/cord-art/public/category/Commercial'; // The external URL
    $html = file_get_contents($url); // Fetch the HTML content
    return $html;
});

Route::get('cord-art/public/',function(){
    $url = 'https://art.corddigital.com/cord-art/public/'; // The external URL
    $html = file_get_contents($url); // Fetch the HTML content
    return $html;
});

Route::group(['prefix' => App::getLocale()], function () {
   Route::get('/', [HomeController::class, 'index'])->name('front.home');
   // Other routes...
});
// Arabic Routes
Route::prefix('/en')->middleware('locale:en')->group(function () {
  Route::get('/', function () {
        return redirect('/');
    });
});
// English Routes

Route::prefix('/')->middleware('locale:en')->group(function () {

   Route::get('/', [HomeController::class, 'index'])->name('front.home');

   Route::get('case-study', [FrontCaseStudyController::class, 'index'])
       ->name('case.study');
   Route::get('case-study/{slug}', [FrontCaseStudyController::class, 'show'])->name('case.study.show');
   Route::get('product/categories', [ProductsController::class, 'categories'])->name('front.product_categories.list');
   Route::get('products/{category}', [ProductsController::class, 'index'])->name('front.products.list');
   Route::get('products/category/{category}/{product}', [ProductsController::class, 'show'])->name('front.products.show');

   Route::get('certifications', [CertificationsController::class, 'index'])->name('front.certifications.list');

   Route::post('reservation', [ReservationsController::class, 'store'])->name('front.reservation.store');

   Route::get('offers', [OffersController::class, 'index'])->name('front.offers.index');
    Route::get('Services/{slug}', [OffersController::class, 'products'])->name('front.offer.product.index');
   Route::get('offer/product-detail/{product}', [OffersController::class, 'show'])->name('front.offers.product.show');

   Route::get('news', [NewsController::class, 'index'])->name('front.news.index');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('front.news.show');

   Route::get('marketing_news', [MarketingNewsController::class, 'index'])->name('front.marketing_news.index');
   Route::get('marketing_news/{slug}', [MarketingNewsController::class, 'show'])->name('front.marketing_news.show');



   Route::get('About', [PagesController::class, 'about_us'])->name('front.about_us.page');
   Route::get('our-team', [PagesController::class, 'partner'])->name('front.partner.page');
   Route::get('clients', [PagesController::class, 'clients'])->name('front.clients.page');
   Route::get('methodology', [PagesController::class, 'methodology'])->name('front.methodology.page');

   Route::get('Contact', [ContactUsController::class, 'contactUs'])->name('front.contact.us.page');
   Route::post('contact-us', [ContactUsController::class, 'store'])->name('front.contact.us.store');
   Route::post('leads', [LeadsController::class, 'store'])->name('front.leads.store');
   Route::post('careers', [LeadsController::class, 'store'])->name('front.careers.store');
   Route::get('careers', [PagesController::class, 'thanks'])->name('careers.page');

   Route::get('galleries', [GalleriesController::class, 'index'])->name('front.galleries.list');
   Route::get('articles', [ArticlesController::class, 'index'])->name('front.articles.index');

   Route::get('portfolio/{slug}/{article}', [ArticlesController::class, 'show'])->name('front.article.show');
   Route::get('portfolio/{slug}', [CategoriesController::class, 'show'])->name('category.show');


   Route::get('methodology', [PagesController::class, 'methodology'])->name('front.methodology.page.en');
   // Route::get('methedology', [PagesController::class, 'methodology'])->name('front.methedology.page');


   Route::get('privacy-policy', [PagesController::class, 'privacyPolicy'])->name('privacyPolicy.page');
   Route::get('page/landing-page', [PagesController::class, 'landing_page'])->name('landing-page.page');
   Route::redirect('frontend/packages', '/packages', 301)->name('frontend.packages.index');
      Route::get('packages', [PagesController::class, 'package'])->name('frontend.pages.packages');


 Route::get('online-advertising-companies', function(){
        return redirect()->to(route('front.marketing_news.show', ['slug' => 'best-digital-marketing-company-in-egypt']), 301);
    });

  Route::get('articles/شركات-دعاية-واعلان-على-النت', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/افضل-شركة-تصميم-مواقع');
   });
    Route::get('articles/شركة-تصميم-مواقع-الكترونية', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/افضل-شركة-تصميم-مواقع');
   });

   Route::get('articles/التسويق-الالكتروني-عبر-الانترنت', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/افضل-شركة-تصميم-مواقع');
   });
   Route::get('articles/شركة-تسويق-فيس-بوك', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/شركة-سوشيال-ميديا');
   });
});


Route::prefix('/ar')->middleware('locale:ar')->group(function () {



   Route::get('/', [HomeController::class, 'index'])->name('front.home.ar');
   Route::post('search', [SearchController::class, 'search'])->name('search.ar');

   Route::get('case-study', [FrontCaseStudyController::class, 'index'])
       ->name('case.study.ar');
   Route::get('case-study/{slug}', [FrontCaseStudyController::class, 'show'])->name('case.study.show.ar');
   Route::get('product/categories', [ProductsController::class, 'categories'])->name('front.product_categories.list.ar');
   Route::get('products/{category}', [ProductsController::class, 'index'])->name('front.products.list.ar');
   Route::get('products/category/{category}/{product}', [ProductsController::class, 'show'])->name('front.products.show.ar');
      Route::get('packages', [PagesController::class, 'package'])->name('frontend.pages.packages.ar');

   Route::get('certifications', [CertificationsController::class, 'index'])->name('front.certifications.list.ar');

   Route::post('reservation', [ReservationsController::class, 'store'])->name('front.reservation.store.ar');

   Route::get('offers', [OffersController::class, 'index'])->name('front.offers.index.ar');
    Route::get('Services/{slug}', [OffersController::class, 'products'])->name('front.offer.product.index.ar');
   Route::get('offer/product-detail/{product}', [OffersController::class, 'show'])->name('front.offers.product.show.ar');

   Route::get('news', [NewsController::class, 'index'])->name('front.news.index.ar');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('front.news.show.ar');




   Route::get('marketing_news', [MarketingNewsController::class, 'index'])->name('front.marketing_news.index.ar');
   Route::get('marketing_news/{slug}', [MarketingNewsController::class, 'show'])->name('front.marketing_news.show.ar');

   Route::get('About', [PagesController::class, 'about_us'])->name('front.about_us.page.ar');
   Route::get('our-team', [PagesController::class, 'partner'])->name('front.partner.page.ar');
   Route::get('clients', [PagesController::class, 'clients'])->name('front.clients.page.ar');
   Route::get('methodology', [PagesController::class, 'methodology'])->name('front.methodology.page.ar');

   Route::get('Contact', [ContactUsController::class, 'contactUs'])->name('front.contact.us.page.ar');
   Route::post('contact-us', [ContactUsController::class, 'store'])->name('front.contact.us.store.ar');
   Route::post('leads', [LeadsController::class, 'store'])->name('front.leads.store.ar');
   Route::post('careers', [LeadsController::class, 'store'])->name('front.careers.store.ar');
   Route::get('careers', [PagesController::class, 'thanks'])->name('careers.page.ar');

   Route::get('galleries', [GalleriesController::class, 'index'])->name('front.galleries.list.ar');
   Route::get('articles', [ArticlesController::class, 'index'])->name('front.articles.index.ar');
   Route::get('portfolio/{id}', [CategoriesController::class, 'show'])->name('category.show.ar')->where('id', '[0-9]+');
   Route::get('portfolio/{article}', [ArticlesController::class, 'show'])->name('front.article.show.ar');

   Route::get('privacy-policy', [PagesController::class, 'privacyPolicy'])->name('privacyPolicy.page.ar');
   Route::get('page/landing-page', [PagesController::class, 'landing_page'])->name('landing-page.page.ar');

   // Route::get('methedology', [PagesController::class, 'methodology'])->name('front.methedology.page.ar');
   // Route::get('methodology', [PagesController::class, 'methodology'])->name('front.methodology.page.ar');


   Route::get('why-your-business-should-invest-in-seo', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/why-your-business-should-invest-in-seo');
   });
   Route::get('online-advertising-companies', function(){
       return redirect()->to(route('front.marketing_news.show.ar', ['slug' => 'best-digital-marketing-company-in-egypt']), 301);
   });


   Route::get('-اعلانات-الضغط-حسب-النقرة', function(){
       return redirect()->to('https://corddigital.com/ar/marketing_news/تحديثات-و-ميزات-جديدة-في-اعلانات-جوجل');
   });

});





Route::middleware(['auth', 'admin.language', 'admin.search'])->group(function () {
    Route::resource('faqs', FaqController::class);
    Route::get('faqs-section', [FaqController::class,'editSection'])->name('faqs.editSection');
    Route::POST('faqs-section', [FaqController::class,'updateSection'])->name('faqs.updateSection');
});


Route::prefix('dashboard/case-study')->name('dashboard.case-study.')->middleware(['auth', 'admin.language', 'admin.search'])->group(function () {
    Route::get('/', [DashboardCaseStudyController::class, 'index'])->name('index');
    Route::get('/create', [DashboardCaseStudyController::class, 'create'])->name('create');
    Route::post('/store', [DashboardCaseStudyController::class, 'store'])->name('store');
    Route::get('/edit/{id?}', [DashboardCaseStudyController::class, 'edit'])->name('edit');
    Route::put('/update/{id?}', [DashboardCaseStudyController::class, 'update'])->name('update');
    Route::post('/add-image/{id?}', [DashboardCaseStudyController::class, 'addImage'])->name('addImage');
    Route::delete('delete-image/{id}', [DashboardCaseStudyController::class, 'deleteImage'])->name('deleteImage');
    });

// Public Business Card
Route::get('/card/{slug}', function ($slug) {
    $card = \App\Models\BusinessCard::where('slug', $slug)->firstOrFail();
    return view('business-card-public', compact('card'));
});

Route::get('/card/{slug}/save', function ($slug) {
    $card = \App\Models\BusinessCard::where('slug', $slug)->firstOrFail();
    return app(\App\Http\Controllers\Dashboard\BusinessCards\BusinessCardsController::class)->downloadVCard($card->id);
});
