@extends('frontend.layouts.master')
@push('styles')
    <style>
        @media only screen and (max-width: 390px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
                position: absolute !important;
                top: -60px !important;
                right: 299px;
             
            }
        }
        @media only screen and (max-width: 375px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
              position: absolute !important;
                top: -60px !important;
             right: 282px;
             
            }
            
        }
        @media only screen and (max-width: 414px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
             position: absolute !important;
            top: -60px !important;
             right: 334px;
             
            }
            
        }
        @media only screen and (max-width: 390px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
             position: absolute !important;
            top: -60px !important;
             right: 300px;
             
            }
            
        }
        @media only screen and (max-width: 393px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
             position: absolute !important;
            top: -60px !important;
             right: 300px;
             
            }
            
        }
        @media only screen and (max-width: 360px){
               .latest-news .latest-news-carousel.owl-carousel .owl-nav .owl-prev {
               position: absolute !important;
                top: -60px !important;
                right: 259px;
             
            }
            
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css" rel="stylesheet">
@endpush

@section('content')
    <!-- BEGIN :: page header section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner"  style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1 class="soma">معرض الصور</h1>
                        </div>
                        <div class="breadcrumb_text soma">
                            <p class="soma"><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> معرض الصور </span></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: galleries section -->
    <section id="portfolio" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            <div class="row">
                <div class="col-xl-12 ">
                    <div class="portfolio-inner-wrapper">
                        <div class="grid row">
                            @foreach($galleries as $gallery)
                                <!-- single image -->
                                <div class=" grid-item two col-12 col-sm-12 col-md-4  col-lg-4 col-xl-4">
                                    <div class="">
                                        <a href="{{ $gallery->galleryVideo }}" title="{{ $gallery->title }}">
                                            <video src="{{ $gallery->galleryVideo }}" class="haight3 soma  popup-video" alt=""   type="video/mp4" controls>
                                            </video>
                                        </a>
                                        <!--<div class="overlay"></div>-->
                                        <div class="portfolio_details">
                                            <a href="{{ $gallery->galleryVideo }}" title="{{ $gallery->title }}" >
                                                <h5 class="galerry soma">{{ $gallery->title }}</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- single image -->
                            @endforeach
                        </div>
                    </div>
                    <div class="load_more_portfolio">
                        {{ $galleries->links() }}
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="container-fluid container-fluidd latest-news py-5">
                        <div class="container py-5">
                            <h2 class="mb-4 prod shrka soma">شركاؤنا</h2>
                            <div class="latest-news-carousel owl-carousel Carsoul" >
                                @foreach($partners as $partner)
                                    <div class="latest-news-item">
                                        <div class="bg-light bokrea" >
                                            <div class="rounded-top overflow-hidden parternrrr">
                                                <img
                                                    src="{{ $partner->partner_image }}"
                                                    alt="{{ $partner->name }}"
                                                    class="parternrr wightt "
                                                />
                                            </div>
                                            <div class="d-flex flex-column p-4"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: galleries section -->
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
            // What's New carousel
            $(".whats-carousel").owlCarousel({
                autoplay: true,
                smartSpeed: 3000,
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
                        items:2
                    },
                    1200:{
                        items:2
                    }
                }
            });

        })(jQuery);

    </script>
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500  });
</script>
@endpush

