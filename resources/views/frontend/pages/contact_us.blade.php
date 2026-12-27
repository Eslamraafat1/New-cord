@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact us')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar'
        ? 'تواصل مع كورد ديجيتال للتسويق الرقمي وSEO وتطوير المواقع والتطبيقات وأنظمة ERP. اتصل على +201022088753 أو راسلنا على info@corddigital.com. مكاتبنا في الجيزة بمصر ونيويورك بأمريكا.'
        : 'Contact Cord Digital for digital marketing, SEO, web and app development and ERP solutions. Call +201022088753 or email info@corddigital.com. Offices in Giza, Egypt and New York, USA.' }}">
@stop
@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@php
    $ar = app()->getLocale() == 'ar';
    $cEmail = $settings['email'] ?? 'info@corddigital.com';
    $cPhone = $settings['phone'] ?? '+201022088753';
    $cPhoneUs = $settings['phone_usa'] ?? '';
    $cWhats = preg_replace('/\D+/', '', $settings['whatsapp'] ?? '');
    $subjectValue = old('subject', request('subject'));
    $sent = session('success');
    $failed = session('failed') ?: session('error');
    $socials = collect([
        'facebook' => ['Facebook', 'fab fa-facebook-f'],
        'instagram' => ['Instagram', 'fab fa-instagram'],
        'linkedin' => ['LinkedIn', 'fab fa-linkedin-in'],
        'twitter' => ['X', 'fab fa-x-twitter'],
        'youtube' => ['YouTube', 'fab fa-youtube'],
        'behance' => ['Behance', 'fab fa-behance'],
        'tiktok' => ['TikTok', 'fab fa-tiktok'],
        'pinterest' => ['Pinterest', 'fab fa-pinterest'],
    ])->filter(fn ($v, $k) => !empty($settings[$k]) && $settings[$k] !== '-');
    $stampText = $ar ? 'القاهرة ✦ نيويورك ✦ كورد ديجيتال ✦ ' : 'CAIRO ✦ NEW YORK ✦ CORD DIGITAL ✦ ';
@endphp

@section('content')
    <main class="studio-contact cf-page" data-cf-page>
        <div class="studio-contact__header kh">
            <span class="studio-kicker"><i></i>{{ $ar ? 'كورد ديجيتال' : 'CORD DIGITAL' }}</span>
            <h1>{{ $ar ? 'تواصل معنا' : 'Contact Us' }}</h1>
            <p class="cf-hero__lead">{{ $ar ? 'لنبني شيئًا يستحق أن يُرى' : 'Good things start with a conversation' }}</p>
            <nav class="cf-hero__jump" aria-label="{{ $ar ? 'طرق التواصل' : 'Ways to reach us' }}">
                <a class="cf-pill cf-pill--solid" href="#cf-letter">{{ $ar ? 'اكتب لنا' : 'Write to us' }} <span aria-hidden="true">↓</span></a>
                @if($cWhats)
                    <a class="cf-pill" href="https://wa.me/{{ $cWhats }}" target="_blank" rel="noopener noreferrer nofollow"><i class="fab fa-whatsapp" aria-hidden="true"></i>{{ $ar ? 'واتساب' : 'WhatsApp' }}</a>
                @endif
                <a class="cf-pill" href="tel:{{ $cPhone }}"><i class="fas fa-phone-alt" aria-hidden="true"></i>{{ $ar ? 'اتصل بنا' : 'Call us' }}</a>
            </nav>
        </div>

        {{-- The letter: an editorial inquiry sheet on a navy stage --}}
        <section class="cf-letter" id="cf-letter" aria-labelledby="cf-letter-title" data-cf-letter>
            <span class="cf-letter__grain" aria-hidden="true"></span>
            <span class="cf-letter__glow" aria-hidden="true"></span>

            <div class="cf-letter__aside">
                <span class="cf-eyebrow"><i aria-hidden="true"></i>{{ $ar ? 'طلب مشروع جديد' : 'NEW PROJECT INQUIRY' }}</span>
                <h2 id="cf-letter-title" class="cf-letter__title" data-cf-lit>{{ $ar ? 'فكرتك التالية تبدأ هنا.' : 'Let’s make your next move matter.' }}</h2>
                <ol class="cf-index" aria-hidden="true" data-cf-index>
                    <li data-cf-step="name"><b>01</b><span>{{ $ar ? 'الاسم' : 'Name' }}</span><i></i></li>
                    <li data-cf-step="email"><b>02</b><span>{{ $ar ? 'البريد الإلكتروني' : 'Email' }}</span><i></i></li>
                    <li data-cf-step="phone"><b>03</b><span>{{ $ar ? 'الهاتف' : 'Phone' }}</span><i></i></li>
                    <li data-cf-step="subject"><b>04</b><span>{{ $ar ? 'الموضوع' : 'Subject' }}</span><i></i></li>
                    <li data-cf-step="message"><b>05</b><span>{{ $ar ? 'الرسالة' : 'Message' }}</span><i></i></li>
                </ol>
                <p class="cf-letter__direct">
                    {{ $ar ? 'أو راسلنا مباشرة على' : 'Or write directly to' }}
                    <a href="mailto:{{ $cEmail }}" dir="ltr">{{ $cEmail }}</a>
                </p>
            </div>

            <div class="cf-sheet" data-cf-sheet>
                <div class="cf-sheet__head">
                    <div>
                        <span class="cf-sheet__to">{{ $ar ? 'مرحبًا كورد ديجيتال،' : 'Hello Cord Digital,' }}</span>
                        <time class="cf-sheet__date" datetime="{{ now()->toDateString() }}">{{ now()->locale($ar ? 'ar' : 'en')->translatedFormat('j F Y') }}</time>
                    </div>
                    <svg class="cf-stamp" viewBox="0 0 120 120" aria-hidden="true" focusable="false" data-cf-stamp>
                        <defs><path id="cf-stamp-path" d="M60 60 m-44 0 a44 44 0 1 1 88 0 a44 44 0 1 1 -88 0" /></defs>
                        <circle cx="60" cy="60" r="56" class="cf-stamp__rim" />
                        <circle cx="60" cy="60" r="31" class="cf-stamp__core" />
                        <text class="cf-stamp__ring"><textPath href="#cf-stamp-path">{{ $stampText }}</textPath></text>
                        <text class="cf-stamp__mark" x="60" y="67" text-anchor="middle">CD</text>
                    </svg>
                </div>

                @if($sent)
                    <div class="cf-sent" role="status" tabindex="-1" data-cf-sent>
                        <span class="cf-sent__seal" aria-hidden="true">
                            <svg viewBox="0 0 52 52" focusable="false"><circle cx="26" cy="26" r="24" /><path d="M15 27.5l7.5 7.5L38 19" /></svg>
                        </span>
                        <h3 class="cf-sent__title">{{ $ar ? $sent : 'Message sent — thank you.' }}</h3>
                        <p class="cf-sent__text">{{ $ar ? 'سيتواصل معك فريقنا.' : 'Our team will get back to you.' }}</p>
                        <a class="cf-sent__again" href="{{ route($ar ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}#cf-letter" data-cf-again>{{ $ar ? 'اكتب رسالة أخرى' : 'Write another message' }} <span aria-hidden="true">↗</span></a>
                    </div>
                @endif

                <form method="POST" action="{{ route($ar ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="cf-form" data-cf-form data-cf-steps @if($sent) hidden @endif>
                    @csrf
                    <div class="messages" data-cf-summary role="alert">
                        @if($errors->any())
                            <p class="cf-alert"><b aria-hidden="true">!</b>{{ __('messages.have_some_errors') }}</p>
                        @elseif($failed)
                            <p class="cf-alert"><b aria-hidden="true">!</b>{{ $ar ? $failed : 'We couldn’t process your request. Please try again later.' }}</p>
                        @endif
                    </div>

                    <div class="cf-field cf-field--half @error('name') is-invalid @enderror" data-cf-field="name">
                        <div class="cf-field__box">
                            <input class="cf-field__input" type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder=" " autocomplete="name" maxlength="50" required aria-describedby="name_field_msg" @error('name') aria-invalid="true" @enderror>
                            <label class="cf-field__label" for="name_field"><b aria-hidden="true">01</b>{{ $ar ? 'اسمك' : 'Your name' }}<em aria-hidden="true">✱</em></label>
                            <span class="cf-field__line" aria-hidden="true"></span>
                            <span class="cf-field__tick" aria-hidden="true"></span>
                        </div>
                        <small class="cf-field__msg help-block with-errors" id="name_field_msg">@error('name'){{ $message }}@enderror</small>
                    </div>

                    <div class="cf-field cf-field--half @error('email') is-invalid @enderror" data-cf-field="email">
                        <div class="cf-field__box">
                            <input class="cf-field__input" type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder=" " autocomplete="email" inputmode="email" maxlength="150" dir="ltr" required aria-describedby="email_field_msg" @error('email') aria-invalid="true" @enderror>
                            <label class="cf-field__label" for="email_field"><b aria-hidden="true">02</b>{{ $ar ? 'بريدك الإلكتروني' : 'Email address' }}<em aria-hidden="true">✱</em></label>
                            <span class="cf-field__line" aria-hidden="true"></span>
                            <span class="cf-field__tick" aria-hidden="true"></span>
                        </div>
                        <small class="cf-field__msg help-block with-errors" id="email_field_msg">@error('email'){{ $message }}@enderror</small>
                    </div>

                    <div class="cf-field cf-field--phone @error('phone') is-invalid @enderror" data-cf-field="phone">
                        <div class="cf-field__box">
                            <input class="cf-field__input" type="tel" name="phone" id="phone_field" value="{{ old('phone') }}" placeholder=" " list="browsers" autocomplete="tel" inputmode="tel" maxlength="25" dir="ltr" required aria-describedby="phone_field_msg" @error('phone') aria-invalid="true" @enderror>
                            <datalist id="browsers"><option value="+20">{{ $ar ? 'مصر' : 'Egypt' }}</option><option value="+966">{{ $ar ? 'السعودية' : 'Saudi Arabia' }}</option></datalist>
                            <label class="cf-field__label" for="phone_field"><b aria-hidden="true">03</b>{{ $ar ? 'رقم الهاتف' : 'Phone number' }}<em aria-hidden="true">✱</em></label>
                            <span class="cf-field__line" aria-hidden="true"></span>
                            <span class="cf-field__tick" aria-hidden="true"></span>
                        </div>
                        <div class="cf-dial" role="group" aria-label="{{ $ar ? 'رمز الدولة' : 'Country code' }}">
                            <button type="button" class="cf-chip" data-cf-dial="+20" aria-pressed="false"><span>{{ $ar ? 'مصر' : 'Egypt' }}</span> <bdi dir="ltr">+20</bdi></button>
                            <button type="button" class="cf-chip" data-cf-dial="+966" aria-pressed="false"><span>{{ $ar ? 'السعودية' : 'Saudi Arabia' }}</span> <bdi dir="ltr">+966</bdi></button>
                        </div>
                        <small class="cf-field__msg help-block with-errors" id="phone_field_msg">@error('phone'){{ $message }}@enderror</small>
                    </div>

                    <div class="cf-field cf-field--subject @error('subject') is-invalid @enderror" data-cf-field="subject">
                        <div class="cf-field__box">
                            <input class="cf-field__input" type="text" name="subject" id="subject_field" value="{{ $subjectValue }}" placeholder=" " maxlength="191" aria-describedby="subject_field_msg" @error('subject') aria-invalid="true" @enderror>
                            <label class="cf-field__label" for="subject_field"><b aria-hidden="true">04</b>{{ $ar ? 'عن ماذا نتحدث؟' : 'What’s it about?' }}</label>
                            <span class="cf-field__line" aria-hidden="true"></span>
                            <span class="cf-field__tick" aria-hidden="true"></span>
                        </div>
                        {{-- Quick picks: filled by cordForms.js from the layout's service list (the popup's subject select). --}}
                        <div class="cf-chips" role="group" aria-label="{{ $ar ? 'اختيار سريع من خدماتنا' : 'Quick pick from our services' }}" data-cf-picks hidden></div>
                        <small class="cf-field__msg help-block with-errors" id="subject_field_msg">@error('subject'){{ $message }}@enderror</small>
                    </div>

                    <div class="cf-field cf-field--message studio-contact__message @error('message') is-invalid @enderror" data-cf-field="message">
                        <div class="cf-field__box">
                            <textarea class="cf-field__input form-control" name="message" id="message_field" rows="4" placeholder=" " maxlength="3000" aria-describedby="message_field_msg message_field_count" @error('message') aria-invalid="true" @enderror>{{ old('message', request('message')) }}</textarea>
                            <label class="cf-field__label" for="message_field"><b aria-hidden="true">05</b>{{ $ar ? 'احكِ لنا عن مشروعك' : 'Tell us about your project' }}</label>
                            <span class="cf-field__line" aria-hidden="true"></span>
                            <span class="cf-count" id="message_field_count" data-cf-count><bdi dir="ltr"><b>0</b> / 3000</bdi><span class="sr-only">{{ $ar ? 'حرف' : 'characters' }}</span></span>
                        </div>
                        <small class="cf-field__msg help-block with-errors" id="message_field_msg">@error('message'){{ $message }}@enderror</small>
                    </div>

                    <div class="cf-sign">
                        <p class="cf-sign__line" aria-hidden="true">
                            <span>{{ $ar ? 'مع التحية،' : 'Yours,' }}</span>
                            <strong data-cf-signature data-empty="{{ $ar ? 'اسمك هنا' : 'your name here' }}"></strong>
                        </p>
                        <p class="cf-sign__note"><em aria-hidden="true">✱</em> {{ $ar ? 'حقول مطلوبة' : 'Required fields' }}</p>
                        <button type="submit" class="cf-send" data-cf-send data-busy="{{ $ar ? 'جارٍ الإرسال…' : 'Sending…' }}">
                            <svg class="cf-send__ring" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="47" pathLength="100" class="cf-send__track" /><circle cx="50" cy="50" r="47" pathLength="100" class="cf-send__fill" /></svg>
                            <span class="cf-send__label">{{ $ar ? 'ارسل' : 'Send' }} <span aria-hidden="true">↗</span></span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Direct lines: every channel, one tap to open or copy --}}
        <section class="cf-channels" aria-labelledby="cf-channels-title">
            <div class="cf-channels__head">
                <span class="studio-kicker"><i></i>{{ $ar ? 'تواصل مباشر' : 'DIRECT LINES' }}</span>
                <h2 id="cf-channels-title">{{ $ar ? 'تفضّل التواصل المباشر؟' : 'Prefer a direct line?' }}</h2>
            </div>
            <div class="cf-bento" data-cf-bento>
                <article class="cf-card cf-card--email">
                    <i class="cf-card__icon fas fa-envelope" aria-hidden="true"></i>
                    <span class="cf-card__label">{{ $ar ? 'راسلنا' : 'Email us' }}</span>
                    <a class="cf-card__value" href="mailto:{{ $cEmail }}" dir="ltr">{{ $cEmail }}</a>
                    <div class="cf-card__actions">
                        <a class="cf-mini" href="mailto:{{ $cEmail }}">{{ $ar ? 'افتح البريد' : 'Open mail' }} <span aria-hidden="true">↗</span></a>
                        <button type="button" class="cf-mini cf-mini--copy" data-copy="{{ $cEmail }}" aria-label="{{ $ar ? 'انسخ البريد الإلكتروني' : 'Copy email' }}">{{ $ar ? 'نسخ' : 'Copy' }}</button>
                    </div>
                </article>
                <article class="cf-card cf-card--phone">
                    <i class="cf-card__icon fas fa-phone-alt" aria-hidden="true"></i>
                    <span class="cf-card__label">{{ $ar ? 'اتصل · القاهرة' : 'Call · Cairo' }}</span>
                    <a class="cf-card__value" href="tel:{{ $cPhone }}" dir="ltr">{{ $cPhone }}</a>
                    <div class="cf-card__actions">
                        <button type="button" class="cf-mini cf-mini--copy" data-copy="{{ $cPhone }}" aria-label="{{ $ar ? 'انسخ رقم الهاتف' : 'Copy phone number' }}">{{ $ar ? 'نسخ' : 'Copy' }}</button>
                    </div>
                </article>
                @if($cPhoneUs)
                    <article class="cf-card cf-card--phone">
                        <i class="cf-card__icon fas fa-phone-alt" aria-hidden="true"></i>
                        <span class="cf-card__label">{{ $ar ? 'اتصل · نيويورك' : 'Call · New York' }}</span>
                        <a class="cf-card__value" href="tel:{{ preg_replace('/[^\d+]/', '', $cPhoneUs) }}" dir="ltr">{{ $cPhoneUs }}</a>
                        <div class="cf-card__actions">
                            <button type="button" class="cf-mini cf-mini--copy" data-copy="{{ $cPhoneUs }}" aria-label="{{ $ar ? 'انسخ رقم الهاتف' : 'Copy phone number' }}">{{ $ar ? 'نسخ' : 'Copy' }}</button>
                        </div>
                    </article>
                @endif
                @if($cWhats)
                    <a class="cf-card cf-card--whatsapp" href="https://wa.me/{{ $cWhats }}" target="_blank" rel="noopener noreferrer nofollow">
                        <i class="cf-card__icon fab fa-whatsapp" aria-hidden="true"></i>
                        <span class="cf-card__label">{{ $ar ? 'واتساب' : 'WhatsApp' }}</span>
                        <span class="cf-card__value">{{ $ar ? 'ابدأ محادثة' : 'Start a chat' }} <span class="cf-card__arrow" aria-hidden="true">↗</span></span>
                    </a>
                @endif
                <a class="cf-card cf-card--messenger" href="https://m.me/corddigital" target="_blank" rel="noopener noreferrer nofollow">
                    <i class="cf-card__icon fab fa-facebook-messenger" aria-hidden="true"></i>
                    <span class="cf-card__label">Messenger</span>
                    <span class="cf-card__value">{{ $ar ? 'راسلنا' : 'Message us' }} <span class="cf-card__arrow" aria-hidden="true">↗</span></span>
                </a>
                @if($socials->isNotEmpty())
                    <div class="cf-card cf-card--social">
                        <span class="cf-card__label">{{ $ar ? 'تابعنا' : 'Follow the studio' }}</span>
                        <ul class="cf-socials">
                            @foreach($socials as $key => [$label, $icon])
                                <li><a href="{{ $settings[$key] }}" target="_blank" rel="noopener noreferrer nofollow" aria-label="{{ $label }}"><i class="{{ $icon }}" aria-hidden="true"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        @if(!empty($settings['contact_us_map']))
            <div class="studio-contact__map">
                @include('frontend.partials.office-map', ['variant' => 'page'])
            </div>
        @endif
    </main>
@endsection
