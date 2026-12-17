@extends('dashboard.layouts.master')

@section('title', __('Edit Marketing News Category'))

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            @include('dashboard.components.pages.content-header', ['title' => __('Edit Marketing News Category')])

            <section id="edit-category">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="POST" action="{{ route('marketing_news_categories.update', $marketing_news_category->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-body">
                                            <h4 class="form-section"><i class="fa fa-sliders"></i> @lang('Category Details')</h4>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_en">@lang('system.name') (EN)</label>
                                                        <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $marketing_news_category->name_en) }}" class="form-control @error('name_en') is-invalid @enderror">
                                                        @error('name_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name_ar">@lang('system.name') (AR)</label>
                                                        <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $marketing_news_category->name_ar) }}" class="form-control @error('name_ar') is-invalid @enderror">
                                                        @error('name_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <h4 class="form-section"><i class="fa fa-tags"></i> @lang('Meta Details')</h4>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_title_en">@lang('system.meta_title') (EN)</label>
                                                        <input type="text" name="meta_title_en" id="meta_title_en" value="{{ old('meta_title_en', $marketing_news_category->meta_title_en) }}" class="form-control @error('meta_title_en') is-invalid @enderror">
                                                        @error('meta_title_en')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_title_ar">@lang('system.meta_title') (AR)</label>
                                                        <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{ old('meta_title_ar', $marketing_news_category->meta_title_ar) }}" class="form-control @error('meta_title_ar') is-invalid @enderror">
                                                        @error('meta_title_ar')
                                                            <div class="help-block text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <a href="{{ route('marketing_news_categories.index') }}" class="btn btn-warning">
                                                <i class="ft-x"></i> @lang('system.cancel')
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-check-square-o"></i> @lang('system.save')
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
