@extends('dashboard.layouts.master')

@section('title', __('edit services'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                @include('dashboard.components.pages.content-header', ['title' => __('edit services')])

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('offers.update', $offer->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="form-body">
                                            <h4 class="form-section">
                                                <i class="fa fa-sliders"></i>
                                                @lang('services details')
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name') (EN)</label>
                                                        <input type="text"
                                                               name="name_en"
                                                               id="name_en"
                                                               value="{{ old('name_en', $offer->name_en) }}"
                                                               class="form-control @error('name_en') is-invalid @enderror" />
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name') (AR)</label>
                                                        <input type="text"
                                                               name="name_ar"
                                                               id="name_ar"
                                                               value="{{ old('name_ar', $offer->name_ar) }}"
                                                               class="form-control @error('name_ar') is-invalid @enderror" />
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row justify-content-center">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="image">@lang('system.image')</label>
                                                        <input type="file"
                                                               name="image"
                                                               id="image"
                                                               class="dropify @error('image') is-invalid @enderror"
                                                               data-default-file="{{ asset($offer->image) }}" />
                                                        @error('image')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="meta_title_en">@lang('system.meta_title') (EN)</label>
                                                    <input type="text"
                                                           name="meta_title_en"
                                                           id="meta_title_en"
                                                           value="{{ old('meta_title_en', $offer->meta_title_en) }}"
                                                           class="form-control @error('meta_title_en') is-invalid @enderror" />
                                                    @error('meta_title_en')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="meta_title_ar">@lang('system.meta_title') (AR)</label>
                                                    <input type="text"
                                                           name="meta_title_ar"
                                                           id="meta_title_ar"
                                                           value="{{ old('meta_title_ar', $offer->meta_title_ar) }}"
                                                           class="form-control @error('meta_title_ar') is-invalid @enderror" />
                                                    @error('meta_title_ar')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="alt_image_en">@lang('system.alt_image') (EN)</label>
                                                    <input type="text"
                                                           name="alt_image_en"
                                                           id="alt_image_en"
                                                           value="{{ old('alt_image_en', $offer->alt_image_en) }}"
                                                           class="form-control @error('alt_image_en') is-invalid @enderror" />
                                                    @error('alt_image_en')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="alt_image_ar">@lang('system.alt_image') (AR)</label>
                                                    <input type="text"
                                                           name="alt_image_ar"
                                                           id="alt_image_ar"
                                                           value="{{ old('alt_image_ar', $offer->alt_image_ar) }}"
                                                           class="form-control @error('alt_image_ar') is-invalid @enderror" />
                                                    @error('alt_image_ar')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="slug_en">@lang('system.slug') (EN)</label>
                                                    <input type="text"
                                                           name="slug_en"
                                                           id="slug_en"
                                                           value="{{ old('slug_en', $offer->slug_en) }}"
                                                           class="form-control @error('slug_en') is-invalid @enderror" />
                                                    @error('slug_en')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="slug_ar">@lang('system.slug') (AR)</label>
                                                    <input type="text"
                                                           name="slug_ar"
                                                           id="slug_ar"
                                                           value="{{ old('slug_ar', $offer->slug_ar) }}"
                                                           class="form-control @error('slug_ar') is-invalid @enderror" />
                                                    @error('slug_ar')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="meta_description_en">@lang('system.meta_description') (EN)</label>
                                                    <textarea name="meta_description_en"
                                                              id="meta_description_en"
                                                              class="form-control @error('meta_description_en') is-invalid @enderror">{{ old('meta_description_en', $offer->meta_description_en) }}</textarea>
                                                    @error('meta_description_en')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="meta_description_ar">@lang('system.meta_description') (AR)</label>
                                                    <textarea name="meta_description_ar"
                                                              id="meta_description_ar"
                                                              class="form-control @error('meta_description_ar') is-invalid @enderror">{{ old('meta_description_ar', $offer->meta_description_ar) }}</textarea>
                                                    @error('meta_description_ar')
                                                        <div class="help-block text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("offers.index")])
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
