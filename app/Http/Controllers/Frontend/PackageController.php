<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageCategory;

class PackageController extends Controller
{
    public function index()
    {
        // Fetch all categories with their associated packages
        $categories = PackageCategory::with('packages')->get();
        $pageSetting = PageSetting::where('page_name', 'packages')->firstOrFail();

        // Pass the categories to the view
        return view('frontend.packages.index', compact('categories','pageSetting'));
    }

    public function show(Package $package)
    {
        
        return view('frontend.packages.show', compact('package'));
    }

    public function getAllCategories()
{
    $categories = PackageCategory::all();
    return view('frontend.packages.index', compact('categories'));
}


}
