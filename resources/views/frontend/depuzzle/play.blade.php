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

    <style>
        /* Depuzzle page: minimal layout — keep logo + WhatsApp only */
        /* Hide site chrome except logo + WhatsApp */
        body #site > header > *:not(.navbar),
        body #site > header .navbar-toggler,
        body #site > header .navbar-collapse,
        body .footer,
        body .chat .messenger,
        body .ask-form { display: none !important; }

        body #site > header,
        body #site > header .navbar,
        body #site > header .navbar .container {
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
        }
        body #site > header {
            position: sticky !important;
            top: 0 !important;
            z-index: 2147483647 !important;
            background: transparent !important;
        }
        body #site > header .navbar {
            padding: 1rem 1.5rem !important;
        }
        body #site > header .navbar .container {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 0 !important;
            max-width: 100% !important;
            flex-wrap: nowrap !important;
        }
        body #site > header .navbar .container {
            justify-content: flex-end !important;
        }
        [dir="rtl"] body #site > header .navbar .container {
            justify-content: flex-start !important;
        }
        body #site > header .navbar-brand {
            margin: 0 !important;
            padding: 0 !important;
            display: inline-flex !important; align-items: center;
        }
        body #site > header .navbar-brand img {
            max-height: 64px; width: auto; display: block;
        }

        @media (max-width: 640px) {
            body #site > header .navbar { padding: .75rem 1rem !important; }
            body #site > header .navbar-brand img { max-height: 48px; }
        }

        /* WhatsApp-only floating icon */
        body .chat .full-chat { display: block !important; height: auto !important; }
        body .chat .icon-chat-master { display: none !important; }
        body .chat .whatsapp {
            display: flex !important; align-items: center; justify-content: center;
            width: 56px; height: 56px; border-radius: 50%;
            background: #25d366;
            box-shadow: 0 6px 20px rgba(37,211,102,.4);
        }
        body .chat .whatsapp .new-icon-6 { color: #fff; font-size: 1.6rem; }

        body #site > div[style*="position:absolute"] { display: none !important; }
    </style>
@endpush

@section('content')
    <section class="depuzzle-stage" @if(app()->getLocale() === 'ar') dir="rtl" @endif>

    @php
        $homeRoute = app()->getLocale() === 'ar'
            ? (\Illuminate\Support\Facades\Route::has('front.home.ar') ? route('front.home.ar') : url('/ar'))
            : (\Illuminate\Support\Facades\Route::has('front.home') ? route('front.home') : url('/'));
    @endphp

    <div class="depuzzle-anniversary-top" dir="ltr">
        <div class="depuzzle-anniversary-line1">10+ Years of Driving Business Growth.</div>
        <div class="depuzzle-anniversary-line2">Celebrating a Decade of Digital Success.</div>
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
                <div
                    id="depuzzle-app"
                    data-translations='@json(__("depuzzle"))'
                    @if($initialState) data-initial-state='@json($initialState)' @endif
                ></div>
            @endif
        </div>
    </section>

    <footer class="depuzzle-minifooter" dir="ltr">
        <div class="container text-center">
            <a href="{{ $homeRoute }}" class="depuzzle-visit-btn">
                Visit our website
                <span class="depuzzle-visit-arrow">→</span>
            </a>
        </div>
    </footer>

    <style>
        .depuzzle-stage {
            position: relative;
            padding: 1rem 0 2rem;
            background:
                radial-gradient(ellipse at top, #0b3a5f 0%, #062842 55%, #041a2d 100%);
            overflow: hidden;
            isolation: isolate;
        }
        .depuzzle-stage-bg {
            position: absolute; inset: 0; pointer-events: none; z-index: 1;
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

        /* Mini footer — at the end of the page after scrolling */
        body, body #site { background: #041a2d !important; }
        .depuzzle-minifooter {
            background: transparent;
            padding: 1rem;
            text-align: center;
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
            font-weight: 800; font-size: clamp(1rem, 2.6vw, 1.35rem);
            background: linear-gradient(135deg, #d16f2b, #d16f2b);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent; color: transparent;
            letter-spacing: .01em;
        }
        .depuzzle-anniversary-line2 {
            font-size: clamp(.85rem, 1.8vw, 1rem);
            color: rgba(255,255,255,.75);
            margin-top: .2rem;
        }
        .depuzzle-visit-btn {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .85rem 2rem;
            background: linear-gradient(135deg, #d16f2b 0%, #d16f2b 100%);
            color: #fff !important;
            border-radius: .75rem;
            font-weight: 700; font-size: 1rem;
            text-decoration: none !important;
            box-shadow: 0 6px 20px rgba(209,111,43,.35);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .depuzzle-visit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(209,111,43,.5);
            color: #fff !important;
        }
        .depuzzle-visit-arrow {
            font-size: 1.2rem; font-weight: 800;
            transition: transform .2s;
        }
        .depuzzle-visit-btn:hover .depuzzle-visit-arrow { transform: translateX(4px); }
        [dir="rtl"] .depuzzle-visit-btn:hover .depuzzle-visit-arrow { transform: translateX(-4px); }
    </style>
@endsection
