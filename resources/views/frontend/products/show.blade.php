@extends('frontend.layouts.master')

@section('title', $product->name ?: (app()->getLocale() == 'ar' ? 'المنتجات' : 'Products'))

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
@endpush

@section('content')
    @php($isAr = app()->getLocale() == 'ar')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <a class="story-hero__back" href="{{ route($isAr ? 'front.products.list.ar' : 'front.products.list', $product->category_id ?? $category->id) }}"><span aria-hidden="true">{{ $isAr ? '→' : '←' }}</span> {{ $isAr ? 'كل المنتجات' : 'All products' }}</a>
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'المنتجات' : 'PRODUCTS' }}</span>
            <h1>{{ $product->name }}</h1>
        </div>
    </header>

    <section class="product-sheet" aria-label="{{ $product->name }}">
        <figure class="product-sheet__media">
            <img src="{{ $product->product_image }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
        </figure>
        <div class="product-sheet__body">
            <span class="polish-tag"><i></i>{{ $isAr ? 'تفاصيل المنتج' : 'PRODUCT DETAILS' }}</span>
            <h2 class="product-sheet__title">{{ $product->name }}</h2>
            <div class="product-sheet__desc">{!! $product->description !!}</div>
            <a class="polish-btn polish-btn--solid" href="{{ url($isAr ? '/ar/Contact' : '/Contact') }}"><span>{{ $isAr ? 'اعلن معنا' : 'Advertise with us' }}</span><i aria-hidden="true">↗</i></a>
        </div>
    </section>
@endsection
