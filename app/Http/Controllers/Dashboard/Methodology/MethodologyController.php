<?php

namespace App\Http\Controllers\Dashboard\Methodology;

use App\Http\Controllers\Controller;

use App\Models\Methodology;
use App\Support\FreeSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MethodologyController extends Controller
{
    public function index()
    {
        // $methodologies = Methodology::all();
        $methodologies = Methodology::paginate(10);

        return view('dashboard.methodologies.index', compact('methodologies'));
    }

    public function create()
    {
        return view('dashboard.methodologies.create');
    }

    public function store(Request $request)
{
    foreach (['en', 'ar'] as $lang) {
        $request->filled("slug_$lang") || $request->merge(["slug_$lang" => FreeSlug::make('methodologies', "slug_$lang", $request->input("title_$lang"))]);
    }

    // Validate the incoming request data
    $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'slug_en' => 'required|string|max:255|unique:methodologies,slug_en',
        'slug_ar' => 'required|string|max:255|unique:methodologies,slug_ar',
        'meta_description_en' => 'nullable|string',
        'meta_description_ar' => 'nullable|string',
        'alt_text_en' => 'nullable|string|max:255',
        'alt_text_ar' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'is_published' => 'nullable|boolean',
    ]);

    // Prepare the data for storing
    $data = $request->all();

    // Handle image upload if present
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('methodologies', 'public');
    }

    // Store the new methodology in the database
    Methodology::create($data);

    // Redirect back to the methodologies index with a success message
    return redirect()->route('methodologies.index')->with('success', 'Methodology created successfully');
}



    public function edit($id)
{
    $methodology = Methodology::findOrFail($id);
    return view('dashboard.methodologies.edit', compact('methodology'));
}

    public function update(Request $request, $id)
{
    $methodology = Methodology::findOrFail($id);

    $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'slug_en' => 'required|string|max:255|unique:methodologies,slug_en,' . $methodology->id,
        'slug_ar' => 'required|string|max:255|unique:methodologies,slug_ar,' . $methodology->id,
        'meta_description_en' => 'nullable|string',
        'meta_description_ar' => 'nullable|string',
        'alt_text_en' => 'nullable|string|max:255',
        'alt_text_ar' => 'nullable|string|max:255',
        'image' => 'nullable|image|max:2048',
    ]);

    // Update fields
    $methodology->update(['is_published' => $request->boolean('is_published')] + $request->except('image'));

    // Handle the image upload
    if ($request->hasFile('image')) {
        $methodology->image = $request->file('image')->store('methodologies', 'public');
        $methodology->save();
    }

    return redirect()->route('methodologies.index')->with('success', 'Methodology updated successfully.');
}
    
public function toggle($id)
{
    $methodology = Methodology::findOrFail($id);
    $methodology->is_published = !$methodology->is_published;
    $methodology->save();

    return redirect()->route('methodologies.index')->with('success', 'Methodology status updated successfully');
}

    public function destroy(Methodology $methodology)
    {
        if ($methodology->image) {
            Storage::delete('public/' . $methodology->image);
        }
        $methodology->delete();
        return redirect()->route('methodologies.index')->with('success', 'Methodology deleted successfully.');
    }
}