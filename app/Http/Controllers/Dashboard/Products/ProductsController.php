<?php

namespace App\Http\Controllers\Dashboard\Products;


use App\Http\Controllers\Controller;
use App\Http\Requests\Products\ProductStoreRequest;
use App\Http\Requests\Products\ProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Products\ProductsRepositories;
use Illuminate\Http\RedirectResponse;

class ProductsController extends Controller
{
    protected $productsRepositories;

    /**
     * Products Repositories constructor.
     *
     * @param ProductsRepositories $productsRepositories
     */
    public function __construct(ProductsRepositories $productsRepositories)
    {
        $this->productsRepositories = $productsRepositories;
    }

    /**
     * Display a listing of the products.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # List products.
        $products = $this->productsRepositories->get();

        return view('dashboard.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::get();

        return view('dashboard.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     *
     * @param ProductStoreRequest $request
     * @return RedirectResponse
     */
    public function store(ProductStoreRequest $request)
    {
        # check if repository not create product return alert.
        if( !$this->productsRepositories->create( $request->except('_token', 'after') ) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        # check if submit on btn create & new
        if ($request->get('after') == 'new'){
            return redirect()->route('products.create')->with('success', __('system.created'));
        }

        return redirect()->route('products.index')->with('success', __('system.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified product.
     *
     * @param Product $product
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Product $product)
    {
        $categories = Category::get();

        return view('dashboard.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     *
     * @param ProductUpdateRequest $request
     *
     * @param Product $product
     *
     * @return RedirectResponse
     */
    public function update(ProductUpdateRequest $request, Product $product)
    {
        # check if repository not update products return alert.
        if( !$this->productsRepositories->update($product, $request->except('_token', '_method')) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('products.index')->with('success', __('system.updated'));
    }

    /**
     * Remove the specified product from storage.
     *
     * @param Product $product
     *
     * @return RedirectResponse
     */
    public function destroy(Product $product)
    {
        # check if repository not delete product return alert.
        if( !$this->productsRepositories->delete($product) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('products.index')->with('success', __('system.deleted'));
    }
}
