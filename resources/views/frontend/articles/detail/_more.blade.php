@if($more->count())
    @php
        $moreKicker = [
            'feed' => ['Keep scrolling', 'تابع التصفح'],
            'billboard' => ['More campaigns', 'حملات أخرى'],
            'index' => ['More results', 'نتائج أخرى'],
            'browser' => ['Open another tab', 'افتح تبويبًا آخر'],
            'devices' => ['More apps', 'تطبيقات أخرى'],
            'wall' => ['Also on view', 'معروض أيضًا'],
            'cinema' => ['Up next', 'العرض التالي'],
            'vinyl' => ['More tracks', 'مقطوعات أخرى'],
            'split' => ['More work', 'أعمال أخرى'],
        ][$layout][$ar ? 1 : 0];
    @endphp
    <section class="pd-more pd-more--{{ $layout }}" aria-labelledby="pd-more-title">
        <div class="pd-shell">
            <header class="pd-more__head">
                <div>
                    <span class="pd-kicker">{{ $moreKicker }}</span>
                    <h2 id="pd-more-title" class="pd-more__title">{{ $ar ? 'المزيد من ' . $catName : 'More ' . $catName }}</h2>
                </div>
                <a class="pd-more__all" href="{{ $backUrl }}">{{ $ar ? 'كل المشاريع' : 'All projects' }}<span aria-hidden="true">{{ $ar ? '↖' : '↗' }}</span></a>
            </header>
            <div class="pd-more__track">
                @foreach($more as $item)
                    <a class="pd-more__item" href="{{ $item['url'] }}" style="--i: {{ $loop->index }}" data-pd-rv>
                        <span class="pd-more__frame">
                            <i class="pd-more__deco" aria-hidden="true"></i>
                            @if($item['image'])
                                <img src="{{ $item['image'] }}" alt="{{ $item['alt'] }}" loading="lazy" decoding="async">
                            @endif
                        </span>
                        <span class="pd-more__body">
                            <b class="pd-more__num">{{ sprintf('%02d', $loop->iteration) }}</b>
                            <h3 class="pd-more__name">{{ $item['title'] }}</h3>
                            <time datetime="{{ $item['date']->toDateString() }}">{{ $item['date']->translatedFormat('M Y') }}</time>
                        </span>
                        <span class="pd-more__go" aria-hidden="true">{{ $ar ? '←' : '→' }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
