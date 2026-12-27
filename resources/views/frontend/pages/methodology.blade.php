@extends('frontend.layouts.master')

{{-- page_settings has no meta_title_* columns: fall back to a localized title instead of the long app name --}}
@section('title', app()->getLocale() == 'ar'
    ? (($pageSetting->meta_title_ar ?? null) ?: 'منهجيتنا | كورد ديجيتال')
    : (($pageSetting->meta_title_en ?? null) ?: 'Our Methodology | Cord Digital'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_methodology_meta_ar']['ar'] ?? 'Default methodology Meta Title (AR)') : ($settings['our_methodology_meta_en']['en'] ?? 'Default methodology Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_methodology_meta_desc_ar']['ar'] ?? 'Default methodology Meta description (AR)') : ($settings['our_methodology_meta_desc_en']['en'] ?? 'Default methodology Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['methodologykey_ar']['ar'] ?? 'Default methodology key (AR)') : ($settings['methodologykey_en']['en'] ?? 'Default methodology key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@section('content')

    <section class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'كيف نعمل' : 'HOW WE WORK' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'منهجيتنا' : 'Our Methodology' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'عملية واضحة ومُجرَّبة تحوّل أي فكرة طموحة إلى نتيجة ملموسة، خطوة بخطوة.' : 'A clear, battle-tested process that turns ambitious briefs into shipped, measurable work — step by step.' }}</p>
        </div>
    </section>

    <section class="method-stage section-stage">
        <div class="about-stage-inner">
            @foreach($methodologies as $index => $methodology)
                <article class="method">
                    <div class="method__visual">
                        <img src="{{ asset('storage/' . $methodology->image) }}" alt="{{ app()->getLocale() == 'ar' ? $methodology->alt_text_ar : $methodology->alt_text_en }}" loading="lazy">
                        <span class="method__index">{{ sprintf('%02d', $index + 1) }}</span>
                    </div>
                    <div class="method__body">
                        <h2>{{ app()->getLocale() == 'ar' ? $methodology->title_ar : $methodology->title_en }}</h2>
                        <div class="method__copy">{!! app()->getLocale() == 'ar' ? $methodology->description_ar : $methodology->description_en !!}</div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

@endsection
