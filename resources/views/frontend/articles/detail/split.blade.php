{{-- Outsourcing and any other discipline: an editorial split with a pinned image and a scroll-lit standfirst. --}}
@php
    $stampText = ($ar ? 'كورد ديجيتال' : 'CORD DIGITAL') . ' · ' . ($ar ? $catName : mb_strtoupper($catName)) . ' · ';
@endphp
<section class="pd-split" data-pd-hero>
    <div class="pd-split__media">
        <div class="pd-split__sticky" data-pd-split-media>
            @if($image)
                <img src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async" data-pd-zoom>
            @endif
            <svg class="pd-stamp" viewBox="0 0 200 200" aria-hidden="true" data-pd-stamp>
                <defs><path id="pd-stamp-path" d="M100,100 m-74,0 a74,74 0 1,1 148,0 a74,74 0 1,1 -148,0" /></defs>
                <circle cx="100" cy="100" r="96" />
                <text><textPath href="#pd-stamp-path">{{ $stampText }}{{ $stampText }}</textPath></text>
                <text x="100" y="114" text-anchor="middle" class="pd-stamp__mark">{{ $catIndex }}</text>
            </svg>
        </div>
    </div>

    <div class="pd-split__copy" id="pd-story">
        @include('frontend.articles.detail._crumbs')
        <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>
        @include('frontend.articles.detail._title')
        @include('frontend.articles.detail._meta', ['metaClass' => 'pd-meta--ink'])
        @if($lead)
            <p class="pd-split__lede" data-pd-lit>{!! $litWords($lead) !!}</p>
        @endif
        @include('frontend.articles.detail._prose', ['proseClass' => 'pd-prose--editorial'])
        @include('frontend.articles.detail._watch')
        @include('frontend.articles.detail._share')
    </div>
</section>
