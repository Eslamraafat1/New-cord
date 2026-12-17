@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? $offer->meta_title_ar : $offer->meta_title_en }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $offer->meta_title_ar : $offer->meta_title_en }}">

    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $offer->meta_description_ar : $offer->meta_description_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar'
        ? route('front.offer.product.index.ar', ['slug' => $offer->slug_ar])
        : route('front.offer.product.index', ['slug' => $offer->slug_en])])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => route('front.offer.product.index', ['slug' => $offer->slug_en]),
        'ar' => route('front.offer.product.index.ar', ['slug' => $offer->slug_ar]),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? route('front.offer.product.index', ['slug' => $offer->slug_en])
        : route('front.offer.product.index.ar', ['slug' => $offer->slug_ar]) }}
@stop
@section('content')
<main class="offer-page" data-offer-page>
    <section class="offer-hero">
        <div class="offer-hero__grid" aria-hidden="true"></div>
        <div class="offer-hero__orbit offer-hero__orbit--one" aria-hidden="true"></div>
        <div class="offer-hero__orbit offer-hero__orbit--two" aria-hidden="true"></div>
        <div class="offer-hero__content">
            <div class="offer-hero__meta"><span><i></i> CORD DIGITAL</span><span>{{ app()->getLocale() == 'ar' ? 'خدماتنا · حلول تنمو معك' : 'SERVICES · BUILT TO GROW WITH YOU' }}</span></div>
            <h1 title="{{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}">{{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}</h1>
            <div class="offer-hero__description">{!! app()->getLocale() == 'ar' ? $offer->description_ar : $offer->description_en !!}</div>
            <a class="offer-hero__cta" href="tel:+201022088753"><span>{{ app()->getLocale() == 'ar' ? 'تحدث مع فريقنا' : 'Talk to our team' }}</span><i aria-hidden="true">↗</i></a>
        </div>
        <div class="offer-hero__side" aria-hidden="true"><span>CD</span><i>01 — 25</i></div>
        <div class="offer-hero__bottom" aria-hidden="true"><span>{{ app()->getLocale() == 'ar' ? 'من الفكرة إلى التأثير' : 'FROM THE FIRST IDEA TO REAL IMPACT' }}</span><span>SCROLL <i>↓</i></span></div>
    </section>

    <section class="offer-products" aria-label="{{ app()->getLocale() == 'ar' ? 'تفاصيل الخدمات' : 'Service details' }}">
        <div class="offer-products__heading">
            <span class="offer-kicker"><i></i>{{ app()->getLocale() == 'ar' ? 'ماذا نقدم' : 'THE CORD APPROACH' }}</span>
            <p>{{ app()->getLocale() == 'ar' ? 'كل عنصر في الخدمة مصمم ليعمل مع العناصر الأخرى.' : 'Every part of the service is designed to work harder together.' }}</p>
        </div>
        @foreach($products as $product)
            <article class="offer-product">
                <div class="offer-product__visual">
                    <img src="{{ asset($product->offer_product_image) }}" alt="{{ app()->getLocale() == 'ar' ? $offer->alt_image_ar : $offer->alt_image_en }}" loading="lazy">
                    <span class="offer-product__visual-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} <i></i> {{ app()->getLocale() == 'ar' ? 'محور الخدمة' : 'SERVICE PILLAR' }}</span>
                    <span class="offer-product__visual-caption" aria-hidden="true">CORD / {{ app()->getLocale() == 'ar' ? 'نمو' : 'GROWTH' }}</span>
                </div>
                <div class="offer-product__body">
                    <span class="offer-kicker"><i></i>{{ app()->getLocale() == 'ar' ? 'حلول متكاملة' : 'INTEGRATED SOLUTIONS' }}</span>
                    <h2>{{ app()->getLocale() == 'ar' ? $offer->name_ar : $offer->name_en }}</h2>
                    <div class="offer-product__description">{!! app()->getLocale() == 'ar' ? $product->description_ar : $product->description_en !!}</div>
                    @if(!empty($product->items))
                        <div class="offer-item-grid">
                            @foreach($product->items as $index => $item)
                                <article class="offer-item-card">
                                    <span class="offer-item-card__index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3>{{ app()->getLocale() === 'ar' ? ($item['title_ar'] ?? 'No Arabic title') : ($item['title_en'] ?? 'No English title') }}</h3>
                                    <p>{{ app()->getLocale() === 'ar' ? ($item['content_ar'] ?? 'No Arabic content') : ($item['content_en'] ?? 'No English content') }}</p>
                                    <a href="tel:+201022088753" aria-label="{{ app()->getLocale() == 'ar' ? 'اسألنا عن ' : 'Ask us about ' }}{{ app()->getLocale() === 'ar' ? ($item['title_ar'] ?? 'No Arabic title') : ($item['title_en'] ?? 'No English title') }}"><span>{{ app()->getLocale() == 'ar' ? 'لنتحدث' : 'Let’s talk' }}</span><i aria-hidden="true">↗</i></a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        @endforeach

        @if (Request::is('ar/offer/products/8') || Request::is('offer/products/8'))
            <a href="https://cordiana-sys.com/" class="offer-products__external" target="_blank" rel="noopener"><span>@lang('messages.View')</span><i aria-hidden="true">↗</i></a>
        @endif
    </section>

    <section class="offer-inquiry" id="service-inquiry">
        <div class="offer-inquiry__intro">
            <span class="offer-kicker"><i></i>{{ app()->getLocale() == 'ar' ? 'الخطوة التالية' : 'YOUR NEXT MOVE' }}</span>
            <h2>{{ app()->getLocale() == 'ar' ? 'خلينا نبدأ حاجة كبيرة.' : 'Let’s build your next big thing.' }}</h2>
            <p>{{ app()->getLocale() == 'ar' ? 'شاركنا تفاصيل مشروعك، وفريقنا هيرجعلك بخطوة واضحة.' : 'Tell us what you are building. Our team will come back with a clear next step.' }}</p>
            <a href="mailto:{{ $settings['email'] ?? 'info@corddigital.com' }}">{{ $settings['email'] ?? 'info@corddigital.com' }} <span aria-hidden="true">↗</span></a>
        </div>
        <div class="offer-inquiry__panel">
            <div class="offer-inquiry__topline"><span>{{ app()->getLocale() == 'ar' ? 'استفسار خدمة' : 'SERVICE INQUIRY' }}</span><span>CORD / 01</span></div>
            <form method="POST" action="{{ route('front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="offer-inquiry__form">
                @csrf
                <div class="messages"></div>
                <label><span>@lang('system.name')</span><input type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder="@lang('system.name') :" autocomplete="name"/></label>
                <label><span>@lang('system.email')</span><input type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder="@lang('system.email') :" autocomplete="email"/></label>
                <label><span>@lang('system.phone')</span><input type="text" name="phone" id="phone_field" value="{{ old('phone') }}" list="browsers" placeholder="@lang('system.phone') :" autocomplete="tel"/>
                    <datalist id="browsers"><option value="+20">Egypt</option><option value="+966">Saudi Arabia</option></datalist>
                </label>
                <label><span>@lang('system.services')</span><select name="subject" required class="custom-select form-control"><option selected>@lang('system.services')</option>@foreach($offers as $offer)<option value="{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}">{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}</option>@endforeach</select></label>
                <label class="offer-inquiry__message"><span>@lang('system.message')</span><textarea placeholder="@lang('system.message')" rows="3" name="message">{{ old('message') }}</textarea></label>
                <button type="submit"><span>@lang('system.send')</span><i aria-hidden="true">↗</i></button>
            </form>
        </div>
    </section>
</main>
@endsection
