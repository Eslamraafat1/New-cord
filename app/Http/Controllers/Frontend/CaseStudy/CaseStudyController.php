<?php

namespace App\Http\Controllers\Frontend\CaseStudy;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Client;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::where('is_published', 1)
            ->whereNotNull('slug_en')
            ->where('slug_en', '!=', '')
            ->orderBy('display_order', 'asc')
            ->orderBy('publish_date', 'desc')
            ->get();

        $clients = Client::all();

        return view('frontend.case-study.index', compact('caseStudies', 'clients'));
    }

    public function show($slug)
    {
        $isAr = app()->getLocale() === 'ar';
        $caseStudy = CaseStudy::with('images')
            ->where($isAr ? 'slug_ar' : 'slug_en', $slug)
            ->where('is_published', 1)
            ->first();

        if (!$caseStudy) {
            $other = CaseStudy::where($isAr ? 'slug_en' : 'slug_ar', $slug)
                ->where('is_published', 1)
                ->first();

            if ($other) {
                $target = $isAr
                    ? url('/ar/case-study/' . rawurlencode($other->slug_ar))
                    : url('/case-study/' . rawurlencode($other->slug_en));
                return redirect()->to($target, 301);
            }

            abort(404);
        }

        $relatedStudies = CaseStudy::where('is_published', 1)
            ->where('id', '!=', $caseStudy->id)
            ->whereNotNull('slug_en')
            ->orderBy('display_order', 'asc')
            ->take(3)
            ->get();

        return view('frontend.case-study.show', compact('caseStudy', 'relatedStudies'));
    }
}