<?php

namespace App\Http\Controllers\Frontend\ContactUs;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUs\ContactUsRequest;
use App\Repositories\ContactUs\ContactUsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\PageSetting;

class ContactUsController extends Controller
{
    protected $contactUs;

    /**
     * ArticlesController constructor.
     *
     * @param ContactUsRepository $contactUsRepository
     */
    public function __construct(ContactUsRepository $contactUsRepository)
    {
        $this->contactUs = $contactUsRepository;
    }

    /**
     * get contact us page.
     *
     * @return Application|Factory|View
     */
    public function contactUs()
    {
        $pageSetting = PageSetting::where('page_name', 'contact')->firstOrFail();

        return view('frontend.pages.contact_us',compact('pageSetting'));
    }

    /**
     * Store a newly message us in storage.
     *
     * @param ContactUsRequest $request
     * @return RedirectResponse
     */
    public function store(ContactUsRequest $request)
    {
        $data = $request->except('_token');
    
        if($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }
    
        if( !$this->contactUs->create($data) )
            return redirect()->back()->with('error', "لم نتمكن من التعامل مع طلبك ، يرجى المحاولة مرة أخرى في وقت لاحق");
    
        return redirect()->back()->with('success', 'تم إرسال الرسالة بنجاح');
    }
    



}
