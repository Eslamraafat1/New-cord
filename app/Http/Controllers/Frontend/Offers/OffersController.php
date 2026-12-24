<?php

namespace App\Http\Controllers\Frontend\Offers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\OfferProduct;
use App\Repositories\Offers\OfferProductsRepositories;
use App\Repositories\Offers\OffersRepositories;

class OffersController extends Controller
{
    /**
     * Display a listing of offers.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Retrieve a paginated list of offers, 9 per page
        $offers = app(OffersRepositories::class)->list(9);

        return view('frontend.offers.index', compact('offers'));
    }
    
    /**
     * Display a listing of products within a specific offer.
     *
     * @param Offer $offer
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
     /**
 * Display a listing of products within a specific offer.
 *
 * @param string $slug
 * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
 */
public function products($slug)
{
    $locale = app()->getLocale(); // Get the locale (ar or en)
    $isAr = $locale === 'ar';
    $slugColumn = $isAr ? 'slug_ar' : 'slug_en'; // Determine the column based on locale

    // Query the appropriate slug column
    $offer = Offer::where($slugColumn, $slug)->first();

    if (!$offer) {
        // The slug belongs to the other language -> permanent redirect to the right URL
        $other = Offer::where($isAr ? 'slug_en' : 'slug_ar', $slug)->first();

        if ($other) {
            $target = $isAr
                ? route('front.offer.product.index.ar', ['slug' => $other->slug_ar])
                : route('front.offer.product.index', ['slug' => $other->slug_en]);

            return redirect()->to($target, 301);
        }

        abort(404);
    }
    // Fetch products for the offer
    $products = app(OfferProductsRepositories::class)->list(['offer_id' => $offer->id], 9);

    return view('frontend.offers.products', compact('offer', 'products'));
}






    /**
     * Display the details of a specific offer product.
     *
     * @param OfferProduct $product
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show($productId)
{
    $product = OfferProduct::with('offer')->find($productId);
    $offer = $product?->offer;

    if (! $offer) {
        abort(404);
    }

    // The product detail view does not exist; send visitors to the canonical
    // service page instead of throwing "Call to undefined method products()".
    $locale = app()->getLocale();
    $route = $locale === 'ar' ? 'front.offer.product.index.ar' : 'front.offer.product.index';
    $slug = $locale === 'ar' ? $offer->slug_ar : $offer->slug_en;

    return redirect()->route($route, ['slug' => $slug], 301);
}
}
