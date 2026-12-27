<main class="cord-home" id="cord-home">
    @php
        $heroAr = app()->getLocale() == 'ar';
        $heroSlides = collect($sliders)->values();
        $heroCount = $heroSlides->count();
        $heroPad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
    @endphp
    <section id="slider" class="home-showcase" aria-label="{{ $heroAr ? 'شرائح العرض' : 'Featured slides' }}" aria-roledescription="{{ $heroAr ? 'عرض شرائح' : 'carousel' }}">
        <div class="owl-carousel owl-home owl-theme">
            @foreach($heroSlides as $slider)
                @php
                    // The deck card previews the slide that comes next (wrapping to the first).
                    $heroNext = $heroSlides[($loop->index + 1) % $loop->count];
                    $heroTitle = $heroAr ? $slider->title_ar : $slider->title_en;
                    $heroNextTitle = $heroAr ? $heroNext->title_ar : $heroNext->title_en;
                @endphp
                <article class="item hero-slide" data-hero-slide aria-roledescription="{{ $heroAr ? 'شريحة' : 'slide' }}" aria-label="{{ $heroPad($loop->iteration) }} / {{ $heroPad($loop->count) }}">
                    <img @if($loop->first) class="hero-slide__image" src="{{ $slider->slider_background_image }}" fetchpriority="high" @else class="lazyload hero-slide__image" data-src="{{ $slider->slider_background_image }}" @endif alt="{{ $heroAr ? $slider->alt_image_ar : $slider->alt_image_en }}">
                    <div class="hero-slide__veil" aria-hidden="true"></div>
                    <div class="hero-slide__texture" aria-hidden="true"></div>
                    <div class="hero-slide__index" aria-hidden="true">{{ $heroPad($loop->iteration) }} <i></i> {{ $heroPad($loop->count) }}</div>
                    <div class="hero-slide__frame">
                        <div class="hero-slide__copy">
                            <span class="hero-kicker"><span class="hero-kicker__brand">CORD DIGITAL <i aria-hidden="true"></i></span> {{ $heroAr ? 'إبداع رقمي' : 'DIGITAL CREATIVITY' }}</span>
                            {{-- One page title: the first slide carries the h1, the others are h2 with the same class. --}}
                            @if($loop->first)
                                <h1 class="hero-slide__title span-slider">{{ $heroTitle }}</h1>
                            @else
                                <h2 class="hero-slide__title span-slider">{{ $heroTitle }}</h2>
                            @endif
                            <p class="hero-slide__description">{{ $heroAr ? $slider->description_ar : $slider->description_en }}</p>
                            <a class="hero-slide__button magnetic-link" href="{{ url($heroAr ? '/ar/Contact' : '/Contact') }}">
                                <span>{{ $heroAr ? 'اتصل بنا' : 'Contact' }}</span><i aria-hidden="true">↗</i>
                            </a>
                        </div>
                        @if($loop->count > 1)
                            <div class="hero-slide__deck">
                                <div class="hero-deck-card hero-deck-card--back-2" aria-hidden="true"></div>
                                <div class="hero-deck-card hero-deck-card--back-1" aria-hidden="true"></div>
                                <button type="button" class="hero-deck-card hero-deck-card--front" data-hero-next aria-label="{{ ($heroAr ? 'الشريحة التالية: ' : 'Next slide: ') . $heroNextTitle }}">
                                    <img class="lazyload" data-src="{{ $heroNext->slider_background_image }}" alt="">
                                    <span class="hero-deck-card__caption" aria-hidden="true">
                                        <span>{{ $heroPad(($loop->index + 1) % $loop->count + 1) }} / {{ $heroPad($loop->count) }} · {{ $heroAr ? 'التالي ↖' : 'NEXT ↗' }}</span>
                                        <strong>{{ $heroNextTitle }}</strong>
                                    </span>
                                </button>
                            </div>
                        @endif
                    </div>
                    <div class="hero-slide__side-note" aria-hidden="true">{{ $heroAr ? 'من القاهرة إلى العالم' : 'CAIRO · NEW YORK · EVERYWHERE' }}</div>
                </article>
            @endforeach
        </div>
        {{-- Slide dock: progress segments (autoplay timer), arrows, a pause toggle and the
             slide counter. The controls stay hidden until hero.js has wired the carousel. --}}
        <div class="hero-dock" data-hero-dock>
            <div class="hero-dock__inner">
                @if($heroCount > 1)
                    <div class="hero-dock__controls" data-hero-controls hidden>
                        <button type="button" class="hero-dock__arrow hero-dock__arrow--prev" data-hero-prev aria-label="{{ $heroAr ? 'الشريحة السابقة' : 'Previous slide' }}"><span aria-hidden="true">←</span></button>
                        <div class="hero-dock__pager" role="group" aria-label="{{ $heroAr ? 'اختر شريحة' : 'Choose a slide' }}">
                            @foreach($heroSlides as $dockSlide)
                                <button type="button" class="hero-dock__seg" data-hero-go="{{ $loop->index }}" aria-label="{{ ($heroAr ? 'الشريحة ' : 'Slide ') . $loop->iteration . ': ' . ($heroAr ? $dockSlide->title_ar : $dockSlide->title_en) }}"><i aria-hidden="true"></i></button>
                            @endforeach
                        </div>
                        <button type="button" class="hero-dock__arrow hero-dock__arrow--next" data-hero-forward aria-label="{{ $heroAr ? 'الشريحة التالية' : 'Next slide' }}"><span aria-hidden="true">→</span></button>
                        <button type="button" class="hero-dock__toggle" data-hero-toggle aria-label="{{ $heroAr ? 'إيقاف العرض التلقائي' : 'Pause slideshow' }}" data-label-pause="{{ $heroAr ? 'إيقاف العرض التلقائي' : 'Pause slideshow' }}" data-label-play="{{ $heroAr ? 'تشغيل العرض التلقائي' : 'Play slideshow' }}"><span aria-hidden="true"></span></button>
                    </div>
                @endif
                <div class="hero-dock__cue" aria-hidden="true"><span>{{ $heroAr ? 'اكتشف المزيد' : 'SCROLL TO EXPLORE' }}</span><i></i></div>
                @if($heroCount > 1)
                    <span class="hero-dock__count" aria-hidden="true"><b data-hero-count>01</b><i></i>{{ $heroPad($heroCount) }}</span>
                @endif
            </div>
        </div>
    </section>

    <div class="kinetic-ribbon" aria-hidden="true">
        <div class="kinetic-ribbon__track">
            @for($r = 0; $r < 4; $r++)
                <span>{{ app()->getLocale() == 'ar' ? 'التواصل والعولمة' : 'COMMUNICATE & GLOBALIZE' }}</span>
                <i>✦</i>
                <span>{{ app()->getLocale() == 'ar' ? 'استراتيجية وتسويق رقمي' : 'DIGITAL STRATEGY' }}</span>
                <i>✦</i>
                <span>{{ app()->getLocale() == 'ar' ? 'تطوير مواقع وتطبيقات' : 'WEB & APPS' }}</span>
                <i>✦</i>
                <span>{{ app()->getLocale() == 'ar' ? 'إبداع بصري وموسيقي' : 'VISUALS & SONIC BRANDING' }}</span>
                <i>✦</i>
            @endfor
        </div>
    </div>

    <section class="home-manifesto" aria-label="{{ app()->getLocale() == 'ar' ? 'بيان كورد ديجيتال' : 'Cord Digital manifesto' }}" data-manifesto>
        <div class="home-manifesto__stage">
            <span class="home-manifesto__eyebrow"><i></i>{{ app()->getLocale() == 'ar' ? 'بياننا' : 'OUR MANIFESTO' }}</span>
            @if(app()->getLocale() == 'ar')
                <p class="home-manifesto__text">كورد ديجيتال هي بوابتك <em>للتواصل</em> <em>والعولمة</em> — استراتيجية وتسويق رقمي، تطوير مواقع وتطبيقات، إبداع بصري وموسيقي. من <em>القاهرة</em>، <em>للعالم</em>.</p>
            @else
                <p class="home-manifesto__text">Cord Digital is the way to <em>Communicate</em> &amp; <em>Globalize</em> — digital strategy, web &amp; apps, visuals &amp; sonic branding. Made in <em>Cairo</em>. Connected <em>everywhere</em>.</p>
            @endif
            <div class="home-manifesto__meter" aria-hidden="true"><span></span></div>
        </div>
    </section>

    <section class="home-story section-stage" id="about">
        <div class="story-heading" data-story-heading>
            <span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'عن كورد ديجيتال' : 'A little about us' }}</span>
            <h2>{{ app()->getLocale() == 'ar' ? 'شركة كورد ديجيتال للتسويق الالكتروني' : 'Cord Digital is the Way to Communicate & Globalize' }}</h2>
            <span class="story-heading__rule" aria-hidden="true"></span>
        </div>

        <div class="story-layout">
            <div class="story-visual" data-story-visual>
                @if(!empty($settings['about_image']))
                    <img class="story-visual__photo" src="{{ asset($settings['about_image']) }}" alt="{{ app()->getLocale() == 'ar' ? 'عن كورد ديجيتال' : 'About Cord Digital' }}" loading="lazy">
                @endif
                <div class="story-visual__image" aria-hidden="true"></div>
                <div class="story-visual__stamp"><span>CD</span><i>EST. 2015</i></div>
                <div class="story-visual__caption">{{ app()->getLocale() == 'ar' ? 'نصنع مساحة لعلامتك كي تتواصل وتنمو' : 'Building space for brands to connect and grow.' }}</div>
            </div>

            @php
                // The "why" settings are plain text with blank-line paragraphs: escape them
                // and keep the paragraphs (the raw output collapsed them into one block).
                $whyParagraphs = function ($text) {
                    $text = trim(html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    $paragraphs = collect(preg_split('/\R\s*\R/u', $text))
                        ->map(fn ($p) => trim(preg_replace('/\s+/u', ' ', $p)))
                        ->filter(fn ($p) => $p !== '');
                    return $paragraphs->isEmpty() ? collect(['-']) : $paragraphs;
                };
                $whyDir = app()->getLocale() == 'ar' ? 'rtl' : 'ltr';
            @endphp
            <div class="story-cards">
                <article class="story-card story-card--lead spotlight-card" data-tilt-card>
                    <div class="story-card__top"><span class="story-card__number">01</span><i class="story-card__symbol" aria-hidden="true">✳</i></div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'لماذا تختار كورد ديجيتال؟' : 'Why Cord Digital?' }}</h3>
                    <div class="story-copy" dir="{{ $whyDir }}">
                        @foreach($whyParagraphs($settings['why_one'][app()->getLocale()] ?? '') as $whyParagraph)<p>{{ $whyParagraph }}</p>@endforeach
                    </div>
                    <a class="story-card__link" href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
                </article>

                <article class="story-card story-card--secondary spotlight-card" data-tilt-card>
                    <div class="story-card__top"><span class="story-card__number">02</span><i class="story-card__symbol" aria-hidden="true">✺</i></div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'لماذا تختار كورد ديجيتال؟' : 'Why Cord Digital?' }}</h3>
                    <div class="story-copy" dir="{{ $whyDir }}">
                        @foreach($whyParagraphs($settings['why_two'][app()->getLocale()] ?? '') as $whyParagraph)<p>{{ $whyParagraph }}</p>@endforeach
                    </div>
                    <a class="story-card__link" href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
                </article>
            </div>
        </div>

        <div class="story-stats" aria-label="{{ app()->getLocale() == 'ar' ? 'أرقام كورد ديجيتال' : 'Cord Digital in numbers' }}">
            <header class="story-stats__header">
                <span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'أرقامنا' : 'The numbers behind the work' }}</span>
                <span class="story-stats__edition" aria-hidden="true">CD / 01—04</span>
            </header>
            <div class="story-stats__grid">
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">01</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value" data-odometer>{{ $settings['counter_one'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'عملاء' : 'Clients' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">02</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value" data-odometer>{{ $settings['counter_two'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'سابقة الأعمال' : 'Projects' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">03</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value" data-odometer>{{ $settings['counter_four'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'فناجين القهوة' : 'Coffee cups' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">04</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value" data-odometer>{{ $settings['counter_three'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'فروع' : 'Branches' }}</span></article>
            </div>
        </div>
    </section>

    @if(collect($benefits)->flatten(1)->isNotEmpty())
    <section class="home-services section-stage" id="services">
        <header class="section-heading">
            <span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'خدماتنا' : 'What we do' }}</span>
            <h2>{{ app()->getLocale() == 'ar' ? 'حلول متكاملة لعلامتك التجارية' : 'A connected team for every part of your growth.' }}</h2>
        </header>
        <div class="services-bento">
            @foreach($benefits as $benefitChunk)
                @foreach($benefitChunk as $benefit)
                    <article class="service-tile spotlight-card" data-tilt-card>
                        <span class="service-tile__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="service-tile__icon" aria-hidden="true"><i class="fas fa-arrow-up-right-from-square"></i></span>
                        <h3>{{ $benefit->title }}</h3>
                        <p>{{ $benefit->description }}</p>
                        <span class="service-tile__arrow" aria-hidden="true">↗</span>
                    </article>
                @endforeach
            @endforeach
        </div>
    </section>
    @endif

    @php
        $isArNews = app()->getLocale() == 'ar';
        $newsTotal = str_pad($news->count(), 2, '0', STR_PAD_LEFT);
        // Many stories use their title as the description: skip an excerpt that only repeats the title.
        $repeatsTitle = function ($title, $text) {
            $norm = fn ($s) => mb_substr(mb_strtolower(preg_replace('/[^\p{L}\p{N}]+/u', '', html_entity_decode(strip_tags((string) $s), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 0, 160);
            [$a, $b] = [$norm($title), $norm($text)];
            if ($a === '' || $b === '') return $b === '';
            if (str_starts_with($a, $b) || str_starts_with($b, $a)) return true;
            similar_text($a, $b, $percent);
            return $percent >= 85;
        };
    @endphp
    @if($news->count())
    <section class="home-newsroom" id="news" data-newsroom>
        <div class="nr-ticker" aria-hidden="true">
            <div class="nr-ticker__track">
                @for($loopTicker = 0; $loopTicker < 2; $loopTicker++)
                    @foreach($news as $singleNews)
                        <span class="nr-ticker__item"><b>{{ $isArNews ? 'الأخبار' : 'CORD JOURNAL' }}</b>{{ $singleNews->{'title_' . app()->getLocale()} }}</span>
                    @endforeach
                @endfor
            </div>
        </div>
        <div class="nr-stage">
            <div class="nr-ghost" aria-hidden="true"><span>{{ $isArNews ? 'الأخبار — كورد ديجيتال — الأخبار — كورد ديجيتال —' : 'NEWS — CORD JOURNAL — NEWS — CORD JOURNAL —' }}</span></div>
            <div class="nr-grid">
                <div class="nr-index">
                    <header class="nr-head">
                        <span class="nr-eyebrow"><i></i> {{ $isArNews ? 'الأخبار' : 'Cord Journal' }}</span>
                        <h2 class="nr-title">{{ $isArNews ? 'الأخبار' : 'Our News' }}</h2>
                    </header>
                    <ol class="nr-list">
                        @foreach($news as $singleNews)
                            @php
                                $newsTitle = $singleNews->{'title_' . app()->getLocale()};
                                $newsUrl = $isArNews ? url('ar/news/' . $singleNews->slug_ar) : url('news/' . $singleNews->slug_en);
                            @endphp
                            <li class="nr-item{{ $loop->first ? ' is-active' : '' }}" data-nr-item="{{ $loop->index }}">
                                <a class="nr-item__link" href="{{ $newsUrl }}" title="{{ $newsTitle }}">
                                    <span class="nr-item__media"><img src="{{ asset('storage/' . $singleNews->image) }}" alt="{{ $newsTitle }}" width="960" height="600" loading="lazy" decoding="async"></span>
                                    <span class="nr-item__meta"><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b><time datetime="{{ $singleNews->created_at->format('Y-m-d') }}">{{ $singleNews->created_at->format('d-m-Y') }}</time></span>
                                    <span class="nr-item__title">{{ $newsTitle }}</span>
                                    <span class="nr-item__body"><span class="nr-item__inner">
                                        @php $newsExcerpt = $singleNews->{'description_' . app()->getLocale()}; @endphp
                                        @unless($repeatsTitle($newsTitle, $newsExcerpt))
                                            <span class="nr-item__desc">{{ Str::limit(html_entity_decode(strip_tags((string) $newsExcerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 100) }}</span>
                                        @endunless
                                        <span class="nr-item__read">{{ $isArNews ? 'المزيد' : 'Read More' }} <i aria-hidden="true">↗</i></span></span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                    <a class="nr-more magnetic-link" href="{{ $isArNews ? url('/ar/news') : url('/news') }}">{{ $isArNews ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
                </div>
                <div class="nr-screen" aria-hidden="true">
                    <div class="nr-screen__frame">
                        @foreach($news as $singleNews)
                            <figure class="nr-shot{{ $loop->first ? ' is-active' : '' }}" data-nr-shot="{{ $loop->index }}">
                                <img src="{{ asset('storage/' . $singleNews->image) }}" alt="" width="960" height="600" loading="lazy" decoding="async">
                            </figure>
                        @endforeach
                        <span class="nr-screen__scan"></span>
                        <span class="nr-screen__corner nr-screen__corner--a"></span>
                        <span class="nr-screen__corner nr-screen__corner--b"></span>
                    </div>
                    <div class="nr-screen__hud">
                        <span class="nr-count"><b data-nr-current>01</b> / {{ $newsTotal }}</span>
                        <span class="nr-rail"><i data-nr-rail></i></span>
                    </div>
                    <span class="nr-bignum" data-nr-bignum>01</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    @php
        $faqs = \App\Models\Faq::orderBy('order')->get();
        $faqSection = \App\Models\FaqSection::first();
        // The Arabic title falls back when the stored one has no Arabic letters (the row holds "FAQs").
        $faqTitleAr = trim((string) ($faqSection->title_ar ?? ''));
        $faqTitleEn = trim((string) ($faqSection->title_en ?? ''));
        $title = app()->getLocale() == 'ar'
            ? (preg_match('/\p{Arabic}/u', $faqTitleAr) ? $faqTitleAr : 'الأسئلة الشائعة')
            : ($faqTitleEn !== '' ? $faqTitleEn : 'FAQs');
        $image = $faqSection && $faqSection->image
            ? asset('storage/' . $faqSection->image)
            : 'https://corddigital.com/storage/methodologies/t2vxNPr6y8RJe4YkjBjXggme0IEpwTsEbwRTJqY9.jpg';
    @endphp

    @if($faqs->count() > 0)
        @php
            $isArAsk = app()->getLocale() == 'ar';
            $askItems = $faqs->filter(fn ($faq) => ($isArAsk ? $faq->question_ar : $faq->question_en) && ($isArAsk ? $faq->answer_ar : $faq->answer_en))->values();
        @endphp
        <section class="home-askcord" id="faq" data-askcord>
            <div class="ask-wrap">
                <aside class="ask-side">
                    <span class="ask-eyebrow"><i></i> {{ $isArAsk ? 'إجابات واضحة' : 'Questions, answered' }}</span>
                    <h2 class="ask-title">{{ $title }}</h2>
                    <div class="ask-glyph" aria-hidden="true" data-ask-glyph>
                        @for($layer = 0; $layer < 14; $layer++)<span style="--l: {{ $layer }}">?</span>@endfor
                    </div>
                    <span class="ask-count" aria-hidden="true"><b data-ask-count>00</b> / {{ str_pad($askItems->count(), 2, '0', STR_PAD_LEFT) }}</span>
                </aside>
                <div class="ask-chat">
                    <div class="ask-chat__bar" aria-hidden="true">
                        <span class="ask-avatar">CD</span>
                        <span class="ask-chat__who"><b>CORD DIGITAL</b><i>{{ $isArAsk ? 'إجابات واضحة' : 'Questions, answered' }}</i></span>
                        <span class="ask-chat__dots"><i></i><i></i><i></i></span>
                    </div>
                    <div class="ask-thread" data-ask-thread data-lenis-prevent aria-live="polite">
                        @foreach($askItems as $faq)
                            @php
                                $question = $isArAsk ? $faq->question_ar : $faq->question_en;
                                $answer = $isArAsk ? $faq->answer_ar : $faq->answer_en;
                                $answerHtml = preg_replace('/(\+\d{10,15})/', '<a class="faq-call" dir="ltr" href="tel:$1"><i class="fas fa-phone-alt"></i> $1</a>', e($answer));
                            @endphp
                            <article class="ask-item" data-ask-item="{{ $loop->index }}">
                                <h3 class="ask-bubble ask-bubble--q">{{ $question }}</h3>
                                <div class="ask-bubble ask-bubble--a">
                                    <span class="ask-typing" aria-hidden="true"><i></i><i></i><i></i></span>
                                    <p>{!! $answerHtml !!}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="ask-chips" data-ask-chips data-lenis-prevent hidden>
                        @foreach($askItems as $faq)
                            <button type="button" class="ask-chip" data-ask-chip="{{ $loop->index }}"><span>{{ $isArAsk ? $faq->question_ar : $faq->question_en }}</span></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @php
        $isArIdeas = app()->getLocale() == 'ar';
        $ideasStamp = $isArIdeas ? 'رؤى التسويق • اخبار التسويق • رؤى التسويق • ' : 'IDEAS IN MOTION • MARKETING NEWS • IDEAS IN MOTION • MARKETING NEWS • ';
    @endphp
    @if($marketingNews->count())
    <section class="home-ideas" id="marketing-news" data-ideas>
        <div class="ideas-stage">
            <header class="ideas-head">
                <div class="ideas-head__copy">
                    <span class="ideas-eyebrow"><i></i> {{ $isArIdeas ? 'رؤى التسويق' : 'Ideas in motion' }}</span>
                    <h2 class="ideas-title">{{ $isArIdeas ? 'اخبار التسويق' : 'Marketing News' }}</h2>
                </div>
                <a class="ideas-more magnetic-link" href="{{ $isArIdeas ? url('/ar/marketing_news') : url('/marketing_news') }}">{{ $isArIdeas ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
            </header>
            <div class="ideas-stamp" aria-hidden="true">
                <svg viewBox="0 0 200 200" direction="ltr"><defs><path id="ideasStampPath" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs><text><textPath href="#ideasStampPath"@if(!$isArIdeas) textLength="485"@endif>{{ $ideasStamp }}</textPath></text></svg>
                <span class="ideas-stamp__core">↗</span>
            </div>
            <div class="ideas-desk">
                @foreach($marketingNews as $newsItem)
                    @php
                        $ideaTitle = $isArIdeas ? $newsItem->title_ar : $newsItem->title_en;
                        $ideaUrl = $isArIdeas ? url('/ar/marketing_news/' . $newsItem->slug_ar) : url('/marketing_news/' . $newsItem->slug_en);
                    @endphp
                    <div class="clip" data-clip="{{ $loop->index }}">
                        <a class="clip__paper" href="{{ $ideaUrl }}" title="{{ $ideaTitle }}" draggable="false">
                            <span class="clip__tape" aria-hidden="true"></span>
                            <span class="clip__media"><img src="{{ $newsItem->getImageUrlAttribute() }}" alt="{{ $ideaTitle }}" width="800" height="600" loading="lazy" decoding="async" draggable="false"></span>
                            <span class="clip__meta"><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b><span>{{ $isArIdeas ? 'التسويق' : 'MARKETING' }}</span><time datetime="{{ $newsItem->created_at->format('Y-m-d') }}">{{ $newsItem->created_at->format('Y-m-d') }}</time></span>
                            <h3 class="clip__title">{{ $ideaTitle }}</h3>
                            @php $ideaExcerpt = $isArIdeas ? $newsItem->description_ar : $newsItem->description_en; @endphp
                            @unless($repeatsTitle($ideaTitle, $ideaExcerpt))
                                <span class="clip__desc">{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags((string) $ideaExcerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 100) }}</span>
                            @endunless
                            <span class="clip__read">{{ $isArIdeas ? 'المزيد' : 'Read More' }} <i aria-hidden="true">↗</i></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($galleries->contains(fn ($gallery) => $gallery->media->isNotEmpty()))
    @php
        $isArWork = app()->getLocale() == 'ar';
        $orbitItems = $galleries->filter(fn ($gallery) => $gallery->media->isNotEmpty())->values();
    @endphp
    <section class="home-orbit" id="portfolio" data-orbit style="--orbit-count: {{ $orbitItems->count() }}">
        <div class="orbit-stage">
            <div class="orbit-backdrop" aria-hidden="true">
                <span class="orbit-backdrop__word" data-orbit-word>{{ $orbitItems->first()->title }}</span>
            </div>
            <header class="orbit-head">
                <div>
                    <span class="orbit-eyebrow"><i></i> {{ $isArWork ? 'من أعمالنا' : 'Selected work' }}</span>
                    <h2 class="orbit-title">{{ $isArWork ? 'سابقة الأعمال' : 'Made to move brands forward.' }}</h2>
                </div>
                <a class="orbit-link magnetic-link" href="{{ url($isArWork ? '/ar/case-study' : '/case-study') }}">{{ $isArWork ? 'دراسات الحالة' : 'Case studies' }} <span aria-hidden="true">↗</span></a>
            </header>
            <div class="orbit-scene">
                <div class="orbit-ring" data-orbit-ring>
                    @foreach($orbitItems as $gallery)
                        @php
                            $galleryMedia = $gallery->media->first();
                            $isVideo = \Illuminate\Support\Str::endsWith(strtolower($galleryMedia->file_name), ['.mp4', '.webm', '.ogg']);
                        @endphp
                        <article class="orbit-card{{ $loop->first ? ' is-front' : '' }}" data-orbit-card="{{ $loop->index }}" data-title="{{ $gallery->title }}">
                            <div class="orbit-card__media">
                                @if($isVideo)
                                    <video src="{{ $galleryMedia->url }}" muted loop playsinline preload="metadata" aria-label="{{ $gallery->title }}"></video>
                                @else
                                    <img src="{{ $galleryMedia->url }}" alt="{{ $gallery->title }}" width="640" height="800" loading="lazy" decoding="async">
                                @endif
                            </div>
                            <div class="orbit-card__cap">
                                <b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>
                                <h3>{{ $gallery->title }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
                <span class="orbit-floor" aria-hidden="true"></span>
            </div>
            <div class="orbit-hud" aria-hidden="true">
                <span class="orbit-hud__count"><b data-orbit-current>01</b> / {{ str_pad($orbitItems->count(), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="orbit-hud__dial"><i data-orbit-dial></i></span>
            </div>
        </div>
    </section>
    @endif
    <section id="partners" class="home-clients home-clients--stage section-stage">
        <div class="clients-ghost" aria-hidden="true"><div class="clients-ghost__track">@for($g = 0; $g < 2; $g++)<span>{{ app()->getLocale() == 'ar' ? 'شركاء النجاح' : 'IN GOOD COMPANY' }} <i>✦</i> {{ app()->getLocale() == 'ar' ? 'شركاء النجاح' : 'IN GOOD COMPANY' }} <i>✦</i></span>@endfor</div></div>
        <header class="section-heading section-heading--split">
            <div><span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'شركاء النجاح' : 'In good company' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'بعض عملائنا' : 'Some Of Our Clients' }}</h2></div>
            <a class="section-heading__link" href="{{ route(app()->getLocale() == 'ar' ? 'front.clients.page.ar' : 'front.clients.page') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
        </header>
        <div class="logo-marquee" aria-label="{{ app()->getLocale() == 'ar' ? 'عملاؤنا' : 'Our clients' }}"><div class="logo-marquee__track">
            @foreach($clients as $client)
                <div class="client-mark client-tile"><img src="{{ $client->client_image_url }}" decoding="async" alt="{{ app()->getLocale() == 'ar' ? $client->name_ar : $client->name_en }}"></div>
            @endforeach
        </div></div>
        <div class="logo-marquee logo-marquee--reverse" aria-hidden="true"><div class="logo-marquee__track">
            @foreach($clients->reverse() as $client)
                <div class="client-mark client-tile"><img src="{{ $client->client_image_url }}" decoding="async" alt=""></div>
            @endforeach
        </div></div>
    </section>

    <section class="home-contact section-stage" id="contact">
        <div class="contact-scene" aria-hidden="true">
            <canvas class="contact-scene__canvas" data-contact-canvas></canvas>
            <span class="contact-scene__halo contact-scene__halo--one"></span>
            <span class="contact-scene__halo contact-scene__halo--two"></span>
        </div>
        <div class="contact-editorial">
            <div class="contact-editorial__intro">
                <span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'ابدأ مشروعك' : 'Let’s make something matter' }}</span>
                <h2>{{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Get In Touch' }}</h2>
                <span class="contact-editorial__orbit" aria-hidden="true">CD<span>✳</span></span>
                @php
                    // Offices and direct lines come from the site settings (same source as the footer and office map).
                    $hcLocale = app()->getLocale();
                    $hcAr = $hcLocale == 'ar';
                    $hcAddress = $settings['address'][$hcLocale] ?? ($hcAr ? '١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر' : '19 El-Gihad Street, Al Agouzah, Beside Lebanon Square, Giza Governorate, Egypt');
                    $hcAddressUs = $settings['address_usa'][$hcLocale] ?? ($settings['address_usa']['en'] ?? 'Queens Blvd, Forest Hills NY 11375, United States');
                    $hcEmail = $settings['email'] ?? 'info@corddigital.com';
                    $hcPhone = $settings['phone'] ?? '+201022088753';
                @endphp
                <div class="contact-addresses">
                    <p>{{ $hcAddress }}</p>
                    <p>{{ $hcAddressUs }}</p>
                </div>
                <div class="contact-editorial__links">
                    <a href="mailto:{{ $hcEmail }}"><bdi>{{ $hcEmail }}</bdi> <span aria-hidden="true">↗</span></a>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $hcPhone) }}"><bdi dir="ltr">{{ $hcPhone }}</bdi> <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="contact-form-shell">
                <div class="contact-form-shell__header">
                    <span>{{ app()->getLocale() == 'ar' ? 'طلب مشروع جديد' : 'NEW PROJECT INQUIRY' }}</span>
                    <span aria-hidden="true">01 <i></i> 05</span>
                </div>
                <form method="POST" action="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="contact-form">
                    @csrf
                    @php $cfAr = app()->getLocale() == 'ar'; @endphp
                    <div class="messages"></div>
                    {{-- Numbered labels (01-05, as in the header) and example placeholders instead of repeated "Label :" text --}}
                    <label class="contact-field contact-field--name"><span><b aria-hidden="true">01</b>{{ $cfAr ? 'الاسم' : 'Name' }}</span><input type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder="{{ $cfAr ? 'اسمك بالكامل' : 'Your full name' }}" autocomplete="name" required></label>
                    <label class="contact-field contact-field--email"><span><b aria-hidden="true">02</b>{{ $cfAr ? 'البريد الإلكتروني' : 'Email' }}</span><input type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" inputmode="email" dir="ltr" required></label>
                    <label class="contact-field contact-field--phone"><span><b aria-hidden="true">03</b>{{ $cfAr ? 'الهاتف' : 'Phone' }}</span><input type="tel" name="phone" id="phone_field" value="{{ old('phone') }}" list="browsers" placeholder="{{ $cfAr ? 'مع رمز الدولة' : 'With country code' }}" autocomplete="tel" inputmode="tel" required>
                        <datalist id="browsers"><option value="+20">{{ $cfAr ? 'مصر' : 'Egypt' }}</option><option value="+966">{{ $cfAr ? 'السعودية' : 'Saudi Arabia' }}</option></datalist>
                    </label>
                    <label class="contact-field contact-field--subject"><span><b aria-hidden="true">04</b>{{ $cfAr ? 'الموضوع' : 'Subject' }}</span><input type="text" name="subject" id="subject_field" value="{{ old('subject') }}" placeholder="{{ $cfAr ? 'عن ماذا نتحدث؟' : 'What’s it about?' }}"></label>
                    <label class="contact-field contact-form__message"><span><b aria-hidden="true">05</b>{{ $cfAr ? 'رسالتك' : 'Your message' }}</span><textarea name="message" placeholder="{{ $cfAr ? 'احكِ لنا عن مشروعك' : 'Tell us about your project' }}" rows="3">{{ old('message') }}</textarea></label>
                    <button class="contact-submit magnetic-link" type="submit"><span>{{ app()->getLocale() == 'ar' ? 'ارسل' : 'Send' }}</span><i aria-hidden="true">↗</i></button>
                </form>
            </div>
        </div>
        @include('frontend.partials.office-map', [
            'variant' => 'home',
            'fallbackEmbed' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3453.1825994176047!2d31.1895271!3d30.0603!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145840c792ed5471%3A0x2fce18eb7e30c90b!2zQ29yZCBEaWdpdGFsIHwg2LTYsdmD2Kkg2KrYs9mI2YrZgiDYp9mE2YPYqtix2YjZhtmKIHwg2YjZg9in2YTYqSDYp9i52YTYp9mG2Yo!5e0!3m2!1sen!2seg!4v1730714511838!5m2!1sen!2seg',
        ])
    </section>
</main>
