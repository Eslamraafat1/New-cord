@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'المنتجات' : 'Products')

@section('content')
    @php
        $loc = app()->getLocale();
    @endphp
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <a class="story-hero__back" href="{{ route($loc == 'ar' ? 'front.product_categories.list.ar' : 'front.product_categories.list') }}"><span aria-hidden="true">{{ $loc == 'ar' ? '→' : '←' }}</span> {{ $loc == 'ar' ? 'كل الأقسام' : 'All categories' }}</a>
            <span class="editorial-hero__eyebrow"><i></i> {{ $loc == 'ar' ? 'المنتجات' : 'PRODUCTS' }}</span>
            <h1>{{ $category->{'name_' . $loc} ?: ($loc == 'ar' ? 'المنتجات' : 'Products') }}</h1>
        </div>
    </header>

    <section id="portfolio" class="editorial-listing" aria-label="{{ $loc == 'ar' ? 'جميع المنتجات' : 'All products' }}">
        @if($products->count())
            <div class="editorial-listing__head"><span>{{ $loc == 'ar' ? 'جميع المنتجات' : 'ALL PRODUCTS' }}</span><i></i><span>{{ $products->total() }}</span></div>
            <div class="editorial-grid">
                @foreach($products as $product)
                    <a class="editorial-card" href="{{ route($loc == 'ar' ? 'front.products.show.ar' : 'front.products.show', [$product->category_id, $product->id]) }}" title="{{ $product->name }}">
                        <div class="editorial-card__media"><img loading="lazy" src="{{ $product->product_image }}" alt="{{ $product->name }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                        <h2>{{ $product->name }}</h2>
                    </a>
                @endforeach
            </div>
            <div class="editorial-pagination">{{ $products->links() }}</div>
        @else
            <p class="gallery-empty">{{ $loc == 'ar' ? 'لا توجد منتجات في هذا القسم حالياً.' : 'There are no products in this category yet.' }}</p>
        @endif
    </section>
@endsection
