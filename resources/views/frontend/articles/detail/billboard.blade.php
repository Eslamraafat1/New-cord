{{-- Google Ads: a search turns into a sponsored result, then into a lit billboard. --}}
@php $sponsored = $ar ? 'إعلان ممول' : 'Sponsored'; @endphp
<section class="pd-hero pd-ads" data-pd-hero>
    <div class="pd-ads__ticker" aria-hidden="true">
        <div class="pd-ads__ticker-track">
            @for($i = 0; $i < 6; $i++)<span>{{ $sponsored }}</span><b>{{ $brand }}</b>@endfor
        </div>
    </div>
    <div class="pd-shell pd-ads__inner">
        @include('frontend.articles.detail._crumbs')
        <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>

        <div class="pd-search" data-pd-rv aria-hidden="true">
            <i class="fas fa-search"></i>
            <span class="pd-search__q" data-pd-type="{{ $brand }}">{{ $brand }}</span><i class="pd-search__caret"></i>
            <span class="pd-search__go"><i class="fas fa-arrow-right"></i></span>
        </div>

        <div class="pd-serp">
            <article class="pd-ad">
                <div class="pd-ad__top">
                    <span class="pd-ad__label">{{ $sponsored }}</span>
                    <span class="pd-ad__site">
                        <i aria-hidden="true">C</i>
                        <span><b>Cord Digital</b><small dir="ltr">corddigital.com › portfolio › {{ optional($cat)->slug_en }}</small></span>
                    </span>
                </div>
                @include('frontend.articles.detail._title', ['titleClass' => 'pd-ad__title'])
                @if($snippet)
                    <p class="pd-ad__desc">{{ $snippet }}</p>
                @endif
                <nav class="pd-ad__links" aria-label="{{ $ar ? 'روابط سريعة' : 'Quick links' }}">
                    @if($image)<a href="#pd-board">{{ $ar ? 'التصميم الإعلاني' : 'The creative' }}</a>@endif
                    @if($hasStory)<a href="#pd-story">{{ $ar ? 'ملخص الحملة' : 'Campaign brief' }}</a>@endif
                    <a href="#contact">{{ $ar ? 'ابدأ حملتك' : 'Start your campaign' }}</a>
                </nav>
            </article>
            <div class="pd-serp__ghost" aria-hidden="true">
                @for($i = 0; $i < 3; $i++)<div><i></i><i></i><i></i></div>@endfor
            </div>
        </div>
        @include('frontend.articles.detail._meta', ['metaClass' => 'pd-meta--dark'])
    </div>
</section>

@if($image)
    <section class="pd-board" id="pd-board" data-pd-board aria-label="{{ $ar ? 'التصميم الإعلاني' : 'The creative' }}">
        <div class="pd-board__stars" aria-hidden="true"></div>
        <div class="pd-board__rig" data-pd-board-rig>
            <div class="pd-board__lamps" aria-hidden="true"><i></i><i></i><i></i></div>
            <figure class="pd-board__face">
                <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async" data-pd-zoom>
                <span class="pd-board__glare" aria-hidden="true"></span>
            </figure>
            <div class="pd-board__legs" aria-hidden="true"><i></i><i></i></div>
        </div>
        <p class="pd-board__caption"><span>{{ $brand }}</span><span>{{ $catName }}</span><span>{{ $date->format('Y') }}</span></p>
    </section>
@endif

@if($hasStory)
    <section class="pd-story pd-story--ads" id="pd-story">
        <div class="pd-shell pd-story__grid">
            <aside class="pd-story__aside">
                <span class="pd-kicker">{{ $ar ? 'ملخص الحملة' : 'Campaign brief' }}</span>
                <p class="pd-story__h">{{ $service ?: $catName }}</p>
                @include('frontend.articles.detail._share')
            </aside>
            <div class="pd-story__main">
                @include('frontend.articles.detail._prose')
            </div>
        </div>
    </section>
@else
    <div class="pd-shell pd-sharebar">@include('frontend.articles.detail._share')</div>
@endif
