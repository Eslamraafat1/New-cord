@extends('frontend.layouts.master')

@section('title', 'المنتجات')

@section('content')
    <!-- BEGIN :: page header section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner"  style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1>المنتجات</h1>
                        </div>
                        <div class="breadcrumb_text">
                            <p><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> الاقسام </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: products section -->
    <section class="package_plan_area section_padding">
        <div class="vigo_container_two">
            <div class="row justify-content-center">
                @foreach($categories as $category)
                    <div class="col-xl-4 col-md-6 col-sm-6">
                        <a href="{{ route('front.products.list', $category->id)  }}">
                            <figure class="single_pkg_plan toch">
                                <div class="single_pkg_img">
                                    <img class="catoegrty" src="{{ $category->category_image }}" alt="">
                                </div>
                                <hr class="cartyo" >
                                <h6 class="catogeryy namert">{{ $category->name }}</h6>
                            </figure>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{--<section id="portfolio" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            {{--<div class="row">
                <div class="col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                    <div class="section_title_two">
                        <div class="section_title text-center">
                            <h2> جميع <span> المنتجات </span></h2>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 193 26" class="svg"><path d="M95.3 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1 6.1-2.7 6.1-6.1-2.8-6.1-6.1-6.1z"></path><path d="M87.5 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1zm15.5.5c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.8 6 6.1 6 6.1-2.7 6.1-6.1-2.7-6-6.1-6z"></path><path d="M109 12.6h84v.5h-84zm-109 0h82v.5H0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12 " >
                    <div class="portfolio-inner-wrapper">
                        <div class="grid row">
                           @foreach($products as $product)
                                <!-- single product -->
                                <div  class=" grid-item two col-6 col-sm-6 col-md-4  col-lg-4 col-xl-4" data-aos="fade-right" data-aos-duration="2000">
                                    <div class="sin-portfolio style-one">
                                        <a href="{{ $product->product_image }}" title="{{ $product->name }}" data-effect="mfp-move-horizontal">
                                            <img src="{{ $product->product_image }}" alt="" class="upvv moira" />
                                        </a>
                                        <div class="overlay"></div>
                                        <div class="portfolio_details">
                                            <a href="{{ $product->product_image }}" title="{{ $product->name }}" data-effect="mfp-move-horizontal">
                                                <h5>{{ $product->name }}</h5>
                                                <span>{{ $product->category->name }}</span>
                                            </a>
                                        </div>
                                        <!-- /.portfolio_details -->
                                    </div>
                                </div>
                                <!-- single product -->
                            @endforeach
                        </div>
                    </div>
                    <div class="load_more_portfolio">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div>
    </section>--}}
    <!-- END :: products section -->
@endsection
