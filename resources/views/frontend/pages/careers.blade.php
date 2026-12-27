@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'وظائف' : 'Careers')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar'
        ? 'وظائف في كورد ديجيتال: قدّم على وظيفة أو تدريب، شاركنا خبرتك والفرصة التي تناسبك وارفع سيرتك الذاتية.'
        : 'Careers at Cord Digital: apply for a job or an internship, tell us where you want to make an impact and upload your resume.' }}">
@stop
@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@php
    $ar = app()->getLocale() == 'ar';
    // Dial code => [English, Arabic] country name (the datalist follows the page language).
    $dialCodes = [
        '+20' => ['Egypt', 'مصر'], '+966' => ['Saudi Arabia', 'السعودية'], '+213' => ['Algeria', 'الجزائر'],
        '+244' => ['Angola', 'أنغولا'], '+54' => ['Argentina', 'الأرجنتين'], '+61' => ['Australia', 'أستراليا'],
        '+43' => ['Austria', 'النمسا'], '+243' => ['DR Congo', 'الكونغو الديمقراطية'], '+973' => ['Bahrain', 'البحرين'],
        '+880' => ['Bangladesh', 'بنغلاديش'], '+32' => ['Belgium', 'بلجيكا'], '+55' => ['Brazil', 'البرازيل'],
        '+1' => ['Canada', 'كندا'], '+86' => ['China', 'الصين'], '+57' => ['Colombia', 'كولومبيا'],
        '+506' => ['Costa Rica', 'كوستاريكا'], '+53' => ['Cuba', 'كوبا'], '+45' => ['Denmark', 'الدنمارك'],
        '+358' => ['Finland', 'فنلندا'], '+33' => ['France', 'فرنسا'], '+49' => ['Germany', 'ألمانيا'],
        '+224' => ['Guinea', 'غينيا'], '+852' => ['Hong Kong', 'هونغ كونغ'], '+91' => ['India', 'الهند'],
        '+62' => ['Indonesia', 'إندونيسيا'], '+39' => ['Italy', 'إيطاليا'], '+81' => ['Japan', 'اليابان'],
        '+962' => ['Jordan', 'الأردن'], '+965' => ['Kuwait', 'الكويت'], '+961' => ['Lebanon', 'لبنان'],
        '+218' => ['Libya', 'ليبيا'], '+52' => ['Mexico', 'المكسيك'], '+212' => ['Morocco', 'المغرب'],
        '+64' => ['New Zealand', 'نيوزيلندا'], '+227' => ['Niger', 'النيجر'], '+850' => ['North Korea', 'كوريا الشمالية'],
        '+968' => ['Oman', 'عُمان'], '+970' => ['Palestine', 'فلسطين'], '+51' => ['Peru', 'بيرو'],
        '+63' => ['Philippines', 'الفلبين'], '+48' => ['Poland', 'بولندا'], '+351' => ['Portugal', 'البرتغال'],
        '+974' => ['Qatar', 'قطر'], '+40' => ['Romania', 'رومانيا'], '+7' => ['Russia', 'روسيا'],
        '+65' => ['Singapore', 'سنغافورة'], '+34' => ['Spain', 'إسبانيا'], '+249' => ['Sudan', 'السودان'],
        '+46' => ['Sweden', 'السويد'], '+963' => ['Syria', 'سوريا'], '+886' => ['Taiwan', 'تايوان'],
        '+216' => ['Tunisia', 'تونس'], '+971' => ['United Arab Emirates', 'الإمارات العربية المتحدة'], '+84' => ['Vietnam', 'فيتنام'],
        '+260' => ['Zambia', 'زامبيا'], '+380' => ['Ukraine', 'أوكرانيا'], '+992' => ['Tajikistan', 'طاجيكستان'],
        '+221' => ['Senegal', 'السنغال'], '+56' => ['Chile', 'تشيلي'], '+503' => ['El Salvador', 'السلفادور'],
    ];
    $types = ['موظف' => $ar ? 'موظف' : 'Employee', 'تدريب' => $ar ? 'تدريب' : 'Internship'];
    $sent = session('success');
    $failed = session('failed') ?: session('error');
    $cEmail = $settings['email'] ?? 'info@corddigital.com';
    $cPhone = $settings['phone'] ?? '+201022088753';
@endphp

@section('content')
<main class="careers-page cf-page" data-cf-page>
    <section class="careers-hero kh">
        <div class="careers-hero__orbit" aria-hidden="true"></div>
        <span class="careers-hero__eyebrow"><i></i> {{ $ar ? 'انضم إلى كورد ديجيتال' : 'CAREERS AT CORD DIGITAL' }}</span>
        <h1>{{ $ar ? 'مساحة لطموحك. أثر يتجاوز الحدود.' : 'Bring your ambition. Make work that travels.' }}</h1>
        <p>{{ $ar ? 'نبحث عن عقول فضولية وأشخاص يحبون صناعة الفرق. شاركنا خبرتك والفرصة التي تناسبك.' : 'We look for curious minds and people who care about making a difference. Tell us where you want to make an impact.' }}</p>
        <span class="careers-hero__index" aria-hidden="true">CD / PEOPLE</span>
    </section>

    <section class="cf-letter cf-letter--careers" id="cf-letter" aria-labelledby="cf-letter-title" data-cf-letter>
        <span class="cf-letter__grain" aria-hidden="true"></span>
        <span class="cf-letter__glow" aria-hidden="true"></span>

        <div class="cf-letter__aside">
            <span class="cf-eyebrow"><i aria-hidden="true"></i>{{ $ar ? 'قدّم الآن' : 'APPLY NOW' }}</span>
            <h2 id="cf-letter-title" class="cf-letter__title" data-cf-lit>{{ $ar ? 'شاركنا خبرتك والفرصة التي تناسبك.' : 'Tell us where you want to make an impact.' }}</h2>
            <ol class="cf-index" aria-hidden="true" data-cf-index>
                <li data-cf-step="name"><b>01</b><span>{{ $ar ? 'الاسم' : 'Name' }}</span><i></i></li>
                <li data-cf-step="email"><b>02</b><span>{{ $ar ? 'البريد الإلكتروني' : 'Email' }}</span><i></i></li>
                <li data-cf-step="phone"><b>03</b><span>{{ $ar ? 'الهاتف' : 'Phone' }}</span><i></i></li>
                <li data-cf-step="subject"><b>04</b><span>{{ $ar ? 'النوع' : 'Type' }}</span><i></i></li>
                <li data-cf-step="position"><b>05</b><span>{{ $ar ? 'الوظيفة' : 'Position' }}</span><i></i></li>
                <li data-cf-step="message"><b>06</b><span>{{ $ar ? 'الرسالة' : 'Message' }}</span><i></i></li>
                <li data-cf-step="resume"><b>07</b><span>{{ $ar ? 'السيرة الذاتية' : 'Resume' }}</span><i></i></li>
            </ol>
            <ul class="cf-letter__lines">
                <li><span>@lang('system.address')</span><p>{{ $settings['address'][app()->getLocale()] ?? '-' }}</p><p>{{ $settings['address_usa'][app()->getLocale()] ?? '-' }}</p></li>
                <li><span>@lang('system.email')</span><a href="mailto:{{ $cEmail }}" dir="ltr">{{ $cEmail }}</a></li>
                <li><span>@lang('system.phone')</span><a href="tel:{{ $cPhone }}" dir="ltr">{{ $cPhone }}</a></li>
            </ul>
        </div>

        <div class="cf-sheet" data-cf-sheet>
            <div class="cf-sheet__head">
                <div>
                    <span class="cf-sheet__to">{{ $ar ? 'مرحبًا فريق كورد ديجيتال،' : 'Hello Cord Digital team,' }}</span>
                    <time class="cf-sheet__date" datetime="{{ now()->toDateString() }}">{{ now()->locale($ar ? 'ar' : 'en')->translatedFormat('j F Y') }}</time>
                </div>
                <svg class="cf-stamp" viewBox="0 0 120 120" aria-hidden="true" focusable="false" data-cf-stamp>
                    <defs><path id="cf-stamp-path" d="M60 60 m-44 0 a44 44 0 1 1 88 0 a44 44 0 1 1 -88 0" /></defs>
                    <circle cx="60" cy="60" r="56" class="cf-stamp__rim" />
                    <circle cx="60" cy="60" r="31" class="cf-stamp__core" />
                    <text class="cf-stamp__ring"><textPath href="#cf-stamp-path">{{ $ar ? 'كورد ديجيتال ✦ وظائف ✦ كورد ديجيتال ✦ وظائف ✦ ' : 'CORD DIGITAL ✦ CAREERS ✦ CORD DIGITAL ✦ CAREERS ✦ ' }}</textPath></text>
                    <text class="cf-stamp__mark" x="60" y="67" text-anchor="middle">CD</text>
                </svg>
            </div>

            @if($sent)
                <div class="cf-sent" role="status" tabindex="-1" data-cf-sent>
                    <span class="cf-sent__seal" aria-hidden="true">
                        <svg viewBox="0 0 52 52" focusable="false"><circle cx="26" cy="26" r="24" /><path d="M15 27.5l7.5 7.5L38 19" /></svg>
                    </span>
                    <h3 class="cf-sent__title">{{ $ar ? $sent : 'Application sent — thank you.' }}</h3>
                    <p class="cf-sent__text">{{ $ar ? 'سيتواصل معك فريقنا.' : 'Our team will get back to you.' }}</p>
                    <a class="cf-sent__again" href="{{ route($ar ? 'careers.page.ar' : 'careers.page') }}#cf-letter" data-cf-again>{{ $ar ? 'أرسل طلبًا آخر' : 'Send another application' }} <span aria-hidden="true">↗</span></a>
                </div>
            @endif

            {{-- Posts to the contact store (it saves the resume upload); the Arabic route keeps server messages in Arabic. --}}
            <form method="POST" action="{{ route($ar ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="cf-form" enctype="multipart/form-data" data-cf-form data-cf-steps @if($sent) hidden @endif>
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
                        <datalist id="browsers">
                            @foreach($dialCodes as $code => [$countryEn, $countryAr])
                                <option value="{{ $code }}">{{ $ar ? $countryAr : $countryEn }}</option>
                            @endforeach
                        </datalist>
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

                <fieldset class="cf-field cf-field--choice @error('subject') is-invalid @enderror" data-cf-field="subject" aria-describedby="subject_field_msg">
                    <legend class="cf-field__legend"><b aria-hidden="true">04</b>{{ $ar ? 'نوع الطلب' : 'I’m applying for' }}</legend>
                    <div class="cf-chips cf-chips--choice">
                        @foreach($types as $value => $label)
                            <label class="cf-choice">
                                <input type="radio" name="subject" value="{{ $value }}" @if($loop->first) id="subject_field" @endif {{ old('subject') == $value ? 'checked' : '' }}>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <small class="cf-field__msg help-block with-errors" id="subject_field_msg">@error('subject'){{ $message }}@enderror</small>
                </fieldset>

                <div class="cf-field @error('position') is-invalid @enderror" data-cf-field="position">
                    <div class="cf-field__box">
                        <input class="cf-field__input" type="text" name="position" id="position_field" value="{{ old('position') }}" placeholder=" " maxlength="255" aria-describedby="position_field_msg" @error('position') aria-invalid="true" @enderror>
                        <label class="cf-field__label" for="position_field"><b aria-hidden="true">05</b>{{ $ar ? 'الوظيفة المطلوبة' : 'Desired position' }}</label>
                        <span class="cf-field__line" aria-hidden="true"></span>
                        <span class="cf-field__tick" aria-hidden="true"></span>
                    </div>
                    <small class="cf-field__msg help-block with-errors" id="position_field_msg">@error('position'){{ $message }}@enderror</small>
                </div>

                <div class="cf-field cf-field--message @error('message') is-invalid @enderror" data-cf-field="message">
                    <div class="cf-field__box">
                        <textarea class="cf-field__input form-control" name="message" id="message_field" rows="3" placeholder=" " maxlength="3000" aria-describedby="message_field_msg message_field_count" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        <label class="cf-field__label" for="message_field"><b aria-hidden="true">06</b>@lang('system.message')</label>
                        <span class="cf-field__line" aria-hidden="true"></span>
                        <span class="cf-count" id="message_field_count" data-cf-count><bdi dir="ltr"><b>0</b> / 3000</bdi><span class="sr-only">{{ $ar ? 'حرف' : 'characters' }}</span></span>
                    </div>
                    <small class="cf-field__msg help-block with-errors" id="message_field_msg">@error('message'){{ $message }}@enderror</small>
                </div>

                <div class="cf-field cf-field--file @error('resume') is-invalid @enderror" data-cf-field="resume">
                    <span class="cf-field__legend" id="resume_field_label"><b aria-hidden="true">07</b>{{ $ar ? 'ارفع سيرتك الذاتية' : 'Upload your resume' }}</span>
                    <label class="cf-drop" data-cf-drop>
                        <input type="file" name="resume" class="cf-drop__input" id="resume_field" accept=".pdf,.doc,.docx" data-cf-maxkb="5000" aria-labelledby="resume_field_label" aria-describedby="resume_field_hint resume_field_msg">
                        <span class="cf-drop__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 16V4m0 0l-5 5m5-5l5 5M5 20h14" /></svg></span>
                        <span class="cf-drop__text">
                            <strong data-cf-drop-name data-empty="{{ $ar ? 'اسحب الملف هنا أو اختر ملفًا' : 'Drop your file here or browse' }}">{{ $ar ? 'اسحب الملف هنا أو اختر ملفًا' : 'Drop your file here or browse' }}</strong>
                            <small id="resume_field_hint">PDF / Word · {{ $ar ? 'حتى 5 ميجابايت' : 'up to 5 MB' }}</small>
                        </span>
                    </label>
                    <button type="button" class="cf-drop__clear" data-cf-drop-clear hidden aria-label="{{ $ar ? 'إزالة الملف' : 'Remove file' }}"><span aria-hidden="true">×</span></button>
                    <small class="cf-field__msg help-block with-errors" id="resume_field_msg">@error('resume'){{ $message }}@enderror</small>
                </div>

                <div class="cf-sign">
                    <p class="cf-sign__line" aria-hidden="true">
                        <span>{{ $ar ? 'مع التحية،' : 'Yours,' }}</span>
                        <strong data-cf-signature data-empty="{{ $ar ? 'اسمك هنا' : 'your name here' }}"></strong>
                    </p>
                    <p class="cf-sign__note"><em aria-hidden="true">✱</em> {{ $ar ? 'حقول مطلوبة' : 'Required fields' }}</p>
                    <button type="submit" class="cf-send" data-cf-send data-busy="{{ $ar ? 'جارٍ الإرسال…' : 'Sending…' }}">
                        <svg class="cf-send__ring" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="47" pathLength="100" class="cf-send__track" /><circle cx="50" cy="50" r="47" pathLength="100" class="cf-send__fill" /></svg>
                        <span class="cf-send__label">{{ ucfirst(__('system.send')) }} <span aria-hidden="true">↗</span></span>
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection
