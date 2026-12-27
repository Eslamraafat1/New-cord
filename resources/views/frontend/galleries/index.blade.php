@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'معرض الصور' : 'Gallery')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'لقطات من أعمالنا وكواليس فريق كورد ديجيتال.' : 'Moments from our work and behind the scenes at Cord Digital.' }}">
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
@endpush

@section('content')
    @php($isAr = app()->getLocale() == 'ar')
    <section class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'من داخل الاستوديو' : 'INSIDE THE STUDIO' }}</span>
            <h1>{{ $isAr ? 'معرض الصور' : 'Gallery' }}</h1>
            <p>{{ $isAr ? 'لقطات من أعمالنا وكواليس فريق كورد ديجيتال.' : 'Moments from our work and behind the scenes at Cord Digital.' }}</p>
        </div>
    </section>

    <section class="gallery-stage section-stage reel" aria-label="{{ $isAr ? 'معرض الصور' : 'Gallery' }}">
        <div class="about-stage-inner">
            @if($galleries->count())
                <div class="reel__grid">
                    @foreach($galleries as $gallery)
                        <article class="reel__item">
                            <div class="reel__media">
                                <span class="reel__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <video src="{{ $gallery->galleryVideo }}" controls preload="metadata" playsinline></video>
                            </div>
                            @if($gallery->title)
                                <h2 class="reel__title">{{ $gallery->title }}</h2>
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="editorial-pagination">{{ $galleries->links() }}</div>
            @else
                <div class="polish-empty" role="status">
                    <span class="polish-empty__mark" aria-hidden="true"><svg viewBox="0 0 120 120" focusable="false"><rect x="20" y="30" width="80" height="60" rx="14" /><path d="M52 48 L72 60 L52 72 Z" /><path d="M20 44 H100" /></svg></span>
                    <p class="polish-empty__title">{{ $isAr ? 'لا توجد عناصر في المعرض حالياً.' : 'There are no gallery items yet.' }}</p>
                    <div class="polish-empty__actions">
                        <a class="polish-btn polish-btn--solid" href="{{ url($isAr ? '/ar/case-study' : '/case-study') }}"><span>{{ $isAr ? 'شاهد أعمالنا' : 'Explore our work' }}</span><i aria-hidden="true">↗</i></a>
                        <a class="polish-btn polish-btn--line" href="{{ url($isAr ? '/ar' : '/') }}"><span>{{ $isAr ? 'الصفحة الرئيسية' : 'Home' }}</span><i aria-hidden="true">↗</i></a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if($partners->count())
        <section class="board-stage section-stage gallery-partners crew" aria-labelledby="crew-title">
            <div class="about-stage-inner">
                <header class="crew__head">
                    <span class="polish-tag"><i></i>{{ $isAr ? 'القيادة' : 'LEADERSHIP' }}</span>
                    <h2 id="crew-title">{{ $isAr ? 'شركاؤنا' : 'Our Partners' }}</h2>
                    <a class="polish-link" href="{{ route($isAr ? 'front.partner.page.ar' : 'front.partner.page') }}"><span>{{ $isAr ? 'الإدارة العليا' : 'Top Management' }}</span><i aria-hidden="true">↗</i></a>
                </header>
                <div class="crew__grid">
                    @foreach($partners as $partner)
                        <article class="crew__card">
                            <div class="crew__media">
                                <img src="{{ $partner->partner_image }}" alt="{{ $isAr ? $partner->alt_text_ar : $partner->alt_text_en }}" loading="lazy" decoding="async">
                                <span class="crew__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="crew__body">
                                <span class="crew__role">{{ $isAr ? $partner->position_ar : $partner->position_en }}</span>
                                <h3 class="crew__name">{{ $isAr ? $partner->name_ar : $partner->name_en }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
