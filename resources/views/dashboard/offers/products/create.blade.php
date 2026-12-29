@extends('dashboard.layouts.master')

@section('title', __('Create Product'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                @include('dashboard.components.pages.content-header', ['title' => __('Create Product')])

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                @include('dashboard.components.alert.failed-alert')
                                @include('dashboard.components.alert.warning-alert')
                                @include('dashboard.components.alert.success-alert')
                            </div>

                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('offers.products.store', $offer->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="fa fa-sliders"></i> @lang('Product Details')
                                            </h4>

                                            <div class="row justify-content-center">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="image">@lang('system.image')</label>
                                                        <input type="file" name="image" id="input-file-now-custom-1" class="dropify @error('image') is-invalid @enderror" />
                                                        @error('image')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6" hidden>
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name_en')</label>
                                                        <input type="text" name="name_en" id="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}">
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6" hidden>
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name_ar')</label>
                                                        <input type="text" name="name_ar" id="name_ar" class="form-control @error('name_ar') is-invalid @enderror" value="{{ old('name_ar') }}">
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_en">@lang('system.description_en')</label>
                                                        <textarea name="description_en" id="summernote_en" class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en') }}</textarea>
                                                        @error('description_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_ar">@lang('system.description_ar')</label>
                                                        <textarea name="description_ar" id="summernote_ar" class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar') }}</textarea>
                                                        @error('description_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6" hidden>
                                                    <div class="form-group">
                                                        <label for="meta_title_en">@lang('system.meta_title') (EN)</label>
                                                        <input type="text" name="meta_title_en" id="meta_title_en" value="{{ old('meta_title_en') }}" class="form-control @error('meta_title_en') is-invalid @enderror" />
                                                        @error('meta_title_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6" hidden>
                                                    <div class="form-group">
                                                        <label for="meta_title_ar">@lang('system.meta_title') (AR)</label>
                                                        <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ old('meta_title_ar') }}" class="form-control @error('meta_title_ar') is-invalid @enderror" />
                                                        @error('meta_title_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="dynamic-fields">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="item_title_en_1">@lang('Item Title (English)')</label>
                                                            <input type="text" name="item_title_en[]" id="item_title_en_1" class="form-control @error('item_title_en.*') is-invalid @enderror" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="item_title_ar_1">@lang('Item Title (Arabic)')</label>
                                                            <input type="text" name="item_title_ar[]" id="item_title_ar_1" class="form-control @error('item_title_ar.*') is-invalid @enderror" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="item_content_en_1">@lang('Item Content (English)')</label>
                                                            <input type="text" name="item_content_en[]" id="item_content_en_1" class="form-control @error('item_content_en.*') is-invalid @enderror" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="item_content_ar_1">@lang('Item Content (Arabic)')</label>
                                                            <input type="text" name="item_content_ar[]" id="item_content_ar_1" class="form-control @error('item_content_ar.*') is-invalid @enderror" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-primary" id="add-more-fields">+ @lang('Add More')</button>
                                        </div>

                                        @include('dashboard.components.btn.create-btn-group', ['url' => route('offers.products.index', $offer->id)])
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();

            $('#summernote_en').summernote({
                placeholder: '{{ __('system.description') }} (EN)',
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            $('#summernote_ar').summernote({
                placeholder: '{{ __('system.description') }} (AR)',
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            // Dynamically add more fields for items
            let itemCount = 1;
            $('#add-more-fields').click(function() {
                itemCount++;
                let newFields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_title_en_${itemCount}">@lang('Item Title (English)')</label>
                                <input type="text" name="item_title_en[]" id="item_title_en_${itemCount}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_title_ar_${itemCount}">@lang('Item Title (Arabic)')</label>
                                <input type="text" name="item_title_ar[]" id="item_title_ar_${itemCount}" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_content_en_${itemCount}">@lang('Item Content (English)')</label>
                                <input type="text" name="item_content_en[]" id="item_content_en_${itemCount}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_content_ar_${itemCount}">@lang('Item Content (Arabic)')</label>
                                <input type="text" name="item_content_ar[]" id="item_content_ar_${itemCount}" class="form-control" />
                            </div>
                        </div>
                    </div>`;
                $('#dynamic-fields').append(newFields);
            });
        });
    </script>
@endpush
