@extends('frontend.layouts.master')

@section('title', 'التقارير')

@section('content')
    <!-- BEGIN :: page header section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner"  style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1>التقارير</h1>
                        </div>
                        <div class="breadcrumb_text">
                            <p><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> التقارير </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: certifications section -->
    <section id="portfolio" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                    <div class="section_title_two">
                        <div class="section_title text-center">
                            <h2 class="newss" > جميع <span> التقارير </span></h2>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 193 26" class="svg"><path d="M95.3 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1 6.1-2.7 6.1-6.1-2.8-6.1-6.1-6.1z"></path><path d="M87.5 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1zm15.5.5c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.8 6 6.1 6 6.1-2.7 6.1-6.1-2.7-6-6.1-6z"></path><path d="M109 12.6h84v.5h-84zm-109 0h82v.5H0z"></path></svg>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 ">
                    <div class="portfolio-inner-wrapper">
                        <div class="row">
                           @foreach($certifications as $certification)
                                <!-- single certification -->
                                <div class="grid-item two col-12 col-sm-12 col-md-4  col-lg-4 col-xl-4">
                                    <div class="sin-portfolio style-one">
                                        <a href="{{ $certification->certification_image }}" title="{{ $certification->name }}" data-effect="mfp-move-horizontal">
                                            <img src="{{ $certification->certification_image }}" alt="">
                                        </a>
                                        <div class="overlay"></div>
                                        <div class="portfolio_details">
                                            <a href="{{ $certification->certification_image }}" title="{{ $certification->name }}" data-effect="mfp-move-horizontal">
                                                <h5>{{ $certification->name }}</h5>
                                            </a>
                                        </div>

                                    </div>
                                    <figcaption class="sn_post_detail certfcatee">
                                        <a href="{{ $certification->certification_file }}" class="continue" target="_blank">تفاصيل التقرير</a>
                                    </figcaption>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="load_more_portfolio">
                        {{ $certifications->links() }}
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="infoo">
                    <h2>لا يوجد بيانات </h2>    
                    
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: certifications section -->
@endsection
