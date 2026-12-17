@extends('dashboard.layouts.master')

@section('title', __('Edit News Category'))

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <section id="basic-form-layouts">
                @include('dashboard.components.pages.content-header', ['title' => __('Edit News Category')])

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('news-categories.update', $newsCategory->id) }}">
                                        @csrf
                                        @method('put')
                                        <div class="form-body">
                                            <h4 class="form-section"><i class="fa fa-sliders"></i> @lang('News Category Details')</h4>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name') (EN)</label>
                                                        <input type="text" name="name_en" id="name_en" value="{{ $newsCategory->name_en }}" class="form-control @error('name_en') is-invalid @enderror" />
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name') (AR)</label>
                                                        <input type="text" name="name_ar" id="name_ar" value="{{ $newsCategory->name_ar }}" class="form-control @error('name_ar') is-invalid @enderror" />
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_en">@lang('system.description') (EN)</label>
                                                        <textarea name="description_en" id="description_en" class="form-control @error('description_en') is-invalid @enderror">{{ $newsCategory->description_en }}</textarea>
                                                        @error('description_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="description_ar">@lang('system.description') (AR)</label>
                                                        <textarea name="description_ar" id="description_ar" class="form-control @error('description_ar') is-invalid @enderror">{{ $newsCategory->description_ar }}</textarea>
                                                        @error('description_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
    <div class="form-group">
        <label for="meta_title_en">@lang('system.meta_title') (EN)</label>
        <input type="text" name="meta_title_en" id="meta_title_en" value="{{ $newsCategory->meta_title_en }}" class="form-control @error('meta_title_en') is-invalid @enderror" />
        @error('meta_title_en')
            <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label for="meta_title_ar">@lang('system.meta_title') (AR)</label>
        <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ $newsCategory->meta_title_ar }}" class="form-control @error('meta_title_ar') is-invalid @enderror" />
        @error('meta_title_ar')
            <div class="help-block text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

                                        @include('dashboard.components.btn.edit-btn-group',['url' => route("news-categories.index")])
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
