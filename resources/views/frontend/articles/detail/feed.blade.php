{{-- Social media: the work plays as a phone story, then opens as a post. --}}
@php
    $tagBrand = preg_replace('/[^\p{L}\p{N}]+/u', '', $brand);
    $tagCat = preg_replace('/[^\p{L}\p{N}]+/u', '_', $catName);
@endphp
<section class="pd-hero pd-feed" data-pd-hero>
    <div class="pd-feed__glow" aria-hidden="true"></div>
    <div class="pd-shell pd-feed__grid">
        <div class="pd-feed__copy">
            @include('frontend.articles.detail._crumbs')
            <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>
            @include('frontend.articles.detail._title')
            @if($lead && $hasStory)
                <p class="pd-lede" data-pd-rv>{{ $lead }}</p>
            @endif
            <p class="pd-feed__tags" data-pd-rv>
                @if($tagBrand)<span>#{{ $tagBrand }}</span>@endif
                <span>#{{ $tagCat }}</span>
                <span>#{{ $ar ? 'كورد_ديجيتال' : 'CordDigital' }}</span>
            </p>
            @include('frontend.articles.detail._meta')
        </div>

        <div class="pd-feed__stage">
            <div class="pd-phone" data-pd-phone>
                <div class="pd-phone__screen">
                    <div class="pd-story__bars" aria-hidden="true"><i class="is-done"></i><i><b data-pd-story-bar></b></i><i></i></div>
                    <div class="pd-story__head" aria-hidden="true">
                        <span class="pd-avatar">{{ $initial }}</span>
                        <b>{{ $brand }}</b>
                        <small>{{ $date->translatedFormat('d M') }}</small>
                    </div>
                    @if($image)
                        <img class="pd-story__img" src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async" data-pd-pan>
                    @endif
                    <div class="pd-story__foot" aria-hidden="true">
                        <span>{{ $ar ? 'أرسل رسالة…' : 'Send message…' }}</span>
                        <i class="far fa-heart"></i>
                        <i class="far fa-paper-plane"></i>
                    </div>
                </div>
            </div>
            <div class="pd-feed__hearts" aria-hidden="true">
                @for($i = 0; $i < 7; $i++)<i style="--h:{{ $i }}"></i>@endfor
            </div>
            <span class="pd-feed__chip pd-feed__chip--a" aria-hidden="true"><i class="fas fa-heart"></i></span>
            <span class="pd-feed__chip pd-feed__chip--b" aria-hidden="true"><i class="fas fa-comment"></i></span>
        </div>
    </div>
</section>

<section class="pd-post" id="pd-story" aria-label="{{ $ar ? 'المنشور' : 'The post' }}">
    <div class="pd-shell">
        <article class="pd-post__card" data-pd-rv>
            {{-- The frame hugs the artwork; on wide screens it rides along the caption over a blurred glow of itself. --}}
            <figure class="pd-post__media" data-pd-like-area @if($image) style="--pd-post-bg: url('{{ $image }}')" @endif>
                <span class="pd-post__frame">
                    @if($image)
                        <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async">
                    @endif
                    <span class="pd-post__burst" aria-hidden="true"><i class="fas fa-heart"></i></span>
                    <span class="pd-post__hint">{{ $ar ? 'اضغط مرتين للإعجاب' : 'Double-tap to like' }}</span>
                </span>
            </figure>
            <div class="pd-post__side">
                <header class="pd-post__head">
                    <span class="pd-avatar">{{ $initial }}</span>
                    <div><b>{{ $brand }}</b><small>Cord Digital · {{ $catName }}</small></div>
                </header>
                <div class="pd-post__caption">
                    @if($hasStory)
                        @include('frontend.articles.detail._prose', ['proseClass' => 'pd-prose--caption'])
                    @elseif($lead)
                        <p class="pd-post__text">{{ $lead }}</p>
                    @else
                        <p class="pd-post__text">{{ $title }}</p>
                    @endif
                </div>
                <div class="pd-post__actions">
                    <button type="button" class="pd-like" data-pd-like aria-pressed="false" aria-label="{{ $ar ? 'أعجبني' : 'Like' }}"><i class="far fa-heart" aria-hidden="true"></i></button>
                    @include('frontend.articles.detail._share', ['shareClass' => 'pd-share--inline'])
                </div>
                <time class="pd-post__time" datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
            </div>
        </article>
    </div>
</section>
