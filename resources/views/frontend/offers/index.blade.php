@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? 'الإعلانات | كورد ديجيتال' : 'Advertisements | Cord Digital' }}
@stop

@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'اكتشف أحدث إعلانات وعروض كورد ديجيتال.' : 'Discover the latest advertisements and offers from Cord Digital.' }}">
@stop

@section('content')
    <!-- BEGIN :: page header section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner"  style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1 class="soma">{{ app()->getLocale() == 'ar' ? 'الإعلانات' : 'Advertisements' }}</h1>
                        </div>
                        <div class="breadcrumb_text">
                            <p>
                                <a class="soma" href="{{ url('/') }}">{{ app()->getLocale() == 'ar' ? 'الصفحة الرئيسية' : 'Home' }}</a> | 
                                <span class="soma">{{ app()->getLocale() == 'ar' ? 'جميع الإعلانات' : 'All Advertisements' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: products section -->
    <section>
        <div class="container">
            <div class="row frintr">
                @foreach($offers as $offer)
                    <div class="col-md-4 mt-5 col-sm-6 mb-4 soma">
                        <div class="product-grid gridd">
                            <div class="product-image">
                                <a href="{{ app()->getLocale() == 'ar' ? route('front.offer.product.index.ar', $offer->slug_ar) : route('front.offer.product.index', $offer->slug_en) }}" class="image">
                                    <img class="pic-doorrr" src="{{ $offer->offer_image }}" alt="{{ app()->getLocale() == 'ar' ? $offer->alt_image_ar : $offer->alt_image_en }}">
                                </a>
                            </div>
                            <hr class="mouy">
                            <div class="product-content">
                                <h3 class="title">
                                    <a href="{{ app()->getLocale() == 'ar' ? route('front.offer.product.index.ar', $offer->slug_ar) : route('front.offer.product.index', $offer->slug_en) }}">
                                        {{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}
                                    </a>
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- {{ $offers->links() }} --}}
        </div>
    </section>
    <!-- END :: products section -->
@endsection

@push('js')
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500 });
</script>
@endpush
