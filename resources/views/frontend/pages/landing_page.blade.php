<!DOCTYPE html>
{{-- WAN (a Cord Digital client) contact card. Standalone page; its content is Arabic only, in both
     /page/landing-page and /ar/page/landing-page, so it is always lang=ar dir=rtl, canonicalised to the
     Arabic URL, and has no language switch (there is no English version). --}}
@php
    $lpArUrl = preg_replace('#^http://#i', 'https://', route('landing-page.page.ar'));
    $lpFlash = $errors->any() || session('failed') || session('error') || session('success');
@endphp
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>تواصل معنا | وان</title>
    <meta name="description" content="تواصل مع وان: العنوان ورقم الهاتف والبريد الإلكتروني، أو أرسل رسالتك مباشرة من خلال النموذج.">
    <link rel="canonical" href="{{ $lpArUrl }}">
    <link rel="alternate" hreflang="ar" href="{{ $lpArUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $lpArUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/landing_page.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/landing_page.css')), 0, 10) }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @if($lpFlash)
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css" rel="stylesheet">
    @endif
</head>
<body>
<div class="container">
    <div class="imagee">
        <a href="{{ url('/') }}">
            <img class="imaego" src="{{ asset('assets/frontend/img/wan-logo.png') }}" alt="وان" width="180" height="80" decoding="async">
        </a>
    </div>
    <div class="content">
        <div class="left-side">
            <div class="address details">
              <i class="fas fa-map-marker-alt"></i>
              <div class="topic font-title">العنوان</div>
              <div class="text-one font-title"> 3561 - سليمان بن عبدالملك بن مروان - حي طويق - 8496</div>
            </div>
            
            <div class="phone details">
                <a href="tel:0112962599" class="phone-2">
                    <i class="fas fa-phone-alt"></i>
                    <div class="topic font-title">التليفون</div>
                    <div class="text-one number font-title" dir="ltr">0112962599</div>
                </a>
            </div>
            
            <div class="email details">
                <i class="fas fa-envelope"></i>
                <div class="topic font-title">الايميل</div>
                <div class="text-one font-title"><a href="mailto:info@wan.com.sa" dir="ltr">info@wan.com.sa</a></div>
            </div>
            
            <div style="display: flex">
                <div class="details face">
                    <a href="https://www.facebook.com/profile.php?id=61554500860586" target="_blank" rel="noopener" aria-label="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                </div>

                <div class="details face">
                    <a href="https://www.instagram.com/wanupvc/" target="_blank" rel="noopener" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>

                <div class="details face">
                    <a href="https://twitter.com/wan21477" target="_blank" rel="noopener" aria-label="X">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
        <hr class="rightt">
        <div class="right-side">
            <h1 class="topic-text font-title">تواصل معنا</h1>
            <p class="font-title">أرسل لنا استفسارك من خلال النموذج، وسنتواصل معك في أقرب وقت.</p>
            <form action="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" method="post">
                @csrf

                <div class="input-box">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        id="name_field"
                        aria-describedby="emailHelp"
                        value="{{ old('name') }}"
                        placeholder="الاسم :"
                    />
                </div>

                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="input-box">
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        id="phone_field"
                        aria-describedby="phoneHelp"
                        placeholder="الهاتف :"
                        value="{{ old('phone') }}"
                    />
                </div>

                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="input-box">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        id="email_field"
                        aria-describedby="emailHelp"
                        placeholder="البريد الالكتروني :"
                        value="{{ old('email') }}"
                    />
                </div>

                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="input-box">
                    <input
                        type="text"
                        name="subject"
                        class="form-control"
                        id="subject_field"
                        aria-describedby="subjectHelp"
                        placeholder="الموضوع :"
                        value="{{ old('subject') }}"
                    />
                </div>

                @error('subject')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="input-box message-box">
                    <textarea class="form-control"
                              placeholder="الرسالة الخاصة بك"
                              rows="3"
                              name="message">{{ old('message') }}</textarea>
                </div>

                @error('message')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="buttonn sendd">
                    <button class="form-btn font-title">ارسل الان</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($lpFlash)
<script src="{{ asset('assets/frontend/dependencies/jquery/jquery.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<script>
    @if($errors->any())
        toastr.error(@json(__('messages.have_some_errors')));
    @endif
    {{-- The contact controller flashes 'error' (older code used 'failed'). --}}
    @if(session('failed') || session('error'))
        toastr.error(@json(session('failed') ?: session('error')));
    @endif
    @if(session('success'))
        toastr.success(@json(session('success')));
    @endif
</script>
@endif

</body>
</html>
