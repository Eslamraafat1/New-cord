<?php

namespace App\Http\Controllers\Dashboard\Certifications;


use App\Http\Controllers\Controller;
use App\Http\Requests\Certifications\CertificationStoreRequest;
use App\Http\Requests\Certifications\CertificationUpdateRequest;
use App\Models\Category;
use App\Models\Certification;
use App\Repositories\Certifications\CertificationsRepositories;
use Illuminate\Http\RedirectResponse;

class CertificationsController extends Controller
{
    protected $certificationsRepositories;

    /**
     * Certifications Repositories constructor.
     *
     * @param CertificationsRepositories $certificationsRepositories
     */
    public function __construct(CertificationsRepositories $certificationsRepositories)
    {
        $this->certificationsRepositories = $certificationsRepositories;
    }

    /**
     * Display a listing of the certifications.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # List certifications.
        $certifications = $this->certificationsRepositories->get();

        return view('dashboard.certifications.index', compact('certifications'));
    }

    /**
     * Show the form for creating a new certification.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('dashboard.certifications.create');
    }

    /**
     * Store a newly created certification in storage.
     *
     * @param CertificationStoreRequest $request
     * @return RedirectResponse
     */
    public function store(CertificationStoreRequest $request)
    {
        # check if repository not create certification return alert.
        if( !$this->certificationsRepositories->create( $request->validated() ) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        # check if submit on btn create & new
        if ($request->get('after') == 'new'){
            return redirect()->route('certifications.create')->with('success', __('system.created'));
        }

        return redirect()->route('certifications.index')->with('success', __('system.created'));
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
     * Show the form for editing the specified certification.
     *
     * @param Certification $certification
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Certification $certification)
    {
        return view('dashboard.certifications.edit', compact('certification'));
    }

    /**
     * Update the specified certification in storage.
     *
     * @param CertificationUpdateRequest $request
     *
     * @param Certification $certification
     *
     * @return RedirectResponse
     */
    public function update(CertificationUpdateRequest $request, Certification $certification)
    {
        # check if repository not update certifications return alert.
        if( !$this->certificationsRepositories->update($certification, $request->validated()) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('certifications.index')->with('success', __('system.updated'));
    }

    /**
     * Remove the specified certification from storage.
     *
     * @param Certification $certification
     *
     * @return RedirectResponse
     */
    public function destroy(Certification $certification)
    {
        # check if repository not delete certification return alert.
        if( !$this->certificationsRepositories->delete($certification) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('certifications.index')->with('success', __('system.deleted'));
    }
}
