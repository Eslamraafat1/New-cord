@php
    $ar = app()->getLocale() == 'ar';
    $loc = app()->getLocale();
    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($contentHtml)));
    $words = $plain === '' ? 0 : count(preg_split('/\s+/u', $plain));
    $minutes = max(1, (int) ceil($words / 200));
    // Arabic counts agree with the number (1 / 2 / 3-10 / 11+).
    $readLabel = $ar
        ? ($minutes == 1 ? 'دقيقة واحدة' : ($minutes == 2 ? 'دقيقتان' : ($minutes <= 10 ? $minutes . ' دقائق' : $minutes . ' دقيقة')))
        : $minutes . ' min read';
    $currentUrl = url()->current();
    $shareUrl = urlencode($currentUrl);
    $shareTitle = urlencode($title);
    $imageAlt = $imageAlt ?: $title;

    // Editor images often arrive without alt text: describe them by the story title
    // (numbered after the first) so screen readers and image search get context.
    $bodyImg = 0;
    $contentHtml = preg_replace_callback('/<img\b(?![^>]*\balt\s*=)([^>]*)>/i', function ($m) use (&$bodyImg, $title) {
        $bodyImg++;
        $alt = e($bodyImg > 1 ? $title . ' (' . $bodyImg . ')' : $title);
        return '<img alt="' . $alt . '"' . $m[1] . '>';
    }, (string) $contentHtml);

    // Real cover size: reserves the space (no layout shift) and picks the stage shape.
    $coverW = $coverH = null;
    if ($image) {
        $coverPath = public_path(ltrim(rawurldecode((string) parse_url($image, PHP_URL_PATH)), '/'));
        $dims = is_file($coverPath) ? @getimagesize($coverPath) : false;
        if ($dims) {
            [$coverW, $coverH] = $dims;
        }
    }
    $coverRatio = $coverW && $coverH ? $coverW / $coverH : 2.4;
    $coverShape = $coverRatio >= 1.6 ? 'wide' : 'tall';
    $titleSize = mb_strlen($title) > 90 ? 'long' : (mb_strlen($title) < 34 ? 'short' : 'mid');

    $shareLinks = [
        ['href' => 'https://twitter.com/intent/tweet?url=' . $shareUrl . '&text=' . $shareTitle, 'label' => 'X', 'icon' => 'fab fa-x-twitter'],
        ['href' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $shareUrl, 'label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in'],
        ['href' => 'https://www.facebook.com/sharer/sharer.php?u=' . $shareUrl, 'label' => 'Facebook', 'icon' => 'fab fa-facebook-f'],
        ['href' => 'https://wa.me/?text=' . $shareTitle . '%20' . $shareUrl, 'label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp'],
    ];
    $copyLabel = $ar ? 'نسخ الرابط' : 'Copy link';
    $nativeLabel = $ar ? 'مشاركة' : 'Share';

    if (!isset($relatedCards) && isset($related)) {
        $relatedCards = collect($related)->map(fn ($item) => [
            'url' => route($relatedRoute . ($ar ? '.ar' : ''), $item->{'slug_' . $loc}),
            'image' => $item->image ? asset('storage/' . $item->image) : null,
            'alt' => $item->{'alt_image_' . $loc},
            'date' => $item->created_at->translatedFormat('d M Y'),
            'datetime' => $item->created_at->toDateString(),
            'title' => $item->{'title_' . $loc},
            'excerpt' => Str::limit($item->{'description_' . $loc}, 120),
        ]);
    }
    // description_* is often a near copy of the title: only show an excerpt that adds something.
    $squash = fn ($text) => mb_strtolower(preg_replace('/[^\p{L}\p{N}]+/u', '', (string) $text));
    $cards = collect($relatedCards ?? [])->map(function ($card) use ($squash) {
        $excerpt = $squash(preg_replace('/(\.\.\.|…)\s*$/u', '', (string) ($card['excerpt'] ?? '')));
        $title = $squash($card['title'] ?? '');
        $probe = mb_substr($title, 0, 24);
        if ($excerpt === '' || ($probe !== '' && (str_starts_with($excerpt, $probe) || str_starts_with($title, mb_substr($excerpt, 0, 24))))) {
            $card['excerpt'] = null;
        }
        return $card;
    })->values();
    $next = $cards->first();
    $more = $cards->slice(1)->values();
@endphp

<article class="story-read sr {{ $image ? 'sr--cover' : 'sr--nocover' }}" data-sr data-sr-minutes="{{ $minutes }}">
    <header class="sr-hero" data-sr-hero>
        <div class="sr-hero__bg" aria-hidden="true">
            <span class="sr-hero__grid"></span>
            <span class="sr-hero__glow" data-sr-glow></span>
            <div class="sr-ghost sr-hero__ghost"><div class="sr-ghost__track" data-sr-ghost>
                @for($i = 0; $i < 4; $i++)<span>{{ $kicker }}</span><b></b>@endfor
            </div></div>
            <span class="sr-grain"></span>
        </div>

        <div class="sr-hero__inner" data-sr-hero-inner>
            <div class="sr-hero__top sr-in" style="--d:0">
                <a class="sr-back magnetic-link" href="{{ $backUrl }}"><span class="sr-back__arrow" aria-hidden="true">←</span><span>{{ $backLabel }}</span></a>
                <p class="sr-kicker"><i aria-hidden="true"></i>{{ $kicker }}</p>
            </div>
            <h1 class="sr-title sr-title--{{ $titleSize }}" data-sr-title>{{ $title }}</h1>
            <div class="sr-meta sr-in" style="--d:6">
                <div class="sr-meta__cell">
                    <span>{{ $ar ? 'تاريخ النشر' : 'Published' }}</span>
                    <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d M Y') }}</time>
                </div>
                <div class="sr-meta__cell">
                    <span>{{ $ar ? 'مدة القراءة' : 'Reading time' }}</span>
                    <b>{{ $readLabel }}</b>
                </div>
                <a class="sr-meta__start" href="#sr-story" data-sr-start>
                    <span>{{ $ar ? 'ابدأ القراءة' : 'Start reading' }}</span>
                    <i aria-hidden="true">↓</i>
                </a>
            </div>
        </div>
    </header>

    @if($image)
        <figure class="sr-cover sr-cover--{{ $coverShape }}" data-sr-cover style="--sr-ratio: {{ round($coverRatio, 4) }};@if($coverW) --sr-cover-w: {{ $coverW }}px;@endif">
            <div class="sr-cover__stage">
                <img class="sr-cover__ambient" src="{{ $image }}" alt="" aria-hidden="true" decoding="async" data-sr-ambient>
                <button type="button" class="sr-cover__frame" data-sr-zoom aria-label="{{ $ar ? 'عرض الصورة بالحجم الكامل' : 'View the full image' }}">
                    <img class="sr-cover__img" src="{{ $image }}" title="{{ $title }}" alt="{{ $imageAlt }}" @if($coverW) width="{{ $coverW }}" height="{{ $coverH }}" @endif fetchpriority="high" decoding="async">
                    <span class="sr-cover__zoom" aria-hidden="true"><i class="fas fa-expand"></i></span>
                </button>
            </div>
        </figure>
    @endif

    <div class="sr-body" id="sr-story" data-sr-body>
        <aside class="sr-rail" aria-label="{{ $ar ? 'أدوات القراءة' : 'Reading tools' }}">
            <div class="sr-rail__sticky">
                <div class="sr-gauge">
                    <svg class="sr-ring" viewBox="0 0 48 48" aria-hidden="true">
                        <circle class="sr-ring__track" cx="24" cy="24" r="21"></circle>
                        <circle class="sr-ring__fill" cx="24" cy="24" r="21" pathLength="100" data-sr-ring></circle>
                    </svg>
                    <div class="sr-gauge__text">
                        <b><span data-sr-pct>0</span><small>%</small></b>
                        <span data-sr-left>{{ $readLabel }}</span>
                    </div>
                </div>

                <nav class="sr-toc" data-sr-toc hidden aria-label="{{ $ar ? 'محتويات المقال' : 'In this story' }}">
                    <p class="sr-rail__label">{{ $ar ? 'في هذا المقال' : 'In this story' }}</p>
                    <ol class="sr-toc__list" data-sr-toc-list data-lenis-prevent></ol>
                </nav>

                <div class="sr-share" role="group" aria-label="{{ $ar ? 'شارك القصة' : 'Share this story' }}">
                    <p class="sr-rail__label">{{ $ar ? 'شارك' : 'Share' }}</p>
                    <button type="button" class="sr-share__btn sr-share__btn--wide sr-share__copy" data-sr-copy data-url="{{ $currentUrl }}"><i class="fas fa-link" aria-hidden="true"></i><span>{{ $copyLabel }}</span></button>
                    <div class="sr-share__row">
                        @foreach($shareLinks as $link)
                            <a class="sr-share__btn" href="{{ $link['href'] }}" target="_blank" rel="noopener nofollow" aria-label="{{ $link['label'] }}" title="{{ $link['label'] }}"><i class="{{ $link['icon'] }}" aria-hidden="true"></i></a>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <div class="sr-main">
            <div class="sr-content news-content" data-sr-content>
                {!! $contentHtml !!}
            </div>

            <div class="sr-endshare" role="group" aria-label="{{ $ar ? 'شارك القصة' : 'Share this story' }}">
                <p class="sr-endshare__label"><i aria-hidden="true"></i>{{ $ar ? 'أعجبتك القصة؟ شاركها' : 'Share this story' }}</p>
                <div class="sr-share__row">
                    <button type="button" class="sr-share__btn sr-share__btn--wide" data-sr-copy data-url="{{ $currentUrl }}"><i class="fas fa-link" aria-hidden="true"></i><span>{{ $copyLabel }}</span></button>
                    <button type="button" class="sr-share__btn" data-sr-native aria-label="{{ $nativeLabel }}" title="{{ $nativeLabel }}" hidden><i class="fas fa-share-nodes" aria-hidden="true"></i></button>
                    @foreach($shareLinks as $link)
                        <a class="sr-share__btn" href="{{ $link['href'] }}" target="_blank" rel="noopener nofollow" aria-label="{{ $link['label'] }}" title="{{ $link['label'] }}"><i class="{{ $link['icon'] }}" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            </div>

            @if(!empty($boilerplate))
                <aside class="sr-about" aria-labelledby="sr-about-title">
                    <span class="sr-about__ghost" aria-hidden="true" dir="ltr">CORD</span>
                    <span class="sr-about__glow" aria-hidden="true"></span>
                    <div class="sr-about__head">
                        <span class="sr-about__mark" aria-hidden="true">C</span>
                        <div>
                            <p class="sr-kicker"><i aria-hidden="true"></i>{{ $ar ? 'من نحن' : 'Who we are' }}</p>
                            <h2 class="sr-about__title" id="sr-about-title">{{ $ar ? 'عن كورد ديجيتال' : 'About Cord Digital' }}</h2>
                        </div>
                    </div>
                    @if($ar)
                        <p class="sr-about__text">
                            <strong>كورد ديجيتال</strong> هي شركة متكاملة في مجال التسويق الرقمي وتطوير البرمجيات، تأسست في مصر عام 2015.
                            في عام 2024، توسعت الشركة بافتتاح فرع جديد في مدينة نيويورك بالولايات المتحدة الأمريكية.
                            كورد ديجيتال مورد رسمي لـ<strong>الأمم المتحدة</strong> ومبتكرة نظام <strong><bdi>Cordiana ERP</bdi></strong>،
                            نظام تخطيط موارد المؤسسات المتكامل. تتخصص الشركة في تطوير المواقع الإلكترونية، تحسين محركات البحث (<bdi>SEO</bdi>)،
                            إدارة وسائل التواصل الاجتماعي، التصميم الجرافيكي، إنتاج الفيديو، وحملات الإعلان الرقمي.
                        </p>
                    @else
                        <p class="sr-about__text">
                            <strong>Cord Digital</strong> is a full-service digital marketing and software development agency founded in Egypt in 2015.
                            In 2024, the company expanded with a new branch in New York City, USA.
                            Cord Digital is an official supplier to the <strong>United Nations</strong> and the creator of <strong>Cordiana ERP</strong>,
                            a comprehensive enterprise resource planning system. The company specializes in website development, SEO,
                            social media management, graphic design, video production, and digital advertising campaigns.
                        </p>
                    @endif
                    <a class="sr-about__link" href="{{ route($ar ? 'front.about_us.page.ar' : 'front.about_us.page') }}">
                        <span>{{ $ar ? 'تعرّف علينا أكثر' : 'More about us' }}</span><i aria-hidden="true">↗</i>
                    </a>
                </aside>
            @endif
        </div>
    </div>

    @if($more->count())
        <section class="sr-more" aria-labelledby="sr-more-title" data-sr-more>
            <div class="sr-more__head">
                <div>
                    <p class="sr-kicker"><i aria-hidden="true"></i>{{ $ar ? 'تابع القراءة' : 'Keep reading' }}</p>
                    <h2 class="sr-more__title" id="sr-more-title">{{ $ar ? 'قصص ذات صلة' : 'Related stories' }}</h2>
                </div>
                <a class="sr-more__all" href="{{ $backUrl }}"><span>{{ $backLabel }}</span><i aria-hidden="true">↗</i></a>
            </div>
            <div class="sr-more__grid sr-more__grid--{{ $more->count() }}" data-sr-cards>
                @foreach($more as $i => $card)
                    <a class="sr-card{{ $i === 0 && $more->count() === 3 ? ' sr-card--lead' : '' }}" href="{{ $card['url'] }}" style="--i: {{ $i }}">
                        <span class="sr-card__media">
                            @if(!empty($card['image']))
                                <img class="sr-card__ambient" src="{{ $card['image'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                                <img class="sr-card__img" src="{{ $card['image'] }}" alt="{{ $card['alt'] ?: $card['title'] }}" loading="lazy" decoding="async">
                            @endif
                        </span>
                        <span class="sr-card__body">
                            <span class="sr-card__meta">
                                <span class="sr-card__index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <time @if(!empty($card['datetime'])) datetime="{{ $card['datetime'] }}" @endif>{{ $card['date'] }}</time>
                            </span>
                            <h3 class="sr-card__title">{{ $card['title'] }}</h3>
                            @if(!empty($card['excerpt']) && trim($card['excerpt']) !== trim($card['title']))
                                <span class="sr-card__excerpt">{{ $card['excerpt'] }}</span>
                            @endif
                            <span class="sr-card__cta"><span>{{ $ar ? 'اقرأ القصة' : 'Read story' }}</span><i aria-hidden="true">↗</i></span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($next)
        <section class="sr-next" aria-labelledby="sr-next-title" data-sr-next>
            <div class="sr-ghost sr-next__ghost" aria-hidden="true"><div class="sr-ghost__track" data-sr-ghost>
                @for($i = 0; $i < 4; $i++)<span>{{ $ar ? 'اقرأ التالي' : 'Up next' }}</span><b></b>@endfor
            </div></div>
            <a class="sr-next__link" href="{{ $next['url'] }}">
                <span class="sr-next__copy">
                    <span class="sr-kicker"><i aria-hidden="true"></i>{{ $ar ? 'القصة التالية' : 'Up next' }}</span>
                    <h2 class="sr-next__title{{ mb_strlen($next['title']) > 64 ? ' sr-next__title--long' : '' }}" id="sr-next-title" data-sr-next-title>{{ $next['title'] }}</h2>
                    <span class="sr-next__meta">
                        <time @if(!empty($next['datetime'])) datetime="{{ $next['datetime'] }}" @endif>{{ $next['date'] }}</time>
                        <span class="sr-next__go"><span>{{ $ar ? 'اقرأ القصة' : 'Read the story' }}</span><i aria-hidden="true">→</i></span>
                    </span>
                </span>
                <span class="sr-next__visual"><span class="sr-next__media">
                    @if(!empty($next['image']))
                        <img class="sr-next__ambient" src="{{ $next['image'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                        <img class="sr-next__img" src="{{ $next['image'] }}" alt="{{ $next['alt'] ?: $next['title'] }}" loading="lazy" decoding="async">
                    @endif
                </span></span>
                <span class="sr-next__cursor" aria-hidden="true" data-sr-cursor><span>{{ $ar ? 'اقرأ' : 'Read' }}</span></span>
            </a>
        </section>
    @endif

    {{-- Phone / tablet reading dock: progress, current section, contents. Revealed by storyRead.js. --}}
    <div class="sr-dock" data-sr-dock hidden>
        <div class="sr-dock__bar">
            <svg class="sr-ring sr-dock__ring" viewBox="0 0 48 48" aria-hidden="true">
                <circle class="sr-ring__track" cx="24" cy="24" r="21"></circle>
                <circle class="sr-ring__fill" cx="24" cy="24" r="21" pathLength="100" data-sr-ring></circle>
            </svg>
            <span class="sr-dock__text">
                <b data-sr-dock-title>{{ $title }}</b>
                <small data-sr-left>{{ $readLabel }}</small>
            </span>
            <button type="button" class="sr-dock__btn" data-sr-dock-toggle aria-expanded="false" aria-controls="sr-dock-panel" hidden>
                <i class="fas fa-list-ul sr-dock__btn-ico" aria-hidden="true"></i><span>{{ $ar ? 'المحتويات' : 'Contents' }}</span><i class="fas fa-chevron-down" aria-hidden="true"></i>
            </button>
            <button type="button" class="sr-dock__btn sr-dock__btn--icon" data-sr-native aria-label="{{ $nativeLabel }}" hidden><i class="fas fa-share-nodes" aria-hidden="true"></i></button>
        </div>
        <div class="sr-dock__panel" id="sr-dock-panel" data-sr-dock-panel hidden>
            <ol class="sr-toc__list" data-sr-dock-list data-lenis-prevent></ol>
        </div>
    </div>
    <p class="sr-toast" role="status" aria-live="polite" data-sr-toast data-copied="{{ $ar ? 'تم نسخ الرابط' : 'Link copied' }}"></p>
</article>
