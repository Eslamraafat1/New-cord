@extends('frontend.layouts.master')

@php($isAr = app()->getLocale() === 'ar')

@section('title')
    {{ $isAr ? 'الصفحة غير موجودة | كورد ديجيتال' : 'Page not found | Cord Digital' }}
@stop

@section('meta')
    <meta name="robots" content="noindex, follow">
@stop

@section('content')
    <section class="error-404" style="padding: 90px 0 110px; text-align: center; {{ $isAr ? 'direction: rtl;' : '' }}">
        <div class="container">
            <div style="font-size: 120px; font-weight: 800; line-height: 1; color: #c3622a;">404</div>
            <h2 style="color: #062842; font-weight: 700; margin: 18px 0 12px;">
                {{ $isAr ? 'الصفحة غير موجودة' : 'Page not found' }}
            </h2>
            <p style="color: #555; font-size: 18px; max-width: 560px; margin: 0 auto 34px;">
                {{ $isAr
                    ? 'الرابط اللي فتحته غير صحيح أو الصفحة اتنقلت. تقدر تكمل من الروابط دي:'
                    : 'The link you followed may be broken, or the page has been moved. You can continue from one of these links:' }}
            </p>
            <div>
                <a href="{{ url($isAr ? '/ar' : '/') }}" style="display:inline-block; margin: 6px; padding: 12px 28px; background: #c3622a; color: #fff; border-radius: 30px; font-weight: 600; text-decoration: none;">
                    {{ $isAr ? 'الصفحة الرئيسية' : 'Home' }}
                </a>
                <a href="{{ url($isAr ? '/ar/case-study' : '/case-study') }}" style="display:inline-block; margin: 6px; padding: 12px 28px; background: #062842; color: #fff; border-radius: 30px; font-weight: 600; text-decoration: none;">
                    {{ $isAr ? 'دراسات الحالة' : 'Case Studies' }}
                </a>
                <a href="{{ url($isAr ? '/ar/Contact' : '/Contact') }}" style="display:inline-block; margin: 6px; padding: 12px 28px; border: 2px solid #062842; color: #062842; border-radius: 30px; font-weight: 600; text-decoration: none;">
                    {{ $isAr ? 'تواصل معنا' : 'Contact us' }}
                </a>
            </div>
        </div>
    </section>
@endsection
