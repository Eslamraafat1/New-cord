{{-- ARCHIVED 2026-12-24: orphan view, no route renders it (moved from resources/views/frontend/pages/leads.blade.php). Not a live page. --}}
@extends('frontend.layouts.master')

@section('title', 'اعلن معنا')

@push('styles')
 
@endpush

@section('content')
    <!-- END :: page content section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner" style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1 class="soma">اعلن معنا</h1>
                        </div>
                        <div class="breadcrumb_text soma">
                            <p><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> اعلن معنا </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="contact" class="contact_area section_padding">
        <div class="map_right">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-xl-6 col-md-6 no_padding soma">
                        <div class="map_main hidee">
                            <img
                                src="{{ asset('assets/admin/img/ico/favicon-32.png') }}"
                                alt="leads image"
                                class="hidee noper"
                            />
                            <!-- <video width="100%" height="100%" autoplay muted loop>
                                <source src="{{ asset('assets/frontend/img/WhatsApp Video 2024-02-01 at 3.06.00 PM.mp4') }}" type="video/mp4">
                                Error Message
                            </video> -->
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 no_padding soma">
                        <div class="contact_content">
                            <div class="section_title">
                                <span>اعلن معنا الأن</span>
                                <h2>اعلن معنا</h2>
                                <div class="certe">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 193 26" class="svg"><path d="M95.3 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1 6.1-2.7 6.1-6.1-2.8-6.1-6.1-6.1z"></path><path d="M87.5 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1zm15.5.5c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.8 6 6.1 6 6.1-2.7 6.1-6.1-2.7-6-6.1-6z"></path><path d="M109 12.6h84v.5h-84zm-109 0h82v.5H0z"></path></svg>
                                </div>
                            </div>

                        <div class="contact_form">
                                <form action="{{ route('front.leads.store') }}" method="post">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name_field"> الاسم<span class="text-danger"> * </span> </label>
                                                <input
                                                    type="text"
                                                    name="name"
                                                    class="form-control"
                                                    id="name_field"
                                                    aria-describedby="emailHelp"
                                                    placeholder="الاسم"
                                                />

                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone_field"> الجوال <span class="text-danger"> * </span> </label>
                                                <input
                                                    type="text"
                                                    name="phone"
                                                    class="form-control"
                                                    id="phone_field"
                                                    placeholder="الجوال"
                                                    aria-describedby="emailHelp"
                                                />

                                                @error('phone')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email_field"> البريد الالكتروني </label>

                                                <input
                                                    type="email"
                                                    name="email"
                                                    class="form-control"
                                                    id="email_field"
                                                    aria-describedby="emailHelp"
                                                    placeholder="البريد الالكتروني"
                                                />

                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="address_field"> العنوان / المدينة  </label>

                                                <input
                                                    type="text"
                                                    name="address"
                                                    class="form-control"
                                                    id="address_field"
                                                    aria-describedby="addressHelp"
                                                    placeholder="العنوان / المدينة"
                                                />

                                                @error('address')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="product_field"> الموضوع </label>

                                                <input
                                                    type="text"
                                                    name="product"
                                                    class="form-control"
                                                    id="product_field"
                                                    aria-describedby="productHelp"
                                                    placeholder="المنتج"
                                                />

                                                @error('product')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="subject_field"> الرسالة </label>

                                                <textarea class="form-control"
                                                          placeholder="الرسالة الخاصة بك"
                                                          rows="3"
                                                          name="message">{{ old('message') }}</textarea>

                                                @error('message')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="btn_wrapper">
                                        <button class="btn_two messege" type="submit">أرسل رسالة</button>
                                    </div>
                                </form>

                                {{--<form action="{{ route('front.leads.store') }}" id="contact-form" method="post">
                                    @csrf

                                    <div class="form_group half">
                                        <input
                                            type="text"
                                            name="name"
                                            required="required"
                                            value="{{ old('name') }}"
                                        />

                                        <label class="name">الاسم</label>

                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group half">

                                        <input
                                            type="text"
                                            required="required"
                                            name="phone"
                                            value="{{ old('phone') }}"
                                        />

                                        <label>رقم الجوال</label>

                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group">

                                        <input
                                            type="text"
                                            required="required"
                                            name="address"
                                            value="{{ old('address') }}"
                                        />

                                        <label>العنوان / المدينة</label>

                                        @error('address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group">

                                        <input
                                            type="text"
                                            required="required"
                                            name="product"
                                            value="{{ old('product') }}"
                                        />

                                        <label>المنتج</label>

                                        @error('product')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group">

                                        <input
                                            type="text"
                                            required="required"
                                            name="email"
                                            value="{{ old('email') }}"
                                        />

                                        <label>البريد الالكتروني</label>

                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group">
											<textarea class="place"
                                                      placeholder="الرسالة الخاصة بك"
                                                      name="message">{{ old('message') }}</textarea>

                                        @error('message')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form_group">
                                        <div class="btn_wrapper">
                                            <button class="btn_two messege" type="submit">أرسل رسالة</button>
                                        </div>
                                    </div>
                                </form>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('js')
  <script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500  });
</script>
@endpush