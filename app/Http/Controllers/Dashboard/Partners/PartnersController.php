<?php

namespace App\Http\Controllers\Dashboard\Partners;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partners\PartnerStoreRequest;
use App\Http\Requests\Partners\PartnerUpdateRequest;
use App\Models\Category;
use App\Models\Partner;
use App\Repositories\Partners\PartnersRepositories;
use Illuminate\Http\RedirectResponse;

class PartnersController extends Controller
{
    protected $partnersRepositories;

    public function __construct(PartnersRepositories $partnersRepositories)
    {
        $this->partnersRepositories = $partnersRepositories;
    }

    public function index()
    {
        $partners = $this->partnersRepositories->get();
        return view('dashboard.partners.index', compact('partners'));
    }

    public function create()
    {
        $categories = Category::get();
        return view('dashboard.partners.create', compact('categories'));
    }

    public function store(PartnerStoreRequest $request): RedirectResponse
    {
        if (!$this->partnersRepositories->create($request->except('_token', 'after'))) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        if ($request->get('after') == 'new') {
            return redirect()->route('partners.create')->with('success', __('system.created'));
        }

        return redirect()->route('partners.index')->with('success', __('system.created'));
    }

    public function edit(Partner $partner)
    {
        $categories = Category::get();
        return view('dashboard.partners.edit', compact('partner', 'categories'));
    }

    public function update(PartnerUpdateRequest $request, Partner $partner): RedirectResponse
    {
        if (!$this->partnersRepositories->update($partner, $request->except('_token', '_method'))) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        return redirect()->route('partners.index')->with('success', __('system.updated'));
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if (!$this->partnersRepositories->delete($partner)) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        return redirect()->route('partners.index')->with('success', __('system.deleted'));
    }
}
