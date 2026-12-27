@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? 'دراسات الحالة | كورد ديجيتال' : 'Case Studies | Cord Digital' }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? 'دراسات الحالة - قصص نجاح عملائنا | كورد ديجيتال' : 'Case Studies - Our Client Success Stories | Cord Digital' }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'اكتشف قصص نجاح عملاء كورد ديجيتال في التسويق الرقمي وتطوير المواقع وتحسين محركات البحث SEO' : 'Discover Cord Digital client success stories in digital marketing, web development, and SEO optimization' }}">
@stop

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "{{ app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case Studies' }}",
    "description": "{{ app()->getLocale() == 'ar' ? 'قصص نجاح عملاء كورد ديجيتال' : 'Cord Digital client success stories' }}",
    "publisher": {"@type": "Organization", "name": "Cord Digital", "url": "https://corddigital.com"}
}
</script>
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/case-study.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/case-study.css')), 0, 10) }}">
@endpush

@section('content')
@php
    $isAr = app()->getLocale() == 'ar';
    $loc = $isAr ? 'ar' : 'en';
    $total = $caseStudies->count();
    $pad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
    $monthYear = fn ($date) => \Carbon\Carbon::parse($date)->locale($loc)->translatedFormat('M Y');

    // One presentation record per case: link, period, services and filter keys.
    $cases = [];
    $serviceCounts = [];
    foreach ($caseStudies->values() as $i => $cs) {
        $services = array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $cs->services_provided)))));
        $keys = [];
        foreach ($services as $service) {
            $key = \Illuminate\Support\Str::slug($service) ?: md5($service);
            $keys[] = $key;
            $serviceCounts[$key] = $serviceCounts[$key] ?? ['label' => $service, 'count' => 0];
            $serviceCounts[$key]['count']++;
        }
        $start = $cs->start_date ? $monthYear($cs->start_date) : null;
        if ($cs->is_ongoing) {
            $period = $start ? ($isAr ? 'منذ ' : 'Since ') . $start : null;
            $stamp = $isAr ? 'مستمر' : 'Ongoing';
        } elseif ($start && $cs->end_date) {
            $period = $start . ' — ' . $monthYear($cs->end_date);
            $stamp = \Carbon\Carbon::parse($cs->start_date)->format('Y') . ' — ' . \Carbon\Carbon::parse($cs->end_date)->format('Y');
        } else {
            $period = $start;
            $stamp = $cs->start_date ? \Carbon\Carbon::parse($cs->start_date)->format('Y') : null;
        }
        $client = $isAr ? ($cs->client_name_ar ?: $cs->client_name_en) : $cs->client_name_en;
        $title = $isAr ? $cs->title_ar : $cs->title_en;
        $cases[] = (object) [
            'n' => $pad($i + 1),
            'url' => $isAr ? url('ar/case-study/' . $cs->slug_ar) : url('case-study/' . $cs->slug_en),
            'title' => $title,
            'client' => $client ?: $title,
            'desc' => \Illuminate\Support\Str::limit($isAr ? $cs->description_ar : $cs->description_en, 150),
            'image' => $cs->header_image,
            'services' => $services,
            'keys' => implode(' ', $keys),
            'ongoing' => (bool) $cs->is_ongoing,
            'period' => $period,
            'stamp' => $stamp,
            'initial' => mb_strtoupper(mb_substr(preg_replace('/^[^\p{L}\p{N}]+/u', '', (string) ($client ?: $title)) ?: 'C', 0, 1)),
        ];
    }
    // Filter chips: services shared by at least two cases, most common first.
    uasort($serviceCounts, fn ($a, $b) => $b['count'] <=> $a['count']);
    $filters = array_slice(array_filter($serviceCounts, fn ($s) => $s['count'] > 1), 0, 8, true);
    // A looping ticker needs each half of its track to be at least as wide as the scene,
    // so short service lists are repeated (rough width estimate per character / item).
    // The duration follows the width so every scene scrolls at the same speed.
    foreach ($cases as $case) {
        $setWidth = array_sum(array_map(fn ($s) => mb_strlen($s) * 13 + 50, $case->services)) ?: 1;
        $case->tickerReps = max(1, (int) ceil(1500 / $setWidth));
        $case->tickerTime = round($case->tickerReps * $setWidth / 62, 1);
    }
    $titleWords = $isAr ? ['دراسات', 'الحالة'] : ['Case', 'Studies'];
    $clientRows = $clients->values()->chunk((int) ceil(max(1, $clients->count()) / 2));
@endphp

<div class="csx" data-csx>
    {{-- ============ Hero: a slowly turning ring of every case file ============ --}}
    <section class="csx-hero" data-csx-hero aria-labelledby="csx-title">
        <div class="csx-hero__glow" aria-hidden="true"></div>
        <div class="csx-hero__scene" aria-hidden="true">
            <div class="csx-hero__tilt" data-csx-tilt>
                <div class="csx-hero__orbit" data-csx-orbit>
                    <div class="csx-ring" style="--n: {{ max(1, count($cases)) }}">
                        @foreach($cases as $i => $case)
                            <div class="csx-ring__panel" style="--i: {{ $i }}">
                                <div class="csx-ring__face">
                                    @include('frontend.case-study.partials.stage', ['path' => $case->image, 'alt' => '', 'amb' => false, 'eager' => $i < 3, 'initial' => $case->initial, 'class' => 'cs-stage--ring'])
                                </div>
                                <div class="csx-ring__back"><span>{{ $case->n }}</span></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="csx-hero__veil" aria-hidden="true"></div>

        <div class="csx-hero__copy">
            <p class="csx-eyebrow csx-hero__eyebrow" data-csx-in><i></i><span>{{ $isAr ? 'أعمال مختارة' : 'SELECTED WORK' }} <b>/</b> {{ $isAr ? 'من شركائنا' : 'With our partners' }}</span></p>
            <h1 id="csx-title" class="csx-hero__title">
                @foreach($titleWords as $w => $word)
                    <span class="csx-mask"><span class="csx-hero__word {{ $w ? 'csx-hero__word--outline' : '' }}" style="--d: {{ $w }}">{{ $word }}</span></span>
                @endforeach
            </h1>
            <p class="csx-hero__lead" data-csx-in>{{ $isAr ? 'قصص نجاح حقيقية مع عملائنا' : 'Real success stories with our clients' }}</p>
        </div>

        <div class="csx-hero__bar" data-csx-in>
            <span class="csx-hero__count"><b>{{ $pad($total) }}</b> {{ $isAr ? 'ملفات الحالات' : 'Case files' }}</span>
            <a class="csx-hero__cue" href="#case-studies">{{ $isAr ? 'ابدأ الجولة' : 'Start the reel' }} <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    {{-- ============ The reel: pinned horizontal scenes (stacked deck on phones) ============ --}}
    <section id="case-studies" class="csx-reel" data-csx-reel aria-labelledby="csx-reel-title">
        <div class="csx-reel__head">
            <p class="csx-eyebrow"><i></i>{{ $isAr ? 'ملفات الحالات' : 'CASE FILES' }}</p>
            <h2 id="csx-reel-title">{{ $isAr ? 'عمل مشترك، أثر ملموس' : 'Built together. Measured in impact.' }}</h2>
            <p>{{ $isAr ? 'استكشف مجموعة من تجارب عملائنا وشراكاتنا.' : 'A selection of the challenges, collaborations and outcomes behind our client work.' }}</p>
        </div>

        <div class="csx-reel__pin" data-csx-pin>
            <div class="csx-reel__meter" aria-hidden="true">
                <span class="csx-reel__now"><b data-csx-now>01</b> / {{ $pad($total) }}</span>
                <span class="csx-reel__bar"><i data-csx-bar></i></span>
                <span class="csx-reel__hint">{{ $isAr ? 'مرّر للاستكشاف' : 'Scroll to explore' }}</span>
            </div>
            <div class="csx-reel__viewport" data-csx-viewport>
                <ol class="csx-reel__track" data-csx-track>
                    @foreach($cases as $i => $case)
                        <li class="csx-scene {{ $i % 2 ? 'csx-scene--alt' : '' }}" data-csx-scene style="--i: {{ $i }}">
                            <span class="csx-scene__num" aria-hidden="true" data-csx-num>{{ $case->n }}</span>
                            <div class="csx-scene__media" data-csx-media>
                                <a class="csx-scene__shot" href="{{ $case->url }}" tabindex="-1" aria-hidden="true">
                                    @include('frontend.case-study.partials.stage', ['path' => $case->image, 'alt' => '', 'initial' => $case->initial])
                                </a>
                                @if($case->stamp)
                                    <span class="csx-stamp {{ $case->ongoing ? 'is-live' : '' }}"><i aria-hidden="true"></i>{{ $case->stamp }}</span>
                                @endif
                            </div>
                            <div class="csx-scene__copy" data-csx-copy>
                                <p class="csx-scene__file">{{ $isAr ? 'ملف الحالة' : 'Case file' }} <b>{{ $case->n }}</b> / {{ $pad($total) }}</p>
                                <p class="csx-scene__client {{ mb_strlen($case->client) > 24 ? 'is-long' : '' }}"><bdi>{{ $case->client }}</bdi></p>
                                <h3 class="csx-scene__title" dir="auto"><a href="{{ $case->url }}">{{ $case->title }}</a></h3>
                                @if($case->desc)<p class="csx-scene__desc" dir="auto">{{ $case->desc }}</p>@endif
                                @if($case->period)<p class="csx-scene__period"><i aria-hidden="true" class="{{ $case->ongoing ? 'is-live' : '' }}"></i>{{ $case->period }}</p>@endif
                                <a class="csx-btn" href="{{ $case->url }}" data-csx-magnet aria-label="{{ ($isAr ? 'افتح ملف الحالة: ' : 'Open case file: ') . $case->client }}"><span>{{ $isAr ? 'افتح ملف الحالة' : 'Open case file' }}</span><i aria-hidden="true">↗</i></a>
                            </div>
                            @if(count($case->services))
                                <p class="sr-only">{{ ($isAr ? 'الخدمات: ' : 'Services: ') . implode(', ', $case->services) }}</p>
                                <div class="csx-ticker" aria-hidden="true">
                                    <div class="csx-ticker__track" style="--t: {{ $case->tickerTime }}s">
                                        @for($r = 0; $r < 2 * $case->tickerReps; $r++)
                                            <span class="csx-ticker__set">@foreach($case->services as $service)<span dir="ltr">{{ $service }}</span><i>✦</i>@endforeach</span>
                                        @endfor
                                    </div>
                                </div>
                            @endif
                            <span class="csx-scene__dim" aria-hidden="true"></span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ============ Index: every case at a glance, filterable, with a cursor preview ============ --}}
    <section class="csx-index" data-csx-index aria-labelledby="csx-index-title">
        <div class="csx-index__head">
            <p class="csx-eyebrow"><i></i>{{ $isAr ? 'الفهرس' : 'INDEX' }}</p>
            <h2 id="csx-index-title">{{ $isAr ? 'كل الحالات في لمحة' : 'Every case at a glance' }}</h2>
        </div>
        @if(count($filters))
            <div class="csx-filter" role="group" aria-label="{{ $isAr ? 'تصفية حسب الخدمة' : 'Filter by service' }}">
                <button type="button" class="csx-chip is-on" data-csx-filter="*" aria-pressed="true">{{ $isAr ? 'الكل' : 'All' }} <sup>{{ $total }}</sup></button>
                @foreach($filters as $key => $filter)
                    <button type="button" class="csx-chip" data-csx-filter="{{ $key }}" aria-pressed="false"><span dir="ltr">{{ $filter['label'] }}</span> <sup>{{ $filter['count'] }}</sup></button>
                @endforeach
            </div>
            <p class="csx-index__status" data-csx-status aria-live="polite" data-tpl="{{ $isAr ? 'عرض :n من :t' : 'Showing :n of :t' }}"></p>
        @endif
        <ol class="csx-list" data-csx-list>
            @foreach($cases as $i => $case)
                <li class="csx-row" data-csx-row data-keys="{{ $case->keys }}" data-i="{{ $i }}">
                    <a href="{{ $case->url }}">
                        <span class="csx-row__n">{{ $case->n }}</span>
                        <span class="csx-row__thumb" aria-hidden="true">@include('frontend.case-study.partials.stage', ['path' => $case->image, 'alt' => '', 'amb' => false, 'initial' => $case->initial])</span>
                        <span class="csx-row__main">
                            <span class="csx-row__client"><bdi>{{ $case->client }}</bdi></span>
                            <span class="csx-row__title" dir="auto">{{ $case->title }}</span>
                        </span>
                        <span class="csx-row__tags">@foreach(array_slice($case->services, 0, 3) as $service)<span dir="ltr">{{ $service }}</span>@endforeach</span>
                        <span class="csx-row__period">@if($case->ongoing)<i aria-hidden="true"></i>@endif{{ $case->stamp }}</span>
                        <span class="csx-row__go" aria-hidden="true">↗</span>
                    </a>
                </li>
            @endforeach
        </ol>
        <div class="csx-peek" data-csx-peek aria-hidden="true">
            @foreach($cases as $i => $case)
                <div class="csx-peek__item" data-i="{{ $i }}">@include('frontend.case-study.partials.stage', ['path' => $case->image, 'alt' => '', 'initial' => $case->initial])</div>
            @endforeach
        </div>
    </section>

    {{-- ============ Clients: two counter-running marquees ============ --}}
    <section id="our-board" class="csx-clients" data-csx-clients aria-labelledby="csx-clients-title">
        <div class="csx-clients__head">
            <p class="csx-eyebrow"><i></i>{{ $isAr ? 'في صحبة رائعة' : 'IN GOOD COMPANY' }}</p>
            <h2 id="csx-clients-title">{{ $isAr ? 'عملاؤنا' : 'Our clients' }}</h2>
        </div>
        <div class="csx-clients__rows">
            @foreach($clientRows as $r => $row)
                <div class="csx-marquee {{ $r % 2 ? 'csx-marquee--rev' : '' }}">
                    <div class="csx-marquee__track">
                        @for($copy = 0; $copy < 2; $copy++)
                            <ul class="csx-marquee__set" @if($copy) aria-hidden="true" @endif>
                                @foreach($row as $client)
                                    <li class="csx-logo"><img src="{{ $client->client_image_url }}" alt="{{ $copy ? '' : ($isAr ? $client->alt_image_ar : $client->alt_image_en) }}" width="230" height="120" loading="lazy" decoding="async"></li>
                                @endforeach
                            </ul>
                        @endfor
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
