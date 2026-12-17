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
        $packages = Package::with('category')->paginate(10);
        return view('dashboard.packages.index', compact('packages'));
    }
   
    public function create()
    {
        $categories = PackageCategory::all();
        return view('dashboard.packages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:package_categories,id',
            'number' => 'required|integer|unique:packages',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'header_content_en' => 'required|string',
            'header_content_ar' => 'required|string',
            'features_en' => 'required|array',
            'features_ar' => 'required|array',
            'features_en.*' => 'string|max:255',
            'features_ar.*' => 'string|max:255',
        ]);

        $data = $request->all();
        $data['features_en'] = json_encode($request->features_en); // Store features as JSON
        $data['features_ar'] = json_encode($request->features_ar); // Store features as JSON

        Package::create($data);

        return redirect()->route('dashboard.packages.index')->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        $categories = PackageCategory::all();
        $package->features_en = json_decode($package->features_en, true);
        $package->features_ar = json_decode($package->features_ar, true);
        return view('dashboard.packages.edit', compact('package', 'categories'));
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'category_id' => 'required|exists:package_categories,id',
            'number' => 'required|integer|unique:packages,number,' . $package->id,
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'header_content_en' => 'required|string',
            'header_content_ar' => 'required|string',
            'features_en' => 'required|array',
            'features_ar' => 'required|array',
            'features_en.*' => 'string|max:255',
            'features_ar.*' => 'string|max:255',
        ]);

        $data = $request->all();
        $data['features_en'] = json_encode($request->features_en);
        $data['features_ar'] = json_encode($request->features_ar);

        $package->update($data);

        return redirect()->route('dashboard.packages.index')->with('success', 'Package updated successfully.');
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
