@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? $metaTitleAr : $metaTitleEn)
@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_clients_meta_ar']['ar'] ?? 'Default clients Meta Title (AR)') : ($settings['our_clients_meta_en']['en'] ?? 'Default clients Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_clients_meta_desc_ar']['ar'] ?? 'Default clients Meta description (AR)') : ($settings['our_clients_meta_desc_en']['en'] ?? 'Default clients Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['clientskey_ar']['ar'] ?? 'Default clients key (AR)') : ($settings['clientskey_en']['en'] ?? 'Default clients key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@section('content')
    <section class="editorial-hero">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'شركاء النجاح' : 'IN GOOD COMPANY' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'عملاؤنا' : 'Our Clients' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'علامات تجارية ومؤسسات رائدة نعتز بشراكتنا معها في رحلة التحول والنمو الرقمي.' : 'Brands and institutions we partner with across industries to build lasting digital momentum.' }}</p>
        </div>
    </section>

    <section id="our-board" class="clients-stage section-stage">
        <div class="about-stage-inner">
            <div class="clients-mosaic">
                @foreach($clients as $client)
                    <div class="client-tile spotlight-card" data-tilt-card>
                        <img class="lazyload" data-src="{{ $client->client_image_url }}" alt="{{ app()->getLocale() == 'ar' ? $client->alt_image_ar : $client->alt_image_en }}">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
