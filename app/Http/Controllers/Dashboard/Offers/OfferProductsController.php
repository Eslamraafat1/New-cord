<?php

namespace App\Http\Controllers\Dashboard\Offers;


use App\Http\Controllers\Controller;
use App\Http\Requests\Offers\OfferProductStoreRequest;
use App\Http\Requests\Offers\OfferProductUpdateRequest;
use App\Http\Requests\Offers\OfferStoreRequest;
use App\Http\Requests\Offers\OfferUpdateRequest;
use App\Models\Offer;
use App\Models\OfferProduct;
use App\Models\Product;
use App\Repositories\Offers\OfferProductsRepositories;
use App\Repositories\Offers\OffersRepositories;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfferProductsController extends Controller
{
    protected $offerProductsRepositories;

    public function __construct(OfferProductsRepositories $offerProductsRepositories)
    {
        $this->offerProductsRepositories = $offerProductsRepositories;
    }

    /**
     * Display a listing of the offer products.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Offer $offer)
    {
        # List offer products.
        $products = $this->offerProductsRepositories->get(['offer_id' => $offer->id]);

        return view('dashboard.offers.products.index', compact('products', 'offer'));
    }

    /**
     * Show the form for creating a new offer.
     *
     * @param Offer $offer
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create(Offer $offer)
    {
        return view('dashboard.offers.products.create', compact('offer'));
    }

    /**
     * Store a newly created offer in storage.
     *
     * @param Offer $offer
     * @param OfferProductStoreRequest $request
     *
     * @return RedirectResponse
     */
    public function store(OfferProductStoreRequest $request, Offer $offer): RedirectResponse
{
    $data = $request->validated();

    $items = [];
    foreach ($request->item_title_en as $key => $title_en) {
        $items[] = [
            'title_en' => $title_en,
            'title_ar' => $request->item_title_ar[$key] ?? '',
            'content_en' => $request->item_content_en[$key] ?? '',
            'content_ar' => $request->item_content_ar[$key] ?? '',
        ];
    }
    $data['items'] = $items;
    $data['offer_id'] = $offer->id;
    // The site shows the service's own name.
    $data['name_en'] ??= $offer->name_en;
    $data['name_ar'] ??= $offer->name_ar;

    try {
        $offerProduct = OfferProduct::create($data);
    } catch (\Exception $e) {
        \Log::error('OfferProduct creation failed: ' . $e->getMessage());
        return redirect()->back()->with('warning', __('messages.field_process'));
    }

    if ($request->hasFile('image')) {
        try {
            $offerProduct->addMediaFromRequest('image')->toMediaCollection('offer_product_image');
        } catch (\Exception $e) {
            \Log::error('Media upload failed: ' . $e->getMessage());
            return redirect()->back()->with('warning', __('messages.media_upload_failed'));
        }
    }

    return redirect()->route('offers.products.index', $offer->id)->with('success', __('system.created'));
}



    /**
     * Display the specified resource.
     *
     * @param  int $id
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified offer.
     *
     * @param Offer $offer
     * @param OfferProduct $product
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Offer $offer, OfferProduct $product)
    {
        // No need to decode since items is already an array due to the $casts in the model
        return view('dashboard.offers.products.edit', compact('offer', 'product'));
    }


    /**
     * Update the specified offer in storage.
     *
     * @param OfferProductUpdateRequest $request
     * @param Offer $offer
     * @param OfferProduct $product
     *
     * @return RedirectResponse
     */
 public function update(OfferProductUpdateRequest $request, Offer $offer, OfferProduct $product): RedirectResponse
{
    $data = $request->validated();

    // Prepare items for both Arabic and English
    $items = [];
    if (is_array($request->item_title_en) && is_array($request->item_title_ar)) {
        foreach ($request->item_title_en as $key => $title_en) {
            $items[] = [
                'title_en' => $title_en,
                'title_ar' => $request->item_title_ar[$key] ?? '', // Ensure Arabic title exists
                'content_en' => $request->item_content_en[$key] ?? '', // Ensure English content exists
                'content_ar' => $request->item_content_ar[$key] ?? '', // Ensure Arabic content exists
            ];
        }
    }

    $data['items'] = $items; // Add the processed items array to the data

    // Check if an image is being uploaded
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image');
    }

    // Update the product via the repository
    $updatedProduct = $this->offerProductsRepositories->update($product, $data);

    if (!$updatedProduct) {
        return redirect()->back()->with('warning', __('messages.field_process'));
    }

    return redirect()->route('offers.products.index', $offer->id)->with('success', __('system.updated'));
}




    /**
     * Remove the specified offer from storage.
     *
     * @param Offer $offer
     * @param OfferProduct $product
     *
     * @return RedirectResponse
     */
    public function destroy(Offer $offer, OfferProduct $product)
    {
        # check if repository not delete offer return alert.
        if( !$this->offerProductsRepositories->delete($product) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('offers.products.index', $offer->id)->with('success', __('system.deleted'));
    }
}
