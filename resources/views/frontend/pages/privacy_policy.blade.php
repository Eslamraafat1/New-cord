@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'سياسة الخصوصية | كورد ديجيتال' : 'Privacy Policy | Cord Digital')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar'
        ? 'سياسة الخصوصية في كورد ديجيتال: كيف نجمع بياناتك الشخصية ونستخدمها ونحميها على موقع corddigital.com.'
        : 'Cord Digital privacy policy: how we collect, use and protect your personal data on corddigital.com.' }}">
@stop

@push('styles')
<style>
    .privacy-policy .privacy-body h2 { font-size: 22px; font-weight: 700; color: #062842; margin: 30px 0 10px; }
    .privacy-policy .privacy-body p, .privacy-policy .privacy-body li { font-size: 16px; line-height: 1.9; color: #333; }
    .privacy-policy .privacy-body ul { padding-inline-start: 24px; margin-bottom: 14px; }
    .privacy-policy .privacy-body a { color: #c3622a; }
</style>
@endpush

@section('content')
    @php
        $isAr = app()->getLocale() === 'ar';
        $rawPolicy = $settings['privacy_policy'] ?? '';
        $policy = is_array($rawPolicy) ? ($rawPolicy[app()->getLocale()] ?? '') : (string) $rawPolicy;
        // The text comes from the dashboard editor; keep only safe formatting tags and attributes.
        $cleanPolicy = function ($html) {
            $html = strip_tags((string) $html, '<p><br><b><strong><i><em><u><s><span><ul><ol><li><a><h2><h3><h4><table><thead><tbody><tr><th><td><blockquote><div><sub><sup>');
            $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\2/i', '$1="#"', $html);
            $html = preg_replace('/\sstyle\s*=\s*(["\'])[^"\']*(?:expression|url\s*\(|javascript:)[^"\']*\1/i', '', $html);
            return $html;
        };
    @endphp
    <div class="container margin-20 privacy-policy" style="margin-bottom: 60px; {{ $isAr ? 'direction: rtl; text-align: right;' : '' }}">
        <h1 style="font-size: 34px; font-weight: 700; margin: 30px 0 22px; color: #062842;">{{ $isAr ? 'سياسة الخصوصية' : 'Privacy Policy' }}</h1>
        <div class="privacy-body" style="max-width: 900px;">
            {!! $cleanPolicy($policy) !!}
        </div>
    </div>
@endsection
