@extends('frontend.layouts.master')

@php
    $isAr = app()->getLocale() === 'ar';
@endphp

@section('title')
    {{ $isAr ? 'الصفحة غير موجودة | كورد ديجيتال' : 'Page not found | Cord Digital' }}
@stop

@section('meta')
    <meta name="robots" content="noindex, follow">
@stop

{{-- A missing URL has no canonical or language counterpart: no canonical/hreflang tags, and the
     language switch leads to the other locale's home page instead of another 404. --}}
@section('hreflang')
    <!-- 404: no language alternates -->
@stop
@section('canonical')
    <!-- 404: noindex, no canonical -->
@stop
@section('language-toggle-url'){{ url($isAr ? '/' : '/ar') }}@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
@endpush

@section('content')
    @php
        $lostLinks = [
            [$isAr ? 'الخدمات' : 'Services', route($isAr ? 'front.offers.index.ar' : 'front.offers.index')],
            [$isAr ? 'دراسات الحالة' : 'Case Studies', url($isAr ? '/ar/case-study' : '/case-study')],
            [$isAr ? 'الأخبار' : 'News', route($isAr ? 'front.news.index.ar' : 'front.news.index')],
            [$isAr ? 'من نحن' : 'About us', route($isAr ? 'front.about_us.page.ar' : 'front.about_us.page')],
            [$isAr ? 'تواصل معنا' : 'Contact us', url($isAr ? '/ar/Contact' : '/Contact')],
        ];
    @endphp
    <section class="lost" data-polish="lost" aria-labelledby="lost-title">
        <div class="lost__ghost" aria-hidden="true">
            <div class="lost__ghost-track">
                @for($g = 0; $g < 2; $g++)
                    <span>404<i>✦</i>{{ $isAr ? 'الصفحة غير موجودة' : 'PAGE NOT FOUND' }}<i>✦</i>404<i>✦</i>{{ $isAr ? 'الصفحة غير موجودة' : 'PAGE NOT FOUND' }}<i>✦</i></span>
                @endfor
            </div>
        </div>

        <div class="lost__inner">
            <div class="lost__stage" aria-hidden="true">
                <svg class="lost__cord" viewBox="0 0 1440 300" preserveAspectRatio="none" focusable="false">
                    <path class="lost__cord-path lost__cord-path--a" pathLength="1" d="M-60 250 C 180 300, 300 40, 520 120 S 640 190, 692 150" />
                    <path class="lost__cord-path lost__cord-path--b" pathLength="1" d="M1500 40 C 1260 0, 1150 280, 930 190 S 800 110, 748 150" />
                </svg>
                <div class="lost__code">
                    <span class="lost__digit" style="--depth: 1">4</span>
                    <span class="lost__digit lost__digit--zero" style="--depth: -1.6">
                        <svg viewBox="0 0 200 260" focusable="false"><ellipse cx="100" cy="130" rx="78" ry="112" /><ellipse cx="100" cy="130" rx="48" ry="112" /><ellipse cx="100" cy="130" rx="16" ry="112" /></svg>
                    </span>
                    <span class="lost__digit" style="--depth: 1.4">4</span>
                </div>
                <span class="lost__spark"></span>
            </div>
            <span class="lost__tag"><i></i>{{ $isAr ? 'خطأ 404' : 'ERROR 404' }}</span>
            <h1 id="lost-title" class="lost__title">{{ $isAr ? 'الصفحة غير موجودة' : 'Page not found' }}</h1>
            <p class="lost__text">
                {{ $isAr
                    ? 'قد يكون الرابط غير صحيح أو أن الصفحة نُقلت. ابحث في الموقع أو تابع من أحد هذه الروابط:'
                    : 'The link you followed may be broken, or the page has been moved. Search the site, or continue from one of these links:' }}
            </p>
            <div class="lost__actions">
                <a class="polish-btn polish-btn--solid magnetic-link" href="{{ url($isAr ? '/ar' : '/') }}"><span>{{ $isAr ? 'الصفحة الرئيسية' : 'Home' }}</span><i aria-hidden="true">↗</i></a>
                {{-- Opens the header's site-search palette (any [data-cx-find] does). --}}
                <button type="button" class="polish-btn polish-btn--ghost lost__find" data-cx-find aria-haspopup="dialog" aria-controls="cx-finder"><span>{{ $isAr ? 'ابحث في الموقع' : 'Search the site' }}</span><i aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" focusable="false"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15.5 15.5 20 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></i></button>
                <button type="button" class="polish-btn polish-btn--ghost" data-lost-back hidden><span>{{ $isAr ? 'رجوع' : 'Back' }}</span><i aria-hidden="true">←</i></button>
            </div>
        </div>

        <nav class="lost__links" aria-label="{{ $isAr ? 'روابط مفيدة' : 'Helpful links' }}">
            <ol>
                @foreach($lostLinks as [$label, $href])
                    <li><a href="{{ $href }}"><span class="lost__links-num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="lost__links-label">{{ $label }}</span><i aria-hidden="true">↗</i></a></li>
                @endforeach
            </ol>
        </nav>
    </section>
@endsection
