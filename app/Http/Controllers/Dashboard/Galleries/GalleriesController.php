<?php

namespace App\Http\Controllers\Dashboard\Galleries;

use App\Http\Controllers\Controller;
use App\Http\Requests\Galleries\GalleryStoreRequest;
use App\Http\Requests\Galleries\GalleryUpdateRequest;
use App\Models\Category;
use App\Models\Gallery;
use App\Repositories\Galleries\GalleriesRepositories;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class GalleriesController extends Controller
{
    protected $model;

    /**
     * GalleriesRepositories constructor.
     *
     * @param GalleriesRepositories $galleriesRepositories
     */
    public function __construct(GalleriesRepositories $galleriesRepositories)
    {
        $this->model = $galleriesRepositories;
    }

    /**
     * Display a listing of the galleries.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        # List galleries.
        $galleries = $this->model->get();

        return view('dashboard.galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new gallery.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $categories = Category::get();

        return view('dashboard.galleries.create', compact('categories'));
    }

    /**
     * Store a newly created gallery in storage.
     *
     * @param GalleryStoreRequest $request
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function store(GalleryStoreRequest $request)
    {
        # check if repository not create gallery return alert.
        if( !$this->model->create( $request->except('_token', 'after') ) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        # check if submit on btn create & new
        if ($request->get('after') == 'new'){
            return redirect()->route('galleries.create')->with('success', __('system.created'));
        }

        return redirect()->route('galleries.index')->with('success', __('system.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified gallery.
     *
     * @param Gallery $galleryGroup
     * @return Application|Factory|View
     */
    public function edit(Gallery $gallery)
    {
        $categories = Category::get();

        return view('dashboard.galleries.edit', compact('gallery', 'categories'));
    }

    /**
     * Update the specified gallery in storage.
     *
     * @param GalleryUpdateRequest $request
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function update(GalleryUpdateRequest $request, Gallery $gallery)
    {
        # check if repository not update gallery return alert.
        if( !$this->model->update($gallery, $request->except('_token', '_method')) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('galleries.index', $gallery->id)->with('success', __('system.updated'));
    }

    /**
     * Remove the specified gallery from storage.
     *
     * @param Gallery $galleryGroup
     * @return Application|RedirectResponse|Redirector
     * @throws \Exception
     */
    public function destroy(Gallery $gallery)
    {
        # check if repository not delete gallery return alert.
        if( !$this->model->delete($gallery) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('galleries.index')->with('success', __('system.deleted'));
    }
}
