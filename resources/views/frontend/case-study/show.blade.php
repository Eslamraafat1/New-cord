@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? ($caseStudy->meta_title_ar ?? $caseStudy->title_ar) : ($caseStudy->meta_title_en ?? $caseStudy->title_en) }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? ($caseStudy->meta_title_ar ?? $caseStudy->title_ar) : ($caseStudy->meta_title_en ?? $caseStudy->title_en) }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? ($caseStudy->meta_description_ar ?? $caseStudy->description_ar) : ($caseStudy->meta_description_en ?? $caseStudy->description_en) }}">
@stop

@section('og_type', 'article')
@section('og_image', $caseStudy->header_image ? asset('storage/' . $caseStudy->header_image) : '')

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/case-study/' . rawurlencode($caseStudy->slug_en)),
        'ar' => url('/ar/case-study/' . rawurlencode($caseStudy->slug_ar)),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? url('/case-study/' . rawurlencode($caseStudy->slug_en))
        : url('/ar/case-study/' . rawurlencode($caseStudy->slug_ar)) }}
@stop

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "{{ app()->getLocale() == 'ar' ? $caseStudy->title_ar : $caseStudy->title_en }}",
    "description": "{{ app()->getLocale() == 'ar' ? ($caseStudy->meta_description_ar ?? '') : ($caseStudy->meta_description_en ?? '') }}",
    @if($caseStudy->header_image)
    "image": "{{ asset('storage/' . $caseStudy->header_image) }}",
    @endif
    "datePublished": "{{ $caseStudy->publish_date }}",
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
        }
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
    }
}
</script>
@stop

@push('styles')
<style>
    .cs-hero { background: linear-gradient(135deg, #062842 0%, #0a3d63 100%); padding: 60px 0 40px; color: #fff; }
    .rtl-page { direction: rtl; text-align: right; }
    .rtl-page .cs-content h3 { border-left: none; border-right: 4px solid #C3622A; padding-left: 0; padding-right: 15px; }
    .rtl-page .cs-content ul { padding-left: 0; padding-right: 20px; }
    .rtl-page .cs-hero { text-align: right; }
    .rtl-page .cs-services-list { justify-content: flex-start; }
    .rtl-page .company-boilerplate { border-left: none !important; border-right: 4px solid #C3622A !important; }
    .rtl-page .cs-sidebar { text-align: right; }
    .rtl-page .cs-related { text-align: right; }
    .cs-client-badge { display: inline-block; background: #C3622A; color: #fff; padding: 5px 18px; border-radius: 25px; font-size: 14px; margin-bottom: 15px; }
    .cs-services-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 20px 0; }
    .cs-service-tag { background: rgba(255,255,255,0.15); color: #fff; padding: 4px 14px; border-radius: 20px; font-size: 13px; }
    .cs-content { padding: 40px 0; }
    .cs-content h2, .cs-content h3 { color: #062842; margin-top: 30px; margin-bottom: 15px; }
    .cs-content h2 { font-size: 28px; font-weight: bold; }
    .cs-content h3 { font-size: 22px; font-weight: bold; border-left: 4px solid #C3622A; padding-left: 15px; }
    .cs-content ul { padding-left: 20px; }
    .cs-content li { margin-bottom: 8px; color: #555; line-height: 1.7; }
    .cs-content p { color: #555; line-height: 1.8; margin-bottom: 15px; }
    .cs-sidebar { background: #f8f9fa; border-radius: 12px; padding: 25px; position: sticky; top: 20px; }
    .cs-sidebar h4 { color: #062842; font-weight: bold; font-size: 18px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #C3622A; }
    .cs-sidebar-item { margin-bottom: 12px; }
    .cs-sidebar-label { font-size: 12px; color: #999; text-transform: uppercase; margin-bottom: 2px; }
    .cs-sidebar-value { font-size: 14px; color: #333; font-weight: 500; }
    .cs-related { background: #f8f9fa; padding: 50px 0; margin-top: 40px; }
    .multi-slider-box { width: 100%; max-width: 1100px; overflow: hidden; margin: 30px auto; }
    .multi-slider-track { display: flex; gap: 20px; transition: transform 0.6s ease; }
    .multi-slider-item { min-width: calc(100% / 3); height: 260px; border-radius: 14px; overflow: hidden; }
    .multi-slider-item img { width: 100%; height: 100%; object-fit: cover; cursor: pointer; }
    @media (max-width:900px) { .multi-slider-item { min-width: calc(100%/2); height:220px; } }
    @media (max-width:600px) {
        .multi-slider-item { min-width:100%; height:200px; }
        .cs-content h3 { font-size: 18px; }
    }
    .image-lightbox { display:none; position:fixed; z-index:99999; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); }
    .image-lightbox img { display:block; margin:auto; max-width:90%; max-height:90%; margin-top:5%; border-radius:12px; }
    .lightbox-close { position:absolute; top:20px; right:35px; font-size:40px; color:#fff; cursor:pointer; }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    @if(app()->getLocale() == 'ar')<div class="rtl-page">@endif
    <div class="cs-hero">
        <div class="container">
            @if($caseStudy->client_name_en)
                <span class="cs-client-badge">
                    {{ app()->getLocale() == 'ar' ? $caseStudy->client_name_ar : $caseStudy->client_name_en }}
                </span>
            @endif
            <h1 class="new-space" style="font-size: 32px; font-weight: bold; margin-bottom: 15px;">
                {{ app()->getLocale() == 'ar' ? $caseStudy->title_ar : $caseStudy->title_en }}
            </h1>
            <p style="font-size: 16px; opacity: 0.85; max-width: 700px; line-height: 1.6;">
                {{ app()->getLocale() == 'ar' ? $caseStudy->description_ar : $caseStudy->description_en }}
            </p>
            @if($caseStudy->services_provided)
                <div class="cs-services-list">
                    @foreach(explode(',', $caseStudy->services_provided) as $service)
                        <span class="cs-service-tag">{{ trim($service) }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Main Content -->
    <div class="cs-content">
        <div class="container">
            <div class="row">
                <!-- Content Column -->
                <div class="col-lg-8 col-md-12">
                    @if($caseStudy->header_image)
                        <img src="{{ asset('storage/' . $caseStudy->header_image) }}"
                             class="img-fluid w-100"
                             style="border-radius: 12px; margin-bottom: 30px;"
                             alt="{{ app()->getLocale() == 'ar' ? $caseStudy->title_ar : $caseStudy->title_en }}">
                    @endif

                    <div class="cs-article-content">
                        {!! app()->getLocale() == 'ar' ? $caseStudy->content_ar : $caseStudy->content_en !!}
                    </div>

                    <!-- Image Slider -->
                    @if($caseStudy->images && $caseStudy->images->count() > 0)
                        <div class="multi-slider-box mt-4">
                            <h3 style="border-left: 4px solid #C3622A; padding-left: 15px; color: #062842;">
                                {{ app()->getLocale() == 'ar' ? 'معرض الصور' : 'Gallery' }}
                            </h3>
                            <div class="multi-slider-track" id="sliderTrack">
                                @foreach($caseStudy->images as $image)
                                    <div class="multi-slider-item">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" class="lightbox-img"
                                             alt="{{ app()->getLocale() == 'ar' ? $caseStudy->title_ar : $caseStudy->title_en }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Videos -->
                    @if($caseStudy->youtube_link || $caseStudy->tiktok_link)
                        <div class="row mt-4">
                            @if($caseStudy->youtube_link)
                                <div class="col-md-6 mb-3">
                                    <iframe width="100%" height="315" src="{{ $caseStudy->youtube_link }}"
                                      title="YouTube video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 12px;"></iframe>
                                </div>
                            @endif
                            @if($caseStudy->tiktok_link)
                                <div class="col-md-6 mb-3">
                                    <blockquote class="tiktok-embed" cite="{{ $caseStudy->tiktok_link }}" style="max-width: 605px;min-width: 325px;">
                                        <section></section>
                                    </blockquote>
                                    <script async src="https://www.tiktok.com/embed.js"></script>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Company Boilerplate -->
                    @if(app()->getLocale() == 'ar')
                        <div class="company-boilerplate" style="margin-top: 30px; padding: 25px; background: #f8f9fa; border-radius: 10px; border-right: 4px solid #C3622A;">
                            <h4 style="color: #062842; font-weight: bold; margin-bottom: 12px;">عن كورد ديجيتال</h4>
                            <p style="color: #555; line-height: 1.8; margin-bottom: 0;">
                                <strong>كورد ديجيتال</strong> هي شركة متكاملة في مجال التسويق الرقمي وتطوير البرمجيات، تأسست في مصر عام 2015.
                                في عام 2024، توسعت الشركة بافتتاح فرع جديد في مدينة نيويورك بالولايات المتحدة الأمريكية.
                                كورد ديجيتال مورد رسمي لـ<strong>الأمم المتحدة</strong> ومبتكرة نظام <strong>Cordiana ERP</strong>.
                            </p>
                            @include('frontend.case-study.partials.about-services')
                        </div>
                    @else
                        <div class="company-boilerplate" style="margin-top: 30px; padding: 25px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #C3622A;">
                            <h4 style="color: #062842; font-weight: bold; margin-bottom: 12px;">About Cord Digital</h4>
                            <p style="color: #555; line-height: 1.8; margin-bottom: 0;">
                                <strong>Cord Digital</strong> is a full-service digital marketing and software development agency founded in Egypt in 2015.
                                In 2024, the company expanded with a new branch in New York City, USA.
                                Cord Digital is an official supplier to the <strong>United Nations</strong> and the creator of <strong>Cordiana ERP</strong>.
                            </p>
                            @include('frontend.case-study.partials.about-services')
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 col-md-12 mt-4 mt-lg-0">
                    <div class="cs-sidebar">
                        <h4>{{ app()->getLocale() == 'ar' ? 'تفاصيل المشروع' : 'Project Details' }}</h4>

                        @if($caseStudy->client_name_en)
                            <div class="cs-sidebar-item">
                                <div class="cs-sidebar-label">{{ app()->getLocale() == 'ar' ? 'العميل' : 'Client' }}</div>
                                <div class="cs-sidebar-value">{{ app()->getLocale() == 'ar' ? $caseStudy->client_name_ar : $caseStudy->client_name_en }}</div>
                            </div>
                        @endif

                        @if($caseStudy->services_provided)
                            <div class="cs-sidebar-item">
                                <div class="cs-sidebar-label">{{ app()->getLocale() == 'ar' ? 'الخدمات' : 'Services' }}</div>
                                <div class="cs-sidebar-value">
                                    @foreach(explode(',', $caseStudy->services_provided) as $service)
                                        <span style="display: inline-block; background: #e8e8e8; padding: 3px 10px; border-radius: 4px; font-size: 12px; margin: 2px 0;">{{ trim($service) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif



                        
                        @if($caseStudy->start_date)
                            <div class="cs-sidebar-item">
                                <div class="cs-sidebar-label">{{ app()->getLocale() == 'ar' ? 'الفترة' : 'Duration' }}</div>
                                <div class="cs-sidebar-value">
                                    @php
                                        $sd = \Carbon\Carbon::parse($caseStudy->start_date);
                                    @endphp
                                    {{ app()->getLocale() == 'ar' ? $sd->translatedFormat('d F Y') : $sd->format('d M Y') }}
                                    -
                                    @if($caseStudy->is_ongoing)
                                        {{ app()->getLocale() == 'ar' ? 'مستمر' : 'Present' }}
                                    @elseif($caseStudy->end_date)
                                        @php $ed = \Carbon\Carbon::parse($caseStudy->end_date); @endphp
                                        {{ app()->getLocale() == 'ar' ? $ed->translatedFormat('d F Y') : $ed->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($caseStudy->project_url)
                            <div class="cs-sidebar-item">
                                <div class="cs-sidebar-label">{{ app()->getLocale() == 'ar' ? 'الموقع' : 'Website' }}</div>
                                <div class="cs-sidebar-value">
                                    <a href="{{ $caseStudy->project_url }}" target="_blank" rel="noopener" style="color: #C3622A;">
                                        {{ app()->getLocale() == 'ar' ? 'زيارة الموقع' : 'Visit Website' }} <i class="fas fa-external-link-alt" style="font-size: 11px;"></i>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Case Studies -->
    @if($relatedStudies->count() > 0)
        <div class="cs-related">
            <div class="container">
                <div class="text-center mb-4">
                    <h3 style="color: #062842; font-weight: bold;">{{ app()->getLocale() == 'ar' ? 'دراسات حالة أخرى' : 'More Case Studies' }}</h3>
                    <span class="line"></span>
                </div>
                <div class="row">
                    @foreach($relatedStudies as $related)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ app()->getLocale() == 'ar' ? url('ar/case-study/' . $related->slug_ar) : url('case-study/' . $related->slug_en) }}" style="text-decoration: none;">
                                <div class="post" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); background: #fff;">
                                    @if($related->header_image)
                                        <div style="height: 180px; overflow: hidden; background: #062842;">
                                            <img src="{{ asset('storage/' . $related->header_image) }}"
                                                 class="img-fluid w-100 h-100"
                                                 style="object-fit: contain;"
                                                 alt="{{ app()->getLocale() == 'ar' ? $related->title_ar : $related->title_en }}">
                                        </div>
                                    @endif
                                    <div style="padding: 20px;">
                                        @if($related->client_name_en)
                                            <span style="display: inline-block; background: #C3622A; color: #fff; padding: 2px 10px; border-radius: 15px; font-size: 11px; margin-bottom: 8px;">
                                                {{ app()->getLocale() == 'ar' ? $related->client_name_ar : $related->client_name_en }}
                                            </span>
                                        @endif
                                        <h5 style="color: #062842; font-weight: bold; font-size: 15px;">
                                            {{ app()->getLocale() == 'ar' ? $related->title_ar : $related->title_en }}
                                        </h5>
                                        <span style="color: #C3622A; font-size: 13px;">{{ app()->getLocale() == 'ar' ? 'اقرأ المزيد →' : 'Read More →' }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    @if(app()->getLocale() == 'ar')</div>@endif
@endsection

@push('js')
@if($caseStudy->images && $caseStudy->images->count() > 0)
<script>
    const track = document.getElementById("sliderTrack");
    if (track) {
        let index = 0;
        function getItemsPerView() {
            if (window.innerWidth <= 600) return 1;
            if (window.innerWidth <= 900) return 2;
            return 3;
        }
        function slideNext() {
            const items = document.querySelectorAll(".multi-slider-item");
            const itemsPerView = getItemsPerView();
            if (items.length <= itemsPerView) return;
            index++;
            if (index > items.length - itemsPerView) index = 0;
            const itemWidth = items[0].offsetWidth + 20;
            track.style.transform = `translateX(-${index * itemWidth}px)`;
        }
        setInterval(slideNext, 2500);
        window.addEventListener("resize", () => { index = 0; track.style.transform = "translateX(0)"; });
    }
</script>

<div id="imageLightbox" class="image-lightbox">
    <span class="lightbox-close">&times;</span>
    <img class="lightbox-content" id="lightboxImg">
</div>
<script>
    const lightbox = document.getElementById("imageLightbox");
    const lightboxImg = document.getElementById("lightboxImg");
    const closeBtn = document.querySelector(".lightbox-close");
    document.querySelectorAll(".lightbox-img").forEach(img => {
        img.addEventListener("click", function() { lightbox.style.display = "block"; lightboxImg.src = this.src; });
    });
    if (closeBtn) closeBtn.onclick = () => { lightbox.style.display = "none"; };
    if (lightbox) lightbox.onclick = (e) => { if(e.target === lightbox) lightbox.style.display = "none"; };
</script>
@endif
@endpush