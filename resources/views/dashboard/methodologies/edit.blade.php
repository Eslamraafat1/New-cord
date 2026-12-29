@extends('dashboard.layouts.master')

@section('title', __('Edit Methodology'))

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
                @include('dashboard.components.pages.content-header', ['title' => __('Edit Methodology')])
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
                                    <form class="form" method="post" action="{{ route('methodologies.update', $methodology->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <!-- BEGIN :: include methodology details section -->
                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="fa fa-sliders"></i>
                                                @lang('Methodology Details')
                                            </h4>
<!-- Image -->
<div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="image">@lang('system.image')</label>

                                                        <input type="file"
                                                               name="image"
                                                               id="input-file-now-custom-1"
                                                               class="dropify @error('image') is-invalid @enderror"
                                                               data-default-file="{{ asset('storage/' . $methodology->image) }}" />

                                                        @error('image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>

                                            <div class="row">
                                                <!-- Title EN -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_en">@lang('system.title') (EN)</label>

                                                        <input type="text"
                                                               name="title_en"
                                                               placeholder="@lang('system.title') (EN)"
                                                               id="title_en"
                                                               value="{{ old('title_en', $methodology->title_en) }}"
                                                               class="form-control @error('title_en') is-invalid @enderror" />

                                                        @error('title_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Title AR -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_ar">@lang('system.title') (AR)</label>

                                                        <input type="text"
                                                               name="title_ar"
                                                               placeholder="@lang('system.title') (AR)"
                                                               id="title_ar"
                                                               value="{{ old('title_ar', $methodology->title_ar) }}"
                                                               class="form-control @error('title_ar') is-invalid @enderror" />

                                                        @error('title_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Description EN -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_en">@lang('system.description') (EN)</label>

                                                        <textarea name="description_en"
                                                                  id="summernote_en"
                                                                  class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en', $methodology->description_en) }}</textarea>

                                                        @error('description_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Description AR -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_ar">@lang('system.description') (AR)</label>

                                                        <textarea name="description_ar"
                                                                  id="summernote_ar"
                                                                  class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar', $methodology->description_ar) }}</textarea>

                                                        @error('description_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                  <!-- Slug EN -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="slug_en">@lang('system.slug') (EN)</label>
            <input type="text" name="slug_en" id="slug_en" value="{{ old('slug_en', $methodology->slug_en ?? '') }}" class="form-control @error('slug_en') is-invalid @enderror" />
            @error('slug_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Slug AR -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="slug_ar">@lang('system.slug') (AR)</label>
            <input type="text" name="slug_ar" id="slug_ar" value="{{ old('slug_ar', $methodology->slug_ar ?? '') }}" class="form-control @error('slug_ar') is-invalid @enderror" />
            @error('slug_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Meta Description EN -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="meta_description_en">@lang('system.meta_description') (EN)</label>
            <textarea name="meta_description_en" id="meta_description_en" class="form-control @error('meta_description_en') is-invalid @enderror">{{ old('meta_description_en', $methodology->meta_description_en ?? '') }}</textarea>
            @error('meta_description_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Meta Description AR -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="meta_description_ar">@lang('system.meta_description') (AR)</label>
            <textarea name="meta_description_ar" id="meta_description_ar" class="form-control @error('meta_description_ar') is-invalid @enderror">{{ old('meta_description_ar', $methodology->meta_description_ar ?? '') }}</textarea>
            @error('meta_description_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Alt Text EN -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="alt_text_en">@lang('system.alt_text') (EN)</label>
            <input type="text" name="alt_text_en" id="alt_text_en" value="{{ old('alt_text_en', $methodology->alt_text_en ?? '') }}" class="form-control @error('alt_text_en') is-invalid @enderror" />
            @error('alt_text_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Alt Text AR -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="alt_text_ar">@lang('system.alt_text') (AR)</label>
            <input type="text" name="alt_text_ar" id="alt_text_ar" value="{{ old('alt_text_ar', $methodology->alt_text_ar ?? '') }}" class="form-control @error('alt_text_ar') is-invalid @enderror" />
            @error('alt_text_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>              
                                                <!-- Publish Status -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="status">Publish</label>
                                                        <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $methodology->is_published) ? 'checked' : '' }}>
                                                        <label for="is_published">Yes, Publish</label>

                                                        @error('is_published')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END :: include methodology details section -->

                                        <!-- BEGIN :: include edit btn group section -->
                                        @include('dashboard.components.btn.create-btn-group',['url' => route("methodologies.index")])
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
            // Initialize Dropify for file input
            $('.dropify').dropify();

            // Initialize Summernote for content editors
            $('#summernote_en').summernote({
                placeholder: '{{ __('system.description') }} (EN)',
                tabsize: 2,
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });

            $('#summernote_ar').summernote({
                placeholder: '{{ __('system.description') }} (AR)',
                tabsize: 2,
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });
    </script>
@endpush
