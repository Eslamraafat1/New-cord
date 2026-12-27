<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head><meta charset="utf-8">
    {{-- One loading experience: the branded loader (partials.loader) plays once per
         session. Later page loads hide it before first paint and arrive through a
         cross-document View Transition instead, with no artificial delay. --}}
    {{-- A cross-document transition the browser skips (slow arrival) rejects its promises;
         handle them on both the outgoing (pageswap) and incoming (pagereveal) page so a
         skipped animation is not reported as an uncaught error. --}}
    <script>try{if(sessionStorage.getItem('cord-loaded'))document.documentElement.classList.add('cord-seen')}catch(e){}function cvt(e){var v=e.viewTransition,n=function(){};if(v){v.ready.catch(n);v.finished.catch(n);if(v.updateCallbackDone)v.updateCallbackDone.catch(n)}}addEventListener('pagereveal',cvt);addEventListener('pageswap',cvt)</script>
    {{-- First render (and the View Transition's "new" snapshot) waits for the page body to be parsed. --}}
    <link rel="expect" href="#page-content" blocking="render">
    <style>
    @view-transition{navigation:auto}
    .cx-header{view-transition-name:cx-header}
    ::view-transition{background:#041b2d}
    ::view-transition-old(root){animation:cord-vt-out .42s cubic-bezier(.65,0,.35,1) both}
    ::view-transition-new(root){animation:cord-vt-in .72s cubic-bezier(.16,1,.3,1) .05s both}
    ::view-transition-group(cx-header){animation-duration:.42s}
    /* Arriving pages hold their content under a navy veil (below the header) until the
       motion bundle has set its entrance states (html.cord-motion), so nothing shows,
       hides, then animates in. The veil lifts by itself after 2s if scripts fail. */
    #site::after{content:"";position:fixed;inset:0;z-index:899;background:#041b2d;pointer-events:none;opacity:0;visibility:hidden;transition:opacity .3s ease,visibility 0s .3s}
    html.cord-seen:not(.cord-motion) #site::after{opacity:1;visibility:visible;transition:none;animation:cord-unveil .3s 2s forwards}
    @keyframes cord-unveil{to{opacity:0;visibility:hidden}}
    @keyframes cord-vt-out{to{opacity:0;transform:translateY(-2.5%) scale(.97)}}
    @keyframes cord-vt-in{from{clip-path:inset(100% 0 0 0 round 28px 28px 0 0);transform:translateY(6%)}to{clip-path:inset(0 0 0 0 round 0);transform:none}}
    .cord-nav-progress{position:fixed;inset:0 0 auto;height:2px;z-index:2147483601;pointer-events:none;opacity:0;transform:scaleX(0);transform-origin:0 50%;background:linear-gradient(90deg,#c3622a,#f0a46c);box-shadow:0 0 14px rgba(240,164,108,.7)}
    [dir=rtl] .cord-nav-progress{transform-origin:100% 50%}
    html.is-navigating .cord-nav-progress{opacity:1;transform:scaleX(.88);transition:opacity .2s .15s,transform 7s cubic-bezier(.08,.82,.17,1) .15s}
    @media (prefers-reduced-motion:reduce){@view-transition{navigation:none}html.is-navigating .cord-nav-progress{transform:scaleX(1);transition:opacity .2s .15s}}
    </style>
    <!-- Meta Data -->
    <meta name="google-site-verification" content="h9JGGasHT1tcOVMjF1RkMDgN12uu8E4fljHhf9MyQ6g" />
    <meta name="msvalidate.01" content="7FFD6D183C58B08AE72F7F5FFEA68C27" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Title: rendered from the @section('title') defined by each page --}}
    @hasSection('title')
        <title>@yield('title')</title>
    @else
        <title>{{ config('app.name', 'Cord Digital') }}</title>
    @endif

    {{-- Page meta (description, keywords, og tags) --}}
    @yield('meta')

    {{-- Exactly one canonical tag per page: page override, else self-referencing --}}
    @hasSection('canonical')
        @yield('canonical')
    @else
        @include('frontend.partials.canonical')
    @endif

    <!-- Fav Icon -->
    <!--<link rel="shortcut icon" type="image/png" href="{{ isset($settings['fav_image']) ? asset( $settings['fav_image']) : '' }}">-->
   <link href="https://corddigital.com/images/favicon.png" rel="icon">
    {{-- Fonts are served from this site; the faces of the first screen load with the page. --}}
    @foreach(app()->getLocale() === 'ar' ? ['alexandria-arabic', 'ibm-plex-sans-arabic-arabic-400', 'ibm-plex-sans-arabic-arabic-500', 'ibm-plex-sans-arabic-arabic-700'] : ['bricolage-grotesque-latin', 'inter-latin'] as $face)
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('assets/frontend/fonts/cord/' . $face . '.woff2') }}" crossorigin>
    @endforeach
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/cord-fonts.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/cord-fonts.css')), 0, 10) }}">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    @php
        // Page-specific legacy libraries load only where their markup exists. The packages
        // page keeps its static owl markup but studio-design.css lays it out as a stack,
        // so it ships no carousel (and no jQuery).
        $usesOwl = request()->routeIs('front.home', 'front.home.ar');
        // portfolio-detail.css only styles the article (portfolio) detail pages.
        $usesPortfolioDetail = request()->routeIs('front.article.show', 'front.article.show.ar');
        $hasFlash = (isset($errors) && $errors->any()) || session('failed') || session('error') || session('success');
    @endphp

    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/bootstrap/css/bootstrap.min.css') . '?v=' . substr(md5_file(public_path('assets/frontend/dependencies/bootstrap/css/bootstrap.min.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/all.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/all.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/ltr-new.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/ltr-new.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @if($hasFlash)
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
    @endif

@hasSection('hreflang')
    @yield('hreflang')
@else
    @include('frontend.partials.hreflang')
@endif

    @if($usesOwl)
        <link rel="stylesheet" href="{{ asset('assets/owl.carousel.min.css') . '?v=' . substr(md5_file(public_path('assets/owl.carousel.min.css')), 0, 10) }}">
        <link rel="stylesheet" href="{{ asset('assets/owl.theme.default.min.css') . '?v=' . substr(md5_file(public_path('assets/owl.theme.default.min.css')), 0, 10) }}">
    @endif
    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('assets/frontend/css/rtl.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/rtl.css')), 0, 10) }}" type="text/css">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/creative-overrides.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/creative-overrides.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-system.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/agency-system.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/project-concierge.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/project-concierge.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-motion.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/agency-motion.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/agency-pages.css')), 0, 10) }}" type="text/css">
    @vite('resources/css/app.css')
 @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/studio-design.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/studio-design.css')), 0, 10) }}" type="text/css">
    @if($usesPortfolioDetail)
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/portfolio-detail.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/portfolio-detail.css')), 0, 10) }}" type="text/css">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/studio-touches.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/studio-touches.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/studio-header.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/studio-header.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/cord-forms.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/cord-forms.css')), 0, 10) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/studio-polish.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/studio-polish.css')), 0, 10) }}" type="text/css">
    {{-- Page-scoped stylesheets that must win over studio-design.css (push from the page template). --}}
    @stack('studio-styles')
    @include('frontend.partials.theme-head')
    @include('frontend.partials.seo-meta')
    @yield('schema')
    {{-- Module scripts are deferred: declaring the bundle here starts its download
         with the stylesheets while it still runs after the document is parsed. --}}
    @vite('resources/js/app.js')

</head>

<body id="home-version-1" class="home-version-1 studio-site" data-style="default">
<a class="skip-link" href="#page-content" data-skip-link>{{ app()->getLocale() == 'ar' ? 'انتقل إلى المحتوى' : 'Skip to content' }}</a>
@include('frontend.partials.loader')

<div id="site">

@php
    $hdrAr = app()->getLocale() == 'ar';
@endphp
<header class="cx-header" data-cx-header>
    {{-- Utility strip: live studio clocks (updated by touches.js via data-omap-*), phone,
         sister sites, partner badge and the trigger for the site-wide search palette. --}}
    <div class="cx-strip" data-cx-strip>
        <div class="cx-strip__inner">
            <div class="cx-strip__clocks" aria-hidden="true">
                <span class="cx-clock" data-omap-sky="Africa/Cairo"><i class="cx-clock__live"></i><span class="cx-clock__city">{{ $hdrAr ? 'القاهرة' : 'CAIRO' }}</span><i class="cx-clock__sky"></i><b dir="ltr" data-omap-clock="Africa/Cairo" data-format="short">--:--</b></span>
                <span class="cx-clock__wire"><i></i></span>
                <span class="cx-clock" data-omap-sky="America/New_York"><span class="cx-clock__city">{{ $hdrAr ? 'نيويورك' : 'NEW YORK' }}</span><i class="cx-clock__sky"></i><b dir="ltr" data-omap-clock="America/New_York" data-format="short">--:--</b></span>
            </div>
            <a class="cx-strip__phone" rel="nofollow" href="tel:{{ $settings['phone'] ?? '-' }}">
                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                <span class="sr-only">{{ $hdrAr ? 'الهاتف' : 'Phone' }}</span>
                <strong dir="ltr">{{ $settings['phone'] ?? '-' }}</strong>
            </a>
            <div class="cx-strip__links">
                <a target="_blank" rel="nofollow" href="https://art.corddigital.com/cord-art/public/">{{ $hdrAr ? 'نماذج أعمالنا الفنية' : __('Our Art Samples') }} <span aria-hidden="true">↗</span></a>
                <a target="_blank" rel="nofollow" href="https://cordiana-sys.com/">Cordiana System <span aria-hidden="true">↗</span></a>
            </div>
            <button type="button" class="cx-strip__find" data-cx-find aria-haspopup="dialog" aria-controls="cx-finder" aria-keyshortcuts="/" aria-label="{{ $hdrAr ? 'ابحث في الموقع' : 'Search the site' }}" data-try="{{ $hdrAr ? 'جرّب «{q}»' : 'Try “{q}”' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/></svg>
                <span class="cx-strip__find-text" aria-hidden="true">{{ $hdrAr ? 'ابحث في الموقع…' : 'Search the site…' }}</span>
                <kbd aria-hidden="true">/</kbd>
            </button>
            @include('frontend.partials.theme-toggle', ['themeCompact' => true])
            <span class="cx-strip__partner"><img src="https://corddigital.com/images/google-partner2.png" width="100" height="100" class="site-partner-ribbon" id="prntnr" alt="{{ $hdrAr ? 'شريك جوجل' : 'Google Partner' }}" loading="lazy" decoding="async"></span>
        </div>
    </div>

    <div class="cx-bar" data-cx-bar>
        <a class="cx-brand" href="{{ route($hdrAr ? 'front.home.ar' : 'front.home') }}" aria-label="{{ __('Cord Digital Logo cord') }}">
            <img src="{{ isset($settings['logo_image']) ? asset($settings['logo_image']) : '' }}" alt="{{ __('Cord Digital Logo cord') }}" width="150" height="40" decoding="async">
        </a>

        <nav class="cx-nav" id="site-navigation" aria-label="{{ $hdrAr ? 'التنقل الرئيسي' : 'Main navigation' }}" data-cx-nav>
            <div class="cx-nav__list">
                <a class="cx-link" href="{{ route(app()->getLocale() == 'en' ? 'front.home' : 'front.home.ar') }}" style="--n: 0">
                    <b class="cx-num" aria-hidden="true">01</b><span class="cx-roll" data-text="{{ $hdrAr ? 'الرئيسية' : 'Home' }}">{{ $hdrAr ? 'الرئيسية' : 'Home' }}</span>
                </a>

                <div class="cx-item" style="--n: 1">
                    <button class="cx-trigger" type="button" aria-expanded="false">
                        <b class="cx-num" aria-hidden="true">02</b><span class="cx-roll" data-text="{{ $hdrAr ? 'الشركة' : 'Company' }}">{{ $hdrAr ? 'الشركة' : 'Company' }}</span><i class="cx-caret" aria-hidden="true"></i>
                    </button>
                    <div class="cx-panel" data-label="{{ $hdrAr ? 'الشركة' : 'Company' }}" data-cx-group="company">
                        <div class="cx-panel__grid">
                            <a href="{{ route($hdrAr ? 'front.about_us.page.ar' : 'front.about_us.page') }}"><b>01</b>{{ $hdrAr ? 'عن الشركة' : 'About' }}<i aria-hidden="true">↗</i></a>
                            <a href="{{ route($hdrAr ? 'front.partner.page.ar' : 'front.partner.page') }}"><b>02</b>{{ $hdrAr ? 'الإدارة' : 'Top Management' }}<i aria-hidden="true">↗</i></a>
                            <a href="{{ route($hdrAr ? 'case.study.ar' : 'case.study') }}"><b>03</b>{{ $hdrAr ? 'دراسات الحالة' : 'Case Studies' }}<i aria-hidden="true">↗</i></a>
                            <a href="{{ route($hdrAr ? 'front.methodology.page.ar' : 'front.methodology.page.en') }}"><b>04</b>{{ $hdrAr ? 'منهجية' : 'Methodology' }}<i aria-hidden="true">↗</i></a>
                        </div>
                    </div>
                </div>

                <div class="cx-item" style="--n: 2">
                    <button class="cx-trigger" type="button" aria-expanded="false">
                        <b class="cx-num" aria-hidden="true">03</b><span class="cx-roll" data-text="{{ $hdrAr ? 'خدمات' : 'Services' }}">{{ $hdrAr ? 'خدمات' : 'Services' }}</span><i class="cx-caret" aria-hidden="true"></i>
                    </button>
                    <div class="cx-panel cx-panel--wide" data-label="{{ $hdrAr ? 'خدمات' : 'Services' }}" data-cx-group="services">
                        <div class="cx-panel__grid">
                            @foreach($offers as $offer)
                                <a href="{{ route(app()->getLocale() === 'ar' ? 'front.offer.product.index.ar' : 'front.offer.product.index', ['slug' => $offer->slug]) }}"><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}<i aria-hidden="true">↗</i></a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="cx-item" style="--n: 3">
                    <button class="cx-trigger" type="button" aria-expanded="false">
                        <b class="cx-num" aria-hidden="true">04</b><span class="cx-roll" data-text="{{ $hdrAr ? 'الأخبار' : 'News' }}">{{ $hdrAr ? 'الأخبار' : 'News' }}</span><i class="cx-caret" aria-hidden="true"></i>
                    </button>
                    <div class="cx-panel" data-label="{{ $hdrAr ? 'الأخبار' : 'News' }}" data-cx-group="news">
                        <div class="cx-panel__grid">
                            <a href="{{ route($hdrAr ? 'front.news.index.ar' : 'front.news.index') }}"><b>01</b>{{ $hdrAr ? 'اخبار كورد' : 'Our News' }}<i aria-hidden="true">↗</i></a>
                            <a href="{{ route($hdrAr ? 'front.marketing_news.index.ar' : 'front.marketing_news.index') }}"><b>02</b>{{ $hdrAr ? 'اخبار التسويق' : 'Marketing News' }}<i aria-hidden="true">↗</i></a>
                        </div>
                    </div>
                </div>

                <div class="cx-item" style="--n: 4">
                    <button class="cx-trigger" type="button" aria-expanded="false">
                        <b class="cx-num" aria-hidden="true">05</b><span class="cx-roll" data-text="{{ $hdrAr ? 'سابقة الأعمال' : 'Portfolio' }}">{{ $hdrAr ? 'سابقة الأعمال' : 'Portfolio' }}</span><i class="cx-caret" aria-hidden="true"></i>
                    </button>
                    <div class="cx-panel cx-panel--wide" data-label="{{ $hdrAr ? 'سابقة الأعمال' : 'Portfolio' }}" data-cx-group="work">
                        <div class="cx-panel__grid">
                            @foreach($categories as $category)
                                <a href="{{ $hdrAr ? route('category.show.ar', $category->slug_ar ?: $category->id) : route('category.show', $category->slug_en) }}"><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>{{ $hdrAr ? $category->name_ar : $category->name_en }}<i aria-hidden="true">↗</i></a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="cx-nav__foot">
                <a class="cx-nav__phone" rel="nofollow" dir="ltr" href="tel:{{ $settings['phone'] ?? '-' }}">{{ $settings['phone'] ?? '-' }}</a>
                <a target="_blank" rel="nofollow" href="https://art.corddigital.com/cord-art/public/">{{ $hdrAr ? 'نماذج أعمالنا الفنية' : __('Our Art Samples') }} <span aria-hidden="true">↗</span></a>
                <a target="_blank" rel="nofollow" href="https://cordiana-sys.com/"><bdi>Cordiana System</bdi> <span aria-hidden="true">↗</span></a>
            </div>
        </nav>

        <div class="cx-actions">
            <button class="cx-find" type="button" data-cx-find aria-haspopup="dialog" aria-controls="cx-finder" aria-keyshortcuts="/" aria-label="{{ $hdrAr ? 'ابحث في الموقع' : 'Search the site' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/></svg>
            </button>
            @include('frontend.partials.theme-toggle')
            <a id="language-toggle" class="cx-lang" hreflang="{{ $hdrAr ? 'en' : 'ar' }}" title="{{ $hdrAr ? 'English' : 'عربي' }}" href="@hasSection('language-toggle-url'){!! trim($__env->yieldContent('language-toggle-url')) !!}@else{{ \App\Support\LocaleUrl::alternate() }}@endif"><span>{{ $hdrAr ? 'EN' : 'ع' }}</span></a>
            <a class="cx-cta magnetic-link" href="{{ route($hdrAr ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}">
                <span class="cx-roll" data-text="{{ $hdrAr ? 'اتصل بنا' : 'Contact Us' }}">{{ $hdrAr ? 'اتصل بنا' : 'Contact Us' }}</span>
                <i class="cx-cta__arrow" aria-hidden="true">↗</i>
            </a>
            <button class="cx-burger" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="{{ __('Toggle navigation') }}" data-cx-burger><span></span><span></span></button>
        </div>
    </div>

    {{-- Site search palette (resources/js/animations/headerSearch.js): instant results over the
         site's own pages, plus a full-text news & articles search through the form below.
         Opened from [data-cx-find] triggers or the "/" key; rendered in the top layer. --}}
    @php
        $finderT = fn (string $en, string $ar) => $hdrAr ? $ar : $en;
        $finderAction = $hdrAr && \Illuminate\Support\Facades\Route::has('search.ar') ? route('search.ar') : route('search');
        $finderI18n = [
            'all' => $finderT('All', 'الكل'),
            'groups' => [
                'quick' => $finderT('Jump to', 'انتقل إلى'),
                'recent' => $finderT('Recent searches', 'عمليات بحث سابقة'),
                'services' => $finderT('Services', 'الخدمات'),
                'work' => $finderT('Portfolio', 'سابقة الأعمال'),
                'company' => $finderT('Company', 'الشركة'),
                'news' => $finderT('News', 'الأخبار'),
                'pages' => $finderT('Pages', 'الصفحات'),
                'contact' => $finderT('Get in touch', 'تواصل معنا'),
                'elsewhere' => $finderT('Elsewhere', 'مواقع أخرى'),
                'articles' => $finderT('News & articles', 'الأخبار والمقالات'),
            ],
            'clear' => $finderT('Clear', 'مسح'),
            'searchNews' => $finderT('Search news & articles for “{q}”', 'ابحث في الأخبار والمقالات عن «{q}»'),
            'searchNewsHint' => $finderT('Across Cord News and Marketing News', 'في أخبار كورد وأخبار التسويق'),
            'searching' => $finderT('Searching…', 'جارٍ البحث…'),
            'noMatch' => $finderT('No pages match “{q}”', 'لا توجد صفحات تطابق «{q}»'),
            'external' => $finderT('Opens in a new tab', 'يفتح في نافذة جديدة'),
            'here' => $finderT('You are here', 'أنت هنا'),
            'call' => $finderT('Call', 'اتصل'),
            'idle' => $finderT('Type to search, or jump straight in', 'اكتب للبحث أو انتقل مباشرة'),
            'one' => $finderT('1 result', 'نتيجة واحدة'),
            'two' => $finderT('2 results', 'نتيجتان'),
            'few' => $finderT('{n} results', '{n} نتائج'),
            'many' => $finderT('{n} results', '{n} نتيجة'),
            'zero' => $finderT('No results', 'لا نتائج'),
            'echo' => $finderT('Search', 'ابحث'),
        ];
    @endphp
    <dialog class="cx-finder" id="cx-finder" aria-labelledby="cx-finder-title" data-cx-finder>
        <div class="cx-finder__scrim" data-finder-close></div>
        <div class="cx-finder__panel" data-finder-panel>
            <p class="sr-only" id="cx-finder-title">{{ $finderT('Search Cord Digital', 'البحث في كورد ديجيتال') }}</p>
            <form id="mc-form" class="cx-finder__form" action="{{ $finderAction }}" method="POST" role="search">
                @csrf
                <svg class="cx-finder__glyph" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/></svg>
                <input type="text" name="q" pattern="[^'\x22]+" required id="mc-email" maxlength="120" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search"
                       role="combobox" aria-autocomplete="list" aria-expanded="true" aria-controls="cx-finder-list" aria-describedby="cx-finder-status"
                       placeholder="{{ $finderT('Search pages, services, work…', 'ابحث عن صفحة أو خدمة…') }}" aria-label="{{ $finderT('Search', 'ابحث') }}">
                <button type="submit" class="sr-only" name="subscribe" value="{{ $finderT('Search', 'ابحث') }}" tabindex="-1">{{ $finderT('Search', 'ابحث') }}</button>
                <button type="button" class="cx-finder__close" data-finder-close aria-label="{{ $finderT('Close search', 'إغلاق البحث') }}"><kbd>Esc</kbd><span>{{ $finderT('Cancel', 'إلغاء') }}</span></button>
            </form>
            <div class="cx-finder__chips" role="group" aria-label="{{ $finderT('Filter results', 'تصفية النتائج') }}" data-finder-chips></div>
            <div class="cx-finder__body" data-finder-body data-lenis-prevent>
                <span class="cx-finder__hl" aria-hidden="true" data-finder-hl></span>
                <div class="cx-finder__list" id="cx-finder-list" role="listbox" aria-label="{{ $finderT('Results', 'النتائج') }}" data-finder-list></div>
            </div>
            <div class="cx-finder__foot">
                <span class="cx-finder__keys" aria-hidden="true"><kbd>↑</kbd><kbd>↓</kbd> {{ $finderT('to navigate', 'للتنقل') }} <kbd>↵</kbd> {{ $finderT('to open', 'للفتح') }} <kbd>Esc</kbd> {{ $finderT('to close', 'للإغلاق') }}</span>
                <p class="cx-finder__status" id="cx-finder-status" role="status" aria-live="polite" data-finder-status></p>
            </div>
            <span class="cx-finder__echo" aria-hidden="true" data-finder-echo>{{ $finderT('Search', 'ابحث') }}</span>
        </div>
        <script type="application/json" data-finder-i18n>@json($finderI18n)</script>
    </dialog>
</header>


    <!-- END :: navbar menu -->

    <div id="page-content" tabindex="-1">
        @yield('content')
    </div>

    @include('frontend.partials.site-footer')
    <style>
    /* .btn:hover (ltr-new.css / rtl.css) plays "jello"; keyframes kept from the dropped animate.css. */
    @keyframes jello {
        from, 11.1%, to { transform: translate3d(0, 0, 0); }
        22.2% { transform: skewX(-12.5deg) skewY(-12.5deg); }
        33.3% { transform: skewX(6.25deg) skewY(6.25deg); }
        44.4% { transform: skewX(-3.125deg) skewY(-3.125deg); }
        55.5% { transform: skewX(1.5625deg) skewY(1.5625deg); }
        66.6% { transform: skewX(-.78125deg) skewY(-.78125deg); }
        77.7% { transform: skewX(.390625deg) skewY(.390625deg); }
        88.8% { transform: skewX(-.1953125deg) skewY(-.1953125deg); }
    }
</style>

    {{-- Quick contact: Messenger / WhatsApp links slide open above the toggle. --}}
    <div class="chat">
        <div id="show" class="full-chat">
            <a href="https://m.me/corddigital" target="_blank" class="btn-share social-item-1 messenger" rel="noopener noreferrer nofollow" aria-label="{{ $hdrAr ? 'راسلنا على ماسنجر' : 'Message us on Messenger' }}">
                <i class="fab fa-facebook-messenger new-icon-3 messenger" aria-hidden="true"></i>
            </a>
            <a href="https://wa.me/{{ $settings['whatsapp'] ?? '-' }}" style="text-decoration: none;" target="_blank" class="btn-share social-item-2 whatsapp" rel="noopener noreferrer nofollow" aria-label="{{ $hdrAr ? 'راسلنا على واتساب' : 'Message us on WhatsApp' }}">
                <i class="fab fa-whatsapp new-icon-6" aria-hidden="true"></i>
            </a>
        </div>
        <button type="button" class="text-white icon-chat-master rounded-circle" id="chat" aria-expanded="false" aria-controls="show" aria-label="{{ $hdrAr ? 'تواصل معنا عبر ماسنجر أو واتساب' : 'Chat with us on Messenger or WhatsApp' }}"><i class="fas fa-comments" aria-hidden="true"></i></button>
    </div>
</div>
<!-- /#site -->

@include('frontend.partials.project-concierge')

{{-- Legacy jQuery stack: only the owl carousels (home hero, packages) and toastr
     flash messages still need it, so other pages ship no jQuery at all.
     New code must stay framework-free. --}}
@if($usesOwl || $hasFlash)
    <script src="{{ asset('assets/frontend/dependencies/jquery/jquery.min.js') . '?v=' . substr(md5_file(public_path('assets/frontend/dependencies/jquery/jquery.min.js')), 0, 10) }}"></script>
@endif
@if($usesOwl)
    <script src="{{ asset('assets/owl.carousel.min.js') . '?v=' . substr(md5_file(public_path('assets/owl.carousel.min.js')), 0, 10) }}"></script>
    <script src="{{ asset('assets/main.js') . '?v=' . substr(md5_file(public_path('assets/main.js')), 0, 10) }}"></script>
@endif
@if($hasFlash)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script>
        @if($errors->any())
            toastr.error(@json(__('messages.have_some_errors')));
        @endif
        @if(session('failed') || session('error'))
            toastr.error(@json(session('failed') ?: session('error')));
        @endif
        @if(session('success'))
            toastr.success(@json(session('success')));
        @endif
    </script>
@endif

<script>
    (function () {
        var reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Messenger / WhatsApp quick links slide open above the chat button.
        var chat = document.getElementById('chat'), links = document.getElementById('show'), open = false;
        if (chat && links) chat.addEventListener('click', function () {
            open = !open;
            chat.setAttribute('aria-expanded', String(open));
            links.getAnimations().forEach(function (a) { a.cancel(); });
            links.style.display = 'block';
            var h = links.scrollHeight + 'px';
            links.style.overflow = 'hidden';
            links.animate({ height: open ? ['0px', h] : [h, '0px'] }, { duration: reduced ? 0 : 400, easing: 'ease-in-out' })
                .onfinish = function () { links.style.overflow = ''; if (!open) links.style.display = ''; };
        });

        // Native lazy loading for legacy data-src images (replaces lazysizes and its
        // document-wide MutationObserver). The browser fetches on-screen lazy images
        // as soon as it lays the page out; the first home hero slide carries a real
        // src in the markup, so it starts even earlier. Nothing is measured, so parsing never forces a layout.
        document.querySelectorAll('img.lazyload[data-src]').forEach(function (img) {
            img.loading = 'lazy';
            img.decoding = 'async';
            img.src = img.getAttribute('data-src');
            img.classList.remove('lazyload');
        });
    })();
</script>

@php
    $locale = app()->getLocale();
    $webmcp = [
        'services' => [
            'en' => route('front.product_categories.list'),
            'ar' => route('front.product_categories.list.ar'),
        ],
        'articles' => [
            'en' => route('front.articles.index'),
            'ar' => route('front.articles.index.ar'),
        ],
        'caseStudies' => [
            'en' => route('case.study'),
            'ar' => route('case.study.ar'),
        ],
        'contact' => [
            'en' => route('front.contact.us.page'),
            'ar' => route('front.contact.us.page.ar'),
        ],
    ];
    $cordSite = [
        'locale' => $locale,
        'urls' => [
            'home' => $locale === 'ar' ? route('front.home.ar') : route('front.home'),
            'services' => $locale === 'ar' ? route('front.offers.index.ar') : route('front.offers.index'),
            'categories' => $locale === 'ar' ? route('front.product_categories.list.ar') : route('front.product_categories.list'),
            'portfolio' => $locale === 'ar' ? route('front.articles.index.ar') : route('front.articles.index'),
            'caseStudies' => $locale === 'ar' ? route('case.study.ar') : route('case.study'),
            'packages' => $locale === 'ar' ? route('frontend.pages.packages.ar') : route('frontend.pages.packages'),
            'contact' => $locale === 'ar' ? route('front.contact.us.page.ar') : route('front.contact.us.page'),
        ],
        'phone' => $settings['phone'] ?? '',
        'whatsapp' => $settings['whatsapp'] ?? '',
    ];
@endphp

<script>
    // Shared, server-generated URLs for the on-site concierge and AI agents.
    window.CORD_SITE = @json($cordSite);
    window.CORD_TOOL_URLS = @json($webmcp);
</script>

<script src="{{ asset('assets/frontend/js/project-concierge.js') . '?v=' . substr(md5_file(public_path('assets/frontend/js/project-concierge.js')), 0, 10) }}" defer></script>

<!-- WebMCP: Expose site tools to AI agents -->
<script>
if (document.modelContext && document.modelContext.registerTool) {
    const toolUrls = window.CORD_TOOL_URLS || {};
    const registerTool = function (name, description, key) {
        document.modelContext.registerTool({
            name: name,
            description: description,
            inputSchema: { type: "object", properties: { lang: { type: "string", enum: ["en", "ar"], description: "Language (en or ar)" } } },
            execute: async function (params) {
                const lang = (params && params.lang) === "ar" ? "ar" : "en";
                const resp = await fetch((toolUrls[key] || {})[lang] || "/");
                return { content: await resp.text() };
            }
        });
    };
    registerTool("get_services", "Get list of digital marketing services offered by CORD Digital", "services");
    registerTool("get_articles", "Get latest articles and marketing insights from CORD Digital", "articles");
    registerTool("get_case_studies", "Get portfolio case studies from CORD Digital", "caseStudies");
    registerTool("contact_form", "Get the contact page for CORD Digital agency", "contact");
}
</script>

@stack('js')

</body>

</html>
