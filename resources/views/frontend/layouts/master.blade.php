<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head><meta charset="utf-8">
    <!-- Meta Data -->
    <meta name="google-site-verification" content="h9JGGasHT1tcOVMjF1RkMDgN12uu8E4fljHhf9MyQ6g" />
    <meta name="msvalidate.01" content="7FFD6D183C58B08AE72F7F5FFEA68C27" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Title: rendered from the @section('title') defined by each page --}}
    @hasSection('title')
        <title>@yield('title')</title>
    @else
        <title>{{ config('app.name', 'Cord Digital') }}</title>
    @endif

    {{-- Page meta (description, keywords, og tags) --}}
    @yield('meta')

    {{-- Exactly one canonical tag per page: page override, else self-referencing --}}
    @hasSection('canonical')
        @yield('canonical')
    @else
        @include('frontend.partials.canonical')
    @endif

    <!-- Fav Icon -->
    <!--<link rel="shortcut icon" type="image/png" href="{{ isset($settings['fav_image']) ? asset( $settings['fav_image']) : '' }}">-->
   <link href="https://corddigital.com/images/favicon.png" rel="icon">
    <!-- font google -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/bootstrap/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/fontawesome/css/fontawesome-all.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/flaticon/css/flaticon.css') }}" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/magnific-popup/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/animate.css/css/animate.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/colornip/css/colornip.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/slick-carousel/css/slick.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/slick-carousel/css/slick-theme.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/dependencies/material-design-icons/css/material-icons.css') }}">

    <!-- Site Stylesheet -->
   
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/all.css') }}" type="text/css">

    <link rel="stylesheet" href="{{ asset('assets/frontend/css/ltr-new.css') . '?v=' . time() }}" type="text/css">

   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

@hasSection('hreflang')
    @yield('hreflang')
@else
    @include('frontend.partials.hreflang')
@endif

<!--sda-->

      <!-- mobile meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Heebo|Tajawal&amp;display=swap" rel="stylesheet">
    <!-- owl carousel -->
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.min.css">
    <link  rel="stylesheet" href=" {{ asset('assets/owl.carousel.min.css') }}">
    <link  rel="stylesheet" href="{{ asset('assets/owl.theme.default.min.css') }}">
  <!-- RTL CSS for Arabic -->
  @if(app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/rtl.css') }}" type="text/css">


    @endif
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/creative-overrides.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-system.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-motion.css') . '?v=' . filemtime(public_path('assets/frontend/css/agency-motion.css')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/agency-pages.css') . '?v=' . filemtime(public_path('assets/frontend/css/agency-pages.css')) }}" type="text/css">
    @vite('resources/css/app.css')
 @stack('styles')
    @include('frontend.partials.seo-meta')
    @yield('schema')

</head>

<body id="home-version-1" class="home-version-1" data-style="default">

<div id="site">

<header class="site-header">
    <div class="header-toparea site-utility">
        <div class="site-utility__inner">
            <a class="utility-phone" rel="nofollow" dir="ltr" href="tel:{{ $settings['phone'] ?? '-' }}">
                <span>{{ app()->getLocale() == 'ar' ? 'الهاتف ' : 'Phone' }} :</span>
                <strong>{{ $settings['phone'] ?? '-' }}</strong>
            </a>
            <div class="utility-links">
                <a target="_blank" rel="nofollow" href="https://art.corddigital.com/cord-art/public/">{{ __('Our Art Samples') }}</a>
                <a target="_blank" rel="nofollow" href="https://cordiana-sys.com/">Cordiana System <span aria-hidden="true">↗</span></a>
            </div>
            <form id="mc-form" class="site-search" action="{{ route('search') }}" method="POST" role="search">
                @csrf
                <input type="text" name="q" pattern="[^'\x22]+" required id="mc-email" placeholder="{{ app()->getLocale() == 'ar' ? ' ابحث' : 'Search' }}" aria-label="{{ app()->getLocale() == 'ar' ? ' ابحث' : 'Search' }}">
                <button type="submit" name="subscribe" value="{{ app()->getLocale() == 'ar' ? ' ابحث' : 'Search' }}" aria-label="{{ app()->getLocale() == 'ar' ? ' ابحث' : 'Search' }}"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </form>
        </div>
    </div>

    <nav class="site-dock" aria-label="{{ app()->getLocale() == 'ar' ? 'التنقل الرئيسي' : 'Main navigation' }}">
        <a class="site-dock__brand" href="{{ url('/') }}" aria-label="{{ __('Cord Digital Logo cord') }}">
            <img src="{{ isset($settings['logo_image']) ? asset( $settings['logo_image']) : '' }}" class="lazyload" alt="{{ __('Cord Digital Logo cord') }}">
        </a>
        <button class="site-dock__toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="{{ __('Toggle navigation') }}"><span></span><span></span></button>

        <div class="site-dock__content" id="site-navigation">
            <a class="dock-link" href="{{ route(app()->getLocale() == 'en' ? 'front.home' : 'front.home.ar') }}">{{ app()->getLocale() == 'ar' ? 'الرئيسية' : 'Home' }}</a>

            <details class="dock-menu">
                <summary>{{ app()->getLocale() == 'ar' ? 'الشركة' : 'Company' }} <i class="fas fa-angle-down" aria-hidden="true"></i></summary>
                <div class="dock-menu__panel">
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? ' عن الشركة' : 'About ' }}</a>
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'front.partner.page.ar' : 'front.partner.page') }}">{{ app()->getLocale() == 'ar' ? 'الإدارة' : 'Top Management' }}</a>
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'case.study.ar' : 'case.study') }}">{{ app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case Studies' }}</a>
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'front.methodology.page.ar' : 'front.methodology.page.en') }}">{{ app()->getLocale() == 'ar' ? 'منهجية' : 'Methodology' }}</a>
                </div>
            </details>

            <details class="dock-menu">
                <summary>{{ app()->getLocale() == 'ar' ? 'خدمات' : 'Services' }} <i class="fas fa-angle-down" aria-hidden="true"></i></summary>
                <div class="dock-menu__panel">
                    @foreach($offers as $offer)
                        <a href="{{ route(app()->getLocale() === 'ar' ? 'front.offer.product.index.ar' : 'front.offer.product.index', ['slug' => $offer->slug]) }}">{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}</a>
                    @endforeach
                </div>
            </details>

            <details class="dock-menu">
                <summary>{{ app()->getLocale() == 'ar' ? 'الأخبار' : 'News' }} <i class="fas fa-angle-down" aria-hidden="true"></i></summary>
                <div class="dock-menu__panel">
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'front.news.index.ar' : 'front.news.index') }}">{{ app()->getLocale() == 'ar' ? 'اخبار كورد' : 'Our News' }}</a>
                    <a href="{{ route(app()->getLocale() == 'ar' ? 'front.marketing_news.index.ar' : 'front.marketing_news.index') }}">{{ app()->getLocale() == 'ar' ? 'اخبار التسويق' : 'Marketing News' }}</a>
                </div>
            </details>

            <details class="dock-menu">
                <summary>{{ app()->getLocale() == 'ar' ? 'سابقة الأعمال' : 'Portfolio' }} <i class="fas fa-angle-down" aria-hidden="true"></i></summary>
                <div class="dock-menu__panel">
                    @foreach($categories as $category)
                        <a href="{{ app()->getLocale() == 'ar' ? route('category.show.ar', $category->slug_ar ?: $category->id) : route('category.show', $category->slug_en) }}">{{ app()->getLocale() == 'ar' ? $category->name_ar : $category->name_en }}</a>
                    @endforeach
                </div>
            </details>

            <a class="dock-link dock-link--contact" href="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}">{{ app()->getLocale() == 'ar' ? ' اتصل بنا' : 'Contact Us' }} <span aria-hidden="true">↗</span></a>
            <a id="language-toggle" class="dock-language" href="@hasSection('language-toggle-url')@yield('language-toggle-url')@else{{ Request::is('ar/Services/*') || Request::is('Services/*') ? (app()->getLocale() == 'ar' ? route('front.offer.product.index', ['slug' => $offer->slug_en]) : route('front.offer.product.index.ar', ['slug' => $offer->slug_ar])) : (app()->getLocale() == 'ar' ? url(substr(Request::path(), 3)) : url('ar/' . Request::path())) }}@endif">{{ app()->getLocale() == 'ar' ? 'English' : 'عربي' }}</a>
        </div>
    </nav>
    <img src="https://corddigital.com/images/google-partner2.png" width="100" height="100" class="site-partner-ribbon" id="prntnr" alt="g.f-partner">
</header>


    <!-- END :: navbar menu -->

    <div id="page-content">
        @yield('content')
    </div>

    @include('frontend.partials.site-footer')
    <style>
    /* ask-form layout fix (popup "اطلب الآن") */
    .ask-form form {
        left: 50% !important;
        right: auto !important;
        margin: 0 !important;
        transform: translateX(-50%) !important;
        width: 90%;
        max-width: 760px;
        max-height: 80vh;
        overflow-y: auto;
        padding-bottom: 10px;
    }
    .ask-form form .form-group {
        margin-bottom: 12px;
    }
    .ask-form .btn {
        width: 100%;
    }
    @media only screen and (max-width: 768px) {
        .ask-form form {
            width: 92%;
            top: 6%;
            max-height: 86vh;
        }
        .ask-close i {
            margin: 10px 0 0 15px;
            font-size: 26px;
        }
    }
</style>

<div class="ask-form none">
        <div class="ask-close text-left">
            <i class="fas fa-times"></i>
        </div>

        <form method="POST" action="{{ route(app()->getLocale() === 'ar' ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" class="row">
            @csrf

            <div class="messages"> </div>

            <div class="form-group col-md-6">
                <input id="form_name" type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}" required="required" maxlength="50" data-error="Name is required.">
                <div class="help-block with-errors"></div>
            </div>

            <div class="form-group col-md-6">
                <input id="form_email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="@lang('system.email')" required="required" maxlength="150" data-error="Valid email is required.">
                <div class="help-block with-errors"></div>
            </div>

            <div class="form-group col-md-6">
                <input id="form_phone" type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}" required="required" maxlength="25" data-error="Phone is required">
                <div class="help-block with-errors"></div>
            </div>

            <div class="form-group col-md-6">
                <select name="subject" required class="custom-select">
                    <option value="" selected>{{ app()->getLocale() === 'ar' ? 'اختار الخدمة' : 'Select a service' }}</option>
                    @foreach($offers as $offer)
                        <option value="{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}" {{ old('subject') === (app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en) ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? $offer->name_ar : $offer->name_en }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-12">
                <textarea id="form_message" name="message" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'الرسالة' : 'Message' }}" rows="4" required="required" data-error="Please, leave us a message.">{{ old('message') }}</textarea>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-md-12">
                <button type="submit" class="btn btn-theme btn-radius"><span>{{ app()->getLocale() === 'ar' ? 'ارسل' : 'Send' }}</span></button>
            </div>
        </form>

    </div>

   <div class="chat" >
       <div id="show" class="full-chat">
           <a href="https://m.me/corddigital" target="_bkank" class="btn-share social-item-1 messenger" rel="noopener noreferrer nofollow">
             <i class="fab fa-facebook-messenger new-icon-3 messenger"></i>
            </a>
            
            <a href="https://wa.me/{{ $settings['whatsapp'] ?? '-' }}" style="text-decoration: none;" target="_blank" class="btn-share social-item-2 whatsapp" rel="noopener noreferrer nofollow">
                <i class="fab fa-whatsapp new-icon-6"></i>
            </a>
       </div>
        <i class="fas fa-comments new-icon-3 text-white icon-chat-master rounded-circle" id="chat"></i>
    </div>



    {{--<a href="#top" class="to-top"><img class="lazyload" src="https://corddigital.com/images/top.png" alt="Cord Digital"></a>

    <!-- back to top -->
    <a href="#" class="backtotop">
    <i class="fas fa-angle-double-up pt-2"></i>
</a>--}}
    <!-- back to top -->
</div>
<!-- /#site -->

<!-- Dependency Scripts -->
<script src="{{ asset('assets/frontend/dependencies/jquery/jquery.min.js') }}"></script>
<script>
$(document).ready(function(){
  $("#chat").click(function(){
    $("#show").animate({
      height: 'toggle'
    });
  });
});
</script>

<script src="{{ asset('assets/frontend/dependencies/popper.js/popper.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/magnific-popup/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/isotope-layout/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/slick-carousel/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/imagesloaded/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/colornip/colornip.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/jquery.countdown/js/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/gmap3/gmap3.min.js') }}"></script>
<script src="{{ asset('assets/frontend/dependencies/headroom/js/headroom.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsBrMPsyNtpwKXPPpG54XwJXnyobfMAIc"></script>

<!-- Site Scripts -->
<!-- start animation -->
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.widget_desc , .widget_logo , .widget_social , .pasicc ',{ origin: 'bottom' , delay: 500  });
</script>
<!-- end animation -->

<script src="{{ asset('assets/frontend/js/middle.js') }}"></script>
<script src="{{ asset('assets/frontend/js/app.js') . '?v=' . filemtime(public_path('assets/frontend/js/app.js')) }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!--<script src="{{asset('assets/frontend/dependencies/owl.carousel/js/owl.carousel.min.js')}}"></script>-->

<script src="{{ asset('assets/owl.carousel.min.js') }}"></script>

  <script>
        $(document).ready(function(){(function($){$.fn.countTo=function(options){options=options||{};return $(this).each(function(){var settings=$.extend({},$.fn.countTo.defaults,{from:$(this).data('from'),to:$(this).data('to'),speed:$(this).data('speed'),refreshInterval:$(this).data('refresh-interval'),decimals:$(this).data('decimals')},options);var loops=Math.ceil(settings.speed/settings.refreshInterval),increment=(settings.to-settings.from)/loops;var self=this,$self=$(this),loopCount=0,value=settings.from,data=$self.data('countTo')||{};$self.data('countTo',data);if(data.interval){clearInterval(data.interval)}
        data.interval=setInterval(updateTimer,settings.refreshInterval);render(value);function updateTimer(){value+=increment;loopCount++;render(value);if(typeof(settings.onUpdate)=='function'){settings.onUpdate.call(self,value)}
        if(loopCount>=loops){$self.removeData('countTo');clearInterval(data.interval);value=settings.to;if(typeof(settings.onComplete)=='function'){settings.onComplete.call(self,value)}}}
        function render(value){var formattedValue=settings.formatter.call(self,value,settings);$self.html(formattedValue)}})};$.fn.countTo.defaults={from:0,to:0,speed:1000,refreshInterval:100,decimals:0,formatter:formatter,onUpdate:null,onComplete:null};function formatter(value,settings){return value.toFixed(settings.decimals)}}(jQuery));jQuery(function($){$('.count-number').data('countToOptions',{formatter:function(value,options){return value.toFixed(options.decimals).replace(/\B(?=(?:\d{3})+(?!\d))/g,',')}});$('.count-number').each(count);function count(options){var $this=$(this);options=$.extend({},options||{},$this.data('countToOptions')||{});$this.countTo(options)}});jQuery(function($){$(".social-open-menu").click(function(){$("#social-share.popsOpen.minDetOpen .social-itens").toggleClass("hidden");$("#social-share.popsOpen.minDetOpen .social-itens").toggleClass("open");$(".social-itens").toggleClass("open");$(".social-itens").toggleClass("hidden");$("#social-share").toggleClass("popsOpen");$("#social-share").removeClass("minDetOpen")});$(".expandDetails").click(function(){$("#social-share").addClass("minDetOpen");$(".social-itens").removeClass("open");$(".social-itens").addClass("hidden")});$("#social-share .minidetails button").click(function(){$("#social-share").removeClass("minDetOpen");$(".social-itens").toggleClass("open");$(".social-itens").toggleClass("hidden")})});$('.gallery-carousel').owlCarousel({loop:!0,margin:0,items:4,nav:!0,navText:["<i class='fas fa-arrow-left'></i>","<i class='fas fa-arrow-right'></i>"],dots:!1,responsive:{0:{items:1},600:{items:1},1000:{items:4}}});$(".ask-form").click(function(e){if($(e.target).closest(".ask-form form").length===0){$(".ask-form").addClass("none")}});$(".ask-us").click(function(e){$(".ask-form").toggleClass("none")});jQuery(function($){$('.gallery-carousel .item img').click(function(){var imgSrc=$(this).attr('src');$('.img-src').attr("src",imgSrc);$('.popup-overlay').toggleClass('none');$('.popup-overlay').addClass('animated fadeInDown');$('.img-src').addClass('animated zoomIn delay-1s')})});jQuery(function($){$('.popup-overlay').click(function(){$('.popup-overlay').toggleClass('none')})});if($("#lazy-img").length&&typeof Waypoint!=='undefined'){var waypoint=new Waypoint({element:document.getElementById('lazy-img'),handler:function(){var imgEl=document.getElementsByTagName("img");for(var i=0;i<imgEl.length;i++){if(imgEl[i].getAttribute("data-src")){imgEl[i].setAttribute("src",imgEl[i].getAttribute("data-src"));imgEl[i].removeAttribute("data-src")}}},offset:'50%'})}
        $(".filter-btn").click(function(){var value=$(this).attr("data-filter");if(value=="all"){$(".filter").removeClass("hide")}
        else{$(".filter").not("."+value).addClass("hide");$(".filter").filter("."+value).removeClass("hide")}
        $("ul .filter-btn").click(function(){$(this).addClass("active").siblings().removeClass("active")})});document.querySelectorAll('a[href^="#"]').forEach(anchor=>{anchor.addEventListener('click',function(e){var href=this.getAttribute('href');if(!href||href==='#')return;var target=document.querySelector(href);if(!target)return;e.preventDefault();target.scrollIntoView({behavior:'smooth'})})});if($('.to-top').length){var scrollTrigger=100,backToTop=function(){var scrollTop=$(window).scrollTop();if(scrollTop>scrollTrigger){$('.to-top').addClass('show')}else{$('.to-top').removeClass('show')}};backToTop();$(window).on('scroll',function(){backToTop()});$('.to-top').on('click',function(e){e.preventDefault();$('html,body').animate({scrollTop:0},1000)})}})
    </script>
<script>
    @if($errors->any())
        toastr.error('@lang('messages.have_some_errors')')
    @endif

    @if(\Session::has('failed') || \Session::has('error'))
        toastr.error('{{ \Session::has('failed') ? \Session::get('failed') : \Session::get('error') }}')
    @endif

    @if(\Session::has('success'))
        toastr.success('{{ \Session::get('success') }}')
    @endif
</script>

<script>
  $(document).ready(function () {
    // Toggle the visibility of social items on button click
    $('.social-open-menu .btn-share').click(function () {
        $('.social-itens').toggle();
    });
});
</script>



    <!-- main js files -->
    <script src="{{ asset('assets/TweenLite.min.js') }}"></script>
    <script src="{{ asset('assets/EasePack.min.js') }}"></script>
    <script src="{{ asset('assets/main.js') }}"></script>

 
<script>
    !function(a,b){var c=b(a,a.document);a.lazySizes=c,"object"==typeof module&&module.exports&&(module.exports=c)}(window,function(a,b){"use strict";if(b.getElementsByClassName){var c,d,e=b.documentElement,f=a.Date,g=a.HTMLPictureElement,h="addEventListener",i="getAttribute",j=a[h],k=a.setTimeout,l=a.requestAnimationFrame||k,m=a.requestIdleCallback,n=/^picture$/i,o=["load","error","lazyincluded","_lazyloaded"],p={},q=Array.prototype.forEach,r=function(a,b){return p[b]||(p[b]=new RegExp("(\\s|^)"+b+"(\\s|$)")),p[b].test(a[i]("class")||"")&&p[b]},s=function(a,b){r(a,b)||a.setAttribute("class",(a[i]("class")||"").trim()+" "+b)},t=function(a,b){var c;(c=r(a,b))&&a.setAttribute("class",(a[i]("class")||"").replace(c," "))},u=function(a,b,c){var d=c?h:"removeEventListener";c&&u(a,b),o.forEach(function(c){a[d](c,b)})},v=function(a,d,e,f,g){var h=b.createEvent("CustomEvent");return e||(e={}),e.instance=c,h.initCustomEvent(d,!f,!g,e),a.dispatchEvent(h),h},w=function(b,c){var e;!g&&(e=a.picturefill||d.pf)?(c&&c.src&&!b[i]("srcset")&&b.setAttribute("srcset",c.src),e({reevaluate:!0,elements:[b]})):c&&c.src&&(b.src=c.src)},x=function(a,b){return(getComputedStyle(a,null)||{})[b]},y=function(a,b,c){for(c=c||a.offsetWidth;c<d.minSize&&b&&!a._lazysizesWidth;)c=b.offsetWidth,b=b.parentNode;return c},z=function(){var a,c,d=[],e=[],f=d,g=function(){var b=f;for(f=d.length?e:d,a=!0,c=!1;b.length;)b.shift()();a=!1},h=function(d,e){a&&!e?d.apply(this,arguments):(f.push(d),c||(c=!0,(b.hidden?k:l)(g)))};return h._lsFlush=g,h}(),A=function(a,b){return b?function(){z(a)}:function(){var b=this,c=arguments;z(function(){a.apply(b,c)})}},B=function(a){var b,c=0,e=d.throttleDelay,g=d.ricTimeout,h=function(){b=!1,c=f.now(),a()},i=m&&g>49?function(){m(h,{timeout:g}),g!==d.ricTimeout&&(g=d.ricTimeout)}:A(function(){k(h)},!0);return function(a){var d;(a=a===!0)&&(g=33),b||(b=!0,d=e-(f.now()-c),0>d&&(d=0),a||9>d?i():k(i,d))}},C=function(a){var b,c,d=99,e=function(){b=null,a()},g=function(){var a=f.now()-c;d>a?k(g,d-a):(m||e)(e)};return function(){c=f.now(),b||(b=k(g,d))}};!function(){var b,c={lazyClass:"lazyload",loadedClass:"lazyloaded",loadingClass:"lazyloading",preloadClass:"lazypreload",errorClass:"lazyerror",autosizesClass:"lazyautosizes",srcAttr:"data-src",srcsetAttr:"data-srcset",sizesAttr:"data-sizes",minSize:40,customMedia:{},init:!0,expFactor:1.5,hFac:.8,loadMode:2,loadHidden:!0,ricTimeout:0,throttleDelay:125};d=a.lazySizesConfig||a.lazysizesConfig||{};for(b in c)b in d||(d[b]=c[b]);a.lazySizesConfig=d,k(function(){d.init&&F()})}();var D=function(){var g,l,m,o,p,y,D,F,G,H,I,J,K,L,M=/^img$/i,N=/^iframe$/i,O="onscroll"in a&&!/(gle|ing)bot/.test(navigator.userAgent),P=0,Q=0,R=0,S=-1,T=function(a){R--,a&&a.target&&u(a.target,T),(!a||0>R||!a.target)&&(R=0)},U=function(a,c){var d,f=a,g="hidden"==x(b.body,"visibility")||"hidden"!=x(a.parentNode,"visibility")&&"hidden"!=x(a,"visibility");for(F-=c,I+=c,G-=c,H+=c;g&&(f=f.offsetParent)&&f!=b.body&&f!=e;)g=(x(f,"opacity")||1)>0,g&&"visible"!=x(f,"overflow")&&(d=f.getBoundingClientRect(),g=H>d.left&&G<d.right&&I>d.top-1&&F<d.bottom+1);return g},V=function(){var a,f,h,j,k,m,n,p,q,r=c.elements;if((o=d.loadMode)&&8>R&&(a=r.length)){f=0,S++,null==K&&("expand"in d||(d.expand=e.clientHeight>500&&e.clientWidth>500?500:370),J=d.expand,K=J*d.expFactor),K>Q&&1>R&&S>2&&o>2&&!b.hidden?(Q=K,S=0):Q=o>1&&S>1&&6>R?J:P;for(;a>f;f++)if(r[f]&&!r[f]._lazyRace)if(O)if((p=r[f][i]("data-expand"))&&(m=1*p)||(m=Q),q!==m&&(y=innerWidth+m*L,D=innerHeight+m,n=-1*m,q=m),h=r[f].getBoundingClientRect(),(I=h.bottom)>=n&&(F=h.top)<=D&&(H=h.right)>=n*L&&(G=h.left)<=y&&(I||H||G||F)&&(d.loadHidden||"hidden"!=x(r[f],"visibility"))&&(l&&3>R&&!p&&(3>o||4>S)||U(r[f],m))){if(ba(r[f]),k=!0,R>9)break}else!k&&l&&!j&&4>R&&4>S&&o>2&&(g[0]||d.preloadAfterLoad)&&(g[0]||!p&&(I||H||G||F||"auto"!=r[f][i](d.sizesAttr)))&&(j=g[0]||r[f]);else ba(r[f]);j&&!k&&ba(j)}},W=B(V),X=function(a){s(a.target,d.loadedClass),t(a.target,d.loadingClass),u(a.target,Z),v(a.target,"lazyloaded")},Y=A(X),Z=function(a){Y({target:a.target})},$=function(a,b){try{a.contentWindow.location.replace(b)}catch(c){a.src=b}},_=function(a){var b,c=a[i](d.srcsetAttr);(b=d.customMedia[a[i]("data-media")||a[i]("media")])&&a.setAttribute("media",b),c&&a.setAttribute("srcset",c)},aa=A(function(a,b,c,e,f){var g,h,j,l,o,p;(o=v(a,"lazybeforeunveil",b)).defaultPrevented||(e&&(c?s(a,d.autosizesClass):a.setAttribute("sizes",e)),h=a[i](d.srcsetAttr),g=a[i](d.srcAttr),f&&(j=a.parentNode,l=j&&n.test(j.nodeName||"")),p=b.firesLoad||"src"in a&&(h||g||l),o={target:a},p&&(u(a,T,!0),clearTimeout(m),m=k(T,2500),s(a,d.loadingClass),u(a,Z,!0)),l&&q.call(j.getElementsByTagName("source"),_),h?a.setAttribute("srcset",h):g&&!l&&(N.test(a.nodeName)?$(a,g):a.src=g),f&&(h||l)&&w(a,{src:g})),a._lazyRace&&delete a._lazyRace,t(a,d.lazyClass),z(function(){(!p||a.complete&&a.naturalWidth>1)&&(p?T(o):R--,X(o))},!0)}),ba=function(a){var b,c=M.test(a.nodeName),e=c&&(a[i](d.sizesAttr)||a[i]("sizes")),f="auto"==e;(!f&&l||!c||!a[i]("src")&&!a.srcset||a.complete||r(a,d.errorClass)||!r(a,d.lazyClass))&&(b=v(a,"lazyunveilread").detail,f&&E.updateElem(a,!0,a.offsetWidth),a._lazyRace=!0,R++,aa(a,b,f,e,c))},ca=function(){if(!l){if(f.now()-p<999)return void k(ca,999);var a=C(function(){d.loadMode=3,W()});l=!0,d.loadMode=3,W(),j("scroll",function(){3==d.loadMode&&(d.loadMode=2),a()},!0)}};return{_:function(){p=f.now(),c.elements=b.getElementsByClassName(d.lazyClass),g=b.getElementsByClassName(d.lazyClass+" "+d.preloadClass),L=d.hFac,j("scroll",W,!0),j("resize",W,!0),a.MutationObserver?new MutationObserver(W).observe(e,{childList:!0,subtree:!0,attributes:!0}):(e[h]("DOMNodeInserted",W,!0),e[h]("DOMAttrModified",W,!0),setInterval(W,999)),j("hashchange",W,!0),["focus","mouseover","click","load","transitionend","animationend","webkitAnimationEnd"].forEach(function(a){b[h](a,W,!0)}),/d$|^c/.test(b.readyState)?ca():(j("load",ca),b[h]("DOMContentLoaded",W),k(ca,2e4)),c.elements.length?(V(),z._lsFlush()):W()},checkElems:W,unveil:ba}}(),E=function(){var a,c=A(function(a,b,c,d){var e,f,g;if(a._lazysizesWidth=d,d+="px",a.setAttribute("sizes",d),n.test(b.nodeName||""))for(e=b.getElementsByTagName("source"),f=0,g=e.length;g>f;f++)e[f].setAttribute("sizes",d);c.detail.dataAttr||w(a,c.detail)}),e=function(a,b,d){var e,f=a.parentNode;f&&(d=y(a,f,d),e=v(a,"lazybeforesizes",{width:d,dataAttr:!!b}),e.defaultPrevented||(d=e.detail.width,d&&d!==a._lazysizesWidth&&c(a,f,e,d)))},f=function(){var b,c=a.length;if(c)for(b=0;c>b;b++)e(a[b])},g=C(f);return{_:function(){a=b.getElementsByClassName(d.autosizesClass),j("resize",g)},checkElems:g,updateElem:e}}(),F=function(){F.i||(F.i=!0,E._(),D._())};return c={cfg:d,autoSizer:E,loader:D,init:F,uP:w,aC:s,rC:t,hC:r,fire:v,gW:y,rAF:z}}});
</script>




<!-- WebMCP: Expose site tools to AI agents -->
<script>
if (document.modelContext && document.modelContext.registerTool) {
    document.modelContext.registerTool({
        name: "get_services",
        description: "Get list of digital marketing services offered by CORD Digital",
        inputSchema: { type: "object", properties: { lang: { type: "string", enum: ["en", "ar"], description: "Language (en or ar)" } } },
        execute: async function(params) {
            var lang = (params && params.lang) || "en";
            var resp = await fetch("/" + lang + "/categories");
            return { content: await resp.text() };
        }
    });
    document.modelContext.registerTool({
        name: "get_articles",
        description: "Get latest articles and marketing insights from CORD Digital",
        inputSchema: { type: "object", properties: { lang: { type: "string", enum: ["en", "ar"], description: "Language (en or ar)" } } },
        execute: async function(params) {
            var lang = (params && params.lang) || "en";
            var resp = await fetch("/" + lang + "/articles");
            return { content: await resp.text() };
        }
    });
    document.modelContext.registerTool({
        name: "get_case_studies",
        description: "Get portfolio case studies from CORD Digital",
        inputSchema: { type: "object", properties: { lang: { type: "string", enum: ["en", "ar"], description: "Language (en or ar)" } } },
        execute: async function(params) {
            var lang = (params && params.lang) || "en";
            var resp = await fetch("/" + lang + "/case-study");
            return { content: await resp.text() };
        }
    });
    document.modelContext.registerTool({
        name: "contact_form",
        description: "Get the contact page for CORD Digital agency",
        inputSchema: { type: "object", properties: { lang: { type: "string", enum: ["en", "ar"], description: "Language (en or ar)" } } },
        execute: async function(params) {
            var lang = (params && params.lang) || "en";
            var resp = await fetch("/" + lang + "/contact-us");
            return { content: await resp.text() };
        }
    });
}
</script>


@vite('resources/js/app.js')
@stack('js')

</body>

</html>
