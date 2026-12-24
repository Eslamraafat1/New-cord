{{-- Cord Assistant: a tap-only quick navigator. Launcher (bottom-right) opens a
     dialog — floating panel on desktop, bottom sheet on phones — with shortcuts
     and a two-level drill-down into every section of the site. --}}
@php
    $isAr = app()->getLocale() === 'ar';
    $ccT = fn (string $en, string $ar) => $isAr ? $ar : $en;
    $ccR = fn (string $en, string $ar) => route($isAr ? $ar : $en);
    $ccNum = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);

    // Stroke icons on a 24px grid. Static, trusted markup.
    $ccIcons = [
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="m15.6 8.4-2.1 5.1-5.1 2.1 2.1-5.1 5.1-2.1z"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'chevron' => '<path d="m9.5 6 6 6-6 6"/>',
        'back' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'arrow' => '<path d="M7 17 17 7M8.5 7H17v8.5"/>',
        'home' => '<path d="m3.5 10.5 8.5-7 8.5 7"/><path d="M5.5 9v11h13V9"/><path d="M10 20v-5h4v5"/>',
        'grid' => '<rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/><rect x="3.5" y="13.5" width="7" height="7" rx="2"/><rect x="13.5" y="13.5" width="7" height="7" rx="2"/>',
        'layers' => '<path d="M12 3 2.5 8 12 13l9.5-5L12 3z"/><path d="m2.5 12.5 9.5 5 9.5-5"/><path d="m2.5 17 9.5 5 9.5-5"/>',
        'building' => '<path d="M4.5 21V5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v16"/><path d="M15.5 9h2a2 2 0 0 1 2 2v10"/><path d="M3 21h18"/><path d="M8.5 7.5h3M8.5 11.5h3M8.5 15.5h3"/>',
        'news' => '<path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h10A1.5 1.5 0 0 1 17 5.5V18a2 2 0 0 0 2 2H6a2 2 0 0 1-2-2V5.5z"/><path d="M17 9h2.5a.5.5 0 0 1 .5.5V18a2 2 0 0 1-2 2"/><path d="M7.5 8h6M7.5 12h6M7.5 16h3.5"/>',
        'box' => '<path d="M20.5 7.5 12 3 3.5 7.5v9L12 21l8.5-4.5v-9z"/><path d="m3.5 7.5 8.5 4.5 8.5-4.5"/><path d="M12 12v9"/>',
        'chart' => '<path d="M3.5 3.5v17h17"/><path d="m7.5 15 4-4 3 3 5.5-5.5"/><path d="M15.5 8.5H20V13"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.6v.4"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M15.5 4.6a3.5 3.5 0 0 1 0 6.8M17.5 14a6.2 6.2 0 0 1 4 6"/>',
        'route' => '<circle cx="6" cy="18.5" r="2.5"/><circle cx="18" cy="5.5" r="2.5"/><path d="M8.5 18.5H16a3.25 3.25 0 0 0 0-6.5H8a3.25 3.25 0 0 1 0-6.5h7.5"/>',
        'star' => '<path d="m12 3.2 2.7 5.5 6 .9-4.35 4.25 1.03 6L12 17l-5.38 2.85 1.03-6L3.3 9.6l6-.9L12 3.2z"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2.5"/><path d="M8.5 7V5.5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2V7"/><path d="M3 12.5h18"/>',
        'megaphone' => '<path d="M3.5 10.5v3a1 1 0 0 0 1 1h2.5l5.5 4.5V5L7 9.5H4.5a1 1 0 0 0-1 1z"/><path d="M16 9a4.2 4.2 0 0 1 0 6M18.8 6.2a8 8 0 0 1 0 11.6"/>',
        'share' => '<circle cx="18" cy="5.5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="18.5" r="2.5"/><path d="m8.2 13.2 7.6 4.1M15.8 6.7l-7.6 4.1"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/>',
        'code' => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 4.5l-3 15"/>',
        'device' => '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.8 18.2h2.4"/>',
        'camera' => '<path d="M4 8h3l1.8-2.6h6.4L17 8h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.5" r="3.5"/>',
        'play' => '<rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m10 9.2 5 2.8-5 2.8V9.2z"/>',
        'music' => '<path d="M9 18V5.5l11-2V16"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a13.5 13.5 0 0 1 0 18M12 3a13.5 13.5 0 0 0 0 18"/>',
        'clipboard' => '<rect x="5" y="4.5" width="14" height="16.5" rx="2"/><path d="M9 4.5V3.5h6v1M8.5 10.5h7M8.5 14.5h5"/>',
        'chip' => '<rect x="6" y="6" width="12" height="12" rx="2.5"/><path d="M9.5 2.5v3.5M14.5 2.5v3.5M9.5 18v3.5M14.5 18v3.5M2.5 9.5H6M2.5 14.5H6M18 9.5h3.5M18 14.5h3.5"/>',
        'send' => '<path d="M21 3 10.5 13.5"/><path d="M21 3 14.5 21l-4-7.5L3 9.5 21 3z"/>',
        'phone' => '<path d="M5.5 3.5h3l2 5-2.5 1.5a11 11 0 0 0 6 6l1.5-2.5 5 2v3a2 2 0 0 1-2 2A16.5 16.5 0 0 1 3.5 5.5a2 2 0 0 1 2-2z"/>',
        'spark' => '<path d="M12 3l1.8 4.7 4.7 1.8-4.7 1.8L12 16l-1.8-4.7-4.7-1.8 4.7-1.8L12 3z"/>',
    ];
    $ccIcon = fn (string $name, string $class = '') => '<svg class="cc-ico ' . $class . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($ccIcons[$name] ?? $ccIcons['spark']) . '</svg>';

    // Pick a pictogram from an English slug; order matters (e.g. "mobile" before "app").
    $ccIconFor = function ($slug) {
        $slug = strtolower((string) $slug);
        foreach ([
            'social' => 'share', 'google' => 'target', 'seo' => 'search', 'mobile' => 'device',
            'web' => 'code', 'graphic' => 'camera', 'video' => 'play', 'music' => 'music',
            'outsourc' => 'globe', 'business' => 'clipboard', 'marketing' => 'megaphone', 'cordiana' => 'chip',
        ] as $needle => $icon) {
            if (str_contains($slug, $needle)) {
                return $icon;
            }
        }
        return 'spark';
    };

    $ccServices = collect($offers ?? [])->map(fn ($offer) => [
        'label' => $isAr ? $offer->name_ar : $offer->name_en,
        'url' => $isAr
            ? route('front.offer.product.index.ar', ['slug' => $offer->slug_ar ?: $offer->slug_en])
            : route('front.offer.product.index', ['slug' => $offer->slug_en ?: $offer->slug_ar]),
        'icon' => $ccIconFor($offer->slug_en),
    ])->filter(fn ($item) => filled($item['label']))->values()->all();

    $ccWork = collect($categories ?? [])->map(fn ($category) => [
        'label' => $isAr ? $category->name_ar : $category->name_en,
        'url' => $isAr ? route('category.show.ar', $category->slug_ar ?: $category->id) : route('category.show', $category->slug_en),
        'icon' => $ccIconFor($category->slug_en),
    ])->filter(fn ($item) => filled($item['label']))->values()->all();

    $ccHome = route($isAr ? 'front.home.ar' : 'front.home');
    $ccContact = $ccR('front.contact.us.page', 'front.contact.us.page.ar');
    $ccWhatsapp = preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? ''));
    $ccPhone = trim((string) ($settings['phone'] ?? ''));
    $ccTel = preg_replace('/[^0-9+]/', '', $ccPhone);

    $ccPopular = [
        ['icon' => 'grid', 'label' => $ccT('All services', 'كل الخدمات'), 'desc' => $ccT('Everything we offer', 'كل ما نقدّمه'), 'url' => $ccR('front.offers.index', 'front.offers.index.ar')],
        ['icon' => 'layers', 'label' => $ccT('Latest work', 'أحدث الأعمال'), 'desc' => $ccT('Projects we delivered', 'مشروعات نفّذناها'), 'url' => $ccR('front.articles.index', 'front.articles.index.ar')],
        ['icon' => 'box', 'label' => $ccT('Packages', 'الباقات'), 'desc' => $ccT('Ready-made plans', 'باقات جاهزة'), 'url' => $ccR('frontend.pages.packages', 'frontend.pages.packages.ar')],
        ['icon' => 'chart', 'label' => $ccT('Case Studies', 'دراسات الحالة'), 'desc' => $ccT('Results in depth', 'نتائج بالتفصيل'), 'url' => $ccR('case.study', 'case.study.ar')],
    ];

    $ccGroups = array_values(array_filter([
        [
            'id' => 'services', 'icon' => 'grid',
            'label' => $ccT('Services', 'الخدمات'),
            'desc' => $ccT('Strategy, marketing, tech & creative', 'استراتيجية وتسويق وتقنية وإبداع'),
            'all' => ['label' => $ccT('All services', 'كل الخدمات'), 'url' => $ccR('front.offers.index', 'front.offers.index.ar')],
            'items' => $ccServices,
        ],
        [
            'id' => 'work', 'icon' => 'layers',
            'label' => $ccT('Portfolio', 'سابقة الأعمال'),
            'desc' => $ccT('Our work, by discipline', 'أعمالنا حسب المجال'),
            'all' => ['label' => $ccT('All work', 'كل الأعمال'), 'url' => $ccR('front.articles.index', 'front.articles.index.ar')],
            'items' => $ccWork,
        ],
        [
            'id' => 'company', 'icon' => 'building',
            'label' => $ccT('Company', 'الشركة'),
            'desc' => $ccT('Who we are and how we work', 'من نحن وكيف نعمل'),
            'items' => [
                ['icon' => 'info', 'label' => $ccT('About', 'عن الشركة'), 'desc' => $ccT('Our story', 'قصتنا'), 'url' => $ccR('front.about_us.page', 'front.about_us.page.ar')],
                ['icon' => 'users', 'label' => $ccT('Top Management', 'الإدارة'), 'desc' => $ccT('The leadership team', 'فريق القيادة'), 'url' => $ccR('front.partner.page', 'front.partner.page.ar')],
                ['icon' => 'route', 'label' => $ccT('Methodology', 'منهجية العمل'), 'desc' => $ccT('How we work', 'كيف نعمل'), 'url' => $ccR('front.methodology.page.en', 'front.methodology.page.ar')],
                ['icon' => 'chart', 'label' => $ccT('Case Studies', 'دراسات الحالة'), 'desc' => $ccT('Results in depth', 'نتائج بالتفصيل'), 'url' => $ccR('case.study', 'case.study.ar')],
                ['icon' => 'star', 'label' => $ccT('Clients', 'عملاؤنا'), 'desc' => $ccT('Brands we work with', 'علامات نعمل معها'), 'url' => $ccR('front.clients.page', 'front.clients.page.ar')],
                ['icon' => 'briefcase', 'label' => $ccT('Careers', 'الوظائف'), 'desc' => $ccT('Join the team', 'انضم إلى فريقنا'), 'url' => $ccR('careers.page', 'careers.page.ar')],
            ],
        ],
        [
            'id' => 'news', 'icon' => 'news',
            'label' => $ccT('News', 'الأخبار'),
            'desc' => $ccT('Studio updates & marketing insights', 'أخبار كورد ورؤى تسويقية'),
            'items' => [
                ['icon' => 'news', 'label' => $ccT('Cord News', 'أخبار كورد'), 'desc' => $ccT('Inside the studio', 'من داخل كورد'), 'url' => $ccR('front.news.index', 'front.news.index.ar')],
                ['icon' => 'megaphone', 'label' => $ccT('Marketing News', 'أخبار التسويق'), 'desc' => $ccT('Trends & insights', 'اتجاهات ورؤى'), 'url' => $ccR('front.marketing_news.index', 'front.marketing_news.index.ar')],
            ],
        ],
    ], fn ($group) => count($group['items']) > 0));

    $ccHere = $ccT("You're here", 'أنت هنا');

    // Arabic article URLs carry no category segment, so name the parent page explicitly.
    $ccParent = null;
    if ($isAr && request()->routeIs('front.article.show.ar') && isset($article) && $article instanceof \App\Models\Article && $article->category) {
        $ccParent = route('category.show.ar', $article->category->slug_ar ?: $article->category->id);
    }
@endphp

<div class="cord-concierge" id="cord-concierge" data-home="{{ $ccHome }}" @if ($ccParent) data-parent="{{ $ccParent }}" @endif>
    <div class="cc-scrim" data-cc-scrim aria-hidden="true"></div>

    <button type="button" class="cc-launcher" id="cord-concierge-launcher" data-cc-launcher aria-expanded="false" aria-controls="cord-concierge-panel" aria-haspopup="dialog" aria-keyshortcuts="Control+K Meta+K">
        <span class="cc-launcher__orb" aria-hidden="true">
            <span class="cc-launcher__ring"></span>
            {!! $ccIcon('compass', 'cc-ico--compass') !!}
            {!! $ccIcon('close', 'cc-ico--x') !!}
        </span>
        <span class="cc-launcher__text">
            <strong>{{ $ccT('Cord Assistant', 'مساعد كورد') }}</strong>
            <small>{{ $ccT('Find any page in a tap', 'كل صفحات الموقع بلمسة') }}</small>
        </span>
        <kbd class="cc-kbd cc-launcher__kbd" data-cc-shortcut aria-hidden="true">Ctrl K</kbd>
    </button>

    <section class="cc-panel" id="cord-concierge-panel" data-cc-panel role="dialog" aria-modal="true" aria-labelledby="cc-title" inert>
        <div class="cc-grip" data-cc-drag aria-hidden="true"><span></span></div>

        <div class="cc-head" data-cc-drag>
            <div class="cc-head__bar">
                <p class="cc-eyebrow"><i aria-hidden="true"></i><span data-cc-greet data-morning="{{ $ccT('Good morning', 'صباح الخير') }}" data-afternoon="{{ $ccT('Good afternoon', 'يومك سعيد') }}" data-evening="{{ $ccT('Good evening', 'مساء الخير') }}">{{ $ccT('Cord Assistant', 'مساعد كورد') }}</span></p>
                <kbd class="cc-kbd cc-head__esc" aria-hidden="true">Esc</kbd>
                <button type="button" class="cc-close" data-cc-close aria-label="{{ $ccT('Close', 'إغلاق') }}">{!! $ccIcon('close') !!}</button>
            </div>
            <h2 class="cc-title" id="cc-title" data-cc-anim>{!! $isAr ? 'إلى أين <em>نأخذك؟</em>' : 'Where shall we <em>take you?</em>' !!}</h2>
            <p class="cc-here" data-cc-here data-cc-anim hidden><span data-cc-here-prefix data-inside="{{ $ccT("You're in", 'أنت الآن ضمن') }}">{{ $ccT("You're on", 'أنت الآن في') }}</span> <b data-cc-here-label></b></p>
        </div>

        <nav class="cc-body" data-cc-body data-lenis-prevent aria-label="{{ $ccT('Site pages', 'صفحات الموقع') }}">
            <div class="cc-view" data-cc-view="home">
                <p class="cc-label" data-cc-anim>{{ $ccT('Start here', 'ابدأ من هنا') }}</p>
                <div class="cc-popular">
                    @foreach ($ccPopular as $item)
                        <a class="cc-tile" href="{{ $item['url'] }}" data-cc-item data-cc-link data-cc-anim>
                            <span class="cc-tile__num" aria-hidden="true">{{ $ccNum($loop->iteration) }}</span>
                            <span class="cc-tile__ico">{!! $ccIcon($item['icon']) !!}</span>
                            <span class="cc-tile__label" data-cc-label>{{ $item['label'] }}</span>
                            <span class="cc-tile__desc">{{ $item['desc'] }}</span>
                            <span class="cc-here-pill">{{ $ccHere }}</span>
                        </a>
                    @endforeach
                </div>

                <p class="cc-label" data-cc-anim>{{ $ccT('Browse the site', 'تصفّح الموقع') }}</p>
                <ul class="cc-list" role="list">
                    <li data-cc-anim>
                        <a class="cc-row cc-row--link" href="{{ $ccHome }}" data-cc-item data-cc-link>
                            <span class="cc-row__ico">{!! $ccIcon('home') !!}</span>
                            <span class="cc-row__text"><b data-cc-label>{{ $ccT('Home', 'الرئيسية') }}</b><small>{{ $ccT('Back to the start', 'العودة إلى البداية') }}</small></span>
                            <span class="cc-here-pill">{{ $ccHere }}</span>
                            <span class="cc-row__go">{!! $ccIcon('arrow') !!}</span>
                        </a>
                    </li>
                    @foreach ($ccGroups as $group)
                        <li data-cc-anim>
                            <button type="button" class="cc-row cc-row--group" data-cc-item data-cc-open="{{ $group['id'] }}" aria-controls="cc-view-{{ $group['id'] }}">
                                <span class="cc-row__ico">{!! $ccIcon($group['icon']) !!}</span>
                                <span class="cc-row__text"><b>{{ $group['label'] }}</b><small>{{ $group['desc'] }}</small></span>
                                <span class="cc-row__count" aria-hidden="true">{{ $ccNum(count($group['items'])) }}</span>
                                <span class="cc-sr">{{ $isAr ? 'عدد الصفحات: ' . count($group['items']) : count($group['items']) . ' pages' }}</span>
                                <span class="cc-row__go">{!! $ccIcon('chevron') !!}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            @foreach ($ccGroups as $group)
                <div class="cc-view" data-cc-view="{{ $group['id'] }}" id="cc-view-{{ $group['id'] }}" role="group" aria-labelledby="cc-view-{{ $group['id'] }}-title" hidden>
                    <div class="cc-view__head" data-cc-anim>
                        <button type="button" class="cc-back" data-cc-back data-cc-item>{!! $ccIcon('back') !!}<span>{{ $ccT('Back', 'رجوع') }}</span></button>
                        @if (!empty($group['all']))
                            <a class="cc-all" href="{{ $group['all']['url'] }}" data-cc-item data-cc-link><span data-cc-label>{{ $group['all']['label'] }}</span>{!! $ccIcon('arrow') !!}</a>
                        @endif
                    </div>
                    <h3 class="cc-view__title" id="cc-view-{{ $group['id'] }}-title" data-cc-anim>
                        <span class="cc-view__ico" aria-hidden="true">{!! $ccIcon($group['icon']) !!}</span>
                        <span>{{ $group['label'] }}</span>
                        <sup aria-hidden="true">{{ $ccNum(count($group['items'])) }}</sup>
                    </h3>
                    <ul class="cc-list" role="list">
                        @foreach ($group['items'] as $item)
                            <li data-cc-anim>
                                <a class="cc-row cc-row--link" href="{{ $item['url'] }}" data-cc-item data-cc-link>
                                    <span class="cc-row__num" aria-hidden="true">{{ $ccNum($loop->iteration) }}</span>
                                    <span class="cc-row__ico">{!! $ccIcon($item['icon']) !!}</span>
                                    <span class="cc-row__text"><b data-cc-label>{{ $item['label'] }}</b>@if (!empty($item['desc']))<small>{{ $item['desc'] }}</small>@endif</span>
                                    <span class="cc-here-pill">{{ $ccHere }}</span>
                                    <span class="cc-row__go">{!! $ccIcon('arrow') !!}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="cc-foot">
            <div class="cc-foot__row" role="group" aria-label="{{ $ccT('Talk to us', 'تحدّث معنا') }}">
                <a class="cc-cta" href="{{ $ccContact }}" data-cc-item data-cc-link data-cc-name="{{ $ccT('Contact', 'اتصل بنا') }}">
                    {!! $ccIcon('send') !!}<span data-cc-label>{{ $ccT('Start a project', 'ابدأ مشروعك') }}</span>
                </a>
                @if ($ccWhatsapp)
                    <a class="cc-act cc-act--wa" href="https://wa.me/{{ $ccWhatsapp }}" target="_blank" rel="noopener noreferrer nofollow" data-cc-item aria-label="{{ $ccT('Chat on WhatsApp', 'تواصل عبر واتساب') }}" title="{{ $ccT('WhatsApp', 'واتساب') }}"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                @endif
                @if ($ccTel)
                    <a class="cc-act" href="tel:{{ $ccTel }}" rel="nofollow" data-cc-item aria-label="{{ $ccT('Call', 'اتصل') }} {{ $ccPhone }}" title="{{ $ccPhone }}">{!! $ccIcon('phone') !!}</a>
                @endif
            </div>
        </div>
    </section>
</div>
