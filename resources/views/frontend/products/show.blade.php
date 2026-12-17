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
                            <p><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> {{ $product->name }} </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: products section -->
    <section class="ingredeint_section ingredeint2_section">
        <div class="vigo_container_two">
            <div class="row">
                <div class="col-lg-6">
                    <div class="ingredient_slider_main">
                        <div class="ingredient_slider_two">
                            <div>
                                <div class="ingredient-img">
                                    <img src="{{ $product->product_image }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ingredient_slider_detail">
                        <h4 class="product_title">{{ $product->name }}</h4>
                        <div class="product_desc woocommerce-product-details__short-description">
                            <p>{!! $product->description !!}</p>
                        </div>
                        <form action="javascript:void(0);" class="product-cart" method="post">
                            <div class="ingredient_slider_btn">
                                <a href="{{ route('front.leads.index') }}" class="single_add_to_cart_button">
                                    اعلن معنا
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: products section -->
@endsection
