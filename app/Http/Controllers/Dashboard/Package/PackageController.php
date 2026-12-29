<?php

namespace App\Http\Controllers\Dashboard\Package;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('category')->orderBy('category_id')->orderBy('number')->orderBy('id')->paginate(50);
        return view('dashboard.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('dashboard.packages.create', ['package' => new Package(['is_published' => true]), 'categories' => PackageCategory::all()]);
    }

    public function store(Request $request)
    {
        Package::create($this->data($request));

        return redirect()->route('dashboard.packages.index')->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        return view('dashboard.packages.edit', ['package' => $package, 'categories' => PackageCategory::all()]);
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->data($request));

        return redirect()->route('dashboard.packages.index')->with('success', 'Package updated successfully.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:package_categories,id',
            'number' => 'required|integer|min:0',
            'title_en' => 'required|string|max:191',
            'title_ar' => 'required|string|max:191',
            'header_content_en' => 'nullable|string',
            'header_content_ar' => 'nullable|string',
            'features_en' => 'nullable|string',
            'features_ar' => 'nullable|string',
        ]);
        foreach (['en', 'ar'] as $lang) {
            $data["header_content_$lang"] ??= '';
            // One feature on each line
            $data["features_$lang"] = array_values(array_filter(array_map('trim', preg_split('/\R/u', $data["features_$lang"] ?? '')), 'strlen'));
        }

        return $data + ['is_published' => $request->boolean('is_published'), 'is_featured' => $request->boolean('is_featured')];
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('dashboard.packages.index')->with('success', 'Package deleted successfully.');
    }
     public function show()
    {
        $packages = Package::with('category')->paginate(10);
        return view('frontend.pages.packages', compact('packages'));
    }
   
    
}
