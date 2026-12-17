<?php
namespace App\Http\Controllers\Dashboard\CaseStudy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseStudy;
use App\Models\CaseStudyImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseStudyController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::orderBy('display_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.case-study.index', compact('caseStudies'));
    }

    public function create()
    {
        return view('dashboard.case-study.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'header_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'client_name_en' => 'nullable|string|max:255',
            'client_name_ar' => 'nullable|string|max:255',
            'services_provided' => 'nullable|string',
            'project_url' => 'nullable|url|max:500',
            'youtube_link' => 'nullable|url',
            'tiktok_link' => 'nullable|url',
            'publish_date' => 'required|date',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_title_ar' => 'nullable|string|max:255',
            'meta_description_en' => 'nullable|string',
            'meta_description_ar' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'is_ongoing' => 'nullable|boolean',
        ]);

        $data['slug_en'] = Str::slug($data['title_en']);
        $data['slug_ar'] = Str::slug($data['title_ar'], '-', null);
        if (empty($data['slug_ar'])) {
            $data['slug_ar'] = str_replace(' ', '-', $data['title_ar']);
        }
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['is_ongoing'] = $request->has('is_ongoing') ? 1 : 0;
        $data['display_order'] = $data['display_order'] ?? 0;
        if ($data['is_ongoing']) { $data['end_date'] = null; }

        if ($request->hasFile('header_image')) {
            $data['header_image'] = $request->file('header_image')->store('case_study', 'public');
        }

        CaseStudy::create($data);

        return redirect()->route('dashboard.case-study.index')->with('success', 'Case Study created successfully.');
    }

    public function edit($id = null)
    {
        if ($id === null) {
            $id = 1;
        }

        $caseStudy = CaseStudy::with('images')->findOrFail($id);
        return view('dashboard.case-study.edit', compact('caseStudy'));
    }

    public function update(Request $request, $id = null)
    {
        if ($id === null) {
            $id = 1;
        }

        $caseStudy = CaseStudy::findOrFail($id);

        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'header_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'client_name_en' => 'nullable|string|max:255',
            'client_name_ar' => 'nullable|string|max:255',
            'services_provided' => 'nullable|string',
            'project_url' => 'nullable|url|max:500',
            'youtube_link' => 'nullable|url',
            'tiktok_link' => 'nullable|url',
            'publish_date' => 'required|date',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_title_ar' => 'nullable|string|max:255',
            'meta_description_en' => 'nullable|string',
            'meta_description_ar' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'is_ongoing' => 'nullable|boolean',
        ]);

        $data['slug_en'] = Str::slug($data['title_en']);
        $data['slug_ar'] = Str::slug($data['title_ar'], '-', null);
        if (empty($data['slug_ar'])) {
            $data['slug_ar'] = str_replace(' ', '-', $data['title_ar']);
        }
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['is_ongoing'] = $request->has('is_ongoing') ? 1 : 0;
        $data['display_order'] = $data['display_order'] ?? 0;
        if ($data['is_ongoing']) { $data['end_date'] = null; }

        if ($request->hasFile('header_image')) {
            if ($caseStudy->header_image) {
                Storage::disk('public')->delete($caseStudy->header_image);
            }
            $data['header_image'] = $request->file('header_image')->store('case_study', 'public');
        }

        $caseStudy->update($data);

        return redirect()->route('dashboard.case-study.edit', $caseStudy->id)->with('success', 'Case Study updated successfully.');
    }

    public function addImage(Request $request, $id = null)
    {
        if ($id === null) {
            $id = 1;
        }

        $caseStudy = CaseStudy::findOrFail($id);

        $request->validate([
            'image_path' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->file('image_path')->store('case_study/images', 'public');

        CaseStudyImage::create([
            'case_study_id' => $caseStudy->id,
            'image_path' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Image added successfully.');
    }

    public function deleteImage($id)
    {
        $image = CaseStudyImage::findOrFail($id);

        if ($image->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}