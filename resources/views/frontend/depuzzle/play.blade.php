@extends('frontend.layouts.master')

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="depuzzle-base" content="{{ url('depuzzle/api') }}">
    <meta name="depuzzle-locale" content="{{ app()->getLocale() }}">
    @if($initialState && ! empty($initialState['missing_asset_url']))
        <link rel="preload" as="image" href="{{ $initialState['missing_asset_url'] }}">
    @endif
    @if($initialState)
        @foreach($initialState['logo_pieces'] ?? [] as $lp)
            @if(! empty($lp['asset_url']) && ! ($lp['is_missing'] ?? false))
                <link rel="preload" as="image" href="{{ $lp['asset_url'] }}">
            @endif
        @endforeach
    @endif
    @vite(['resources/js/depuzzle/app.js'])

@endpush

@section('title', __('depuzzle.title') . ' | ' . (app()->getLocale() === 'ar' ? 'كورد ديجيتال' : 'Cord Digital'))
@section('meta')
    <meta name="description" content="{{ __('depuzzle.anniversary_line1') }} {{ __('depuzzle.subtitle') }}">
@endsection

@push('studio-styles')
    <style>
        /* Depuzzle campaign page: minimal chrome. Only the brand pill and the language switch stay in
           the header; the site nav, search, footer, assistant, scroll meter and Messenger are hidden,
           and the chat slot shows the WhatsApp bubble directly. Loaded through studio-styles so it wins. */
        .studio-site .cx-header :is(.cx-strip, .cx-nav, .cx-find, .cx-cta, .cx-burger),
        .studio-site .agency-footer,
        .studio-site .ask-form,
        .studio-site .cord-concierge,
        .studio-site .scroll-meter,
        .studio-site .chat .full-chat a.messenger,
        .studio-site .chat .icon-chat-master { display: none !important; }
        .studio-site .cx-bar,
        .studio-site .cx-header.is-scrolled .cx-bar { top: 16px; }
        .studio-site .cx-header.is-hidden .cx-bar { transform: none; }
        .studio-site .cx-actions { margin-inline-start: auto; }
        body.studio-site:has(.depuzzle-stage),
        body.studio-site:has(.depuzzle-stage) #site,
        body.studio-site:has(.depuzzle-stage) #page-content { background: #041a2d !important; }

        /* WhatsApp-only floating bubble in the chat slot (bottom-start). */
        .studio-site .chat .full-chat { display: block !important; height: auto !important; overflow: visible !important; }
        .studio-site .chat .full-chat a.whatsapp {
            display: flex !important; align-items: center; justify-content: center;
            width: 56px; height: 56px; border-radius: 50%; margin: 0 !important;
            background: #25d366 !important; box-shadow: 0 10px 26px -6px rgba(37, 211, 102, .55);
        }
        .studio-site .chat .whatsapp .new-icon-6 { color: #fff; font-size: 1.6rem; }
    </style>
@endpush

@section('content')
    <section class="depuzzle-stage" @if(app()->getLocale() === 'ar') dir="rtl" @endif>

    @php
        $homeRoute = app()->getLocale() === 'ar'
            ? (\Illuminate\Support\Facades\Route::has('front.home.ar') ? route('front.home.ar') : url('/ar'))
            : (\Illuminate\Support\Facades\Route::has('front.home') ? route('front.home') : url('/'));
    @endphp

    <div class="depuzzle-anniversary-top">
        <div class="depuzzle-anniversary-line1">@lang('depuzzle.anniversary_line1')</div>
        <div class="depuzzle-anniversary-line2">@lang('depuzzle.anniversary_line2')</div>
    </div>
        <div class="depuzzle-stage-bg">
            <span class="orb orb--1"></span>
            <span class="orb orb--2"></span>
            <span class="orb orb--3"></span>
            <span class="orb orb--4"></span>
            <div class="grid-overlay"></div>
        </div>
        <div class="container position-relative" style="z-index: 2;">
            @if(! $campaign)
                <div class="text-center py-5 text-white">
                    <h1>@lang('depuzzle.no_campaign_title')</h1>
                    <p class="opacity-75">@lang('depuzzle.no_campaign_body')</p>
                </div>
            @else
                <h1 class="sr-only">@lang('depuzzle.title')</h1>
                <div
                    id="depuzzle-app"
                    data-translations='@json(__("depuzzle"))'
                    @if($initialState) data-initial-state='@json($initialState)' @endif
                ></div>
            @endif
        </div>
    </section>

    <div class="depuzzle-minifooter">
        <div class="container text-center">
            <a href="{{ $homeRoute }}" class="depuzzle-visit-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'زُر موقعنا' : 'Visit our website' }}</span>
                <span class="depuzzle-visit-arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <style>
        .depuzzle-stage {
            position: relative;
            /* clears the fixed brand bar (16px offset + 62px pill) */
            padding: 104px 0 2rem;
            /* fills the first screen so the "visit" link sits at its foot */
            min-height: calc(100svh - 118px);
            display: flex; flex-direction: column; justify-content: center;
            background:
                radial-gradient(ellipse at top, #0b3a5f 0%, #062842 55%, #041a2d 100%);
            overflow: hidden;
            isolation: isolate;
        }
        .depuzzle-stage-bg {
            position: absolute; inset: 0; pointer-events: none; z-index: 1;
        }
        /* fades the orbs and grid into the mini footer's navy so there is no seam */
        .depuzzle-stage::after {
            content: ""; position: absolute; inset: auto 0 0; height: 140px; z-index: 1; pointer-events: none;
            background: linear-gradient(180deg, rgba(4, 26, 45, 0), #041a2d);
        }
        .depuzzle-stage-bg .orb {
            position: absolute; border-radius: 50%; filter: blur(70px); opacity: .55;
            will-change: transform;
        }
        .depuzzle-stage-bg .orb--1 { width: 420px; height: 420px; top: -100px; left: -80px;
            background: radial-gradient(circle, #d16f2b 0%, transparent 70%);
            animation: depuzzle-drift-1 18s ease-in-out infinite; }
        .depuzzle-stage-bg .orb--2 { width: 360px; height: 360px; bottom: -120px; right: -60px;
            background: radial-gradient(circle, #d16f2b 0%, transparent 70%);
            animation: depuzzle-drift-2 22s ease-in-out infinite; }
        .depuzzle-stage-bg .orb--3 { width: 280px; height: 280px; top: 30%; right: 20%;
            background: radial-gradient(circle, #d16f2b 0%, transparent 70%);
            opacity: .25; animation: depuzzle-drift-3 26s ease-in-out infinite; }
        .depuzzle-stage-bg .orb--4 { width: 320px; height: 320px; bottom: 10%; left: 25%;
            background: radial-gradient(circle, #22435c 0%, transparent 70%);
            opacity: .8; animation: depuzzle-drift-4 20s ease-in-out infinite; }
        .depuzzle-stage-bg .grid-overlay {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at center, rgba(0,0,0,.6) 0%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at center, rgba(0,0,0,.6) 0%, transparent 70%);
        }
        @keyframes depuzzle-drift-1 {
            0%,100% { transform: translate(0, 0) scale(1); }
            50%     { transform: translate(80px, 60px) scale(1.1); }
        }
        @keyframes depuzzle-drift-2 {
            0%,100% { transform: translate(0, 0) scale(1); }
            50%     { transform: translate(-70px, -50px) scale(1.15); }
        }
        @keyframes depuzzle-drift-3 {
            0%,100% { transform: translate(0, 0); }
            50%     { transform: translate(-60px, 80px); }
        }
        @keyframes depuzzle-drift-4 {
            0%,100% { transform: translate(0, 0) scale(1); }
            50%     { transform: translate(50px, -40px) scale(1.05); }
        }
        @media (prefers-reduced-motion: reduce) {
            .depuzzle-stage-bg .orb { animation: none; }
        }

        @media (max-width: 1099px) { .depuzzle-stage { padding-top: 92px; } }
        /* phones: keep the visit link above the row of the fixed WhatsApp bubble (bottom-start) */
        @media (max-width: 600px) {
            .depuzzle-stage { min-height: calc(100svh - 170px); }
            .depuzzle-minifooter { padding-bottom: calc(88px + env(safe-area-inset-bottom)); }
        }

        /* Mini footer: continues the stage's navy, separated by a copper hairline */
        .depuzzle-minifooter {
            position: relative;
            background: #041a2d;
            padding: 1.75rem 1rem calc(2.5rem + env(safe-area-inset-bottom));
            text-align: center;
        }
        .depuzzle-minifooter::before {
            content: ""; position: absolute; top: 0; left: 50%; width: min(560px, 80%); height: 1px; translate: -50% 0;
            background: linear-gradient(90deg, transparent, rgba(209, 111, 43, .55), transparent);
        }

        /* Top anniversary banner — above the game */
        .depuzzle-anniversary-top {
            text-align: center;
            padding: .4rem 1rem 0;
            position: relative;
            z-index: 2;
            line-height: 1.3;
        }
        .depuzzle-anniversary-line1 {
            font-family: var(--font-display); font-weight: 800; font-size: clamp(1rem, 2.6vw, 1.35rem);
            background: linear-gradient(135deg, #d16f2b, #d16f2b);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent; color: transparent;
            letter-spacing: .01em;
        }
        [dir="rtl"] .studio-site .depuzzle-anniversary-line1 { letter-spacing: 0; line-height: 1.6; }
        .depuzzle-anniversary-line2 {
            font-size: clamp(.85rem, 1.8vw, 1rem);
            color: rgba(255,255,255,.75);
            margin-top: .2rem;
        }
        .depuzzle-visit-btn {
            display: inline-flex; align-items: center; gap: .9rem;
            min-height: 54px; padding-block: 7px; padding-inline: 26px 7px;
            background: #d16f2b;
            color: #fff !important;
            border-radius: 999px;
            font-weight: 700; font-size: 1rem;
            text-decoration: none !important;
            box-shadow: 0 14px 34px -12px rgba(209,111,43,.6);
            transition: transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s ease, background-color .3s ease !important;
        }
        .depuzzle-visit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(209,111,43,.5);
            color: #fff !important;
        }
        .depuzzle-visit-arrow {
            display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%;
            background: #fff; color: #d16f2b;
            font-size: 1.1rem; font-weight: 800; line-height: 1;
            transition: transform .3s cubic-bezier(.22,1,.36,1) !important;
        }
        /* The arrow glyph is not bidi-mirrored: flip it for RTL (scale applies after transform). */
        [dir="rtl"] .studio-site .depuzzle-visit-arrow { scale: -1 1; }
        .depuzzle-visit-btn:hover .depuzzle-visit-arrow { transform: translateX(4px); }
        @media (prefers-reduced-motion: reduce) {
            .depuzzle-visit-btn, .depuzzle-visit-arrow { transition: none !important; }
            .depuzzle-visit-btn:hover, .depuzzle-visit-btn:hover .depuzzle-visit-arrow { transform: none; }
        }
    </style>
@endsection
