{{-- SEO: an index-style editorial where the project's result climbs the page. --}}
<section class="pd-hero pd-seo" data-pd-hero>
    <div class="pd-seo__grid-bg" aria-hidden="true"></div>
    <div class="pd-shell pd-seo__inner">
        <div class="pd-seo__head">
            @include('frontend.articles.detail._crumbs')
            <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>
            @include('frontend.articles.detail._title')
            @if($lead && $hasStory)<p class="pd-lede pd-lede--ink" data-pd-rv>{{ $lead }}</p>@endif
            @include('frontend.articles.detail._meta', ['metaClass' => 'pd-meta--ink'])
        </div>

        <div class="pd-seo__serp" data-pd-climb aria-hidden="true">
            <div class="pd-seo__query"><i class="fas fa-search"></i><span>{{ $brand }}</span><em>{{ $catName }}</em></div>
            <div class="pd-seo__list" data-pd-climb-list>
                @for($i = 0; $i < 5; $i++)
                    <div class="pd-seo__row" data-pd-ghost><i></i><i></i><i></i></div>
                @endfor
                <div class="pd-seo__row pd-seo__row--you" data-pd-climber>
                    <span class="pd-seo__url"><i>{{ $initial }}</i><span dir="ltr">corddigital.com › portfolio</span></span>
                    <b>{{ $title }}</b>
                    <small>{{ \Illuminate\Support\Str::limit($snippet, 96) }}</small>
                </div>
            </div>
        </div>
    </div>
</section>

@if($image)
    <figure class="pd-seo__shot" data-pd-rv>
        <span class="pd-seo__shot-bar" aria-hidden="true"><i></i><i></i><i></i><em>{{ $ar ? 'لقطة من التقرير' : 'Report snapshot' }}</em></span>
        <button type="button" class="pd-seo__shot-img" data-pd-zoom-src="{{ $image }}" aria-label="{{ $ar ? 'تكبير الصورة' : 'Enlarge image' }}">
            <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async">
            <span class="pd-zoom-hint" aria-hidden="true"><i class="fas fa-expand"></i></span>
        </button>
    </figure>
@endif

<section class="pd-story pd-story--seo" id="pd-story">
    <div class="pd-shell pd-story__grid">
        <aside class="pd-story__aside">
            <div class="pd-rail" aria-hidden="true"><b data-pd-rail></b></div>
            <span class="pd-kicker">{{ $ar ? 'تفاصيل العمل' : 'The work' }}</span>
            @include('frontend.articles.detail._share')
        </aside>
        <div class="pd-story__main">
            @if($hasStory)
                @include('frontend.articles.detail._prose', ['proseClass' => 'pd-prose--index'])
            @elseif($lead)
                <p class="pd-lede pd-lede--ink pd-lede--solo">{{ $lead }}</p>
            @endif
        </div>
    </div>
</section>
