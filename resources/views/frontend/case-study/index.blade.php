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

@section('content')
    <header class="editorial-hero editorial-hero--cases">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow">SELECTED WORK <i></i> {{ app()->getLocale() == 'ar' ? 'من شركائنا' : 'With our partners' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case Studies' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'قصص نجاح حقيقية مع عملائنا' : 'Real success stories with our clients' }}</p>
            <span class="editorial-hero__index">03 <b>/</b> SELECTED WORK</span>
        </div>
    </header>

    <section id="case-studies" class="case-gallery">
        <div class="case-gallery__intro"><span>{{ app()->getLocale() == 'ar' ? 'عمل مشترك، أثر ملموس' : 'Built together. Measured in impact.' }}</span><p>{{ app()->getLocale() == 'ar' ? 'استكشف مجموعة من تجارب عملائنا وشراكاتنا.' : 'A selection of the challenges, collaborations and outcomes behind our client work.' }}</p></div>
        <div class="case-gallery__grid">
            @foreach($caseStudies as $cs)
                <a class="case-feature-card" href="{{ app()->getLocale() == 'ar' ? url('ar/case-study/' . $cs->slug_ar) : url('case-study/' . $cs->slug_en) }}">
                    <div class="case-feature-card__image">
                        @if($cs->header_image)
                            <img loading="lazy" src="{{ asset('storage/' . $cs->header_image) }}" alt="{{ app()->getLocale() == 'ar' ? $cs->title_ar : $cs->title_en }}">
                        @else
                            <span class="case-feature-card__fallback"><i class="fas fa-chart-line" aria-hidden="true"></i>{{ app()->getLocale() == 'ar' ? 'دراسة حالة' : 'Case Study' }}</span>
                        @endif
                        <span class="case-feature-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="case-feature-card__open">↗</span>
                    </div>
                    <div class="case-feature-card__body">
                        @if($cs->client_name_en)<span class="case-feature-card__client">{{ app()->getLocale() == 'ar' ? $cs->client_name_ar : $cs->client_name_en }}</span>@endif
                        <h2>{{ app()->getLocale() == 'ar' ? $cs->title_ar : $cs->title_en }}</h2>
                        <p>{{ Str::limit(app()->getLocale() == 'ar' ? $cs->description_ar : $cs->description_en, 120) }}</p>
                        @if($cs->start_date)
                            <span class="case-feature-card__date">{{ \Carbon\Carbon::parse($cs->start_date)->format('d M Y') }} <i>—</i> @if($cs->is_ongoing){{ app()->getLocale() == 'ar' ? 'مستمر' : 'Present' }}@elseif($cs->end_date){{ \Carbon\Carbon::parse($cs->end_date)->format('d M Y') }}@endif</span>
                        @endif
                        @if($cs->services_provided)<span class="case-feature-card__services">@foreach(array_slice(explode(',', $cs->services_provided), 0, 3) as $service)<i>{{ trim($service) }}</i>@endforeach</span>@endif
                        <span class="case-feature-card__read">{{ app()->getLocale() == 'ar' ? 'اكتشف القصة' : 'Explore the story' }} <b>↗</b></span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="our-board" class="client-ribbon">
        <div class="client-ribbon__heading"><span>{{ app()->getLocale() == 'ar' ? 'في صحبة رائعة' : 'IN GOOD COMPANY' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'عملاؤنا' : 'Our clients' }}</h2></div>
        <div class="client-ribbon__grid">
            @foreach($clients as $client)
                <div class="client-ribbon__item"><img class="lazyload" loading="lazy" data-src="{{ $client->client_image_url }}" alt="{{ app()->getLocale() == 'ar' ? $client->alt_image_ar : $client->alt_image_en }}"></div>
            @endforeach
        </div>
    </section>
@endsection
