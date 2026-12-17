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
                            <p><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> جميع المنتجات </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: products section -->
    <section id="portfolio" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                    <div class="section_title_two">
                        <div class="section_title text-center">
                            <h2 class="monteg"> جميع <span> المنتجات </span></h2>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 193 26" class="svg"><path d="M95.3 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1 6.1-2.7 6.1-6.1-2.8-6.1-6.1-6.1z"></path><path d="M87.5 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1zm15.5.5c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.8 6 6.1 6 6.1-2.7 6.1-6.1-2.7-6-6.1-6z"></path><path d="M109 12.6h84v.5h-84zm-109 0h82v.5H0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row proer">
                @foreach($products as $product)
                    <div class="col-md-3 mt-5 col-sm-6 soma">
                        <div class="product-grid">
                            <div class="product-image">
                                <a href="{{ route('front.products.show', [$product->category_id, $product->id]) }}" class="image">
                                    <img class="pic-1 doorr" src="{{ $product->product_image }}" alt="{{ $product->name }}">
                                    <!--<img class="pic-2 doorr" src="{{ $product->product_image }}" alt="{{ $product->name }}">-->
                                </a>
                            </div>
                            <div class="product-content">
                                <h3 class="title"><a href="{{ route('front.products.show', [$product->category_id, $product->id]) }}">{{ $product->name }}</a></h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{ $products->links() }}
            <!-- /.row -->
        </div>
    </section>
    <!-- END :: products section -->
@endsection
@push('js')
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500  });
</script>
@endpush