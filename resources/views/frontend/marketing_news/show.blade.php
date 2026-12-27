@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/article-content.css') }}?v=2">
@endpush

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/story-read.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/story-read.css')), 0, 10) }}">
@endpush


@section('title', isset($marketingNews) ? (app()->getLocale() == 'ar' ? ($marketingNews->meta_title_ar ?? $marketingNews->title_ar) : ($marketingNews->meta_title_en ?? $marketingNews->title_en)) : (app()->getLocale() == 'ar' ? 'أخبار التسويق' : 'Marketing News'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $marketingNews->meta_title_ar : $marketingNews->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $marketingNews->meta_description_ar : $marketingNews->meta_description_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar' ? $marketingNews->canonical_ar : $marketingNews->canonical_en])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/marketing_news/' . rawurlencode($marketingNews->slug_en)),
        'ar' => url('/ar/marketing_news/' . rawurlencode($marketingNews->slug_ar)),
    ]])
@stop

{{-- Inline form: no whitespace or newlines end up inside the switch link's href. --}}
@section('language-toggle-url', app()->getLocale() == 'ar' ? url('/marketing_news/' . rawurlencode($marketingNews->slug_en)) : url('/ar/marketing_news/' . rawurlencode($marketingNews->slug_ar)))

@section('schema')
@php
    // Article data for the post, JSON-encoded (valid JSON whatever the title holds);
    // author and publisher point at the sitewide organisation (seo-meta, @id #organization).
    $mnAr = app()->getLocale() == 'ar';
    $mnClean = fn ($value) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $mnOrg = [
        '@type' => 'Organization',
        '@id' => 'https://corddigital.com/#organization',
        'name' => 'Cord Digital',
        'url' => 'https://corddigital.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://corddigital.com/images/logo.png'],
    ];
    $mnSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $mnClean($mnAr ? $marketingNews->title_ar : $marketingNews->title_en),
        'description' => $mnClean($mnAr ? $marketingNews->meta_description_ar : $marketingNews->meta_description_en) ?: null,
        'image' => $marketingNews->image_url ?: null,
        'datePublished' => optional($marketingNews->created_at)->toIso8601String(),
        'dateModified' => optional($marketingNews->updated_at ?? $marketingNews->created_at)->toIso8601String(),
        'author' => $mnOrg,
        'publisher' => $mnOrg,
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        'inLanguage' => $mnAr ? 'ar' : 'en',
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($mnSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@stop


@section('content')
    @include('frontend.partials.story-read', [
        'title' => $marketingNews->{'title_' . app()->getLocale()},
        'image' => $marketingNews->image_url,
        'imageAlt' => $marketingNews->{'alt_image_' . app()->getLocale()},
        'date' => $marketingNews->created_at,
        'contentHtml' => \App\Support\ArticleHtml::normalize($marketingNews->{'content_' . app()->getLocale()}),
        'kicker' => app()->getLocale() == 'ar' ? 'رؤى تسويقية' : 'MARKETING INSIGHTS',
        'backUrl' => route(app()->getLocale() == 'ar' ? 'front.marketing_news.index.ar' : 'front.marketing_news.index'),
        'backLabel' => app()->getLocale() == 'ar' ? 'كل المقالات' : 'All insights',
        'boilerplate' => false,
        'related' => $relatedNews,
        'relatedRoute' => 'front.marketing_news.show',
    ])
@endsection
