<?php

use App\Http\Controllers\Dashboard\Articles\ArticlesController;
use App\Http\Controllers\Dashboard\Auth\LoginController;
use App\Http\Controllers\Dashboard\Benefits\BenefitsController;
// use App\Http\Controllers\Dashboard\Categoriesblog\CategoriesblogController;
use App\Http\Controllers\Dashboard\Categories\CategoriesController;
use App\Http\Controllers\Dashboard\Certifications\CertificationsController;
use App\Http\Controllers\Dashboard\Clients\ClientsController;
use App\Http\Controllers\Dashboard\ContactUs\ContactUsController;
use App\Http\Controllers\Dashboard\Galleries\GalleriesController;
use App\Http\Controllers\Dashboard\Leads\LeadsController;
use App\Http\Controllers\Dashboard\Marketingnews\MarketingNewsController;
use App\Http\Controllers\Dashboard\Marketingnewscategory\MarketingNewsCategory;
use App\Http\Controllers\Dashboard\Methodology\MethodologyController;
use App\Http\Controllers\Dashboard\News\NewsCategoryController;
use App\Http\Controllers\Dashboard\News\NewsController;
use App\Http\Controllers\Dashboard\Offers\OfferProductsController;
use App\Http\Controllers\Dashboard\Offers\OffersController;
use App\Http\Controllers\Dashboard\Package\PackageController;
use App\Http\Controllers\Dashboard\PackageCategory\PackageCategoryController;
use App\Http\Controllers\Dashboard\PageSettingsController;
use App\Http\Controllers\Dashboard\Partners\PartnersController;
use App\Http\Controllers\Dashboard\Products\ProductsController;
use App\Http\Controllers\Dashboard\Reservations\ReservationsController;
use App\Http\Controllers\Dashboard\Settings\SettingsController;

use App\Http\Controllers\Dashboard\Sliders\SlidersController;
use App\Http\Controllers\Dashboard\Users\UsersController;
use Illuminate\Support\Facades\Route;


// use App\Http\Controllers\BlogcategoryController;



/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register dashboard routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

# Dashboard language: English unless Arabic was chosen. Remembered in this browser.
Route::get('language/{lang}', fn (string $lang) => redirect()->back(fallback: route('admin.home'))
    ->withCookie(cookie()->forever(\App\Http\Middleware\AdminLanguage::COOKIE, $lang)))
    ->whereIn('lang', ['en', 'ar'])->name('admin.language');

# Login routes.
Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('login', [LoginController::class, 'login'])->name('admin.login');
Route::any('logout', [LoginController::class, 'logout'])->name('admin.logout');

# Dashboard group routes.

Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
  Route::resource('package_categories', PackageCategoryController::class);
  Route::resource('packages', PackageController::class);

});
Route::group(['middleware' => ['auth']], function () {

    # Dashboard route.
    // Route::get('/', function () {
    //     return view('dashboard.home.home');
    // })->name('admin.home');
    // Route::put  ('categoriesblog', 'CategoriesblogController::class@update');

    Route::get('/', \App\Http\Controllers\Dashboard\OverviewController::class)->name('admin.home');

    # Admins routes.
    Route::resource('users', UsersController::class)->except('show');
    Route::put('users/update/password/{user}', [UsersController::class, 'updatePassword'])->name('user.update.password');

    # Benefits routes.
    Route::resource('benefits', BenefitsController::class)->except('show');

  #methodologies
  Route::resource('methodologies', MethodologyController::class);
  Route::put('methodologies/{id}/toggle', [MethodologyController::class, 'toggle'])->name('methodologies.toggle');


  Route::get('news', [NewsController::class, 'index'])->name('news.index');
  Route::get('news/create', [NewsController::class, 'create'])->name('news.create');
  Route::post('news', [NewsController::class, 'store'])->name('news.store');
  Route::get('news/{slug}/edit', [NewsController::class, 'edit'])->name('news.edit');
  Route::put('news/{slug}', [NewsController::class, 'update'])->name('news.update');
  Route::delete('news/{slug}', [NewsController::class, 'destroy'])->name('news.destroy');
  Route::get('news/{slug}', [NewsController::class, 'show'])->name('news.show');


  Route::resource('marketing-news', \App\Http\Controllers\Dashboard\Marketingnews\MarketingNewsController::class);
  Route::resource('marketing_news_categories', \App\Http\Controllers\Dashboard\Marketingnewscategory\MarketingNewsCategoryController::class);
Route::get('marketing-news/{slug}/edit', [\App\Http\Controllers\Dashboard\Marketingnews\MarketingNewsController::class, 'edit'])->name('marketing-news.edit');
Route::put('marketing-news/{slug}', [\App\Http\Controllers\Dashboard\Marketingnews\MarketingNewsController::class, 'update'])->name('marketing-news.update');


  # news Categories routes.
      Route::resource('news-categories', NewsCategoryController::class);

    # Categories routes.
    Route::resource('categories', CategoriesController::class)->except('show');
    // Route::resource('categoriesblog', CategoriesblogController::class);


      # Categories routes.
      // Route::resource('blogcategories', CategoriesblogController::class);

    # Products routes.
    Route::resource('products', ProductsController::class)->except('show');

#clients

    Route::resource('clients', ClientsController::class);


    # Certifications routes.
    Route::resource('certifications', CertificationsController::class)->except('show');

    # Offers routes.
    Route::resource('offers', OffersController::class)->except('show');

    # Offer products routes.
    Route::resource('offers.products', OfferProductsController::class)->except('show');

    # Sliders routes.
    Route::resource('sliders', SlidersController::class)->except('show');

    # Galleries routes.
    Route::resource('galleries', GalleriesController::class)->except('show');

    # Articles routes.
    Route::resource('articles', ArticlesController::class)->except('show');


    # Reservations routes.
    Route::resource('reservations',ReservationsController::class)->only('index', 'show', 'destroy');

    # Contact us routes.
    Route::resource('contact-us',ContactUsController::class)->only('index', 'show', 'destroy');

    # Leads routes.
    Route::resource('leads',LeadsController::class)->only('index', 'show', 'destroy');







    # Partners routes.
    Route::resource('partners',PartnersController::class)->except('show');

    # Business Cards QR Code
    Route::resource('business-cards', \App\Http\Controllers\Dashboard\BusinessCards\BusinessCardsController::class);
    Route::get('business-cards/{id}/download-vcard', [\App\Http\Controllers\Dashboard\BusinessCards\BusinessCardsController::class, 'downloadVCard'])->name('business-cards.download-vcard');

    # Setting's routes.
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingsController::class, 'store'])->name('settings.store');

    # Menu, fixed links, colours and texts of the site.
    Route::get('site-parts', [\App\Http\Controllers\Dashboard\Settings\SitePartsController::class, 'index'])->name('site-parts.index');
    Route::post('site-parts', [\App\Http\Controllers\Dashboard\Settings\SitePartsController::class, 'store'])->name('site-parts.store');

    #page Setting's routes.page-settings.create
    Route::get('/page-settings', [PageSettingsController::class, 'index'])->name('page_settings.index');
    Route::get('/page-settings/create', [PageSettingsController::class, 'index'])->name('page-settings.create');

    // Route::get('/page-settings/{pageSetting}/edit', [PageSettingsController::class, 'edit'])->name('page_settings.edit');
    // Route::put('/page-settings/{pageSetting}', [PageSettingsController::class, 'update'])->name('page_settings.update');
});

Route::prefix('dashboard')->name('page-settings.')->middleware('auth')->group(function () {
  Route::get('/page-settings', [PageSettingsController::class, 'index'])->name('index');
  Route::get('/page-settings/create', [PageSettingsController::class, 'create'])->name('create');
  Route::post('/page-settings', [PageSettingsController::class, 'store'])->name('store');
  Route::get('/page-settings/{pageSetting}/edit', [PageSettingsController::class, 'edit'])->name('edit');
  Route::put('/page-settings/{pageSetting}', [PageSettingsController::class, 'update'])->name('update');
});

/*
|--------------------------------------------------------------------------
| De-Puzzle Admin
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard/depuzzle')
    ->name('dashboard.depuzzle.')
    ->middleware('auth')
    ->group(function () {
        Route::post('sessions/reset',
            [\App\Http\Controllers\Dashboard\Depuzzle\CampaignController::class, 'resetSessions'])
            ->name('sessions.reset');

        Route::resource('campaigns', \App\Http\Controllers\Dashboard\Depuzzle\CampaignController::class);

        Route::post('campaigns/{campaign}/pieces',
            [\App\Http\Controllers\Dashboard\Depuzzle\PieceController::class, 'store'])
            ->name('campaigns.pieces.store');
        Route::put('campaigns/{campaign}/pieces/{piece}',
            [\App\Http\Controllers\Dashboard\Depuzzle\PieceController::class, 'update'])
            ->name('campaigns.pieces.update');
        Route::delete('campaigns/{campaign}/pieces/{piece}',
            [\App\Http\Controllers\Dashboard\Depuzzle\PieceController::class, 'destroy'])
            ->name('campaigns.pieces.destroy');

        Route::post('campaigns/{campaign}/logo-pieces',
            [\App\Http\Controllers\Dashboard\Depuzzle\LogoPieceController::class, 'save'])
            ->name('campaigns.logo-pieces.save');

        Route::get('leads/export',
            [\App\Http\Controllers\Dashboard\Depuzzle\LeadController::class, 'export'])
            ->name('leads.export');
        Route::get('leads',
            [\App\Http\Controllers\Dashboard\Depuzzle\LeadController::class, 'index'])
            ->name('leads.index');
        Route::get('leads/{lead}',
            [\App\Http\Controllers\Dashboard\Depuzzle\LeadController::class, 'show'])
            ->name('leads.show');
    });
