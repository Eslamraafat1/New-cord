<?php

namespace App\Http\Controllers\Dashboard\Leads;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Repositories\Leads\LeadsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class LeadsController extends Controller
{
    protected $model;

    /**
     * LeadsRepository
     *
     * @param LeadsRepository $contactUsRepository
     */
    public function __construct(LeadsRepository $contactUsRepository)
    {
        $this->model = $contactUsRepository;
    }

    /**
     * Display a listing of the lead.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        # List leads.
        $leads = $this->model->get();

        return view('dashboard.leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new lead.
     *
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified lead.
     *
     * @param Lead $lead
     * @return Application|Factory|View
     */
    public function show(Lead $lead)
    {
        $this->model->update($lead, ['show' => 2]);

        return view('dashboard.leads.show', ['lead' => $lead]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param  int  $id
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified lead from storage.
     *
     * @param Lead $lead
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy(Lead $lead)
    {
        # delete $lead.
        if( !$this->model->delete($lead) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('leads.index')->with('success', __('system.deleted'));
    }
}
