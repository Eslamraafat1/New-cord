@extends('dashboard.layouts.master')

@section('title', __('Edit History'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush

@section('content')

    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">

                @include('dashboard.components.pages.content-header', ['title' => __('Edit History')])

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
                                    <form class="form" method="post" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="form-body">
                                            <h4 class="form-section"><i class="fa fa-sliders"></i>@lang('History Details')</h4>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="article_image">@lang('system.image')</label>
                                                        <input type="file" name="article_image" id="input-file-now-custom-1" class="dropify @error('article_image') is-invalid @enderror" data-default-file="{{ asset($article->article_image) }}" />
                                                        @error('article_image')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <!-- Title and Slug Fields -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_en">@lang('system.title_en')</label>
                                                        <input type="text" name="title_en" id="title_en" value="{{ $article->title_en }}" class="form-control @error('title_en') is-invalid @enderror" placeholder="@lang('system.title_en')" />
                                                        @error('title_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="slug_en">@lang('system.slug_en')</label>
                                                        <input type="text" name="slug_en" id="slug_en" value="{{ $article->slug_en }}" class="form-control @error('slug_en') is-invalid @enderror" placeholder="@lang('system.slug_en')" />
                                                        @error('slug_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_ar">@lang('system.title_ar')</label>
                                                        <input type="text" name="title_ar" id="title_ar" value="{{ $article->title_ar }}" class="form-control @error('title_ar') is-invalid @enderror" placeholder="@lang('system.title_ar')" />
                                                        @error('title_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="slug_ar">@lang('system.slug_ar')</label>
                                                        <input type="text" name="slug_ar" id="slug_ar" value="{{ $article->slug_ar }}" class="form-control @error('slug_ar') is-invalid @enderror" placeholder="@lang('system.slug_ar')" />
                                                        @error('slug_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Meta Fields -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_title_en">@lang('system.meta_title_en')</label>
                                                        <input type="text" name="meta_title_en" id="meta_title_en" value="{{ $article->meta_title_en }}" class="form-control @error('meta_title_en') is-invalid @enderror" />
                                                        @error('meta_title_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="meta_description_en">@lang('system.meta_description_en')</label>
                                                        <textarea name="meta_description_en" id="meta_description_en" class="form-control @error('meta_description_en') is-invalid @enderror">{{ $article->meta_description_en }}</textarea>
                                                        @error('meta_description_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_title_ar">@lang('system.meta_title_ar')</label>
                                                        <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ $article->meta_title_ar }}" class="form-control @error('meta_title_ar') is-invalid @enderror" />
                                                        @error('meta_title_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="meta_description_ar">@lang('system.meta_description_ar')</label>
                                                        <textarea name="meta_description_ar" id="meta_description_ar" class="form-control @error('meta_description_ar') is-invalid @enderror">{{ $article->meta_description_ar }}</textarea>
                                                        @error('meta_description_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Alt Image Fields -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="alt_image_en">@lang('system.alt_image_en')</label>
                                                        <input type="text" name="alt_image_en" id="alt_image_en" value="{{ $article->alt_image_en }}" class="form-control @error('alt_image_en') is-invalid @enderror" />
                                                        @error('alt_image_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="alt_image_ar">@lang('system.alt_image_ar')</label>
                                                        <input type="text" name="alt_image_ar" id="alt_image_ar" value="{{ $article->alt_image_ar }}" class="form-control @error('alt_image_ar') is-invalid @enderror" />
                                                        @error('alt_image_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                                <!--keyword-->

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="keyword_en">@lang('system.keyword_en')</label>
                                                        <input type="text" name="keyword_en" id="keyword_en" value="{{ $article->keyword_en }}" class="form-control @error('keyword_en') is-invalid @enderror" />
                                                        @error('keyword_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="keyword_ar">@lang('system.keyword_ar')</label>
                                                        <input type="text" name="keyword_ar" id="keyword_ar" value="{{ $article->keyword_ar }}" class="form-control @error('keyword_ar') is-invalid @enderror" />
                                                        @error('keyword_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- Category and Publish Fields -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="category_id">@lang('system.category')</label>
                                                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                                            <option value="">@lang('system.select-category')</option>
                                                            @foreach($categories as $category)
                                                                <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ app()->getLocale() == 'ar' ? $category->name_ar : $category->name_en }}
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
                                                        <label for="status">Publish</label>
                                                        <input type="checkbox" name="status" id="status" value="1" {{ $article->is_published == 1 ? 'checked' : '' }}>
                                                        <label for="status">Yes, Publish</label>
                                                        @error('status')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Content Fields -->
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="description_en">@lang('system.description_en')</label>
                                                        <textarea name="description_en" id="description_en" class="form-control @error('description_en') is-invalid @enderror">{{ $article->description_en }}</textarea>
                                                        @error('description_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="description_ar">@lang('system.description_ar')</label>
                                                        <textarea name="description_ar" id="description_ar" class="form-control @error('description_ar') is-invalid @enderror">{{ $article->description_ar }}</textarea>
                                                        @error('description_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="content_en">@lang('system.content_en')</label>
                                                        <textarea name="content_en" id="summernote_en" class="form-control @error('content_en') is-invalid @enderror">{{ $article->content_en }}</textarea>
                                                        @error('content_en')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="content_ar">@lang('system.content_ar')</label>
                                                        <textarea name="content_ar" id="summernote_ar" class="form-control @error('content_ar') is-invalid @enderror">{{ $article->content_ar }}</textarea>
                                                        @error('content_ar')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("articles.index")])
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
                placeholder: '{{ __('system.content_en') }}',
                tabsize: 2,
                height: 250,
            });
            $('#summernote_ar').summernote({
                placeholder: '{{ __('system.content_ar') }}',
                tabsize: 2,
                height: 250,
            });
        });
    </script>
@endpush
