<?php

namespace App\Http\Controllers\Dashboard\Categories;


use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\CategoryStoreRequest;
use App\Http\Requests\Categories\CategoryUpdateRequest;
use App\Models\Category;
use App\Repositories\Categories\CategoriesRepositories;
use Illuminate\Http\RedirectResponse;

class CategoriesController extends Controller
{
    protected $categoriesRepositories;

    /**
     * Categorys Repositories constructor.
     *
     * @param CategoriesRepositories $categoriesRepositories
     */
    public function __construct(CategoriesRepositories $categoriesRepositories)
    {
        $this->categoriesRepositories = $categoriesRepositories;
    }

    /**
     * Display a listing of the categories.
     *
     * @param int $director_id
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        # List categories.
        $categories = $this->categoriesRepositories->get();

        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::get();

        return view('dashboard.categories.create', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     *
     * @param CategoryStoreRequest $request
     * @return RedirectResponse
     */
    public function store(CategoryStoreRequest $request)
    {
        $data = $request->validated();
        $data['name_en'] = $request->input('name_en');
        $data['name_ar'] = $request->input('name_ar');
    
        if (!$this->categoriesRepositories->create($data)) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }
    
        if ($request->get('after') == 'new') {
            return redirect()->route('categories.create')->with('success', __('system.created'));
        }
    
        return redirect()->route('categories.index')->with('success', __('system.created'));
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
     * Show the form for editing the specified category.
     *
     * @param Category $category
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Category $category)
    {
        $categories = Category::get();

        return view('dashboard.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified category in storage.
     *
     * @param CategoryUpdateRequest $request
     *
     * @param Category $category
     *
     * @return RedirectResponse
     */
    public function update(CategoryUpdateRequest $request, Category $category)
{
    $data = $request->validated();
    $data['name_en'] = $request->input('name_en');
    $data['name_ar'] = $request->input('name_ar');

    if (!$this->categoriesRepositories->update($category, $data)) {
        return redirect()->back()->with('warning', __('messages.field_process'));
    }

    return redirect()->route('categories.index')->with('success', __('system.updated'));
}

    /**
     * Remove the specified category from storage.
     *
     * @param Category $category
     *
     * @return RedirectResponse
     */
    public function destroy(Category $category)
{
    // Check if the category has articles associated with it
    if ($category->articles()->exists()) {
        // If it has articles, prevent deletion and return with an error message
        return redirect()->back()->with('warning', 'Cannot delete category with associated articles.');
    }

    // If the category has no articles, proceed with deletion
    if (!$this->categoriesRepositories->delete($category)) {
        return redirect()->back()->with('warning', __('messages.field_process'));
    }

    return redirect()->route('categories.index')->with('success', __('system.deleted'));
}

}
