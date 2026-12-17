@extends('dashboard.layouts.master')

@section('title', __('system.edit-slider'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => __('system.edit-slider')])
                <!-- END :: include page content header -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.failed-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.warning-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert success section -->
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert success section -->
                            </div>

                            <div class="card-content">
                                <div class="px-3">
                                <form class="form" method="post" action="{{ route('sliders.update', $slider->id) }}" enctype="multipart/form-data">
    @csrf
    @method('put')

    <div class="form-body">
        <h4 class="form-section"><i class="fa fa-sliders"></i> @lang('system.slider-details')</h4>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="title_en">@lang('system.title_en')</label>
                    <input type="text" name="title_en" id="title_en" value="{{ $slider->title_en }}" class="form-control @error('title_en') is-invalid @enderror">
                    @error('title_en')
                        <div class="help-block text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="title_ar">@lang('system.title_ar')</label>
                    <input type="text" name="title_ar" id="title_ar" value="{{ $slider->title_ar }}" class="form-control @error('title_ar') is-invalid @enderror">
                    @error('title_ar')
                        <div class="help-block text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="description_en">@lang('system.description_en')</label>
                    <textarea name="description_en" id="description_en" rows="4" class="form-control @error('description_en') is-invalid @enderror">{{ $slider->description_en }}</textarea>
                    @error('description_en')
                        <div class="help-block text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="description_ar">@lang('system.description_ar')</label>
                    <textarea name="description_ar" id="description_ar" rows="4" class="form-control @error('description_ar') is-invalid @enderror">{{ $slider->description_ar }}</textarea>
                    @error('description_ar')
                        <div class="help-block text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
    <div class="form-group">
        <label for="alt_image_en">@lang('system.alt_image_en')</label>
        <input type="text" name="alt_image_en" id="alt_image_en" value="{{ $slider->alt_image_en }}" class="form-control @error('alt_image_en') is-invalid @enderror">
        @error('alt_image_en')
            <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label for="alt_image_ar">@lang('system.alt_image_ar')</label>
        <input type="text" name="alt_image_ar" id="alt_image_ar" value="{{ $slider->alt_image_ar }}" class="form-control @error('alt_image_ar') is-invalid @enderror">
        @error('alt_image_ar')
            <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="background_image">@lang('system.background_image')</label>
                    <input type="file" name="background_image" id="background_image" class="dropify @error('background_image') is-invalid @enderror" data-default-file="{{ asset($slider->slider_background_image) }}">
                    @error('background_image')
                        <div class="help-block text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    @include('dashboard.components.btn.edit-btn-group',['url' => route("sliders.index")])
</form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@stop

@push('js')
    <script src="{{ asset('assets/admin/custom/dropify/dist/js/dropify.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Basic
            $('.dropify').dropify();
        });
    </script>
@endpush

