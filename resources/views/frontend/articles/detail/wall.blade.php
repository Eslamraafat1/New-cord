{{-- Graphics & photography: the work hangs on a gallery wall under a spotlight, with its museum label. --}}
<section class="pd-hero pd-wall" data-pd-hero>
    <div class="pd-wall__spot" aria-hidden="true"></div>
    <div class="pd-shell pd-wall__inner">
        @include('frontend.articles.detail._crumbs')
        <header class="pd-wall__head">
            <span class="pd-kicker" data-pd-rv><b>{{ $catIndex }}</b>{{ $ar ? 'المعرض' : 'Exhibition' }} · {{ $catName }}</span>
            @include('frontend.articles.detail._title')
        </header>

        <div class="pd-wall__hang">
            @if($image)
                <figure class="pd-art" data-pd-art>
                    <span class="pd-art__wire" aria-hidden="true"></span>
                    <button type="button" class="pd-art__frame" data-pd-zoom-src="{{ $image }}" aria-label="{{ $ar ? 'عرض العمل بالحجم الكامل' : 'View the work full size' }}">
                        <img src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async" data-pd-art-img>
                    </button>
                </figure>
            @endif
            <aside class="pd-placard" data-pd-rv>
                <b class="pd-placard__title">{{ $brand }}</b>
                @if($service)<span class="pd-placard__sub">{{ $service }}</span>@endif
                <dl>
                    <div><dt>{{ $ar ? 'الاستوديو' : 'Studio' }}</dt><dd>Cord Digital</dd></div>
                    <div><dt>{{ $ar ? 'التخصص' : 'Discipline' }}</dt><dd>{{ $catName }}</dd></div>
                    <div><dt>{{ $ar ? 'السنة' : 'Year' }}</dt><dd>{{ $date->format('Y') }}</dd></div>
                </dl>
                @if($image)
                    <p class="pd-placard__hint"><i class="fas fa-expand" aria-hidden="true"></i>{{ $ar ? 'اضغط على العمل لمشاهدته كاملًا' : 'Tap the work to view it in full' }}</p>
                @endif
            </aside>
        </div>

        @if($image)
            <div class="pd-palette" data-pd-palette hidden>
                <span class="pd-palette__label">{{ $ar ? 'ألوان مستخلصة من العمل' : 'Palette drawn from the work' }}</span>
                <div class="pd-palette__chips" data-pd-chips data-copy="{{ $ar ? 'تم النسخ' : 'Copied' }}"></div>
            </div>
        @endif
    </div>
</section>

<section class="pd-story pd-story--wall" id="pd-story">
    <div class="pd-shell pd-story__narrow">
        <span class="pd-kicker">{{ $ar ? 'عن العمل' : 'Wall text' }}</span>
        @php
            // A caption-length story reads better as the centred wall statement.
            $wallText = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($prose), ENT_QUOTES, 'UTF-8')));
            $shortStory = $hasStory && !preg_match('~<(img|iframe|ul|ol|table)~i', $prose)
                && count(preg_split('/\s+/u', $wallText, -1, PREG_SPLIT_NO_EMPTY)) < 12;
        @endphp
        @if($lead)<p class="pd-wall__statement">{{ $lead }}</p>@endif
        @if($shortStory)
            <p class="pd-wall__statement">{{ $wallText }}</p>
        @else
            @include('frontend.articles.detail._prose')
        @endif
        @if(!$lead && !$hasStory)<p class="pd-wall__statement">{{ $title }}</p>@endif
        @include('frontend.articles.detail._share')
    </div>
</section>
