{{-- Web development: a browser window that tilts up into place and resizes on demand. --}}
@php
    $shownUrl = request()->getHost() . '/' . rawurldecode(request()->path());
    $code = [
        ['name', $brand],
        ['discipline', $catName],
        ['published', $date->toDateString()],
        ['studio', 'Cord Digital'],
    ];
@endphp
<section class="pd-hero pd-web" data-pd-hero>
    <div class="pd-web__grid-bg" aria-hidden="true"></div>
    <div class="pd-shell pd-web__head">
        @include('frontend.articles.detail._crumbs')
        <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $catName }}</span>
        @include('frontend.articles.detail._title')
        @if($lead && $hasStory)<p class="pd-lede" data-pd-rv>{{ $lead }}</p>@endif
    </div>

    <div class="pd-web__stage" data-pd-browser-stage>
        <div class="pd-browser" data-pd-browser data-size="desktop">
            <div class="pd-browser__top" aria-hidden="true">
                <span class="pd-browser__dots"><i></i><i></i><i></i></span>
                <span class="pd-browser__tabs">
                    <span class="is-on"><i>{{ $initial }}</i><em>{{ $brand }}</em></span>
                    <span><i>C</i><em>Cord Digital</em></span>
                </span>
            </div>
            <div class="pd-browser__bar" aria-hidden="true">
                <span class="pd-browser__nav"><i class="fas fa-arrow-left"></i><i class="fas fa-arrow-right"></i><i class="fas fa-rotate-right"></i></span>
                <span class="pd-browser__url" dir="ltr"><i class="fas fa-lock"></i><span>{{ $shownUrl }}</span></span>
            </div>
            <div class="pd-browser__view">
                @if($image)
                    <img src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async" data-pd-zoom>
                @endif
            </div>
        </div>
    </div>

    <div class="pd-web__sizes" role="group" aria-label="{{ $ar ? 'حجم المعاينة' : 'Preview size' }}">
        <button type="button" data-pd-size="desktop" aria-pressed="true"><i class="fas fa-desktop" aria-hidden="true"></i><span>{{ $ar ? 'كمبيوتر' : 'Desktop' }}</span></button>
        <button type="button" data-pd-size="tablet" aria-pressed="false"><i class="fas fa-tablet-screen-button" aria-hidden="true"></i><span>{{ $ar ? 'تابلت' : 'Tablet' }}</span></button>
        <button type="button" data-pd-size="mobile" aria-pressed="false"><i class="fas fa-mobile-screen" aria-hidden="true"></i><span>{{ $ar ? 'موبايل' : 'Mobile' }}</span></button>
    </div>
</section>

<section class="pd-story pd-story--web" id="pd-story">
    <div class="pd-shell pd-story__grid">
        <aside class="pd-story__aside">
            <div class="pd-code" data-pd-rv>
                <div class="pd-code__bar" aria-hidden="true"><i></i><i></i><i></i><span>project.html</span></div>
                <pre dir="ltr" aria-label="{{ $ar ? 'بيانات المشروع' : 'Project data' }}"><code><span class="pd-code__line"><span class="t">&lt;project</span></span>
@foreach($code as [$attr, $value])<span class="pd-code__line" style="--l:{{ $loop->iteration }}">  <span class="a">{{ $attr }}</span>=<span class="s">"{{ $value }}"</span></span>
@endforeach<span class="pd-code__line" style="--l:{{ count($code) + 1 }}"><span class="t">/&gt;</span><i class="pd-code__caret" aria-hidden="true"></i></span></code></pre>
            </div>
            @include('frontend.articles.detail._share')
        </aside>
        <div class="pd-story__main">
            <span class="pd-kicker">{{ $ar ? 'ملاحظات التنفيذ' : 'Build notes' }}</span>
            @if($hasStory)
                @include('frontend.articles.detail._prose')
            @else
                <p class="pd-lede pd-lede--ink pd-lede--solo">{{ $lead ?: $title }}</p>
            @endif
        </div>
    </div>
</section>
