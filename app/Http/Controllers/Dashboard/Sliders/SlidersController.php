<?php

namespace App\Http\Controllers\Dashboard\Sliders;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sliders\SliderStoreRequest;
use App\Http\Requests\Sliders\SliderUpdateRequest;
use App\Models\Slider;
use App\Repositories\Sliders\SlidersRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SlidersController extends Controller
{
    protected $model;

    public function __construct(SlidersRepository $slidersRepository)
    {
        $this->model = $slidersRepository;
    }

    public function index()
    {
        $sliders = $this->model->get();

        return view('dashboard.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('dashboard.sliders.create');
    }

    public function store(SliderStoreRequest $request)
    {
        if (!$this->model->create($request->validated())) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        if ($request->get('after') == 'new') {
            return redirect()->route('sliders.create')->with('success', __('system.created'));
        }

        return redirect()->route('sliders.index')->with('success', __('system.created'));
    }

    public function edit(Slider $slider)
    {
        return view('dashboard.sliders.edit', compact('slider'));
    }

    public function update(SliderUpdateRequest $request, Slider $slider)
    {
        if (!$this->model->update($slider, $request->validated())) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        return redirect()->route('sliders.index')->with('success', __('system.updated'));
    }

    public function destroy(Slider $slider)
    {
        if (!$this->model->delete($slider)) {
            return redirect()->back()->with('warning', __('messages.field_process'));
        }

        return redirect()->route('sliders.index')->with('success', __('system.deleted'));
    }
}
