@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/article-content.css') }}?v=2">
@endpush

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/story-read.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/story-read.css')), 0, 10) }}">
@endpush


@section('title', isset($news) ? (app()->getLocale() == 'ar' ? ($news->meta_title_ar ?? $news->title_ar) : ($news->meta_title_en ?? $news->title_en)) : (app()->getLocale() == 'ar' ? 'أخبار كورد' : 'Cord News'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $news->meta_title_ar : $news->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $news->meta_description_ar : $news->meta_description_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar' ? $news->canonical_ar : $news->canonical_en])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/news/' . rawurlencode($news->slug_en)),
        'ar' => url('/ar/news/' . rawurlencode($news->slug_ar)),
    ]])
@stop

{{-- Inline form: no whitespace or newlines end up inside the switch link's href. --}}
@section('language-toggle-url', app()->getLocale() == 'ar' ? url('/news/' . rawurlencode($news->slug_en)) : url('/ar/news/' . rawurlencode($news->slug_ar)))

@section('schema')
@php
    // Built as data and JSON-encoded so quotes and ampersands in titles stay valid JSON.
    // The organisation is the sitewide one (seo-meta, @id #organization): no second
    // Organization with a different address.
    $nsAr = app()->getLocale() == 'ar';
    $nsClean = fn ($value) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $nsOrg = [
        '@type' => 'Organization',
        '@id' => 'https://corddigital.com/#organization',
        'name' => 'Cord Digital',
        'url' => 'https://corddigital.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://corddigital.com/images/logo.png'],
    ];
    $nsSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $nsClean($nsAr ? $news->title_ar : $news->title_en),
        'description' => $nsClean($nsAr ? $news->meta_description_ar : $news->meta_description_en) ?: null,
        'image' => $news->image_url ?: null,
        'datePublished' => optional($news->created_at)->toIso8601String(),
        'dateModified' => optional($news->updated_at ?? $news->created_at)->toIso8601String(),
        'author' => $nsOrg,
        'publisher' => $nsOrg,
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        'inLanguage' => $nsAr ? 'ar' : 'en',
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($nsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@stop

@section('content')
    @include('frontend.partials.story-read', [
        'title' => $news->{'title_' . app()->getLocale()},
        'image' => $news->image_url,
        'imageAlt' => $news->{'alt_image_' . app()->getLocale()},
        'date' => $news->created_at,
        'contentHtml' => \App\Support\ArticleHtml::normalize($news->{'content_' . app()->getLocale()}),
        'kicker' => app()->getLocale() == 'ar' ? 'أخبار كورد' : 'CORD NEWS',
        'backUrl' => route(app()->getLocale() == 'ar' ? 'front.news.index.ar' : 'front.news.index'),
        'backLabel' => app()->getLocale() == 'ar' ? 'كل الأخبار' : 'All news',
        'boilerplate' => true,
        'related' => $relatedNews,
        'relatedRoute' => 'front.news.show',
    ])
@endsection
