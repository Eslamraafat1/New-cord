@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? ($settings['about_meta_ar']['ar'] ?? 'عن الشركة') : ($settings['about_meta_en']['en'] ?? 'About Company'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['about_meta_ar']['ar'] ?? 'Default About Meta Title (AR)') : ($settings['about_meta_en']['en'] ?? 'Default About Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['about_meta_desc_ar']['ar'] ?? 'Default About Meta description (AR)') : ($settings['about_meta_desc_en']['en'] ?? 'Default About Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['Aboutkey_ar']['ar'] ?? 'Default Home key (AR)') : ($settings['Aboutkey_en']['en'] ?? 'Default Home key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/about-page.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/about-page.css')), 0, 10) }}">
@endpush

@section('content')
    @php
        $locale = app()->getLocale();
        $isAr = $locale === 'ar';
        $pad = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
        $clean = function ($html) {
            $html = strip_tags((string) $html, '<p><br><b><strong><i><em><u><s><strike><span><font><ul><ol><li><a><h1><h2><h3><h4><h5><h6><div><sub><sup>');
            $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\2/i', '$1="#"', $html);
            $html = preg_replace('/\sstyle\s*=\s*(["\'])[^"\']*(?:expression|url\s*\(|javascript:)[^"\']*\1/i', '', $html);
            return $html;
        };
        $inline = function ($html) use ($clean) {
            return preg_replace(['/^\s*<p[^>]*>/i', '/<\/p>\s*$/i'], '', $clean($html));
        };

        $overviews = array_values(array_filter([
            $settings['OverView1'][$locale] ?? null,
            $settings['OverView2'][$locale] ?? null,
            $settings['OverView3'][$locale] ?? null,
        ], fn ($v) => trim(strip_tags((string) $v)) !== '' && trim(strip_tags((string) $v)) !== '-'));

        $trendItems = [];
        for ($i = 1; $i <= 11; $i++) {
            $val = $settings['about-text-' . $i][$locale] ?? null;
            if ($val && trim(strip_tags((string) $val)) !== '' && trim(strip_tags((string) $val)) !== '-') {
                $trendItems[] = $val;
            }
        }

        $buildList = function (string $itemsKey, array $legacyKeys) use ($settings, $locale) {
            $items = $settings[$itemsKey] ?? null;
            if (!is_array($items)) {
                $items = [];
                foreach ($legacyKeys as $legacyKey) {
                    if (!empty($settings[$legacyKey])) {
                        $items[] = $settings[$legacyKey];
                    }
                }
            }
            return array_values(array_filter(array_map(fn ($item) => trim((string) ($item[$locale] ?? '')), $items), 'strlen'));
        };
        $visionList = $buildList('vision_items', ['vision1', 'vision2']);
        $missionList = $buildList('mission_items', ['mission1', 'mission2']);

        $shifts = [];
        $previous = null;
        foreach ($trendItems as $trendHtml) {
            $plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $trendHtml))));
            if ($plain === '' || $plain === $previous) { continue; }
            $previous = $plain;
            $parts = preg_split('/\s+(?:to|الي|إلى|الى|إلي)\s+/u', $plain, 2);
            $shifts[] = count($parts) === 2 ? ['from' => $parts[0], 'to' => $parts[1]] : ['from' => null, 'to' => $plain];
        }

        // Intrinsic size of the hero image so the browser reserves its box.
        $heroImg = $settings['about_image'] ?? null;
        $heroSize = $heroImg ? @getimagesize(public_path(ltrim(parse_url((string) $heroImg, PHP_URL_PATH) ?? '', '/'))) : null;
        $heroW = $heroSize[0] ?? 600;
        $heroH = $heroSize[1] ?? 320;

        $people = collect($partners ?? [])->filter(fn ($p) => trim((string) ($isAr ? $p->name_ar : $p->name_en)) !== '')->values();
        $teamUrl = route($isAr ? 'front.partner.page.ar' : 'front.partner.page');
    @endphp

    {{-- 1. Hero: a live copper cord woven through the headline --}}
    <section class="abx-hero" data-abx-hero aria-labelledby="abx-hero-title">
        <canvas class="abx-hero__cord abx-hero__cord--back" aria-hidden="true"></canvas>
        <div class="abx-hero__inner">
            <div class="abx-hero__top">
                <span class="abx-eyebrow abx-eyebrow--dark abx-hero__eyebrow" data-abx-rise><i></i>{{ $isAr ? 'منذ 2015 · القاهرة ونيويورك' : 'EST. 2015 · CAIRO & NEW YORK' }}</span>
                <span class="abx-hero__hint" data-abx-rise aria-hidden="true"><i></i><span class="abx-hero__hint-fine">{{ $isAr ? 'حرّك المؤشر عبر الحبل' : 'Move across the cord' }}</span><span class="abx-hero__hint-touch">{{ $isAr ? 'المس الحبل' : 'Tap the cord' }}</span></span>
            </div>
            <h1 class="abx-hero__title" id="abx-hero-title" data-abx-title>{{ $isAr ? 'عن كورد ديجيتال' : 'Company' }}</h1>
            <div class="abx-hero__row">
                <p class="abx-hero__lead" data-abx-rise><bdi class="abx-latin">Cord Digital</bdi> — {!! $inline($settings['we-beileve'][$locale] ?? '-') !!}</p>
                @if(!empty($heroImg))
                    <figure class="abx-hero__visual" data-abx-portal>
                        <div class="abx-portal">
                            <div class="abx-portal__mask">
                                <img src="{{ asset($heroImg) }}" alt="{{ $isAr ? 'كورد ديجيتال: طريقك للتواصل والانتشار عالميًا' : 'CORD Digital is the Way to Communicate & Globalize' }}" width="{{ $heroW }}" height="{{ $heroH }}" fetchpriority="high" decoding="async">
                            </div>
                            <div class="abx-portal__badge" aria-hidden="true">
                                <svg viewBox="0 0 120 120" class="abx-portal__ring">
                                    <defs><path id="abxRingPath" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
                                    <text textLength="286" lengthAdjust="spacing"><textPath href="#abxRingPath" textLength="286" lengthAdjust="spacing">CAIRO · NEW YORK · EST. 2015 ·</textPath></text>
                                </svg>
                                <span>CD</span>
                            </div>
                        </div>
                    </figure>
                @endif
            </div>
        </div>
        <canvas class="abx-hero__cord abx-hero__cord--front" aria-hidden="true"></canvas>
    </section>

    {{-- 2. Pillars: pinned, scroll-lit statements braided into one cord --}}
    @if(count($overviews))
    <section class="abx-pillars" id="overview" data-abx-pillars aria-labelledby="abx-pillars-title">
        <div class="abx-pillars__stage">
            <div class="abx-pillars__glow" aria-hidden="true"></div>
            <div class="abx-pillars__head">
                <h2 id="abx-pillars-title" class="abx-pillars__title"><i aria-hidden="true"></i>{{ $isAr ? 'من نحن' : 'Who we are' }} <span class="abx-pillars__sub"><span aria-hidden="true">· </span>{{ $isAr ? 'نظرة عامة' : 'Overview' }}</span></h2>
                <span class="abx-pillars__count" aria-hidden="true"><span class="abx-roll"><b data-abx-pillar-count>01</b></span><em>/ {{ $pad(count($overviews)) }}</em></span>
            </div>
            <div class="abx-pillars__panels">
                @foreach($overviews as $idx => $overviewHtml)
                    <article class="abx-pillar {{ mb_strlen(strip_tags($overviewHtml)) > 200 ? 'is-long' : '' }}" data-abx-pillar>
                        <span class="abx-pillar__num" aria-hidden="true">{{ $pad($idx + 1) }}</span>
                        <span class="abx-pillar__tag">{{ $isAr ? 'الركيزة ' . ($idx + 1) : 'PILLAR ' . $pad($idx + 1) }}</span>
                        <div class="abx-pillar__text">{!! $clean($overviewHtml) !!}</div>
                    </article>
                @endforeach
            </div>
            <div class="abx-braid" data-abx-braid aria-hidden="true" style="--n: {{ count($overviews) }}">
                <svg class="abx-braid__svg" preserveAspectRatio="none"></svg>
                <span class="abx-braid__ticks">
                    @foreach($overviews as $idx => $o)<i>{{ $pad($idx + 1) }}</i>@endforeach
                </span>
            </div>
        </div>
    </section>
    @endif

    {{-- 3. Market shift: each "from" is struck out as its "to" fills in --}}
    @if(count($shifts))
    <section class="abx-shift" data-abx-shift aria-labelledby="abx-shift-title">
        <div class="abx-shift__grid">
            <div class="abx-shift__aside">
                <div class="abx-shift__sticky">
                    <span class="abx-eyebrow"><i></i>{{ $isAr ? 'تحول السوق' : 'MARKET SHIFT' }}</span>
                    <h2 id="abx-shift-title" class="abx-shift__title">{{ $isAr ? 'نؤمن بأن اتجاهات التسويق تغيرت من حيث:' : 'We believe that marketing trends have changed from:' }}</h2>
                    <div class="abx-shift__meter" aria-hidden="true">
                        <span class="abx-shift__big"><span class="abx-roll"><b data-abx-shift-count>{{ $pad(count($shifts)) }}</b></span><em>/ {{ $pad(count($shifts)) }}</em></span>
                        <span class="abx-shift__bar"><i data-abx-shift-bar></i></span>
                    </div>
                </div>
            </div>
            <ol class="abx-shift__list">
                @foreach($shifts as $idx => $shift)
                    <li class="abx-shift-row {{ $shift['from'] ? '' : 'is-single' }}" data-abx-shift-row>
                        <span class="abx-shift-row__num" aria-hidden="true">{{ $pad($idx + 1) }}</span>
                        <div class="abx-shift-row__body">
                            @if($shift['from'])
                                <span class="abx-shift-row__from"><s>{{ $shift['from'] }}</s></span>
                                <span class="abx-sr">{{ $isAr ? ' إلى ' : ' to ' }}</span>
                            @endif
                            <span class="abx-shift-row__to">
                                <svg class="abx-shift-row__hook" viewBox="0 0 40 40" aria-hidden="true"><path d="M6 4 C6 22 12 28 32 28" pathLength="1"/><path d="M25 21 L32 28 L25 35" pathLength="1"/></svg>
                                <span class="abx-shift-row__ink"><span>{{ $shift['to'] }}</span></span>
                            </span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
    @endif

    {{-- 4. Vision & Mission: contrasting panels of sticky stacked cards --}}
    @if(count($visionList) || count($missionList))
    <section id="vision-mission-modern" class="abx-vm" data-abx-vm>
        @foreach([['Vision', $visionList, $isAr ? 'الرؤية' : 'VISION', 'vision'], ['mission', $missionList, $isAr ? 'الرسالة' : 'MISSION', 'mission']] as [$key, $list, $ghost, $tone])
            @if(count($list))
                <article class="abx-vm__panel abx-vm__panel--{{ $tone }}" data-abx-vm-panel>
                    <div class="abx-vm__aside">
                        <div class="abx-vm__sticky">
                            <span class="abx-vm__index" aria-hidden="true">{{ $pad($loop->iteration) }}</span>
                            <h3 class="abx-vm__title">@lang('system.' . $key)</h3>
                            <span class="abx-vm__ghost" aria-hidden="true">{{ $ghost }}</span>
                            <span class="abx-vm__count" aria-hidden="true"><span class="abx-roll"><b data-abx-vm-count>01</b></span><em>/ {{ $pad(count($list)) }}</em></span>
                        </div>
                    </div>
                    <ol class="abx-vm__cards">
                        @foreach($list as $item)
                            <li class="abx-card" data-abx-card style="--i: {{ $loop->index }}">
                                <div class="abx-card__face">
                                    <span class="abx-card__top" aria-hidden="true"><b>{{ $pad($loop->iteration) }}</b><i></i><span>{{ $ghost }}</span></span>
                                    <div class="abx-card__text">{!! $clean($item) !!}</div>
                                    <span class="abx-card__knot" aria-hidden="true"></span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </article>
            @endif
        @endforeach
    </section>
    @endif

    {{-- 5. The people behind Cord (board members from the partners table) --}}
    @if($people->count())
    <section class="abx-people" data-abx-people aria-labelledby="abx-people-title">
        <div class="abx-people__head">
            <div>
                <span class="abx-eyebrow"><i></i>{{ $isAr ? 'الفريق القيادي' : 'THE PEOPLE BEHIND CORD' }}</span>
                <h2 id="abx-people-title" class="abx-people__title">{{ $isAr ? 'الإدارة العليا' : 'Top Management' }}</h2>
            </div>
            <a class="abx-people__link" href="{{ $teamUrl }}"><span>{{ $isAr ? 'تعرّف على الفريق' : 'Meet the team' }}</span><i aria-hidden="true">↗</i></a>
        </div>
        <ul class="abx-people__reel" data-abx-reel>
            @foreach($people as $person)
                @php
                    $personName = trim(preg_replace('/\s+/u', ' ', (string) ($isAr ? $person->name_ar : $person->name_en)));
                    $personRole = $isAr ? $person->position_ar : $person->position_en;
                    $personAlt = ($isAr ? $person->alt_text_ar : $person->alt_text_en) ?: $personName;
                @endphp
                <li class="abx-person {{ $loop->first ? 'is-open' : '' }}" data-abx-person tabindex="0">
                    <img src="{{ $person->partner_image }}" alt="{{ $personAlt }}" width="600" height="800" loading="lazy" decoding="async">
                    <span class="abx-person__n" aria-hidden="true">{{ $pad($loop->iteration) }}</span>
                    <span class="abx-person__meta">
                        <b dir="auto">{{ $personName }}</b>
                        @if(!empty($personRole))<small dir="auto">{{ $personRole }}</small>@endif
                    </span>
                </li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- 6. FAQ --}}
    @include('frontend.partials.faq-section')

    {{-- 7. Company profile: the cord ties the deck --}}
    <section class="abx-cta" data-abx-cta aria-labelledby="abx-cta-title">
        <div class="abx-cta__inner">
            <svg class="abx-cta__cord" viewBox="0 0 1000 600" preserveAspectRatio="none" aria-hidden="true">
                <path class="abx-cta__cord-glow" pathLength="1" d="M-20 590 C 240 610, 470 580, 600 470 S 700 300, 770 300"/>
                <path class="abx-cta__cord-line" pathLength="1" d="M-20 590 C 240 610, 470 580, 600 470 S 700 300, 770 300"/>
            </svg>
            <div class="abx-cta__copy">
                <span class="abx-eyebrow abx-eyebrow--dark"><i></i>{{ $isAr ? 'الملف التعريفي' : 'Company Profile' }}</span>
                <h3 id="abx-cta-title" class="abx-cta__title" data-abx-cta-title>{{ $isAr ? 'تعرّف على كورد ديجيتال بالتفصيل' : 'Explore the full Cord Digital deck' }}</h3>
                @if($isAr)
                    <a class="abx-cta__btn" data-abx-magnetic href="https://corddigital.com/assets/Cord Digital Profile (Ar) (2)new.pdf" download>
                        <span class="abx-cta__btn-label">تحميل ملف الشركة (PDF)</span>
                        <i aria-hidden="true">↓</i>
                    </a>
                @else
                    <a class="abx-cta__btn" data-abx-magnetic href="https://corddigital.com/assets/Cord Digital Profile (En) (1)new.pdf" download>
                        <span class="abx-cta__btn-label">Download Company Profile</span>
                        <i aria-hidden="true">↓</i>
                    </a>
                @endif
            </div>
            <div class="abx-cta__stage" aria-hidden="true">
                <div class="abx-book" data-abx-book>
                    <div class="abx-book__body">
                        <span class="abx-book__back"></span>
                        <span class="abx-book__block"><i></i><i></i><i></i></span>
                        <span class="abx-book__page">
                            <b>01</b>
                            <i></i><i></i><i></i><i></i>
                            <em>{{ $isAr ? 'من نحن' : 'WHO WE ARE' }}</em>
                        </span>
                        <span class="abx-book__cover">
                            <span class="abx-book__front">
                                <span class="abx-book__mark">CD</span>
                                <span class="abx-book__label">{{ $isAr ? 'الملف التعريفي' : 'COMPANY PROFILE' }}</span>
                                <span class="abx-book__brand">CORD DIGITAL</span>
                                <span class="abx-book__meta"><span>EST. 2015</span><span>PDF · {{ $isAr ? 'AR' : 'EN' }}</span></span>
                            </span>
                            <span class="abx-book__inside"></span>
                        </span>
                        <span class="abx-book__strap"><i></i></span>
                    </div>
                </div>
                <span class="abx-book__shadow"></span>
            </div>
        </div>
    </section>
@endsection
