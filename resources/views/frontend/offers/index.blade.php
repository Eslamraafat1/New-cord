@extends('frontend.layouts.master')

{{-- This page lists the services (the same items as the header's Services menu); it was mislabelled 'Advertisements'. --}}
@section('title')
    {{ app()->getLocale() == 'ar' ? 'خدماتنا | كورد ديجيتال' : 'Our Services | Cord Digital' }}
@stop

@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'استكشف كل الخدمات التي تقدمها كورد ديجيتال.' : 'Explore every service Cord Digital offers.' }}">
@stop

@section('content')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'خدمات كورد' : 'CORD SERVICES' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'خدماتنا' : 'Our Services' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'استكشف كل الخدمات التي تقدمها كورد ديجيتال.' : 'Explore every service Cord Digital offers.' }}</p>
            <span class="editorial-hero__index">{{ str_pad($offers->count(), 2, '0', STR_PAD_LEFT) }} <b>/</b> {{ app()->getLocale() == 'ar' ? 'خدمات' : 'SERVICES' }}</span>
        </div>
    </header>

    <section class="editorial-listing offers-listing" aria-label="{{ app()->getLocale() == 'ar' ? 'جميع الخدمات' : 'All services' }}">
        <div class="editorial-listing__head"><span>{{ app()->getLocale() == 'ar' ? 'جميع الخدمات' : 'ALL SERVICES' }}</span><i></i><span>{{ $offers->count() }} {{ app()->getLocale() == 'ar' ? 'خدمات' : 'SERVICES' }}</span></div>
        <div class="editorial-grid">
            @foreach($offers as $offer)
                <a class="editorial-card offer-card" href="{{ app()->getLocale() == 'ar' ? route('front.offer.product.index.ar', $offer->slug_ar) : route('front.offer.product.index', $offer->slug_en) }}" title="{{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}">
                    <div class="editorial-card__media"><img loading="lazy" src="{{ $offer->image }}" alt="{{ app()->getLocale() == 'ar' ? $offer->alt_image_ar : $offer->alt_image_en }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                    <h2>{{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}</h2>
                    <span class="editorial-card__read">{{ app()->getLocale() == 'ar' ? 'اكتشف الخدمة' : 'Explore service' }} <b>↗</b></span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
