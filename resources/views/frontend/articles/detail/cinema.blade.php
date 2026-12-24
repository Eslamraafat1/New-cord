{{-- Video & multimedia: a screening room with letterbox, film perforations and a scene reel. --}}
@php
    $feature = $videos[0] ?? null;
    $sceneCount = max(1, count($videos));
    $sceneWord = $ar ? ($sceneCount === 1 ? 'مشهد واحد' : ($sceneCount === 2 ? 'مشهدان' : $sceneCount . ' مشاهد')) : $sceneCount . ($sceneCount === 1 ? ' scene' : ' scenes');
@endphp
<section class="pd-hero pd-cine" data-pd-hero>
    <span class="pd-cine__bar pd-cine__bar--top" aria-hidden="true"></span>
    <span class="pd-cine__bar pd-cine__bar--bottom" aria-hidden="true"></span>
    <div class="pd-cine__beam" aria-hidden="true"></div>
    <div class="pd-shell pd-cine__inner">
        @include('frontend.articles.detail._crumbs')
        <div class="pd-cine__credits">
            <span class="pd-cine__presents" data-pd-rv>{{ $ar ? 'كورد ديجيتال تقدّم' : 'Cord Digital presents' }}</span>
            @include('frontend.articles.detail._title')
            <div class="pd-cine__hud" aria-hidden="true">
                <span class="pd-cine__rec"><i></i>REC</span>
                <span data-pd-timecode>00:00:00:00</span>
                <span>{{ $sceneWord }}</span>
            </div>
        </div>

        <div class="pd-screen{{ $feature && $feature['vertical'] ? ' is-vertical' : '' }}" data-pd-screen>
            <span class="pd-screen__perf" aria-hidden="true"></span>
            <div class="pd-screen__frame" data-pd-screen-frame>
                @if($feature)
                    <button type="button" class="pd-yt" data-pd-yt="{{ $feature['id'] }}" aria-label="{{ ($ar ? 'تشغيل: ' : 'Play: ') . ($feature['title'] ?: $title) }}">
                        <img src="https://i.ytimg.com/vi/{{ $feature['id'] }}/hqdefault.jpg" alt="{{ $feature['title'] ?: $title }}" decoding="async" fetchpriority="high">
                        <span class="pd-yt__play" aria-hidden="true"></span>
                        <span class="pd-yt__title" aria-hidden="true">{{ $feature['title'] ?: $brand }}</span>
                    </button>
                @elseif($image)
                    <img class="pd-screen__still" src="{{ $image }}" alt="{{ $alt }}" fetchpriority="high" decoding="async" data-pd-zoom>
                @endif
            </div>
            <span class="pd-screen__perf pd-screen__perf--end" aria-hidden="true"></span>
        </div>

        @if(count($videos) > 1)
            <div class="pd-reel" aria-label="{{ $ar ? 'المشاهد' : 'Scenes' }}" role="group">
                @foreach($videos as $i => $video)
                    <button type="button" class="pd-reel__item{{ $i === 0 ? ' is-on' : '' }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                            data-pd-scene="{{ $video['id'] }}" data-vertical="{{ $video['vertical'] ? 1 : 0 }}" data-title="{{ $video['title'] ?: $title }}">
                        <span class="pd-reel__thumb"><img src="https://i.ytimg.com/vi/{{ $video['id'] }}/mqdefault.jpg" alt="" loading="lazy" decoding="async"></span>
                        <span class="pd-reel__meta"><b>{{ $ar ? 'مشهد' : 'Scene' }} {{ sprintf('%02d', $i + 1) }}</b><span>{{ $video['title'] ?: $brand }}</span></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="pd-story pd-story--cine" id="pd-story">
    <div class="pd-shell pd-story__grid">
        <div class="pd-story__main">
            <span class="pd-kicker">{{ $ar ? 'نبذة' : 'Synopsis' }}</span>
            @if($lead)<p class="pd-lede">{{ $lead }}</p>@endif
            @include('frontend.articles.detail._prose', ['proseClass' => 'pd-prose--dark'])
            @if(!$lead && !$hasStory)<p class="pd-lede">{{ $title }}</p>@endif
            @include('frontend.articles.detail._share', ['shareClass' => 'pd-share--dark'])
        </div>
        <dl class="pd-credits" data-pd-rv>
            <div><dt>{{ $ar ? 'إنتاج' : 'Production' }}</dt><dd>Cord Digital</dd></div>
            <div><dt>{{ $ar ? 'المشروع' : 'Project' }}</dt><dd>{{ $brand }}</dd></div>
            <div><dt>{{ $ar ? 'التصنيف' : 'Category' }}</dt><dd>{{ $catName }}</dd></div>
            <div><dt>{{ $ar ? 'تاريخ العرض' : 'Released' }}</dt><dd><time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d M Y') }}</time></dd></div>
            @if(count($videos))<div><dt>{{ $ar ? 'المشاهد' : 'Scenes' }}</dt><dd>{{ $sceneWord }}</dd></div>@endif
        </dl>
    </div>
</section>
