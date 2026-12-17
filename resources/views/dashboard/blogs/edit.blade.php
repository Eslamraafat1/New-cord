@extends('dashboard.layouts.master')

@section('title', __('system.edit-blog'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => __('system.edit-blog')])
                <!-- END :: include page content header -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.failed-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert warning section -->
                                @include('dashboard.components.alert.warning-alert')
                                <!-- END :: include alert warning section -->

                                <!-- BEGIN :: include alert success section -->
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert success section -->
                            </div>

                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('blogs.update', $blog->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <!-- BEGIN :: include blog details section -->
                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="fa fa-sliders"></i>
                                                @lang('system.blog-details')
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="blog_image">@lang('system.image')</label>

                                                        <input type="file"
                                                               name="blog_image"
                                                               id="input-file-now-custom-1"
                                                               class="dropify @error('blog_image') is-invalid @enderror"
                                                               data-default-file="{{ asset($blog->blog_image) }}" />

                                                        @error('blog_image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="blog_type_id">@lang('system.blog_type')</label>
                                                        <select name="blog_type_id" id="blog_type_id" class="form-control @error('blog_type_id') is-invalid @enderror">
                                                            <option value="">@lang('system.select-blog-type')</option>
                                                            @foreach($blogTypes as $blogType)
                                                                <option value="{{ $blogType->id }}" {{ $blog->blog_type_id == $blogType->id ? 'selected' : '' }}>
                                                                    {{ $blogType->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        @error('blog_type_id')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label for="title">@lang('system.title')</label>

                                                        <input type="text"
                                                               name="title"
                                                               placeholder="@lang('system.title')"
                                                               id="title"
                                                               value="{{ $blog->title }}"
                                                               class="form-control @error('title') is-invalid @enderror" />

                                                        @error('title')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="description">@lang('system.description')</label>

                                                        <input type="text"
                                                               name="description"
                                                               placeholder="@lang('system.description')"
                                                               id="description"
                                                               value="{{ $blog->description }}"
                                                               class="form-control @error('description') is-invalid @enderror" />

                                                        @error('description')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="content">@lang('system.content')</label>

                                                        <textarea name="content"
                                                                  id="summernote"
                                                                  class="form-control @error('content') is-invalid @enderror">{{ $blog->content }}</textarea>

                                                        @error('content')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="status">@lang('system.publish')</label>
                                                        <input type="checkbox" name="status" id="status" value="1" {{ $blog->is_published == 1 ? 'checked' : '' }}>
                                                        <label for="status">@lang('system.yes-publish')</label>

                                                        @error('status')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END :: include blog details section -->

                                        <!-- BEGIN :: include edit btn group section -->
                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("blogs.index")])
                                        <!-- END :: include edit btn group section -->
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
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

    <script>
        $(document).ready(function() {
            // Basic
            $('.dropify').dropify();

            $('#summernote').summernote({
                placeholder: '{{ __('system.body') }}',
                tabsize: 2,
                height: 250,
            });
        });
    </script>
@endpush
