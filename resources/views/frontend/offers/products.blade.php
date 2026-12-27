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
@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-service.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-service.css')), 0, 10) }}">
@endpush
@section('content')
<main class="offer-page svc" data-offer-page data-svc>
    @php
        // Everything below reads the page's own data: the offer, its products and
        // the shared services list ($offers comes from the view composer).
        $isAr = app()->getLocale() == 'ar';
        $svc = $offer;
        $svcName = $isAr ? $svc->name_ar : $svc->name_en;
        $svcAlt = ($isAr ? $svc->alt_image_ar : $svc->alt_image_en) ?: $svcName;
        $svcLead = $isAr ? $svc->meta_description_ar : $svc->meta_description_en;
        $svcProducts = collect(method_exists($products, 'items') ? $products->items() : $products);
        $coverProduct = $svcProducts->first();
        $svcItems = $svcProducts->flatMap(fn ($p) => is_array($p->items) ? $p->items : [])->values();
        $svcList = collect($offers ?? [])->values();
        $svcPos = $svcList->search(fn ($o) => $o->id == $svc->id);
        $svcNext = $svcList->count() > 1
            ? $svcList[$svcPos === false ? 0 : ($svcPos + 1) % $svcList->count()]
            : null;
        $svcRoute = fn ($o) => $isAr
            ? route('front.offer.product.index.ar', ['slug' => $o->slug_ar])
            : route('front.offer.product.index', ['slug' => $o->slug_en]);
        $pad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
        // The agency's real process steps, shown as a compact strip.
        try {
            $svcSteps = \App\Models\Methodology::orderBy('created_at', 'desc')->get(['id', 'title_en', 'title_ar']);
        } catch (\Throwable $e) {
            $svcSteps = collect();
        }
    @endphp
    {{-- Arms the hero entrance before first paint; the timer reveals it if the bundle never runs. --}}
    <script>document.documentElement.classList.add('svc-armed');setTimeout(function(){var h=document.querySelector('[data-svc-hero]');if(h)h.classList.add('is-in')},4500)</script>
    <section class="svc-hero" data-svc-hero>
        <div class="svc-hero__ghost" aria-hidden="true">
            <div class="svc-hero__ghost-track">
                @for($g = 0; $g < 2; $g++)<span>{{ $svcName }}<i>✦</i>{{ $svcName }}<i>✦</i></span>@endfor
            </div>
        </div>
        <div class="svc-hero__spot" aria-hidden="true"></div>
        <div class="svc-hero__top">
            <nav class="svc-crumbs" aria-label="{{ $isAr ? 'مسار التصفح' : 'Breadcrumb' }}">
                <ol>
                    <li><a href="{{ url($isAr ? '/ar' : '/') }}">{{ $isAr ? 'الرئيسية' : 'Home' }}</a></li>
                    <li><a href="{{ route($isAr ? 'front.offers.index.ar' : 'front.offers.index') }}">{{ $isAr ? 'الخدمات' : 'Services' }}</a></li>
                    <li aria-current="page"><span>{{ $svcName }}</span></li>
                </ol>
            </nav>
            @if($svcPos !== false && $svcList->count())
                <span class="svc-hero__count" aria-hidden="true">{{ $isAr ? 'خدمة' : 'SERVICE' }} <bdi dir="ltr"><b>{{ $pad($svcPos + 1) }}</b> / {{ $pad($svcList->count()) }}</bdi></span>
            @endif
        </div>
        <div class="svc-hero__body">
            <span class="svc-tag"><i></i><span><bdi>CORD DIGITAL</bdi> · {{ $isAr ? 'خدماتنا · حلول تنمو معك' : 'SERVICES · BUILT TO GROW WITH YOU' }}</span></span>
            <h1 class="svc-hero__title" data-svc-title>{{ $svcName }}</h1>
            <div class="svc-hero__foot">
                @if(!empty($svcLead))<p class="svc-hero__lead">{{ $svcLead }}</p>@endif
                <div class="svc-hero__actions">
                    <a class="svc-btn svc-btn--solid magnetic-link" href="#service-inquiry"><span>{{ $isAr ? 'ابدأ استفسارك' : 'Start an inquiry' }}</span><i aria-hidden="true">↘</i></a>
                    <a class="svc-btn svc-btn--ghost magnetic-link" href="tel:+201022088753"><span>{{ $isAr ? 'تحدث مع فريقنا' : 'Talk to our team' }}</span><i aria-hidden="true">↗</i></a>
                </div>
            </div>
        </div>
        @if($coverProduct && !empty($coverProduct->offer_product_image))
            <figure class="svc-band" data-svc-band>
                <div class="svc-band__frame">
                    <img src="{{ asset($coverProduct->offer_product_image) }}" alt="{{ $svcAlt }}" width="1110" height="350" fetchpriority="high" decoding="async">
                </div>
                <figcaption class="svc-band__meta" aria-hidden="true"><span>CD / {{ $pad($svcPos === false ? 1 : $svcPos + 1) }}</span><span>{{ $isAr ? 'من الفكرة إلى التأثير' : 'FROM THE FIRST IDEA TO REAL IMPACT' }}</span></figcaption>
            </figure>
        @endif
    </section>

    @if($svcItems->count())
        <div class="svc-ticker" aria-hidden="true" data-svc-loop>
            <div class="svc-ticker__track">
                @for($t = 0; $t < 2; $t++)
                    <span class="svc-ticker__run">
                        @for($r = 0; $r < ($svcItems->count() < 3 ? 3 : 1); $r++)
                            @foreach($svcItems as $item)
                                <span>{{ $isAr ? ($item['title_ar'] ?? '') : ($item['title_en'] ?? '') }}</span><i>✦</i>
                            @endforeach
                        @endfor
                    </span>
                @endfor
            </div>
        </div>
    @endif

    <section class="offer-products svc-main" aria-label="{{ app()->getLocale() == 'ar' ? 'تفاصيل الخدمات' : 'Service details' }}">
        <div class="svc-overview" data-svc-overview>
            <div class="svc-overview__side">
                <span class="svc-tag svc-tag--ink"><i></i>{{ $isAr ? 'ماذا نقدم' : 'THE CORD APPROACH' }}</span>
                <h2 class="svc-overview__title">{{ $isAr ? 'نظرة عامة' : 'Overview' }}</h2>
                @if($svcItems->count())
                    <div class="svc-overview__count"><b><bdi dir="ltr">{{ $pad($svcItems->count()) }}</bdi></b><span>{{ $isAr ? 'محاور الخدمة' : 'service pillars' }}</span></div>
                @endif
            </div>
            <div class="svc-overview__text" data-svc-lit>
                @foreach($svcProducts as $product)
                    <div class="svc-overview__desc">{!! $isAr ? $product->description_ar : $product->description_en !!}</div>
                @endforeach
            </div>
        </div>

        @if($svcItems->count())
            <div class="svc-caps" id="whats-included" data-svc-caps>
                <div class="svc-caps__rail">
                    <div class="svc-caps__sticky">
                        <span class="svc-tag svc-tag--ink"><i></i>{{ $isAr ? 'حلول متكاملة' : 'INTEGRATED SOLUTIONS' }}</span>
                        <h2 class="svc-caps__title">{{ $isAr ? 'ما تتضمنه الخدمة' : 'What’s included' }}</h2>
                        <p class="svc-caps__note">{{ $isAr ? 'كل عنصر في الخدمة مصمم ليعمل مع العناصر الأخرى.' : 'Every part of the service is designed to work harder together.' }}</p>
                        <div class="svc-caps__counter" aria-hidden="true"><bdi dir="ltr"><b data-svc-counter>01</b><span>/ {{ $pad($svcItems->count()) }}</span></bdi></div>
                        @if($svcItems->count() > 1)
                            <ol class="svc-caps__index">
                                @foreach($svcItems as $item)
                                    <li><a href="#svc-cap-{{ $loop->iteration }}" data-svc-jump="{{ $loop->index }}"><span aria-hidden="true">{{ $pad($loop->iteration) }}</span>{{ $isAr ? ($item['title_ar'] ?? '') : ($item['title_en'] ?? '') }}</a></li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>
                <ol class="svc-caps__stack">
                    @foreach($svcItems as $item)
                        @php($itemTitle = $isAr ? ($item['title_ar'] ?? '') : ($item['title_en'] ?? ''))
                        <li class="svc-cap" id="svc-cap-{{ $loop->iteration }}" style="--i: {{ $loop->index }}">
                            <article class="svc-cap__card">
                                <div class="svc-cap__head" aria-hidden="true"><bdi dir="ltr">{{ $pad($loop->iteration) }} / {{ $pad($loop->count) }}</bdi><span>{{ $isAr ? 'محور الخدمة' : 'SERVICE PILLAR' }}</span></div>
                                <span class="svc-cap__num" aria-hidden="true">{{ $pad($loop->iteration) }}</span>
                                <div class="svc-cap__body">
                                    <h3>{{ $itemTitle }}</h3>
                                    <p>{{ $isAr ? ($item['content_ar'] ?? '') : ($item['content_en'] ?? '') }}</p>
                                    <a class="svc-cap__link" href="#service-inquiry" aria-label="{{ $isAr ? 'اسألنا عن ' : 'Ask us about ' }}{{ $itemTitle }}"><span>{{ $isAr ? 'لنتحدث' : 'Let’s talk' }}</span><i aria-hidden="true">↘</i></a>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if (Request::is('ar/offer/products/8') || Request::is('offer/products/8') || $svc->id == 8)
            <div class="svc-external"><a href="https://cordiana-sys.com/" class="offer-products__external svc-btn svc-btn--ink" target="_blank" rel="noopener"><span>@lang('messages.View')</span><i aria-hidden="true">↗</i></a></div>
        @endif
    </section>

    @if($svcSteps->count())
        <section class="svc-process" aria-labelledby="svc-process-title" data-svc-process>
            <div class="svc-process__head">
                <span class="svc-tag"><i></i>{{ $isAr ? 'كيف نعمل' : 'HOW WE WORK' }}</span>
                <h2 id="svc-process-title">{{ $isAr ? 'منهجيتنا' : 'Our Methodology' }}</h2>
                <a class="svc-link" href="{{ route($isAr ? 'front.methodology.page.ar' : 'front.methodology.page.en') }}"><span>{{ $isAr ? 'اكتشف المنهجية' : 'Explore the methodology' }}</span><i aria-hidden="true">↗</i></a>
            </div>
            <div class="svc-process__track" style="--n: {{ $svcSteps->count() }}">
                <span class="svc-process__rail" aria-hidden="true"><span class="svc-process__fill"></span></span>
                <ol class="svc-process__steps">
                    @foreach($svcSteps as $step)
                        <li class="svc-step"><span class="svc-step__dot" aria-hidden="true"></span><span class="svc-step__num" aria-hidden="true">{{ $pad($loop->iteration) }}</span><span class="svc-step__title">{{ $isAr ? $step->title_ar : $step->title_en }}</span></li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if($svcNext)
        <section class="svc-next" aria-labelledby="svc-next-label" data-svc-next>
            <span class="svc-tag svc-tag--ink" id="svc-next-label"><i></i>{{ $isAr ? 'الخدمة التالية' : 'NEXT SERVICE' }}</span>
            <a class="svc-next__link" href="{{ $svcRoute($svcNext) }}" data-svc-next-link>
                <span class="svc-next__name">{{ $isAr ? $svcNext->name_ar : $svcNext->name_en }}</span>
                <i class="svc-next__arrow" aria-hidden="true">→</i>
            </a>
            @if(!empty($svcNext->image))
                <figure class="svc-next__peek" aria-hidden="true" data-svc-peek><img src="{{ $svcNext->image }}" alt="" loading="lazy" decoding="async" width="2172" height="724"></figure>
            @endif
            <nav class="svc-all" aria-label="{{ $isAr ? 'كل الخدمات' : 'All services' }}">
                <span class="svc-all__label" aria-hidden="true">{{ $isAr ? 'كل الخدمات' : 'ALL SERVICES' }}</span>
                <ul>
                    @foreach($svcList as $o)
                        <li><a href="{{ $svcRoute($o) }}" @if($o->id == $svc->id) aria-current="page" @endif><span aria-hidden="true">{{ $pad($loop->iteration) }}</span>{{ $isAr ? $o->name_ar : $o->name_en }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </section>
    @endif

    <section class="offer-inquiry" id="service-inquiry">
        <div class="offer-inquiry__intro">
            <span class="offer-kicker"><i></i>{{ app()->getLocale() == 'ar' ? 'الخطوة التالية' : 'YOUR NEXT MOVE' }}</span>
            <h2>{{ app()->getLocale() == 'ar' ? 'خلينا نبدأ حاجة كبيرة.' : 'Let’s build your next big thing.' }}</h2>
            <p>{{ app()->getLocale() == 'ar' ? 'شاركنا تفاصيل مشروعك، وفريقنا هيرجعلك بخطوة واضحة.' : 'Tell us what you are building. Our team will come back with a clear next step.' }}</p>
            <a href="mailto:{{ $settings['email'] ?? 'info@corddigital.com' }}">{{ $settings['email'] ?? 'info@corddigital.com' }} <span aria-hidden="true">↗</span></a>
        </div>
        <div class="offer-inquiry__panel">
            <div class="offer-inquiry__topline"><span>{{ app()->getLocale() == 'ar' ? 'استفسار خدمة' : 'SERVICE INQUIRY' }}</span><span>CORD / 01</span></div>
            <form method="POST" action="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="offer-inquiry__form">
                @csrf
                <div class="messages"></div>
                <label><span>@lang('system.name')</span><input type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder="{{ $isAr ? 'اسمك بالكامل' : 'Your full name' }}" autocomplete="name"/></label>
                <label><span>@lang('system.email')</span><input type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" inputmode="email" dir="ltr"/></label>
                <label><span>@lang('system.phone')</span><input type="tel" name="phone" id="phone_field" value="{{ old('phone') }}" list="browsers" placeholder="{{ $isAr ? 'مع رمز الدولة' : 'With country code' }}" autocomplete="tel" inputmode="tel"/>
                    <datalist id="browsers"><option value="+20">{{ $isAr ? 'مصر' : 'Egypt' }}</option><option value="+966">{{ $isAr ? 'السعودية' : 'Saudi Arabia' }}</option></datalist>
                </label>
                {{-- The placeholder has an empty value so 'required' works; this page's service is preselected (or the old input). The loop no longer overwrites $offer. --}}
                {{-- Below the item loop only the inline php(...) directive is safe: a block-style php directive would pair with the inline one above and break compilation. --}}
                @php($pickedSubject = old('subject', $svcName))
                <label><span>@lang('system.services')</span><select name="subject" required class="custom-select form-control"><option value="" disabled @selected(! $pickedSubject)>@lang('system.services')</option>@foreach($svcList as $o)@php($oName = $isAr ? $o->name_ar : $o->name_en)<option value="{{ $oName }}" @selected($oName === $pickedSubject)>{{ $oName }}</option>@endforeach</select></label>
                <label class="offer-inquiry__message"><span>@lang('system.message')</span><textarea placeholder="{{ $isAr ? 'احكِ لنا عن مشروعك' : 'Tell us about your project' }}" rows="3" name="message">{{ old('message') }}</textarea></label>
                <button type="submit"><span>{{ ucfirst(__('system.send')) }}</span><i aria-hidden="true">↗</i></button>
            </form>
        </div>
    </section>
</main>
@endsection
