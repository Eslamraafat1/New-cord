<?php

namespace App\Http\Controllers\Dashboard\ContactUs;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Repositories\ContactUs\ContactUsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use App\Models\pageSetting;

class ContactUsController extends Controller
{
    protected $model;

    /**
     * ContactUsRepository
     *
     * @param ContactUsRepository $contactUsRepository
     */
    public function __construct(ContactUsRepository $contactUsRepository)
    {
        $this->model = $contactUsRepository;
    }

    /**
     * Display a listing of the contact us.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        # List contact us.
        $contact_us = $this->model->get();

        return view('dashboard.contact_us.index', compact('contact_us'));
    }

    /**
     * Show the form for creating a new contact us.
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
     * Display the specified contact us.
     *
     * @param int $contactUs_id
     * @return Application|Factory|View
     */
    public function show(ContactUs $contact_u)
    {
        $this->model->update($contact_u, ['show' => 2]);

        return view('dashboard.contact_us.show', ['contact_us' => $contact_u]);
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
     * Remove the specified contact us from storage.
     *
     * @param int $contactUs_id
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy(ContactUs $contact_u)
    {
        # delete contact us.
        if( !$this->model->delete($contact_u) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('contact-us.index')->with('success', 'تم مسح الرسالة بنجاح');
    }
}
