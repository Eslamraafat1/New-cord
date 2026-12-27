@extends('frontend.layouts.master')

@php
    $loc = app()->getLocale();
    $isAr = $loc == 'ar';
    // The description is built from the real category names, so it always matches the listing.
    $pfNames = collect($categories)->map(fn ($c) => trim((string) $c->{'name_' . $loc}))->filter()->implode($isAr ? '، ' : ', ');
    $pfDescription = $isAr
        ? 'سابقة أعمال كورد ديجيتال حسب المجال: ' . $pfNames . '.'
        : 'The Cord Digital portfolio by discipline: ' . $pfNames . '.';
@endphp

@section('title', $isAr ? 'سابقة الأعمال | كورد ديجيتال' : 'Our Portfolio | Cord Digital')

@section('meta')
    <meta name="title" content="{{ $isAr ? 'سابقة الأعمال | كورد ديجيتال' : 'Our Portfolio | Cord Digital' }}">
    <meta name="description" content="{{ $pfDescription }}">
@stop

@section('content')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'الأقسام' : 'CATEGORIES' }}</span>
            <h1>{{ $isAr ? 'سابقة الأعمال' : 'Our Portfolio' }}</h1>
            <p>{{ $isAr ? 'تصفح أعمالنا حسب المجال.' : 'Browse our work by discipline.' }}</p>
        </div>
    </header>

    <section class="editorial-listing editorial-listing--posters" aria-label="{{ $isAr ? 'الأقسام' : 'Categories' }}">
        <div class="editorial-listing__head"><span>{{ $isAr ? 'كل الأقسام' : 'ALL CATEGORIES' }}</span><i></i><span>{{ count($categories) }}</span></div>
        <div class="editorial-grid">
            @foreach($categories as $category)
                {{-- Same URLs as the canonical / hreflang of each category page (slug, legacy id only as a fallback). --}}
                <a class="editorial-card" href="{{ $isAr ? url('/ar/portfolio/' . rawurlencode($category->slug_ar ?: $category->id)) : url('/portfolio/' . rawurlencode($category->slug_en)) }}" title="{{ $category->{'name_' . $loc} }}">
                    <div class="editorial-card__media"><img loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif decoding="async" src="{{ $category->category_image }}" alt="{{ $category->{'name_' . $loc} }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                    <h2>{{ $category->{'name_' . $loc} }}</h2>
                    <span class="editorial-card__read">{{ $isAr ? 'شاهد أعمال القسم' : 'View our work' }} <b>↗</b></span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
