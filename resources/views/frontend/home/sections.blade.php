<main class="cord-home" id="cord-home">
    <section id="slider" class="home-showcase" aria-label="{{ app()->getLocale() == 'ar' ? 'شرائح العرض' : 'Featured slides' }}">
        <div class="owl-carousel owl-home owl-theme">
            @foreach($sliders as $slider)
                <article class="item hero-slide" data-hero-slide>
                    <img class="lazyload hero-slide__image" data-src="{{ $slider->slider_background_image }}" alt="{{ app()->getLocale() == 'ar' ? $slider->alt_image_ar : $slider->alt_image_en }}">
                    <div class="hero-slide__veil" aria-hidden="true"></div>
                    <div class="hero-slide__texture" aria-hidden="true"></div>
                    <div class="hero-slide__index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} <i></i> {{ str_pad($loop->count, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="hero-slide__frame" id="large-header">
                        <div class="hero-slide__copy" id="title">
                            <span class="hero-kicker">CORD DIGITAL <i aria-hidden="true"></i> {{ app()->getLocale() == 'ar' ? 'إبداع رقمي' : 'DIGITAL CREATIVITY' }}</span>
                            <h1 class="hero-slide__title span-slider">{{ app()->getLocale() == 'ar' ? $slider->title_ar : $slider->title_en }}</h1>
                            <p class="hero-slide__description">{{ app()->getLocale() == 'ar' ? $slider->description_ar : $slider->description_en }}</p>
                            <a class="hero-slide__button magnetic-link" href="{{ url(app()->getLocale() == 'ar' ? '/ar/Contact' : '/Contact') }}">
                                <span>{{ app()->getLocale() == 'ar' ? 'اتصل بنا' : 'Contact ' }}</span><i aria-hidden="true">↗</i>
                            </a>
                        </div>
                        <div class="hero-slide__deck" aria-hidden="true">
                            <div class="hero-deck-card hero-deck-card--back-2"></div>
                            <div class="hero-deck-card hero-deck-card--back-1"></div>
                            <div class="hero-deck-card hero-deck-card--front" data-hero-next title="{{ app()->getLocale() == 'ar' ? 'الشريحة التالية' : 'Next slide' }}">
                                <img class="lazyload" data-src="{{ $slider->slider_background_image }}" alt="">
                                <div class="hero-deck-card__caption">
                                    <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($loop->count, 2, '0', STR_PAD_LEFT) }} · {{ app()->getLocale() == 'ar' ? 'التالي ↗' : 'NEXT ↗' }}</span>
                                    <strong>{{ app()->getLocale() == 'ar' ? $slider->title_ar : $slider->title_en }}</strong>
                                </div>
                            </div>
                        </div>
                        <canvas id="demo-canvas" aria-hidden="true"></canvas>
                    </div>
                    <div class="hero-slide__side-note" aria-hidden="true">{{ app()->getLocale() == 'ar' ? 'من القاهرة إلى العالم' : 'CAIRO · NEW YORK · EVERYWHERE' }}</div>
                </article>
            @endforeach
        </div>
        <div class="hero-progress" aria-hidden="true"><span></span></div>
        <div class="hero-scroll-cue"><span>{{ app()->getLocale() == 'ar' ? 'اكتشف المزيد' : 'SCROLL TO EXPLORE' }}</span><i></i></div>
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

            <div class="story-cards">
                <article class="story-card story-card--lead spotlight-card" data-tilt-card>
                    <div class="story-card__top"><span class="story-card__number">01</span><i class="story-card__symbol" aria-hidden="true">✳</i></div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'لماذا تختار كورد ديجيتال؟' : 'Why Cord Digital?' }}</h3>
                    <div class="story-copy show-en">
                        {!! $settings['why_one'][app()->getLocale()] ?? '-' !!}
                    </div>
                    <div class="story-copy show-ar" dir="rtl">
                        {!! $settings['why_one'][app()->getLocale()] ?? '-' !!}
                    </div>
                    <a class="story-card__link" href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
                </article>

                <article class="story-card story-card--secondary spotlight-card" data-tilt-card>
                    <div class="story-card__top"><span class="story-card__number">02</span><i class="story-card__symbol" aria-hidden="true">✺</i></div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'لماذا تختار كورد ديجيتال؟' : 'Why Cord Digital?' }}</h3>
                    <div class="story-copy show-en">
                        {!! $settings['why_two'][app()->getLocale()] ?? '-' !!}
                    </div>
                    <div class="story-copy show-ar" dir="rtl">
                        {!! $settings['why_two'][app()->getLocale()] ?? '-' !!}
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
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">01</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value count" data-count-up>{{ $settings['counter_one'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'عملاء' : 'Clients' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">02</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value count" data-count-up>{{ $settings['counter_two'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'سابقة الأعمال' : 'Projects' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">03</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value count" data-count-up>{{ $settings['counter_four'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'فناجين القهوة' : 'Coffee cups' }}</span></article>
                <article class="story-stat" data-stat-card><span class="story-stat__index" aria-hidden="true">04</span><span class="story-stat__orbit" aria-hidden="true"></span><span class="story-stat__value count" data-count-up>{{ $settings['counter_three'] ?? '-' }}</span><span class="story-stat__label">{{ app()->getLocale() == 'ar' ? 'فروع' : 'Branches' }}</span></article>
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

    <section class="home-journal section-stage" id="news">
        <header class="section-heading section-heading--split">
            <div><span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'الأخبار' : 'Cord Journal' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'الأخبار' : 'Our News' }}</h2></div>
            <a class="section-heading__link" href="{{ app()->getLocale() == 'ar' ? url('/ar/news') : url('/news') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
        </header>
        <div class="journal-grid">
            @foreach($news as $singleNews)
                <a class="journal-card" title="{{ $singleNews->{'title_' . app()->getLocale()} }}" href="{{ app()->getLocale() == 'ar' ? url('ar/news/' . $singleNews->slug_ar) : url('news/' . $singleNews->slug_en) }}">
                    <div class="journal-card__media"><img title="{{ $singleNews->{'title_' . app()->getLocale()} }}" src="{{ asset('storage/' . $singleNews->image) }}" alt="{{ $singleNews->{'title_' . app()->getLocale()} }}"><span class="journal-card__arrow" aria-hidden="true">↗</span></div>
                    <div class="journal-card__meta"><time>{{ $singleNews->created_at->format('d-m-Y') }}</time><span>{{ app()->getLocale() == 'ar' ? 'الأخبار' : 'CORD JOURNAL' }}</span></div>
                    <h3 title="{{ $singleNews->{'title_' . app()->getLocale()} }}">{{ $singleNews->{'title_' . app()->getLocale()} }}</h3>
                    <p title="{{ $singleNews->{'title_' . app()->getLocale()} }}">{{ Str::limit($singleNews->{'description_' . app()->getLocale()}, 100) }}</p>
                    <span class="journal-card__read">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'Read More' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    @php
        $faqs = \App\Models\Faq::orderBy('order')->get();
        $faqSection = \App\Models\FaqSection::first();
        $title = app()->getLocale() == 'ar'
            ? ($faqSection->title_ar ?? 'الأسئلة الشائعة')
            : ($faqSection->title_en ?? 'FAQs');
        $image = $faqSection && $faqSection->image
            ? asset('storage/' . $faqSection->image)
            : 'https://corddigital.com/storage/methodologies/t2vxNPr6y8RJe4YkjBjXggme0IEpwTsEbwRTJqY9.jpg';
    @endphp

    @if($faqs->count() > 0)
        <section class="home-faq section-stage" id="faq">
            <div class="faq-editorial">
                <div class="faq-editorial__visual">
                    <img src="{{ $image }}" alt="FAQ Image">
                    <span class="faq-editorial__label">CORD DIGITAL <i></i> FAQ</span>
                    <span class="faq-editorial__index" aria-hidden="true">03</span>
                </div>
                <div class="faq-editorial__content">
                    <header class="section-heading">
                        <span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'إجابات واضحة' : 'Questions, answered' }}</span>
                        <h2>{{ $title }}</h2>
                    </header>
                    <div class="faq-pages">
                        @php $faqChunks = $faqs->chunk(5); @endphp
                        @foreach($faqChunks as $chunkIndex => $chunk)
                            <div class="faq-page" data-page="{{ $chunkIndex }}" style="{{ $chunkIndex > 0 ? 'display:none;' : '' }}">
                                @foreach($chunk as $faq)
                                    @php
                                        $question = app()->getLocale() == 'ar' ? $faq->question_ar : $faq->question_en;
                                        $answer = app()->getLocale() == 'ar' ? $faq->answer_ar : $faq->answer_en;
                                        $answerHtml = preg_replace('/(\+\d{10,15})/','<a class="faq-call" dir="ltr" href="tel:$1"><i class="fas fa-phone-alt"></i> $1</a>', e($answer));
                                    @endphp
                                    @if($question && $answer)
                                        <article class="faq-item">
                                            <button class="faq-question" type="button" aria-expanded="false">{{ $question }}<span aria-hidden="true"></span></button>
                                            <div class="faq-answer"><div><p>{!! $answerHtml !!}</p></div></div>
                                        </article>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    @if($faqChunks->count() > 1)
                        <div class="faq-controls">
                            <button class="faq-arrow faq-prev" type="button" disabled aria-label="Previous questions">←</button>
                            <div class="faq-dots">
                                @foreach($faqChunks as $i => $chunk)
                                    <button type="button" class="faq-dot {{ $i === 0 ? 'active' : '' }}" data-dot="{{ $i }}" aria-label="Page {{ $i + 1 }}"></button>
                                @endforeach
                            </div>
                            <button class="faq-arrow faq-next" type="button" aria-label="Next questions">→</button>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="home-insights section-stage" id="marketing-news">
        <header class="section-heading section-heading--split">
            <div><span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'رؤى التسويق' : 'Ideas in motion' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'اخبار التسويق' : 'Marketing News' }}</h2></div>
            <a class="section-heading__link" href="{{ app()->getLocale() == 'ar' ? url('/ar/marketing_news') : url('/marketing_news') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
        </header>
        <div class="insights-track">
            @foreach($marketingNews as $newsItem)
                <a class="insight-card" href="{{ app()->getLocale() == 'ar' ? url('/ar/marketing_news/' . $newsItem->{'slug_ar'}) : url('/marketing_news/' . $newsItem->{'slug_en'}) }}">
                    <div class="insight-card__media"><img class="lazyload" data-src="{{ $newsItem->getImageUrlAttribute() }}" alt="{{ app()->getLocale() == 'ar' ? $newsItem->title_ar : $newsItem->title_en }}"><span aria-hidden="true">↗</span></div>
                    <div class="insight-card__meta"><span>{{ app()->getLocale() == 'ar' ? 'التسويق' : 'MARKETING' }}</span><time>{{ $newsItem->created_at->format('Y-m-d') }}</time></div>
                    <h3>{{ app()->getLocale() == 'ar' ? $newsItem->title_ar : $newsItem->title_en }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? \Illuminate\Support\Str::limit($newsItem->description_ar, 100) : \Illuminate\Support\Str::limit($newsItem->description_en, 100) }}</p>
                    <span class="insight-card__read">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'Read More' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    @if($galleries->contains(fn ($gallery) => $gallery->media->isNotEmpty()))
    <section class="home-portfolio section-stage" id="portfolio">
        <header class="section-heading section-heading--split">
            <div><span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'من أعمالنا' : 'Selected work' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'سابقة الأعمال' : 'Made to move brands forward.' }}</h2></div>
            <a class="section-heading__link" href="{{ url(app()->getLocale() == 'ar' ? '/ar/case-study' : '/case-study') }}">{{ app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case studies' }} <span aria-hidden="true">↗</span></a>
        </header>
        <div class="project-gallery">
            @foreach($galleries as $gallery)
                @php($galleryMedia = $gallery->media->first())
                @if($galleryMedia)
                    <article class="project-card">
                        <div class="project-card__media">
                            @if(\Illuminate\Support\Str::endsWith(strtolower($galleryMedia->file_name), ['.mp4', '.webm', '.ogg']))
                                <video src="{{ $galleryMedia->url }}" controls preload="metadata" aria-label="{{ $gallery->title }}"></video>
                            @else
                                <img src="{{ $galleryMedia->url }}" alt="{{ $gallery->title }}" loading="lazy">
                            @endif
                            <span class="project-card__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3>{{ $gallery->title }}</h3>
                    </article>
                @endif
            @endforeach
        </div>
    </section>
    @endif
    <section id="partners" class="home-clients section-stage">
        <header class="section-heading section-heading--split">
            <div><span class="eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'شركاء النجاح' : 'In good company' }}</span><h2>{{ app()->getLocale() == 'ar' ? 'بعض عملائنا' : 'Some Of Our Clients' }}</h2></div>
            <a class="section-heading__link" href="{{ url(app()->getLocale() == 'ar' ? '/ar/case-study' : '/case-study') }}">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'More' }} <span aria-hidden="true">↗</span></a>
        </header>
        <div class="logo-marquee" aria-label="{{ app()->getLocale() == 'ar' ? 'عملاؤنا' : 'Our clients' }}"><div class="logo-marquee__track">
            @foreach($clients as $client)
                <div class="client-mark"><img class="lazyload" data-src="{{ $client->client_image_url }}" alt="{{ app()->getLocale() == 'ar' ? $client->name_ar : $client->name_en }}"></div>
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
                <div class="contact-addresses">
                    <p>{{ app()->getLocale() == 'ar' ? '١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر' : '19 El-Gihad Street, Al Agouzah, Beside Lebanon Square, Giza Governorate, Egypt' }}</p>
                    <p>Queens Blvd, Forest Hills NY 11375, United States</p>
                </div>
                <div class="contact-editorial__links">
                    <a href="mailto:info@corddigital.com">info@corddigital.com <span aria-hidden="true">↗</span></a>
                    <a dir="ltr" href="tel:+201022088753">+201022088753 <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="contact-form-shell">
                <div class="contact-form-shell__header">
                    <span>{{ app()->getLocale() == 'ar' ? 'طلب مشروع جديد' : 'NEW PROJECT INQUIRY' }}</span>
                    <span aria-hidden="true">01 <i></i> 05</span>
                </div>
                <form method="POST" action="{{ route('front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="contact-form">
                    @csrf
                    <div class="messages"></div>
                    <label class="contact-field contact-field--name"><span>{{ app()->getLocale() == 'ar' ? 'الاسم :' : 'Name :' }}</span><input type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder="{{ app()->getLocale() == 'ar' ? 'الاسم :' : 'Name :' }}" autocomplete="name" required></label>
                    <label class="contact-field contact-field--email"><span>{{ app()->getLocale() == 'ar' ? 'البريد الالكتروني :' : 'Email :' }}</span><input type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder="{{ app()->getLocale() == 'ar' ? 'البريد الالكتروني :' : 'Email :' }}" autocomplete="email" required></label>
                    <label class="contact-field contact-field--phone"><span>{{ app()->getLocale() == 'ar' ? 'الهاتف :' : 'Phone :' }}</span><input type="text" name="phone" id="phone_field" value="{{ old('phone') }}" list="browsers" placeholder="{{ app()->getLocale() == 'ar' ? 'الهاتف :' : 'Phone :' }}" autocomplete="tel" required>
                        <datalist id="browsers"><option value="+20">Egypt</option><option value="+966">Saudi Arabia</option></datalist>
                    </label>
                    <label class="contact-field contact-field--subject"><span>{{ app()->getLocale() == 'ar' ? 'الموضوع :' : 'Subject :' }}</span><input type="text" name="subject" id="subject_field" value="{{ old('subject') }}" placeholder="{{ app()->getLocale() == 'ar' ? 'الموضوع :' : 'Subject :' }}"></label>
                    <label class="contact-field contact-form__message"><span>{{ app()->getLocale() == 'ar' ? 'الرسالة الخاصة بك' : 'Your Message' }}</span><textarea name="message" placeholder="{{ app()->getLocale() == 'ar' ? 'الرسالة الخاصة بك' : 'Your Message' }}" rows="3">{{ old('message') }}</textarea></label>
                    <button class="contact-submit magnetic-link" type="submit"><span>{{ app()->getLocale() == 'ar' ? 'ارسل' : 'Send' }}</span><i aria-hidden="true">↗</i></button>
                </form>
            </div>
        </div>
        <div class="contact-map-shell">
            <span class="contact-map__badge">{{ app()->getLocale() == 'ar' ? 'مقر كورد ديجيتال · القاهرة' : 'CORD DIGITAL · CAIRO STUDIO' }} <i aria-hidden="true">↗</i></span>
            <iframe class="contact-map" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3453.1825994176047!2d31.1895271!3d30.0603!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145840c792ed5471%3A0x2fce18eb7e30c90b!2zQ29yZCBEaWdpdGFsIHwg2LTYsdmD2Kkg2KrYs9mI2YrZgiDYp9mE2YPYqtix2YjZhtmKIHwg2YjZg9in2YTYqSDYp9i52YTYp9mG2Yo!5e0!3m2!1sen!2seg!4v1730714511838!5m2!1sen!2seg" title="Cord Digital location" width="100%" height="290" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
</main>
