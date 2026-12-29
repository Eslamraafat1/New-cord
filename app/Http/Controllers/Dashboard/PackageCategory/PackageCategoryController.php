<?php

namespace App\Http\Controllers\Dashboard\PackageCategory;

use App\Http\Controllers\Controller;
use App\Models\PackageCategory;
use Illuminate\Http\Request;

class PackageCategoryController extends Controller
{
    public function index(Request $request)
    {
        $packageCategories = PackageCategory::paginate(50);

        return view('dashboard.package_categories.index', compact('packageCategories'));
    }

    public function create()
    {
        return view('dashboard.package_categories.create', ['packageCategory' => new PackageCategory(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
        ]);

        $data = ['is_published' => $request->boolean('is_published')] + $request->only('name_en', 'name_ar', 'description_en', 'description_ar');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('package_categories', 'public');
            $data['image'] = $imagePath;
        }

        PackageCategory::create($data);

        return redirect()->route('dashboard.package_categories.index')->with('success', 'Package Category created successfully.');
    }

    public function edit(PackageCategory $packageCategory)
    {
        return view('dashboard.package_categories.edit', compact('packageCategory'));
    }

    public function update(Request $request, PackageCategory $packageCategory)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
        ]);

        $data = ['is_published' => $request->boolean('is_published')] + $request->only('name_en', 'name_ar', 'description_en', 'description_ar');

        if ($request->hasFile('image')) {
            if ($packageCategory->image && \Storage::disk('public')->exists($packageCategory->image)) {
                \Storage::disk('public')->delete($packageCategory->image);
            }

            $imagePath = $request->file('image')->store('package_categories', 'public');
            $data['image'] = $imagePath;
        }

        $packageCategory->update($data);

        return redirect()->route('dashboard.package_categories.index')->with('success', 'Package Category updated successfully.');
    }

    public function destroy(PackageCategory $packageCategory)
    {
        $packageCategory->delete();

        return redirect()->route('dashboard.package_categories.index')->with('success', 'Package Category deleted successfully.');
    }
}
