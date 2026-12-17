<?php

namespace App\Http\Controllers\Frontend\Products;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Categories\CategoriesRepositories;
use App\Repositories\Products\ProductsRepositories;

class ProductsController extends Controller
{
    /**
     * Get categories page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function categories()
    {
        # Repository to list categories.
        $categories = app(CategoriesRepositories::class)->list();

        return view('frontend.products.categories', compact('categories'));
    }

    /**
     * Get products page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Category $category)
    {
        # Repository to list products.
        $products = app(ProductsRepositories::class)->list(['category' => $category->id], 9);
        
        if($products->count() == 0)
            return redirect('/');

        return view('frontend.products.index', compact('category', 'products'));
    }
    
    /**
     * Get product page.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show(Category $category, Product $product)
    {
        return view('frontend.products.show', compact('product', 'category'));
    }
}
