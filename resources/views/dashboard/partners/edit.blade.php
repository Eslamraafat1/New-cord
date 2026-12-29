@extends('dashboard.layouts.master')

@section('title', 'Edit Board')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                @include('dashboard.components.pages.content-header', ['title' => 'Edit Board'])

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
                                    <form class="form" method="post" action="{{ route('partners.update', $partner->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="form-body">
                                            <div class="row justify-content-center">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone">@lang('system.image')</label>
                                                        <input type="file" name="image" id="input-file-now-custom-1" class="dropify @error('image') is-invalid @enderror" data-default-file="{{ asset($partner->partner_image) }}" />
                                                        @error('image')
                                                            <small class="help-block text-danger"> {{ $message }} </small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name') (AR)</label>
                                                        <input type="text" name="name_ar" id="name_ar" placeholder="@lang('system.name_ar')" value="{{ old('name_ar', $partner->name_ar) }}" class="form-control @error('name_ar') is-invalid @enderror" />
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name') (EN)</label>
                                                        <input type="text" name="name_en" id="name_en" placeholder="@lang('system.name_en')" value="{{ old('name_en', $partner->name_en) }}" class="form-control @error('name_en') is-invalid @enderror" />
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="position_ar">@lang('system.position') (AR)</label>
                                                        <input type="text" name="position_ar" id="position_ar" placeholder="@lang('system.position_ar')" value="{{ old('position_ar', $partner->position_ar) }}" class="form-control @error('position_ar') is-invalid @enderror" />
                                                        @error('position_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="position_en">@lang('system.position') (EN)</label>
                                                        <input type="text" name="position_en" id="position_en" placeholder="@lang('system.position_en')" value="{{ old('position_en', $partner->position_en) }}" class="form-control @error('position_en') is-invalid @enderror" />
                                                        @error('position_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="content_ar">@lang('system.content') (AR)</label>
                                                        <textarea name="content_ar" id="content_ar" placeholder="@lang('system.content_ar')" class="form-control @error('content_ar') is-invalid @enderror">{{ old('content_ar', $partner->content_ar) }}</textarea>
                                                        @error('content_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="content_en">@lang('system.content') (EN)</label>
                                                        <textarea name="content_en" id="content_en" placeholder="@lang('system.content_en')" class="form-control @error('content_en') is-invalid @enderror">{{ old('content_en', $partner->content_en) }}</textarea>
                                                        @error('content_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="linkedin_url">@lang('system.linkedin_url')</label>
                                                        <input type="url" name="linkedin_url" id="linkedin_url" placeholder="@lang('system.linkedin_url')" value="{{ old('linkedin_url', $partner->linkedin_url) }}" class="form-control @error('linkedin_url') is-invalid @enderror" />
                                                        @error('linkedin_url')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
    <!-- Slug EN -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="slug_en">Short line under the name (EN)</label>
            <input type="text" name="slug_en" id="slug_en" value="{{ old('slug_en', $partner->slug_en) }}" class="form-control @error('slug_en') is-invalid @enderror" />
            @error('slug_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Slug AR -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="slug_ar">Short line under the name (AR)</label>
            <input type="text" name="slug_ar" id="slug_ar" value="{{ old('slug_ar', $partner->slug_ar) }}" class="form-control @error('slug_ar') is-invalid @enderror" />
            @error('slug_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <!-- Meta Description EN -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="meta_description_en">@lang('system.meta_description') (EN)</label>
            <textarea name="meta_description_en" id="meta_description_en" class="form-control @error('meta_description_en') is-invalid @enderror">{{ old('meta_description_en', $partner->meta_description_en) }}</textarea>
            @error('meta_description_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Meta Description AR -->
    <div class="col-md-6" hidden>
        <div class="form-group">
            <label for="meta_description_ar">@lang('system.meta_description') (AR)</label>
            <textarea name="meta_description_ar" id="meta_description_ar" class="form-control @error('meta_description_ar') is-invalid @enderror">{{ old('meta_description_ar', $partner->meta_description_ar) }}</textarea>
            @error('meta_description_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <!-- Alt Text EN -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="alt_text_en">@lang('system.alt_text') (EN)</label>
            <input type="text" name="alt_text_en" id="alt_text_en" value="{{ old('alt_text_en', $partner->alt_text_en) }}" class="form-control @error('alt_text_en') is-invalid @enderror" />
            @error('alt_text_en')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Alt Text AR -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="alt_text_ar">@lang('system.alt_text') (AR)</label>
            <input type="text" name="alt_text_ar" id="alt_text_ar" value="{{ old('alt_text_ar', $partner->alt_text_ar) }}" class="form-control @error('alt_text_ar') is-invalid @enderror" />
            @error('alt_text_ar')
                <div class="help-block text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("partners.index")])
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
