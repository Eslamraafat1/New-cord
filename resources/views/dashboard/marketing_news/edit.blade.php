@extends('dashboard.layouts.master')

@section('title', __('Edit Marketing News'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/article-content.css') }}?v=2">
@endpush

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('Edit Marketing News')])

            <section id="basic-form-layouts">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('marketing-news.update', $marketingNews->{'slug_' . app()->getLocale()}) }}" enctype="multipart/form-data">

                                        @csrf
                                        @method('put')
                                        <div class="form-body">
                                            <h4 class="form-section"><i class="fa fa-sliders"></i> @lang('Marketing News Details')</h4>

                                            <!-- Image Upload Field -->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="image">@lang('system.image')</label>
                                                        <input type="file" name="image" id="input-file-now-custom-1" class="dropify @error('image') is-invalid @enderror" data-default-file="{{ asset('storage/' . $marketingNews->image) }}" />
                                                        @error('image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="canonical_en">@lang('Canonical URL') (EN)</label>
            <input type="url" name="canonical_en" id="canonical_en" value="{{ old('canonical_en', $marketingNews->canonical_en) }}" class="form-control">
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="canonical_ar">@lang('Canonical URL') (AR)</label>
            <input type="url" name="canonical_ar" id="canonical_ar" value="{{ old('canonical_ar', $marketingNews->canonical_ar) }}" class="form-control">
        </div>
    </div>
</div>


                                            <!-- Title Fields -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_en">@lang('system.title') (EN)</label>
                                                        <input type="text" name="title_en" id="title_en" value="{{ $marketingNews->title_en }}" class="form-control @error('title_en') is-invalid @enderror" />
                                                        @error('title_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_ar">@lang('system.title') (AR)</label>
                                                        <input type="text" name="title_ar" id="title_ar" value="{{ $marketingNews->title_ar }}" class="form-control @error('title_ar') is-invalid @enderror" />
                                                        @error('title_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Category Field -->
                                            <div class="row">
                                                <div class="col-md-6" @if(count($categories) < 2) hidden @endif>
                                                    <div class="form-group">
                                                        <label for="category_id">@lang('system.category')</label>
                                                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                                            @if(count($categories) > 1)<option value="">@lang('system.select-category')</option>@endif
                                                            @foreach($categories as $category)
                                                                <option value="{{ $category->id }}" {{ $marketingNews->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name_en }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('category_id')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
    <div class="form-group">
        <label for="created_at">@lang('system.created_at')</label>
        <input type="datetime-local" name="created_at" id="created_at"
               value="{{ old('created_at', isset($marketingNews) ? $marketingNews->created_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               class="form-control @error('created_at') is-invalid @enderror">
        @error('created_at')
        <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
                                            </div>

                                            <!-- Description Fields -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_en">@lang('system.description') (EN)</label>
                                                        <input type="text" name="description_en" id="description_en" value="{{ $marketingNews->description_en }}" class="form-control @error('description_en') is-invalid @enderror" />
                                                        @error('description_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_ar">@lang('system.description') (AR)</label>
                                                        <input type="text" name="description_ar" id="description_ar" value="{{ $marketingNews->description_ar }}" class="form-control @error('description_ar') is-invalid @enderror" />
                                                        @error('description_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Content Fields -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="content_en">@lang('system.content') (EN)</label>
                                                        <textarea name="content_en" id="summernote_en" class="form-control @error('content_en') is-invalid @enderror">{{ \App\Support\ArticleHtml::normalize($marketingNews->content_en) }}</textarea>
                                                        @error('content_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="content_ar">@lang('system.content') (AR)</label>
                                                        <textarea name="content_ar" id="summernote_ar" class="form-control @error('content_ar') is-invalid @enderror">{{ \App\Support\ArticleHtml::normalize($marketingNews->content_ar) }}</textarea>
                                                        @error('content_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
  <!-- Meta Title Fields -->
  <div class="row">
<div class="col-md-6">
    <div class="form-group">
        <label for="meta_title_en">@lang('system.meta_title') (EN)</label>
        <input type="text" name="meta_title_en" id="meta_title_en" value="{{ old('meta_title_en', $marketingNews->meta_title_en) }}" class="form-control @error('meta_title_en') is-invalid @enderror" />
        @error('meta_title_en')
            <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label for="meta_title_ar">@lang('system.meta_title') (AR)</label>
        <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ old('meta_title_ar', $marketingNews->meta_title_ar) }}" class="form-control @error('meta_title_ar') is-invalid @enderror" />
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
            <input type="text" name="alt_image_en" id="alt_image_en" value="{{ old('alt_image_en', $marketingNews->alt_image_en) }}" class="form-control @error('alt_image_en') is-invalid @enderror" />
            @error('alt_image_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="alt_image_ar">@lang('system.alt_image') (AR)</label>
            <input type="text" name="alt_image_ar" id="alt_image_ar" value="{{ old('alt_image_ar', $marketingNews->alt_image_ar) }}" class="form-control @error('alt_image_ar') is-invalid @enderror" />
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
            <input type="text" name="slug_en" id="slug_en" value="{{ old('slug_en', $marketingNews->slug_en) }}" class="form-control @error('slug_en') is-invalid @enderror" />
            @error('slug_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="slug_ar">@lang('system.slug') (AR)</label>
            <input type="text" name="slug_ar" id="slug_ar" value="{{ old('slug_ar', $marketingNews->slug_ar) }}" class="form-control @error('slug_ar') is-invalid @enderror" />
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
            <textarea name="meta_description_en" id="meta_description_en" class="form-control @error('meta_description_en') is-invalid @enderror">{{ old('meta_description_en', $marketingNews->meta_description_en) }}</textarea>
            @error('meta_description_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_description_ar">@lang('system.meta_description') (AR)</label>
            <textarea name="meta_description_ar" id="meta_description_ar" class="form-control @error('meta_description_ar') is-invalid @enderror">{{ old('meta_description_ar', $marketingNews->meta_description_ar) }}</textarea>
            @error('meta_description_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

                                            <!-- Publish Checkbox Field -->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="status">@lang('system.status')</label>
                                                        <input type="checkbox" name="status" id="status" value="1" {{ $marketingNews->is_published ? 'checked' : '' }}>
                                                        <label for="status">@lang('system.publish')</label>
                                                        @error('status')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("marketing-news.index")])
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
            $('.dropify').dropify();

            $('#summernote_en').summernote({
                placeholder: '{{ __('system.content') }} (EN)',
                tabsize: 2,
                height: 250,
            });

            $('#summernote_ar').summernote({
                placeholder: '{{ __('system.content') }} (AR)',
                tabsize: 2,
                height: 250,
            });

            // WYSIWYG: style the editor exactly like the published article
            $('#summernote_en').next('.note-editor').find('.note-editable').addClass('news-content');
            $('#summernote_ar').next('.note-editor').find('.note-editable').addClass('news-content').attr('dir', 'rtl');
        });
    </script>
@endpush
