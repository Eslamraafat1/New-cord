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

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
@endpush

@section('content')
    @php
        $isAr = app()->getLocale() == 'ar';
        $clientCount = count($clients);
        // Three marquee rows, each a third of the wall (at least one logo per row).
        $clientRows = $clientCount ? collect($clients)->chunk((int) max(1, ceil($clientCount / 3))) : collect();
    @endphp
    <section class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'شركاء النجاح' : 'IN GOOD COMPANY' }}</span>
            <h1>{{ $isAr ? 'عملاؤنا' : 'Our Clients' }}</h1>
            <p>{{ $isAr ? 'علامات تجارية ومؤسسات رائدة نعتز بشراكتنا معها في رحلة التحول والنمو الرقمي.' : 'Brands and institutions we partner with across industries to build lasting digital momentum.' }}</p>
        </div>
    </section>

    @if($clientCount)
        <section class="cwall" data-polish="clients" aria-labelledby="cwall-title">
            <div class="cwall__intro">
                <div class="cwall__count" aria-hidden="true"><bdi dir="ltr">{{ str_pad($clientCount, 2, '0', STR_PAD_LEFT) }}</bdi></div>
                <div class="cwall__copy">
                    <span class="polish-tag"><i></i>{{ $isAr ? 'شركاء النجاح' : 'IN GOOD COMPANY' }}</span>
                    <h2 id="cwall-title">{{ $isAr ? 'علامات تجارية ومؤسسات نعتز بشراكتها' : 'Brands & institutions we are proud to work with' }}</h2>
                </div>
            </div>
            <div class="cwall__rows" aria-hidden="true">
                @foreach($clientRows as $row)
                    <div class="cwall__row{{ $loop->even ? ' cwall__row--rev' : '' }}" style="--dur: {{ 34 + $loop->index * 8 }}s">
                        <div class="cwall__track">
                            @for($copy = 0; $copy < 2; $copy++)
                                <div class="cwall__run">
                                    @for($fill = 0; $fill < ($row->count() < 5 ? 2 : 1); $fill++)
                                        @foreach($row as $client)
                                            <span class="cwall__pill"><img src="{{ $client->client_image_url }}" alt="" loading="lazy" decoding="async"></span>
                                        @endforeach
                                    @endfor
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section id="our-board" class="clients-stage section-stage cgrid" aria-label="{{ $isAr ? 'كل العملاء' : 'All clients' }}">
        <div class="about-stage-inner">
            <ul class="clients-mosaic cgrid__list">
                @foreach($clients as $client)
                    <li class="cgrid__cell">
                        <span class="cgrid__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <img class="lazyload" data-src="{{ $client->client_image_url }}" alt="{{ $isAr ? $client->alt_image_ar : $client->alt_image_en }}">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
