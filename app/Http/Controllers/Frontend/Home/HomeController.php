<?php

namespace App\Http\Controllers\Frontend\Home;

use App\Http\Controllers\Controller;
use App\Repositories\Articles\ArticlesRepositories;
use App\Repositories\Benefits\BenefitsRepositories;
use App\Repositories\Galleries\GalleriesRepositories;
use App\Repositories\Products\ProductsRepositories;
use App\Repositories\Sliders\SlidersRepository;
use Illuminate\Contracts\Support\Renderable;
use App\Repositories\Categories\CategoriesRepositories;
use App\Repositories\MarketingNews\MarketingNewsRepository;
use App\Repositories\News\NewsRepository;
use App\Models\Client; 
use App\Models\PageSetting;

class HomeController extends Controller
{
    protected $marketingNewsRepository;
   
    public function __construct(MarketingNewsRepository $marketingNewsRepository)
    {
        $this->marketingNewsRepository = $marketingNewsRepository;
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index()
    {
        $pageSetting = PageSetting::where('page_name', 'home')->firstOrFail();
        //dd($pageSetting);
        // Fetching data using the repositories and models
        $sliders = app(SlidersRepository::class)->list();
        $galleries = app(GalleriesRepositories::class)->getN();
        $articles = app(ArticlesRepositories::class)->getN(6);
        $products = app(ProductsRepositories::class)->getN(6);
        $benefits = app(BenefitsRepositories::class)->list();
        $categories = app(CategoriesRepositories::class)->list();
        $marketingNews = app(MarketingNewsRepository::class)->getN(3);
        $news = app(NewsRepository::class)->get(3);
        $clients = Client::limit(8)->get(); // Fetch only 6 clients from the database

        // Returning data to the view
        return view('frontend.home.home', compact(
            'galleries', 
            'sliders', 
            'articles', 
            'products', 
            'benefits',
            'categories',
            'marketingNews',
            'news',
            'clients',
            'pageSetting'
        ));
    }
}
