<?php

namespace App\Http\Controllers\Dashboard\Benefits;


use App\Http\Controllers\Controller;
use App\Http\Requests\Benefits\BenefitStoreRequest;
use App\Http\Requests\Benefits\BenefitUpdateRequest;
use App\Models\Category;
use App\Models\Benefit;
use App\Repositories\Benefits\BenefitsRepositories;
use Illuminate\Http\RedirectResponse;

class BenefitsController extends Controller
{
    protected $benefitsRepositories;

    /**
     * Benefits Repositories constructor.
     *
     * @param BenefitsRepositories $benefitsRepositories
     */
    public function __construct(BenefitsRepositories $benefitsRepositories)
    {
        $this->benefitsRepositories = $benefitsRepositories;
    }

    /**
     * Display a listing of the benefits.
     *
     * @param int $director_id
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # List benefits.
        $benefits = $this->benefitsRepositories->get();

        return view('dashboard.benefits.index', compact('benefits'));
    }

    /**
     * Show the form for creating a new benefit.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::get();

        return view('dashboard.benefits.create', compact('categories'));
    }

    /**
     * Store a newly created benefit in storage.
     *
     * @param BenefitStoreRequest $request
     * @return RedirectResponse
     */
    public function store(BenefitStoreRequest $request)
    {
        # check if repository not create benefit return alert.
        if( !$this->benefitsRepositories->create( $request->except('_token', 'after') ) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        # check if submit on btn create & new
        if ($request->get('after') == 'new'){
            return redirect()->route('benefits.create')->with('success', __('system.created'));
        }

        return redirect()->route('benefits.index')->with('success', __('system.created'));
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
     * Show the form for editing the specified benefit.
     *
     * @param Benefit $benefit
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Benefit $benefit)
    {
        $categories = Category::get();

        return view('dashboard.benefits.edit', compact('benefit', 'categories'));
    }

    /**
     * Update the specified benefit in storage.
     *
     * @param BenefitUpdateRequest $request
     *
     * @param Benefit $benefit
     *
     * @return RedirectResponse
     */
    public function update(BenefitUpdateRequest $request, Benefit $benefit)
    {
        # check if repository not update benefits return alert.
        if( !$this->benefitsRepositories->update($benefit, $request->except('_token', '_method')) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('benefits.index')->with('success', __('system.updated'));
    }

    /**
     * Remove the specified benefit from storage.
     *
     * @param Benefit $benefit
     *
     * @return RedirectResponse
     */
    public function destroy(Benefit $benefit)
    {
        # check if repository not delete benefit return alert.
        if( !$this->benefitsRepositories->delete($benefit) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('benefits.index')->with('success', __('system.deleted'));
    }
}
