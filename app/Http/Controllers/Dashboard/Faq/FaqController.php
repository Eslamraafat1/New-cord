<?php
namespace App\Http\Controllers\Dashboard\Faq;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqSection;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index() {
        $faqs = Faq::orderBy('order')->get();
        return view('dashboard.faqs.index', compact('faqs'));
    }

    // إنشاء سؤال جديد
    public function create() {
        return view('dashboard.faqs.create');
    }

   public function store(Request $request)
{
    $data = $request->validate(
        [
            'question_en' => 'required|string|min:5|max:255',
            'question_ar' => 'required|string|min:5|max:255',
            'answer_en'   => 'required|string|min:10',
            'answer_ar'   => 'required|string|min:10',
            'order'       => 'nullable|integer|min:0',
        ],
        [
            'question_en.required' => 'English question is required.',
            'question_ar.required' => 'السؤال بالعربي مطلوب.',
            'answer_en.required'   => 'English answer is required.',
            'answer_ar.required'   => 'الإجابة بالعربي مطلوبة.',
        ]
    );

    // لو الترتيب فاضي نحطه 0
    $data['order'] = $request->order ?? 0;

    Faq::create($data);

    return redirect()->route('faqs.index')
        ->with('success','FAQ added successfully');
}

    // تعديل سؤال
    public function edit(Faq $faq) {
        return view('dashboard.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq) {
        $data = $request->validate([
            'question_en' => 'required|string',
            'question_ar' => 'required|string',
            'answer_en' => 'required|string',
            'answer_ar' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $faq->update($data);
        return redirect()->route('faqs.index')->with('success','FAQ updated successfully');
    }

    public function destroy(Faq $faq) {
        $faq->delete();
        return redirect()->route('faqs.index')->with('success','FAQ deleted successfully');
    }

    public function editSection() {
        $section = FaqSection::first();
        return view('dashboard.faqs.section', compact('section'));
    }

    public function updateSection(Request $request) {
        $data = $request->validate([
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $section = FaqSection::first();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('faqs', 'public');
        }

        if ($section) {
            $section->update($data);
        } else {
            FaqSection::create($data);
        }

        return redirect()->back()->with('success', 'FAQ Section updated!');
    }
}
