{{-- Mobile apps: the work is spread across three phones that fan out as you scroll. --}}
<section class="pd-hero pd-app" data-pd-hero>
    <div class="pd-app__halo" aria-hidden="true"></div>
    <div class="pd-shell pd-app__head">
        @include('frontend.articles.detail._crumbs')
        <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>
        @include('frontend.articles.detail._title')
        @if($lead && $hasStory)<p class="pd-lede" data-pd-rv>{{ $lead }}</p>@endif
    </div>

    <div class="pd-trio" data-pd-trio>
        @foreach(['start' => 0, 'center' => 50, 'end' => 100] as $pos => $focus)
            <figure class="pd-trio__phone pd-trio__phone--{{ $pos }}" data-pd-device @if($pos !== 'center') aria-hidden="true" @endif>
                <div class="pd-trio__body">
                    <span class="pd-trio__island" aria-hidden="true"></span>
                    <div class="pd-trio__screen">
                        @if($image)
                            <img src="{{ $image }}" alt="{{ $pos === 'center' ? $alt : '' }}" style="object-position: {{ $focus }}% 50%" decoding="async" @if($pos === 'center') fetchpriority="high" @endif>
                        @endif
                    </div>
                </div>
            </figure>
        @endforeach
    </div>

    <div class="pd-shell">
        <div class="pd-appbar" data-pd-rv>
            <span class="pd-appbar__icon" aria-hidden="true">{{ $initial }}</span>
            <div class="pd-appbar__name"><b>{{ $brand }}</b><small>{{ $service ?: $catName }} · Cord Digital</small></div>
            <div class="pd-appbar__cta">
                <a class="pd-btn pd-btn--ghost" href="#pd-story">{{ $ar ? 'عن التطبيق' : 'About the app' }}</a>
                <a class="pd-btn" href="#contact">{{ $ar ? 'ابدأ تطبيقك' : 'Build your app' }}</a>
            </div>
        </div>
    </div>
</section>

@if($image)
    <section class="pd-showcase" aria-label="{{ $ar ? 'معرض الشاشات' : 'Screens' }}">
        <div class="pd-shell">
            <figure class="pd-showcase__frame" data-pd-rv>
                <button type="button" class="pd-showcase__img" data-pd-zoom-src="{{ $image }}" aria-label="{{ $ar ? 'تكبير الصورة' : 'Enlarge image' }}">
                    <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" decoding="async">
                </button>
                <figcaption><b>{{ $brand }}</b><span>{{ $ar ? 'الشاشات كاملة' : 'All screens' }}</span></figcaption>
            </figure>
        </div>
    </section>
@endif

<section class="pd-story pd-story--app" id="pd-story">
    <div class="pd-shell pd-story__narrow">
        <span class="pd-kicker">{{ $ar ? 'عن التطبيق' : 'About the app' }}</span>
        @if($hasStory)
            @include('frontend.articles.detail._prose')
        @else
            <p class="pd-lede pd-lede--ink pd-lede--solo">{{ $lead ?: $title }}</p>
        @endif
        @include('frontend.articles.detail._share')
    </div>
</section>
