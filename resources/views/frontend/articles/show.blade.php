@extends('frontend.layouts.master')
@section('language-toggle-url')
    @if(app()->getLocale() == 'ar')
        {{ route('front.article.show', [$article->category->slug_en, $article->slug_en]) }}
    @else
        {{ route('front.article.show.ar', [$article->slug_ar]) }}
    @endif
@endsection



@section('title', app()->getLocale() == 'ar' ? $article->meta_title_ar : $article->meta_title_en)

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $article->meta_title_ar : $article->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $article->meta_description_ar : $article->meta_description_en }}">
    <meta name="keywords" content="{{ app()->getLocale() == 'ar' ? $article->keyword_ar : $article->keyword_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar'
        ? route('front.article.show.ar', [$article->slug_ar])
        : route('front.article.show', [$article->category->slug_en, $article->slug_en])])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => route('front.article.show', [$article->category->slug_en, $article->slug_en]),
        'ar' => route('front.article.show.ar', [$article->slug_ar]),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? route('front.article.show', [$article->category->slug_en, $article->slug_en])
        : route('front.article.show.ar', [$article->slug_ar]) }}
@stop
@section('content')
    <!-- BEGIN :: page header section -->
    <div class="top-banner animatedBackground" data-bg-img="{{ asset('images/05.png') }}">
        <div class="banner-caption">
            <center>
                <h1>{{ app()->getLocale() == 'ar' ? $article->title_ar : $article->title_en }}</h1>
            </center>
        </div>
    </div>

    <div class="single-blog">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="single-blog-img">
                        <img title="{{ app()->getLocale() == 'ar' ? $article->title_ar : $article->title_en }}" src="{{ $article->article_image }}" alt="{{ app()->getLocale() == 'ar' ? $article->alt_image_ar : $article->alt_image_en }}">
                    </div>

                    <div class="single-blog-desc">
                        <div class="post-date">
                            <span class="new-space">{{ $article->created_at->format('d-m-Y') }}</span>
                        </div>

                        <p class="new-space">{!! app()->getLocale() == 'ar' ? $article->content_ar : $article->content_en !!}</p>
                    </div>

                    <style>
                        .single-blog-desc img {
                            width: 100% !important;
                            height: auto !important;
                        }
                    </style>
                </div>
            </div>

            <!-- Related Articles Section -->
            @if($relatedArticles->isNotEmpty())
                <div class="latest-blog-slider news" style="margin-top: 0px;">
                    <div class="text-center">
                        <h4 style="color: #c3632c; font-weight: bold !important;">{{ app()->getLocale() == 'ar' ? 'ذات صلة' : 'Related' }}</h4>
                        <span class="line"></span>
                    </div>

                    <div class="owl-carousel owl-latest-blog owl-theme" style="direction:ltr !important;">
                        @foreach($relatedArticles as $related)
                            <div class="item">
                                <a title="{{ app()->getLocale() == 'ar' ? $related->title_ar : $related->title_en }}" href="{{ app()->getLocale() == 'ar' ? url('/ar/portfolio/' . rawurlencode($related->slug_ar)) : url('/portfolio/' . rawurlencode($related->category->slug_en) . '/' . rawurlencode($related->slug_en)) }}">
                                    <div class="post">
                                        <div class="post-image">
                                            <img class="img-fluid h-100 w-100" src="{{ $related->article_image }}" alt="{{ app()->getLocale() == 'ar' ? $related->alt_image_ar : $related->alt_image_en }}">
                                        </div>
                                        <div class="post-desc">
                                            <div class="post-date">
                                                <span>{{ $related->created_at->format('d-m-Y') }}</span>
                                            </div>
                                            <div class="post-title">
                                                <h5>{{ app()->getLocale() == 'ar' ? $related->title_ar : $related->title_en }}</h5>
                                            </div>
                                            <p>{{ app()->getLocale() == 'ar' ? Str::limit($related->description_ar, 150) : Str::limit($related->description_en, 150) }}</p>
                                            <span class="link-more">{{ app()->getLocale() == 'ar' ? 'المزيد' : 'Read More' }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <!-- End Related Articles Section -->
        </div>
    </div>
<div id="contact" class="sec-title text-center">
    <h2>{{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}</h2>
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
</section>

    <div class="popup-overlay none">
        <div class="popup-img text-center">
            <i class="far fa-times-circle"></i>
            <img class="img-src" src="{{ asset('images/cord-resize-logo.png') }}" alt="Cord Digital">
        </div>
    </div>
@endsection
