@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? $metaTitleAr : $metaTitleEn)
@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_team_meta_ar']['ar'] ?? 'Default About Meta Title (AR)') : ($settings['our_team_meta_en']['en'] ?? 'Default About Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_team_meta_desc_ar']['ar'] ?? 'Default About Meta description (AR)') : ($settings['our_team_meta_desc_en']['en'] ?? 'Default About Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['Teamkey_ar']['ar'] ?? 'Default Team key (AR)') : ($settings['Teamkey_en']['en'] ?? 'Default Team key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@section('content')
    <section class="editorial-hero">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'القيادة' : 'LEADERSHIP' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'الإدارة العليا' : 'Top Management' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'العقول والخبرات التي تقود الإبداع والنمو في كورد ديجيتال.' : 'The minds and strategic leaders guiding Cord Digital across Cairo and New York.' }}</p>
        </div>
    </section>

    <section id="our-board" class="board-stage section-stage">
        <div class="about-stage-inner">
            <div class="board-grid">
                @foreach($partners as $partner)
                    <article class="board-card spotlight-card" data-tilt-card>
                        <div class="board-card__media">
                            <img src="{{ $partner->partner_image }}" alt="{{ app()->getLocale() == 'ar' ? $partner->alt_text_ar : $partner->alt_text_en }}" loading="lazy">
                        </div>
                        <div class="board-card__body">
                            <span class="board-card__role">{{ app()->getLocale() == 'ar' ? $partner->position_ar : $partner->position_en }}</span>
                            <h2>{{ app()->getLocale() == 'ar' ? $partner->name_ar : $partner->name_en }}</h2>
                            @if(!empty($partner->slug_ar) || !empty($partner->slug_en))
                                <span class="board-card__sub">{{ app()->getLocale() == 'ar' ? $partner->slug_ar : $partner->slug_en }}</span>
                            @endif
                            <p>{{ app()->getLocale() == 'ar' ? $partner->content_ar : $partner->content_en }}</p>
                            @if(!empty($partner->linkedin_url))
                                <a class="board-card__link" href="{{ $partner->linkedin_url }}" rel="nofollow" target="_blank">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                    <span>LinkedIn</span>
                                    <span aria-hidden="true">↗</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
