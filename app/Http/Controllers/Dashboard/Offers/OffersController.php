<?php

namespace App\Http\Controllers\Dashboard\Offers;


use App\Http\Controllers\Controller;
use App\Http\Requests\Offers\OfferStoreRequest;
use App\Http\Requests\Offers\OfferUpdateRequest;
use App\Models\Offer;
use App\Repositories\Offers\OffersRepositories;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OffersController extends Controller
{
    protected $offersRepositories;

    /**
     * Display a listing of the offers.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # List offers.
        $offers = $this->offersRepositories->get();

        return view('dashboard.offers.index', compact('offers'));
    }

    /**
     * OffersRepositories constructor.
     *
     * @param OffersRepositories $offersRepositories
     */
    public function __construct(OffersRepositories $offersRepositories)
    {
        $this->offersRepositories = $offersRepositories;
    }

    /**
     * Show the form for creating a new offer.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('dashboard.offers.create');
    }

    /**
     * Store a newly created offer in storage.
     *
     * @param OfferStoreRequest $request
     * @return RedirectResponse
     */
    public function store(OfferStoreRequest $request)
    {
        # check if repository not create offer return alert.
        if( !$this->offersRepositories->create( $request->except('_token', 'after') ) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        # check if submit on btn create & new
        if ($request->get('after') == 'new'){
            return redirect()->route('offers.create')->with('success', __('system.created'));
        }

        return redirect()->route('offers.index')->with('success', __('system.created'));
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
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Offer $offer)
    {
        return view('dashboard.offers.edit', compact('offer'));
    }

    /**
     * Update the specified offer in storage.
     *
     * @param OfferUpdateRequest $request
     *
     * @param Offer $offer
     *
     * @return RedirectResponse
     */
    public function update(OfferUpdateRequest $request, Offer $offer)
    {
        # check if repository not update offers return alert.
        if( !$this->offersRepositories->update($offer, $request->except('_token', '_method')) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('offers.index')->with('success', __('system.updated'));
    }

    /**
     * Remove the specified offer from storage.
     *
     * @param Offer $offer
     *
     * @return RedirectResponse
     */
    public function destroy(Offer $offer)
    {
        # check if repository not delete offer return alert.
        if( !$this->offersRepositories->delete($offer) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('offers.index')->with('success', __('system.deleted'));
    }
}
