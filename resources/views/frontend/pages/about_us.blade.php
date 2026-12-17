@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? ($settings['about_meta_ar']['ar'] ?? 'About Company') : ($settings['about_meta_en']['en'] ?? 'About Company') }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['about_meta_ar']['ar'] ?? 'Default About Meta Title (AR)') : ($settings['about_meta_en']['en'] ?? 'Default About Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['about_meta_desc_ar']['ar'] ?? 'Default About Meta description (AR)') : ($settings['about_meta_desc_en']['en'] ?? 'Default About Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['Aboutkey_ar']['ar'] ?? 'Default Home key (AR)') : ($settings['Aboutkey_en']['en'] ?? 'Default Home key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@section('content')
    @php
        $locale = app()->getLocale();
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
    @endphp

    <!-- 1. Editorial Hero -->
    <section class="editorial-hero about-hero">
        <div class="editorial-hero__inner about-hero__grid">
            <div class="about-hero__copy">
                <span class="editorial-hero__eyebrow"><i></i> {{ $locale === 'ar' ? 'منذ ٢٠١٥ · القاهرة ونيويورك' : 'EST. 2015 · CAIRO & NEW YORK' }}</span>
                <h1>{{ $locale === 'ar' ? 'عن كورد ديجيتال' : 'Company' }}</h1>
                <p class="about-hero__lead">Cord Digital — {!! $inline($settings['we-beileve'][$locale] ?? '-') !!}</p>
            </div>

            @if(!empty($settings['about_image']))
                <div class="about-hero__visual" data-tilt-card>
                    <div class="about-hero__card-back" aria-hidden="true"></div>
                    <div class="about-hero__card-front">
                        <img src="{{ asset($settings['about_image']) }}" alt="CORD Digital is the Way to Communicate & Globalize">
                        <div class="about-hero__badge">
                            <span>CD</span>
                            <small>EST. 2015</small>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- 2. Interactive Expanding Accordion Deck (Overview 01 / 02 / 03) -->
    @if(count($overviews))
    <section class="about-overview-stage section-stage" id="overview">
        <div class="about-stage-inner">
            <header class="section-heading section-heading--split">
                <div>
                    <span class="eyebrow"><i></i> {{ $locale === 'ar' ? 'من نحن · مرر أو اضغط للتوسيع' : 'Who we are · Hover or click to expand' }}</span>
                    <h2>{{ $locale === 'ar' ? 'نظرة عامة' : 'Overview' }}</h2>
                </div>
            </header>

            <div class="creative-accordion-deck" data-accordion-deck>
                @foreach($overviews as $idx => $overviewHtml)
                    <article class="deck-panel {{ $idx === 0 ? 'is-active' : '' }}" tabindex="0" role="button" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                        <div class="deck-panel__spine">
                            <span class="deck-panel__num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="deck-panel__hint" aria-hidden="true">↗</span>
                        </div>
                        <div class="deck-panel__content">
                            <span class="deck-panel__tag">{{ $locale === 'ar' ? 'الركيزة ' . ($idx + 1) : 'PILLAR ' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="deck-panel__body">
                                {!! $clean($overviewHtml) !!}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 3. Sticky Split Kinetic Timeline (11 Marketing Trends) -->
    @if(count($trendItems))
    <section class="about-trends-stage section-stage">
        <div class="about-stage-inner about-trends-split">
            <div class="about-trends-sticky">
                <header class="section-heading">
                    <span class="eyebrow"><i></i> {{ $locale === 'ar' ? 'تحول السوق' : 'Market Shift' }}</span>
                    <h2>{{ $locale === 'ar' ? 'نؤمن بأن اتجاهات التسويق تغيرت من حيث:' : 'We believe that marketing trends have changed from:' }}</h2>
                </header>
                <div class="about-trends-counter" aria-live="polite">
                    <span class="about-trends-counter__current" data-trend-current>01</span>
                    <span class="about-trends-counter__sep">/</span>
                    <span class="about-trends-counter__total">{{ str_pad(count($trendItems), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="about-trends-timeline" id="text-list">
                @foreach($trendItems as $idx => $trendHtml)
                    <article class="about-trend-node spotlight-card" data-trend-index="{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}">
                        <span class="about-trend-node__dot" aria-hidden="true">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="about-trend-node__copy">{!! $clean($trendHtml) !!}</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4. Vision & Mission 3D Cards -->
    @if(count($visionList) || count($missionList))
    <section id="vision-mission-modern" class="vm-modern section-stage">
        <div class="about-stage-inner">
            <div class="vm-grid">
                @if(count($visionList))
                    <article class="vm-card spotlight-card" data-tilt-card>
                        <div class="vm-card__head">
                            <span class="vm-card__icon"><img src="https://corddigital.com/images/company-vision.png" alt="@lang('system.Vision')"></span>
                            <h3 class="vm-card__title">@lang('system.Vision')</h3>
                        </div>
                        <ul class="vm-list">
                            @foreach($visionList as $visionText)
                                <li>{!! $clean($visionText) !!}</li>
                            @endforeach
                        </ul>
                    </article>
                @endif

                @if(count($missionList))
                    <article class="vm-card spotlight-card" data-tilt-card>
                        <div class="vm-card__head">
                            <span class="vm-card__icon"><img src="https://corddigital.com/images/objective.png" alt="@lang('system.mission')"></span>
                            <h3 class="vm-card__title">@lang('system.mission')</h3>
                        </div>
                        <ul class="vm-list">
                            @foreach($missionList as $missionText)
                                <li>{!! $clean($missionText) !!}</li>
                            @endforeach
                        </ul>
                    </article>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- 5. FAQ Section -->
    @include('frontend.partials.faq-section')

    <!-- 6. Company Profile Download CTA -->
    <section class="about-profile-cta section-stage">
        <div class="about-profile-card">
            <div class="about-profile-card__copy">
                <span class="eyebrow"><i></i> {{ $locale === 'ar' ? 'الملف التعريفي' : 'Company Profile' }}</span>
                <h3>{{ $locale === 'ar' ? 'تعرّف على كورد ديجيتال بالتفصيل' : 'Explore the full Cord Digital deck' }}</h3>
            </div>
            @if($locale === 'ar')
                <a class="about-profile-btn magnetic-link" href="https://corddigital.com/assets/Cord Digital Profile (Ar) (2)new.pdf" download>
                    <span>تحميل ملف الشركة (PDF)</span>
                    <i aria-hidden="true">↗</i>
                </a>
            @else
                <a class="about-profile-btn magnetic-link" href="https://corddigital.com/assets/Cord Digital Profile (En) (1)new.pdf" download>
                    <span>Download Company Profile</span>
                    <i aria-hidden="true">↗</i>
                </a>
            @endif
        </div>
    </section>
@endsection
