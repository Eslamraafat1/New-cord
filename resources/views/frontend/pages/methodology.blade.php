@extends('frontend.layouts.master')

@section('title', isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->meta_title_ar : $pageSetting->meta_title_en) : 'Methodology')

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_methodology_meta_ar']['ar'] ?? 'Default methodology Meta Title (AR)') : ($settings['our_methodology_meta_en']['en'] ?? 'Default methodology Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_methodology_meta_desc_ar']['ar'] ?? 'Default methodology Meta description (AR)') : ($settings['our_methodology_meta_desc_en']['en'] ?? 'Default methodology Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['methodologykey_ar']['ar'] ?? 'Default methodology key (AR)') : ($settings['methodologykey_en']['en'] ?? 'Default methodology key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop
@push('styles')

<style>
    .method {
        padding: 20px 0;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        /*display: flex;*/
        align-items: center;
    }

    .method .method-caption {
        padding: 20px;
        z-index: 2;
        position: relative;
    }

    .method-img {
        background-size: cover;
        background-position: center;
        height: 100%;
        width: 50%;
        position: absolute;
        top: 0;
        z-index: 1;
        transition: transform 0.1s ease;
    }

    .method.even:hover .method-img {
        /*transform: translateX(10px) scale(1.1);*/
            transform: translateX(-39px) scale(1.1);
    }

    .method.odd:hover .method-img {
        /*transform: translateX(-10px) scale(1.1);*/
        transform: translateX(95px) scale(1.1);
        
    }

    .method:hover .method-img {
        transform: scale(1.05);
    }

    .method::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, #062842 50%, #1414148f);
        z-index: 2;
    }

    .method.even .method-img , .method-content{
        left: 0;
    }

    .method.odd .method-img , .method-content {
        right: 0;
    }

    .method.even::before {
        background: linear-gradient(to left, #062842 50%, #1414148f);
    }

    .method-content {
        z-index: 3;
        position: relative;
        width: 100%;
    }
        @if(app()->getLocale() == 'ar')
         .method {
        padding: 20px 0;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        /*display: flex;*/
        align-items: center;
    }

    .method .method-caption {
        padding: 20px;
        z-index: 2;
        position: relative;
    }

    .method-img {
        background-size: cover;
        background-position: center;
        height: 100%;
        width: 50%;
        position: absolute;
        top: 0;
        z-index: 1;
        transition: transform 0.1s ease;
    }

    .method.even:hover .method-img {
        /*transform: translateX(10px) scale(1.1);*/
            transform: translateX(-39px) scale(1.1);
    }

    .method.odd:hover .method-img {
        /*transform: translateX(-10px) scale(1.1);*/
        transform: translateX(95px) scale(1.1);
    }

    .method:hover .method-img {
        transform: scale(1.05);
    }

    .method::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, #062842 50%, #1414148f);
        z-index: 2;
    }

    .method.even .method-img , .method-content{
        left: 0;
    }

    .method.odd .method-img , .method-content {
        right: 0;
    }

    .method.even::before {
        background: linear-gradient(to left, #062842 50%, #1414148f);
    }

    .method-content {
        z-index: 3;
        position: relative;
        width: 100%;
    }
    @endif
</style>
@endpush

@section('content')

    <!-- BEGIN :: page header section -->
    <div class="top-banner animatedBackground" data-bg-img="https://corddigital.com/images/animated-bg.png">
        <div class="banner-caption">
            <center>
                <h1 class="new-space">{{ app()->getLocale() == 'ar' ? 'منهجية' : 'Methodology' }}
                </h1>
            </center>
        </div>
    </div>
    <section id="method">
        <section id="lazy-img"></section>

        <div class="row">
            @foreach($methodologies as $index => $methodology)
                <div class="col-md-12 method {{ $index % 2 == 0 ? 'even' : 'odd' }}">
                    <div class="method-img" style="background-image: url('{{ asset('storage/' . $methodology->image) }}');" alt="{{ app()->getLocale() == 'ar' ? $methodologies->first()->alt_text_ar : $methodologies->first()->alt_text_en }}"></div>
                    <div class="row" style="margin: 0;">
                        @if($index % 2 == 0)
                            <!-- Image on the Left, Text on the Right -->
                            <div class="method-content method-content-2" style="margin-left: 50%;">
                                <div class="method-caption method-caption-ar">
                                    <h2 class="style-ar new-space">{{ app()->getLocale() == 'ar' ? $methodology->title_ar : $methodology->title_en }}</h2>
                                    <div class="style-ar new-space">{!! app()->getLocale() == 'ar' ? $methodology->description_ar : $methodology->description_en !!}</div>
                                    <!--<p>{!! app()->getLocale() == 'ar' ? $methodologies->first()->slug_ar : $methodologies->first()->slug_en !!}</p>-->

                                </div>
                            </div>
                        @else
                            <!-- Text on the Left, Image on the Right -->
                            <div class="method-content">
                                <div class="method-caption">
                                    <h2 class="title-ar-1 new-space">{{ app()->getLocale() == 'ar' ? $methodology->title_ar : $methodology->title_en }}</h2>
                                    <div class="title-methodology text-titlte-2 new-space"> {!! app()->getLocale() == 'ar' ? $methodology->description_ar : $methodology->description_en !!}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <!-- END :: methodologies section -->
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>

    <script>
        (function ($) {
            "use strict";
            // Latest-news-carousel
            $(".latest-news-carousel").owlCarousel({
                autoplay: true,
                smartSpeed: 2000,
                center: false,
                dots: true,
                loop: true,
                margin: 25,
                nav : true,
                navText : [
                    '<i class="bi bi-arrow-left"></i>',
                    '<i class="bi bi-arrow-right"></i>'
                ],
                responsiveClass: true,
                responsive: {
                    0:{
                        items:1
                    },
                    576:{
                        items:1
                    },
                    768:{
                        items:2
                    },
                    992:{
                        items:3
                    },
                    1200:{
                        items:4
                    }
                }
            });
        })(jQuery);
    </script>
@endpush
