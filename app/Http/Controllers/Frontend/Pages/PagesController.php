<?php

namespace App\Http\Controllers\Frontend\Pages;

use App\Http\Controllers\Controller;
use App\Repositories\Benefits\BenefitsRepositories;
use App\Repositories\Partners\PartnersRepositories;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Client;
use App\Models\Package;
use App\Models\Methodology;
use App\Models\PageSetting;


class PagesController extends Controller
{
    /**
     * Get thanks page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function thanks()
    {        $pageSetting = PageSetting::where('page_name', 'careers')->firstOrFail();

        return view('frontend.pages.careers' , compact('pageSetting'));
    }
  public function package()
    {
        $packages = Package::with('category')->paginate(10);
        return view('frontend.pages.packages', compact('packages'));
    }
   
    /**
     * get privacy and policy page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
     public function privacyPolicy()
    {
        # List benefits.
        $benefits = app(BenefitsRepositories::class)->list();

        # List partners.
        $partners = app(PartnersRepositories::class)->list();
        $pageSetting = PageSetting::where('page_name', 'privacy-policy')->firstOrFail();

        return view('frontend.pages.privacy_policy', compact('benefits', 'partners', 'pageSetting'));
    }
    
    public function about_us()
    {
        # List benefits.
        $benefits = app(BenefitsRepositories::class)->list();

        # List partners.
        $partners = app(PartnersRepositories::class)->list();
        $pageSetting = PageSetting::where('page_name', 'About')->firstOrFail();

        return view('frontend.pages.about_us', compact('benefits', 'partners', 'pageSetting'));
    }
    
    public function landing_page()
    {
        return view('frontend.pages.landing_page');
    }

    public function partner()
    {

        # List partners.
        
        $partners = app(PartnersRepositories::class)->list();
        $metaTitleEn = 'Our Board'; // Default value
        $metaTitleAr = 'الإدارة';   // Default value
        
        
        $pageSetting = PageSetting::where('page_name', 'Board')->firstOrFail();

        return view('frontend.pages.partner',   [
            'metaTitleEn' => $pageSetting->meta_title_en ?? 'Our Board',
            'metaTitleAr' => $pageSetting->meta_title_ar ?? 'الإدارة',
            'metaDescriptionEn' => $partners->first()->meta_description_en ?? 'Default meta description in English',
            'metaDescriptionAr' => $partners->first()->meta_description_ar ?? 'الوصف الافتراضي بالعربية',
        ],  compact( 'partners','metaTitleEn', 'metaTitleAr', 'pageSetting'));
    }

    public function clients()
{
    // List clients
    $clients = Client::all(); 
    $client = Client::all(); 
    // Fetch the page setting for "our clients"
    $pageSetting = PageSetting::where('page_name', 'our clients')->firstOrFail();

    // Return the view with the necessary data
    return view('frontend.pages.clients',   [
        'metaTitleEn' => $pageSetting->meta_title_en ?? 'Clients',
        'metaTitleAr' => $pageSetting->meta_title_ar ?? 'العملاء',
        'metaDescriptionEn' => $client->first()->meta_description_en ?? 'Default meta description in English',
        'metaDescriptionAr' => $client->first()->meta_description_ar ?? 'الوصف الافتراضي بالعربية',
    ],compact('clients','client', 'pageSetting'));
}


public function methodology()
{
    // Fetch all methodologies
    $methodologies = Methodology::orderBy('created_at', 'desc')->get();

    // Fetch the page setting for the methodology page
    $pageSetting = PageSetting::where('page_name', 'methodology')->firstOrFail();

    // Pass the data to the view
    return view('frontend.pages.methodology', [
        'metaTitleEn' => $pageSetting->meta_title_en ?? 'Methodology',
        'metaTitleAr' => $pageSetting->meta_title_ar ?? 'المنهجية',
        'metaDescriptionEn' => $methodologies->first()->meta_description_en ?? 'Default meta description in English',
        'metaDescriptionAr' => $methodologies->first()->meta_description_ar ?? 'الوصف الافتراضي بالعربية',
    ], compact('methodologies', 'pageSetting'));
}


}
