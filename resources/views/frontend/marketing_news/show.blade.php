@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/article-content.css') }}?v=2">
@endpush


@section('title')
    {{ isset($marketingNews) ? (app()->getLocale() == 'ar' ? ($marketingNews->meta_title_ar ?? $marketingNews->title_ar) : ($marketingNews->meta_title_en ?? $marketingNews->title_en)) : 'Cord News' }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $marketingNews->meta_title_ar : $marketingNews->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $marketingNews->meta_description_ar : $marketingNews->meta_description_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar' ? $marketingNews->canonical_ar : $marketingNews->canonical_en])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/marketing_news/' . rawurlencode($marketingNews->slug_en)),
        'ar' => url('/ar/marketing_news/' . rawurlencode($marketingNews->slug_ar)),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? url('/marketing_news/' . rawurlencode($marketingNews->slug_en))
        : url('/ar/marketing_news/' . rawurlencode($marketingNews->slug_ar)) }}
@stop


@section('content')
    <div class="banner-caption">
        <center>
            <h1 class="new-space mt-3 mb-3">{{ $marketingNews->{'title_' . app()->getLocale()} }}</h1>
        </center>
    </div>

    <div class="single-blog">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="single-blog-img">
                        <img title="{{ $marketingNews->{'title_' . app()->getLocale()} }}" src="{{ $marketingNews->image_url }}" alt="{{ $marketingNews->{'alt_image_' . app()->getLocale()} }}">
                    </div>

                    <div class="single-blog-desc">
                        <div class="post-date"> 
                            <span class="new-space">{{ $marketingNews->created_at->format('d-m-Y') }}</span>
                        </div>

                        <div class="news-content new-space mt-2 mb-2">
                            {!! \App\Support\ArticleHtml::normalize($marketingNews->{'content_' . app()->getLocale()}) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="latest-blog-slider news" style="margin-top: 0px;">
                <div class="text-center">
                    <h4 style="color: #c3632c; font-weight: bold !important;">{{ __('Related') }}</h4>
                    <span class="line"></span>
                </div>

                <div class="owl-carousel owl-latest-blog owl-theme" style="direction:ltr !important;">
                    @foreach($relatedNews as $news)
                        <div class="item">
                            <a title="{{ $news->{'title_' . app()->getLocale()} }}" href="{{ route(app()->getLocale() == 'ar' ? 'front.marketing_news.show.ar' : 'front.marketing_news.show', $news->{'slug_' . app()->getLocale()}) }}">
                                <div class="post">
                                    <div class="post-image">
                                        <img title="{{ $news->{'title_' . app()->getLocale()} }}" class="img-fluid h-100 w-100" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->{'alt_image_' . app()->getLocale()} }}">
                                    </div>
                                    <div class="post-desc">
                                        <div class="post-date">
                                            <span>{{ $news->created_at->format('d-m-Y') }}</span>
                                        </div>
                                        <div class="post-title">
                                            <h5 title="{{ $news->{'title_' . app()->getLocale()} }}">{{ $news->{'title_' . app()->getLocale()} }}</h5>
                                        </div>
                                        <p title="{{ $news->{'description_' . app()->getLocale()} }}">{{ Str::limit($news->{'description_' . app()->getLocale()}, 150) }}</p>
                                        <span class="link-more">{{ __('Read More') }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
