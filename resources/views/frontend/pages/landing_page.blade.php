<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <title>وان</title>
    <link rel="canonical" href="{{ preg_replace('#^http://#i', 'https://', url()->current()) }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/landing_page.css') }}" />
    <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'>
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
<div class="container">
    <div class="imagee">
        <a href="{{ url('/') }}">
            <img class="imaego" src="{{ asset('assets/frontend/img/wan-logo.png') }}" alt="">
        </a>
    </div>
    <div class="content">
        <div class="left-side">
            <div class="address details">
              <i class="fas fa-map-marker-alt"></i>
              <div class="topic font-title">العنوان</div>
              <div class="text-one font-title" style="direction: rtl;"> 3561 - سليمان بن عبدالملك بن مروان - حي طويق - 8496</div>
            </div>
            
            <div class="phone details">
                <a href="tel:0112962599" class="phone-2">
                    <i class="fas fa-phone-alt"></i>
                    <div class="topic font-title">التليفون</div>
                    <div class="text-one number font-title">0112962599</div>
                </a>
            </div>
            
            <div class="email details">
                <i class="fas fa-envelope"></i>
                <div class="topic font-title">الايميل</div>
                <div class="text-one font-title">info@wan.com.sa</div>
            </div>
            
            <div style="display: flex">
                <div class="details face">
                    <a href="https://www.facebook.com/profile.php?id=61554500860586" target="_blank">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                </div>

                <div class="details face">
                    <a href="#!" target="_blank">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>

                <div class="details face">
                    <a href="https://www.instagram.com/wanupvc/" target="_blank">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>

                <div class="details face">
                    <a href="https://twitter.com/wan21477" target="_blank">
                        <i class="fa-brands fa-x"></i>
                    </a>
                </div>
            </div>
        </div>
        <hr class="rightt">
        <div class="right-side" style="direction: rtl">
            <div class="topic-text font-title">تواصل معنا</div>
            <p class="font-title">إذا كان لديك أي عمل مني أو أي نوع من الاستفسارات المتعلقة بالبرنامج التعليمي الخاص بي، يمكنك أن ترسل لي رسالة من هنا. إنه لمن دواعي سروري أن أساعدك.</p>
            <form action="{{ route('front.contact.us.store') }}" method="post">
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

<script src="{{ asset('assets/frontend/dependencies/jquery/jquery.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    @if($errors->any())
        toastr.error('@lang('messages.have_some_errors')')
    @endif

    @if(\Session::has('failed'))
        toastr.error('{{ \Session::get('failed') }}')
    @endif

    @if(\Session::has('success'))
        toastr.success('{{ \Session::get('success') }}')
    @endif
</script>

</body>
</html>
