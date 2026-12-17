<?php

namespace App\Http\Controllers\Frontend\Leads;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leads\LeadRequest;
use App\Http\Requests\Leads\LeadsRequest;
use App\Repositories\Leads\LeadsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LeadsController extends Controller
{
    protected $leadsRepository;

    /**
     * LeadsController constructor.
     *
     * @param LeadsRepository $leadsRepository
     */
    public function __construct(LeadsRepository $leadsRepository)
    {
        $this->leadsRepository = $leadsRepository;
    }

    /**
     * get contact us page.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('frontend.pages.leads');
    }

    /**
     * Store a new lead in storage.
     *
     * @param LeadRequest $request
     *
     * @return RedirectResponse
     */
    public function store(LeadRequest $request)
{
    $data = $request->validated();
    $data['name'] = $data['name'] ?? 'Anonymous';  // Set a default name if not provided

    if( !$this->leadsRepository->create($data) )
        return redirect()->back()->with('error', "لم نتمكن من التعامل مع طلبك ، يرجى المحاولة مرة أخرى في وقت لاحق");

    return redirect()->route('front.home')->with('success', 'تم إرسال الرسالة بنجاح');
}
public function create(array $data)
{
    return Lead::create($data);
}
}