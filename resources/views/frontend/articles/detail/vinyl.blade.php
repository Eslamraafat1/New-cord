{{-- Music production: a record sleeve, a spinning disc and a waveform that plays as you read. --}}
@php
    $sample = $videos[0] ?? null;
    $seed = crc32($article->slug_en) % 1000 / 100;
    $bars = [];
    for ($i = 0; $i < 64; $i++) {
        $bars[] = round(.22 + .78 * abs(sin($i * .61 + $seed) * cos($i * .17 + $seed * 1.7)), 2);
    }
@endphp
<section class="pd-hero pd-vinyl" data-pd-hero>
    <div class="pd-vinyl__rings" aria-hidden="true"></div>
    <div class="pd-shell pd-vinyl__grid">
        <div class="pd-record" data-pd-record>
            <div class="pd-record__disc" aria-hidden="true">
                <span class="pd-record__grooves"></span>
                <span class="pd-record__label"@if($image) style="background-image: url('{{ $image }}')"@endif><i></i></span>
            </div>
            <figure class="pd-record__sleeve">
                @if($image)
                    <img src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async">
                @endif
                <span class="pd-record__sticker"><small>{{ $ar ? 'إنتاج أصلي' : 'Original' }}</small>Cord Digital</span>
            </figure>
            <svg class="pd-record__arm" viewBox="0 0 120 260" aria-hidden="true">
                <circle cx="96" cy="24" r="18" />
                <circle cx="96" cy="24" r="7" class="pd-record__pin" />
                <path d="M96 24 L96 170 Q96 196 74 214 L58 228" />
                <rect x="40" y="220" width="30" height="16" rx="3" transform="rotate(-38 55 228)" />
            </svg>
        </div>

        <div class="pd-vinyl__copy">
            @include('frontend.articles.detail._crumbs')
            <span class="pd-kicker" data-pd-rv><b>A1</b>{{ $catName }}</span>
            @include('frontend.articles.detail._title')
            @if($lead)<p class="pd-lede" data-pd-rv>{{ $lead }}</p>@endif
            @if($sample)
                <button type="button" class="pd-play" data-pd-video="{{ $sample['id'] }}" data-pd-vertical="{{ $sample['vertical'] ? 1 : 0 }}" data-pd-title="{{ $sample['title'] ?: $title }}">
                    <span class="pd-play__icon" aria-hidden="true"></span>
                    <span>{{ $ar ? 'استمع إلى العيّنة' : 'Listen to the sample' }}</span>
                </button>
            @endif
            <div class="pd-wave" data-pd-wave aria-hidden="true">
                <div class="pd-wave__bars">@foreach($bars as $bar)<i style="--b:{{ $bar }}"></i>@endforeach</div>
                <div class="pd-wave__time"><span data-pd-wave-now>00:00</span><span>{{ sprintf('%02d:00', $minutes) }}</span></div>
            </div>
        </div>
    </div>
</section>

@if($hasStory)
    <section class="pd-story pd-story--vinyl" id="pd-story">
        <div class="pd-shell pd-story__grid">
            <aside class="pd-story__aside">
                <span class="pd-kicker">{{ $ar ? 'ملاحظات الإصدار' : 'Liner notes' }}</span>
                <p class="pd-story__h">{{ $brand }}</p>
                @include('frontend.articles.detail._share')
            </aside>
            <div class="pd-story__main">
                @include('frontend.articles.detail._prose', ['proseClass' => 'pd-prose--tracks'])
            </div>
        </div>
    </section>
@else
    <div class="pd-shell pd-sharebar">@include('frontend.articles.detail._share')</div>
@endif
