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
    <section class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'القيادة' : 'LEADERSHIP' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'الإدارة العليا' : 'Top Management' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'العقول والخبرات التي تقود الإبداع والنمو في كورد ديجيتال.' : 'The minds and strategic leaders guiding Cord Digital across Cairo and New York.' }}</p>
        </div>
    </section>

    <section id="our-board" class="leaders-stage" data-leaders data-polish="team">
        <div class="leaders-head">
            <span class="leaders-head__eyebrow"><i></i>{{ app()->getLocale() == 'ar' ? 'الفريق القيادي' : 'THE PEOPLE BEHIND CORD' }}</span>
            <span class="leaders-head__count">{{ str_pad(count($partners), 2, '0', STR_PAD_LEFT) }} {{ app()->getLocale() == 'ar' ? 'قادة' : 'LEADERS' }}</span>
        </div>
        <ol class="leaders-index">
            @foreach($partners as $partner)
                @php
                    $leaderName = app()->getLocale() == 'ar' ? $partner->name_ar : $partner->name_en;
                    $leaderRole = app()->getLocale() == 'ar' ? $partner->position_ar : $partner->position_en;
                    $leaderSub = app()->getLocale() == 'ar' ? $partner->slug_ar : $partner->slug_en;
                @endphp
                <li class="leader" data-photo="{{ $partner->partner_image }}">
                    <button type="button" class="leader__row" aria-expanded="false" aria-controls="leader-{{ $partner->id }}">
                        <span class="leader__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="leader__name">{{ $leaderName }}</span>
                        <span class="leader__role">{{ $leaderRole }}</span>
                        <span class="leader__plus" aria-hidden="true"></span>
                    </button>
                    <div class="leader__panel" id="leader-{{ $partner->id }}" role="region">
                        <div class="leader__panel-inner">
                            <img class="leader__photo" src="{{ $partner->partner_image }}" alt="{{ app()->getLocale() == 'ar' ? $partner->alt_text_ar : $partner->alt_text_en }}" loading="lazy">
                            <div class="leader__bio">
                                {{-- dir=auto: some Arabic fields hold English text; keeps its punctuation at the right end --}}
                                @if(!empty($leaderSub))<span class="leader__sub" dir="auto">{{ $leaderSub }}</span>@endif
                                <p dir="auto">{{ app()->getLocale() == 'ar' ? $partner->content_ar : $partner->content_en }}</p>
                                @if(!empty($partner->linkedin_url))
                                    <a class="leader__link" href="{{ $partner->linkedin_url }}" rel="nofollow" target="_blank"><i class="fab fa-linkedin-in" aria-hidden="true"></i> LinkedIn <span aria-hidden="true">↗</span></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
@endsection
