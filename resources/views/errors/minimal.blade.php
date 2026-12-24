{{--
    Standalone error shell (no master layout, no database, no Vite) so it still renders when the app itself is failing.
    Laravel's own 401/402/403/419/429/503 views extend "errors::minimal", so this file styles all of them;
    500.blade.php extends it too. Copy is chosen per status code and language (Arabic when the URL is under /ar).
--}}
@php
    $errCode = trim($__env->yieldContent('code')) ?: '500';
    try {
        $errIsAr = request()->is('ar') || request()->is('ar/*') || app()->getLocale() === 'ar';
    } catch (\Throwable $e) {
        $errIsAr = false;
    }
    $errCopy = [
        '401' => ['Unauthorized', 'You need to sign in to view this page.', 'غير مصرّح', 'يلزم تسجيل الدخول لعرض هذه الصفحة.'],
        '402' => ['Payment required', 'This page is not available right now.', 'الدفع مطلوب', 'هذه الصفحة غير متاحة حاليًا.'],
        '403' => ['Access denied', 'You do not have permission to view this page.', 'غير مسموح بالدخول', 'ليست لديك صلاحية لعرض هذه الصفحة.'],
        '404' => ['Page not found', 'The link may be broken or the page may have moved.', 'الصفحة غير موجودة', 'قد يكون الرابط غير صحيح أو أن الصفحة انتقلت.'],
        '419' => ['Page expired', 'Your session timed out. Refresh the page and try again.', 'انتهت صلاحية الصفحة', 'انتهت مدة الجلسة، حدّث الصفحة وحاول مرة أخرى.'],
        '429' => ['Too many requests', 'Please wait a moment, then try again.', 'طلبات كثيرة', 'انتظر لحظات ثم حاول مرة أخرى.'],
        '500' => ['Something went wrong', 'A connection snapped on our side. Please try again in a moment.', 'حدث خطأ غير متوقع', 'انقطع اتصال ما من جانبنا، حاول مرة أخرى بعد لحظات.'],
        '503' => ['Back very soon', 'We are making a few improvements. Please check back shortly.', 'سنعود قريبًا', 'نجري بعض التحسينات، عُد إلينا بعد قليل.'],
    ];
    $errFallbackTitle = trim($__env->yieldContent('title')) ?: 'Error';
    $errRow = $errCopy[$errCode] ?? [$errFallbackTitle, trim($__env->yieldContent('message')), 'حدث خطأ', 'حاول مرة أخرى بعد قليل.'];
    $errTitle = $errIsAr ? $errRow[2] : $errRow[0];
    $errMessage = $errIsAr ? $errRow[3] : $errRow[1];
    $errHome = $errIsAr ? '/ar' : '/';
    $errDigits = preg_split('//u', $errCode, -1, PREG_SPLIT_NO_EMPTY);
    $errCanRetry = in_array($errCode, ['419', '429', '500', '503'], true);
@endphp
<!doctype html>
<html lang="{{ $errIsAr ? 'ar' : 'en' }}" dir="{{ $errIsAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#041b2d">
    <title>{{ $errCode }} · {{ $errTitle }} | Cord Digital</title>
    <link rel="icon" href="https://corddigital.com/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Non-blocking: the page is fully styled with system fonts until the brand fonts arrive --}}
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@600;700&family=Bricolage+Grotesque:wght@700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;700&family=Inter:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <style>
        :root {
            --ink: #062842; --deep: #041b2d; --blue: #12435b; --copper: #c3622a; --peach: #f0ae80; --paper: #f3f1ed;
            --body: "Inter", "IBM Plex Sans Arabic", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            --display: "Bricolage Grotesque", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            --ease: cubic-bezier(.22, 1, .36, 1);
            --mx: 50%; --my: 40%;
        }
        [dir="rtl"] { --body: "IBM Plex Sans Arabic", "Inter", system-ui, Tahoma, sans-serif; --head: "Alexandria", "IBM Plex Sans Arabic", system-ui, Tahoma, sans-serif; }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; background: var(--deep); }
        body { margin: 0; min-height: 100vh; min-height: 100svh; background: var(--deep); color: #fff; font: 400 16px/1.6 var(--body); overflow-x: clip; }
        a { color: inherit; }
        .err { position: relative; isolation: isolate; display: grid; grid-template-rows: auto 1fr auto; min-height: 100vh; min-height: 100svh; padding: clamp(18px, 3vw, 36px) clamp(16px, 5vw, 72px); overflow: hidden;
            background:
                radial-gradient(640px 420px at var(--mx) var(--my), rgba(195, 98, 42, .2), transparent 70%),
                radial-gradient(900px 600px at 85% -10%, rgba(18, 67, 91, .85), transparent 70%),
                linear-gradient(180deg, var(--ink), var(--deep)); }
        .err::before { content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .35;
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 64px 64px; -webkit-mask-image: radial-gradient(circle at 50% 45%, #000, transparent 72%); mask-image: radial-gradient(circle at 50% 45%, #000, transparent 72%); }

        .err__top { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .err__brand { display: inline-flex; align-items: baseline; gap: 6px; text-decoration: none; font: 800 18px/1 var(--display); letter-spacing: -.02em; }
        .err__brand span { color: var(--peach); font-weight: 700; font-size: 13px; letter-spacing: .22em; }
        .err__status { display: inline-flex; align-items: center; gap: 10px; padding: 9px 14px; border: 1px solid rgba(255, 255, 255, .14); border-radius: 999px; font: 700 11px/1 var(--body); letter-spacing: .18em; text-transform: uppercase; color: rgba(255, 255, 255, .72); }
        .err__status i { width: 8px; height: 8px; border-radius: 50%; background: var(--copper); box-shadow: 0 0 0 0 rgba(195, 98, 42, .6); animation: err-pulse 1.8s var(--ease) infinite; }
        [dir="rtl"] .err__status { letter-spacing: 0; font-size: 12px; }

        .err__main { display: grid; align-content: center; justify-content: stretch; justify-items: center; text-align: center; padding-block: clamp(28px, 6vh, 64px); }
        .err__stage { position: relative; width: min(1180px, 100%); display: grid; place-items: center; margin-bottom: clamp(18px, 4vh, 40px); }
        .err__code { position: relative; display: flex; justify-content: center; gap: .02em; margin: 0; font: 800 clamp(120px, 26vw, 360px)/.86 var(--display); letter-spacing: -.06em; user-select: none; }
        .err__digit { display: inline-block; background: linear-gradient(170deg, #ffd2b0 0%, var(--peach) 30%, var(--copper) 62%, #6b2f10 100%); -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: err-float 6s var(--ease) infinite alternate; animation-delay: calc(var(--i) * -1.4s); filter: drop-shadow(0 30px 60px rgba(0, 0, 0, .35)); }
        .err__digit:nth-child(2) { rotate: -4deg; }
        .err__digit:nth-child(3) { rotate: 3deg; }

        .err__cord { position: absolute; z-index: 1; inset-inline: -12vw; top: 50%; height: clamp(90px, 14vw, 180px); translate: 0 -50%; width: calc(100% + 24vw); overflow: visible; pointer-events: none; }
        .err__cord path { fill: none; stroke-linecap: round; }
        .err__half { transform-box: view-box; animation: err-sway 4.6s ease-in-out infinite alternate; }
        .err__half--l { transform-origin: 0 50%; }
        .err__half--r { transform-origin: 100% 50%; animation-delay: -2.3s; }
        .err__wire { stroke: var(--copper); stroke-width: 3; }
        .err__glow { stroke: rgba(240, 174, 128, .28); stroke-width: 12; filter: blur(6px); }
        .err__fray { stroke: var(--peach); stroke-width: 1.6; }
        .err__spark { fill: #ffe2c8; transform-box: fill-box; transform-origin: center; animation: err-spark 2.4s steps(1, end) infinite; }
        .err__spark:nth-of-type(2) { animation-delay: -.7s; }
        .err__spark:nth-of-type(3) { animation-delay: -1.5s; }

        .err__tag { display: inline-flex; align-items: center; gap: 12px; margin: 0 0 18px; color: var(--peach); font: 700 11px/1 var(--body); letter-spacing: .22em; text-transform: uppercase; }
        .err__tag::before { content: ""; width: 28px; height: 1px; background: currentColor; }
        [dir="rtl"] .err__tag { letter-spacing: 0; font-size: 13px; }
        .err h1 { margin: 0; max-width: 18ch; font: 800 clamp(34px, 5.4vw, 76px)/1.02 var(--display); letter-spacing: -.035em; text-wrap: balance; }
        [dir="rtl"] .err h1 { font-family: var(--head); font-weight: 700; letter-spacing: 0; line-height: 1.25; }
        .err__msg { max-width: 52ch; margin: 18px auto 0; color: rgba(255, 255, 255, .72); font-size: clamp(15px, 1.3vw, 18px); text-wrap: pretty; }
        [dir="rtl"] .err__msg { line-height: 1.85; }

        .err__actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: clamp(24px, 4vh, 36px); }
        .err__btn { display: inline-flex; align-items: center; gap: 12px; min-height: 52px; padding: 0 24px; border-radius: 999px; border: 1px solid rgba(255, 255, 255, .2); background: transparent; color: #fff; font: 700 14px/1 var(--body); text-decoration: none; cursor: pointer;
            transition: background-color .3s var(--ease), border-color .3s var(--ease), color .3s var(--ease), translate .3s var(--ease); }
        .err__btn svg { width: 16px; height: 16px; flex: none; transition: rotate .4s var(--ease), translate .4s var(--ease); }
        .err__btn--solid { background: var(--copper); border-color: var(--copper); }
        .err__btn:hover { translate: 0 -2px; border-color: var(--peach); }
        .err__btn--solid:hover { background: #d9733a; }
        .err__btn:hover .err__spin { rotate: 180deg; }
        .err__btn:hover .err__arrow { translate: 4px 0; }
        [dir="rtl"] .err__arrow { scale: -1 1; }
        [dir="rtl"] .err__btn:hover .err__arrow { translate: -4px 0; }
        .err__btn:focus-visible { outline: 2px solid var(--peach); outline-offset: 3px; }

        .err__foot { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px 24px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, .1); color: rgba(255, 255, 255, .5); font-size: 13px; }
        .err__foot a { color: var(--peach); text-decoration: none; }
        .err__foot a:hover { text-decoration: underline; }

        @keyframes err-float { from { translate: 0 -2%; } to { translate: 0 3%; } }
        @keyframes err-sway { from { rotate: -1.6deg; } to { rotate: 1.4deg; } }
        @keyframes err-spark { 0%, 62% { opacity: 0; scale: .4; } 64% { opacity: 1; scale: 1.2; } 70% { opacity: .2; scale: .7; } 74% { opacity: 1; scale: 1; } 80%, 100% { opacity: 0; scale: .4; } }
        @keyframes err-pulse { 0% { box-shadow: 0 0 0 0 rgba(195, 98, 42, .6); } 100% { box-shadow: 0 0 0 10px rgba(195, 98, 42, 0); } }

        @media (max-width: 560px) {
            .err__status { padding: 8px 12px; font-size: 10px; letter-spacing: .14em; }
            .err__actions { flex-direction: column; align-items: stretch; width: min(100%, 320px); margin-inline: auto; }
            .err__btn { justify-content: center; }
            .err__foot { justify-content: center; text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .err__spark { opacity: 0; }
        }
    </style>
</head>
<body>
<main class="err" data-err>
    <header class="err__top">
        <a class="err__brand" href="{{ $errHome }}" dir="ltr"><bdi>Cord</bdi><span>DIGITAL</span></a>
        <span class="err__status"><i aria-hidden="true"></i>{{ $errIsAr ? 'حالة' : 'Status' }} <bdi dir="ltr">{{ $errCode }}</bdi></span>
    </header>

    <div class="err__main">
        <div class="err__stage" aria-hidden="true">
            <svg class="err__cord" viewBox="0 0 1200 200" preserveAspectRatio="none" focusable="false">
                <g class="err__half err__half--l">
                    <path class="err__glow" d="M0 120 C 220 40, 380 190, 560 104"/>
                    <path class="err__wire" d="M0 120 C 220 40, 380 190, 560 104"/>
                    <path class="err__fray" d="M560 104 l 18 -10 M560 104 l 20 2 M560 104 l 14 13"/>
                </g>
                <g class="err__half err__half--r">
                    <path class="err__glow" d="M1200 70 C 1000 170, 820 20, 640 98"/>
                    <path class="err__wire" d="M1200 70 C 1000 170, 820 20, 640 98"/>
                    <path class="err__fray" d="M640 98 l -18 -12 M640 98 l -20 1 M640 98 l -15 12"/>
                </g>
                <circle class="err__spark" cx="598" cy="96" r="4"/>
                <circle class="err__spark" cx="612" cy="110" r="2.6"/>
                <circle class="err__spark" cx="588" cy="112" r="2"/>
            </svg>
            <div class="err__code" dir="ltr">
                @foreach ($errDigits as $i => $digit)
                    <span class="err__digit" style="--i: {{ $i }}">{{ $digit }}</span>
                @endforeach
            </div>
        </div>

        <p class="err__tag">{{ $errIsAr ? 'خطأ' : 'Error' }} <bdi dir="ltr">{{ $errCode }}</bdi></p>
        <h1>{{ $errTitle }}</h1>
        @if ($errMessage !== '')
            <p class="err__msg">{{ $errMessage }}</p>
        @endif

        <div class="err__actions">
            @if ($errCanRetry)
                <button type="button" class="err__btn err__btn--solid" onclick="location.reload()">
                    <svg class="err__spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M20 12a8 8 0 1 1-2.34-5.66"/><path d="M20 4v5h-5"/></svg>
                    {{ $errIsAr ? 'حاول مرة أخرى' : 'Try again' }}
                </button>
            @endif
            <a class="err__btn {{ $errCanRetry ? '' : 'err__btn--solid' }}" href="{{ $errHome }}">
                {{ $errIsAr ? 'العودة للرئيسية' : 'Back to home' }}
                <svg class="err__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <footer class="err__foot">
        <span><bdi>Cord Digital</bdi></span>
        <span>{{ $errIsAr ? 'تحتاج مساعدة؟' : 'Need help?' }} <a href="mailto:info@corddigital.com" dir="ltr">info@corddigital.com</a></span>
    </footer>
</main>
<script>
    // Spotlight follows a fine pointer; one rAF per frame at most and nothing runs while idle.
    (function () {
        var root = document.querySelector('[data-err]');
        if (!root || !window.matchMedia || !matchMedia('(pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var x = 0, y = 0, queued = false;
        root.addEventListener('pointermove', function (e) {
            x = e.clientX; y = e.clientY;
            if (queued) return;
            queued = true;
            requestAnimationFrame(function () {
                queued = false;
                root.style.setProperty('--mx', x + 'px');
                root.style.setProperty('--my', y + 'px');
            });
        }, { passive: true });
    })();
</script>
</body>
</html>
