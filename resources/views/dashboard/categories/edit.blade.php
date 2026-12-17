@extends('dashboard.layouts.master')

@section('title', 'Edit Category')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => 'Edit Category'])
                <!-- END :: include page content header -->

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
                                    <form class="form" method="post" action="{{ route('categories.update', $category->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <!-- BEGIN :: include admin details section -->
                                        <div class="form-body">
                                            <div class="row justify-content-center">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="image">@lang('system.image')</label>
                                                        <input type="file"
                                                               name="image"
                                                               id="input-file-now-custom-1"
                                                               class="dropify @error('image') is-invalid @enderror"
                                                               data-default-file="{{ $category->category_image }}" />
                                                        @error('image')
                                                            <small class="help-block text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name_en')</label>
                                                        <input type="text"
                                                               name="name_en"
                                                               placeholder="@lang('system.name_en')"
                                                               id="name_en"
                                                               value="{{ $category->name_en }}"
                                                               class="form-control @error('name_en') is-invalid @enderror" />
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name_ar')</label>
                                                        <input type="text"
                                                               name="name_ar"
                                                               placeholder="@lang('system.name_ar')"
                                                               id="name_ar"
                                                               value="{{ $category->name_ar }}"
                                                               class="form-control @error('name_ar') is-invalid @enderror" />
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END :: include admin details section -->
                                        <div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_title_en">@lang('system.meta_title_en')</label>
            <input type="text"
                   name="meta_title_en"
                   id="meta_title_en"
                   value="{{ old('meta_title_en', $category->meta_title_en) }}"
                   class="form-control @error('meta_title_en') is-invalid @enderror" />
            @error('meta_title_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_title_ar">@lang('system.meta_title_ar')</label>
            <input type="text"
                   name="meta_title_ar"
                   id="meta_title_ar"
                   value="{{ old('meta_title_ar', $category->meta_title_ar) }}"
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
            <label for="meta_desc_en">@lang('system.meta_desc_en')</label>
            <input type="text"
                   name="meta_desc_en"
                   id="meta_desc_en"
                   value="{{ old('meta_desc_en', $category->meta_desc_en) }}"
                   class="form-control @error('meta_desc_en') is-invalid @enderror" />
            @error('meta_title_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_desc_ar">@lang('system.meta_desc_ar')</label>
            <input type="text"
                   name="meta_desc_ar"
                   id="meta_desc_ar"
                   value="{{ old('meta_desc_ar', $category->meta_desc_ar) }}"
                   class="form-control @error('meta_desc_ar') is-invalid @enderror" />
            @error('meta_desc_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<!--key words-->


 <div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_keyword_en">@lang('system.meta_keyword_en')</label>
            <input type="text"
                   name="meta_keyword_en"
                   id="meta_keyword_en"
                   value="{{ old('meta_keyword_en', $category->meta_keyword_en) }}"
                   class="form-control @error('meta_keyword_en') is-invalid @enderror" />
            @error('meta_keyword_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="meta_keyword_ar">@lang('system.meta_keyword_ar')</label>
            <input type="text"
                   name="meta_keyword_ar"
                   id="meta_keyword_ar"
                   value="{{ old('meta_keyword_ar', $category->meta_keyword_ar) }}"
                   class="form-control @error('meta_keyword_ar') is-invalid @enderror" />
            @error('meta_keyword_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>


                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("categories.index")])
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
            $('.dropify').dropify();
        });
    </script>
@endpush
