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
@push('styles')
 
@endpush

@section('content')

<div id="contact" class="sec-title text-center">
    <h1 style="font-size: 24px; line-height: 28.8px; font-weight: 700;">{{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}</h1>
    <span class="line"></span>
</div>

<section class="contact-1 animatedBackground" data-bg-img="images/animated-bg.png">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-7">
                <div class="contact-main visibility-0">
                    <form method="POST" action="{{ route('front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="row">
                        @csrf   

                        <div class="messages"></div>

                        <div class="form-group col-md-6">
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                id="name_field"
                                aria-describedby="emailHelp"
                                value="{{ old('name') }}"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'الاسم :' : 'Name :' }}"
                            />
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-6">
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                id="email_field"
                                aria-describedby="emailHelp"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'البريد الالكتروني :' : 'Email :' }}"
                                value="{{ old('email') }}"
                            />
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-12">
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                id="phone_field"
                                aria-describedby="phoneHelp"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'الهاتف :' : 'Phone :' }}"
                                value="{{ old('phone') }}"
                                list="browsers"
                            />
                            <datalist id="browsers">         
                                <option value="+20">Egypt</option>
                                <option value="+966">Saudi Arabia</option>
                                <!-- Add other options here -->
                            </datalist>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="form-group col-md-12">
                            <input
                                type="text"
                                name="subject"
                                class="form-control"
                                id="subject_field"
                                aria-describedby="subjectHelp"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'الموضوع :' : 'Subject :' }}"
                                value="{{ old('subject') }}"
                            />
                        </div>

                        <div class="form-group col-md-12">
                            <textarea class="form-control"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'الرسالة الخاصة بك' : 'Your Message' }}"
                                rows="3"
                                name="message">{{ old('message') }}</textarea>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-theme btn-radius">
                                <span>{{ app()->getLocale() == 'ar' ? 'ارسل' : 'Send' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 col-md-5 ml-auto sm-mt-5">
                <ul class="contact-info list-unstyled visibility-0">
                    <li class="mb-4">
                        <i class="fas fa-map-marked-alt"></i>
                        <span>{{ app()->getLocale() == 'ar' ? 'العنوان' : 'Address' }}</span>
                        <p>١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر</p>
                        <br>
                        <p>Queens Blvd, Forest Hills NY 11375, United States</p>
                    </li>
                    <li class="mb-4">
                        <i class="fas fa-mail-bulk"></i>
                        <span>{{ app()->getLocale() == 'ar' ? 'البريد الالكتروني' : 'Email' }}</span>
                        <a href="mailto:info@corddigital.com">info@corddigital.com</a>
                    </li>
                    <li class="mb-4" style="direction: initial;">
                        <i class="fas fa-phone-volume" style="direction: rtl;"></i>
                        <span>{{ app()->getLocale() == 'ar' ? 'الهاتف' : 'Phone' }}</span>
                        <a href="tel:+201022088753">+201022088753</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <iframe src="{{ $settings['contact_us_map'] ?? '' }}" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
</section>	

@endsection

@push('js')
    <script src="https://unpkg.com/scrollreveal"></script>
    <script>
        ScrollReveal().reveal('.soma', { origin: 'bottom', delay: 500 });
    </script>
@endpush
