<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PageSetting;
use Illuminate\Http\Request;

class PageSettingsController extends Controller
{

    public function create()
    {
        return view('dashboard.page_settings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string|unique:page_settings,page_name',
            'canonical_url_en' => 'nullable|url',
            'canonical_url_ar' => 'nullable|url',
        ]);

        PageSetting::create($request->all());

        return redirect()->route('page-settings.index')->with('success', 'Page setting created successfully.');
    }
    public function index()
    {
        // Two old rows repeat "news" and "marketingnews", and no page reads them.
        $pageSettings = PageSetting::whereNotIn('page_name', ['cord news', 'marketing_news'])->get();
        return view('dashboard.page_settings.index', compact('pageSettings'));
    }

    public function edit(PageSetting $pageSetting)
    {
        return view('dashboard.page_settings.edit', compact('pageSetting'));
    }

    public function update(Request $request, PageSetting $pageSetting)
    {
        $request->validate([
            'canonical_url_en' => 'nullable|url',
            'canonical_url_ar' => 'nullable|url',
        ]);

        $pageSetting->update($request->all());

        return redirect()->route('page-settings.index')->with('success', 'Page settings updated successfully.');
    }
}
