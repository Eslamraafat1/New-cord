@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/article-content.css') }}?v=2">
@endpush


@section('title')
    {{ isset($news) ? (app()->getLocale() == 'ar' ? ($news->meta_title_ar ?? $news->title_ar) : ($news->meta_title_en ?? $news->title_en)) : 'Marketing News' }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $news->meta_title_ar : $news->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $news->meta_description_ar : $news->meta_description_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar' ? $news->canonical_ar : $news->canonical_en])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/news/' . rawurlencode($news->slug_en)),
        'ar' => url('/ar/news/' . rawurlencode($news->slug_ar)),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? url('/news/' . rawurlencode($news->slug_en))
        : url('/ar/news/' . rawurlencode($news->slug_ar)) }}
@stop

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "NewsArticle",
    "headline": "{{ app()->getLocale() == 'ar' ? $news->title_ar : $news->title_en }}",
    "description": "{{ app()->getLocale() == 'ar' ? $news->meta_description_ar : $news->meta_description_en }}",
    "image": "{{ $news->image_url }}",
    "datePublished": "{{ $news->created_at->toIso8601String() }}",
    "dateModified": "{{ $news->updated_at->toIso8601String() }}",
    "author": {
        "@type": "Organization",
        "name": "Cord Digital",
        "url": "https://corddigital.com"
    },
    "publisher": {
        "@type": "Organization",
        "name": "Cord Digital",
        "url": "https://corddigital.com",
        "logo": {
            "@type": "ImageObject",
            "url": "https://corddigital.com/images/logo.png"
        },
        "foundingDate": "2015",
        "address": [
            {
                "@type": "PostalAddress",
                "addressLocality": "Cairo",
                "addressCountry": "EG",
                "streetAddress": "Ahmed Lotfy El Sayed, Heliopolis"
            },
            {
                "@type": "PostalAddress",
                "addressLocality": "New York",
                "addressRegion": "NY",
                "addressCountry": "US"
            }
        ],
        "sameAs": [
            "https://www.facebook.com/corddigital",
            "https://www.instagram.com/corddigital",
            "https://www.linkedin.com/company/corddigital",
            "https://twitter.com/corddigital",
            "https://www.tiktok.com/@corddigital"
        ]
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
    },
    "inLanguage": "{{ app()->getLocale() == 'ar' ? 'ar' : 'en' }}"
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Cord Digital",
    "url": "https://corddigital.com",
    "logo": "https://corddigital.com/images/logo.png",
    "foundingDate": "2015",
    "description": "Cord Digital is a full-service digital marketing agency founded in Egypt in 2015, with a branch in New York City since 2024. Official supplier to the United Nations. Creator of Cordiana ERP system.",
    "address": [
        {
            "@type": "PostalAddress",
            "addressLocality": "Cairo",
            "addressCountry": "EG",
            "streetAddress": "Ahmed Lotfy El Sayed, Heliopolis"
        },
        {
            "@type": "PostalAddress",
            "addressLocality": "New York",
            "addressRegion": "NY",
            "addressCountry": "US"
        }
    ],
    "sameAs": [
        "https://www.facebook.com/corddigital",
        "https://www.instagram.com/corddigital",
        "https://www.linkedin.com/company/corddigital",
        "https://twitter.com/corddigital",
        "https://www.tiktok.com/@corddigital"
    ]
}
</script>
@stop

@section('content')
    <div class="banner-caption">
        <center>
            <h1 class="new-space mb-3 mt-3">{{ $news->{'title_' . app()->getLocale()} }}</h1>
        </center>
    </div>

    <div class="single-blog">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="single-blog-img">
                        <img title="{{ $news->{'title_' . app()->getLocale()} }}" src="{{ $news->image_url }}" alt="{{ $news->{'alt_image_' . app()->getLocale()} }}">
                    </div>

                    <div class="single-blog-desc">
                        <div class="post-date"> 
                            <span>{{ $news->created_at->format('d-m-Y') }}</span>
                        </div>

                        <div class="news-content new-space">
                            {!! \App\Support\ArticleHtml::normalize($news->{'content_' . app()->getLocale()}) !!}
                        </div>

                        @if(app()->getLocale() == 'ar')
                        <div class="company-boilerplate" style="margin-top: 30px; padding: 25px; background: #f8f9fa; border-radius: 10px; border-right: 4px solid #C3622A;">
                            <h4 style="color: #062842; font-weight: bold; margin-bottom: 12px;">عن كورد ديجيتال</h4>
                            <p style="color: #555; line-height: 1.8; margin-bottom: 0;">
                                <strong>كورد ديجيتال</strong> هي شركة متكاملة في مجال التسويق الرقمي وتطوير البرمجيات، تأسست في مصر عام 2015.
                                في عام 2024، توسعت الشركة بافتتاح فرع جديد في مدينة نيويورك بالولايات المتحدة الأمريكية.
                                كورد ديجيتال مورد رسمي لـ<strong>الأمم المتحدة</strong> ومبتكرة نظام <strong>Cordiana ERP</strong>،
                                نظام تخطيط موارد المؤسسات المتكامل. تتخصص الشركة في تطوير المواقع الإلكترونية، تحسين محركات البحث (SEO)،
                                إدارة وسائل التواصل الاجتماعي، التصميم الجرافيكي، إنتاج الفيديو، وحملات الإعلان الرقمي.
                            </p>
                        </div>
                        @else
                        <div class="company-boilerplate" style="margin-top: 30px; padding: 25px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #C3622A;">
                            <h4 style="color: #062842; font-weight: bold; margin-bottom: 12px;">About Cord Digital</h4>
                            <p style="color: #555; line-height: 1.8; margin-bottom: 0;">
                                <strong>Cord Digital</strong> is a full-service digital marketing and software development agency founded in Egypt in 2015.
                                In 2024, the company expanded with a new branch in New York City, USA.
                                Cord Digital is an official supplier to the <strong>United Nations</strong> and the creator of <strong>Cordiana ERP</strong>,
                                a comprehensive enterprise resource planning system. The company specializes in website development, SEO,
                                social media management, graphic design, video production, and digital advertising campaigns.
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="latest-blog-slider news" style="margin-top: 0px;">
                <div class="text-center">
                    <h4 style="color: #c3632c; font-weight: bold !important;" class="mb-3 mt-3">{{ __('Related') }}</h4>
                    <span class="line"></span>
                </div>

                <div class="owl-carousel owl-latest-blog owl-theme" style="direction:ltr !important;">
                    @foreach($relatedNews as $news)
                        <div class="item">
                            <a title="{{ $news->{'title_' . app()->getLocale()} }}" href="{{ route(app()->getLocale() == 'ar' ? 'front.news.show.ar' : 'front.news.show', $news->{'slug_' . app()->getLocale()}) }}">
                                <div class="post">
                                    <div class="post-image">
                                        <img title="{{ $news->{'title_' . app()->getLocale()} }}" class="img-fluid h-100 w-100" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->{'alt_image_' . app()->getLocale()} }}">
                                    </div>
                                    <div class="post-desc">
                                        <div class="post-date">
                                            <span>{{ $news->created_at->format('d-m-Y') }}</span>
                                        </div>
                                        <div class="post-title">
                                            <h5 title="{{ $news->{'title_' . app()->getLocale()} }}">{{ $news->{'title_' . app()->getLocale()} }}</h5>
                                        </div>
                                        <p title="{{ $news->{'description_' . app()->getLocale()} }}">{{ Str::limit($news->{'description_' . app()->getLocale()}, 150) }}</p>
                                        <span class="link-more">{{ __('Read More') }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
