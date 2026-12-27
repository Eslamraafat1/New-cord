@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'سياسة الخصوصية | كورد ديجيتال' : 'Privacy Policy | Cord Digital')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar'
        ? 'سياسة الخصوصية في كورد ديجيتال: كيف نجمع بياناتك الشخصية ونستخدمها ونحميها على موقع corddigital.com.'
        : 'Cord Digital privacy policy: how we collect, use and protect your personal data on corddigital.com.' }}">
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/polish-pages.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/polish-pages.css')), 0, 10) }}">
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
        // Give every section heading an anchor and collect them for the table of contents.
        $toc = [];
        $policyHtml = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function ($m) use (&$toc) {
            $label = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($m[2]), ENT_QUOTES, 'UTF-8')));
            if ($label === '') {
                return $m[0];
            }
            $num = count($toc) + 1;
            if (preg_match('/^(\d{1,2})\s*[.)\-–]\s*(.+)$/u', $label, $parts)) {
                $num = (int) $parts[1];
                $label = $parts[2];
            }
            $id = 'policy-' . (count($toc) + 1);
            $toc[] = ['id' => $id, 'num' => str_pad($num, 2, '0', STR_PAD_LEFT), 'label' => $label];
            $attrs = preg_replace('/\sid\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $m[1]);
            return '<h2' . $attrs . ' id="' . $id . '"><span class="pp-num" aria-hidden="true">' . str_pad($num, 2, '0', STR_PAD_LEFT) . '</span><span class="pp-h">' . e($label) . '</span></h2>';
        }, $cleanPolicy($policy));
    @endphp
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'بياناتك في أمان' : 'YOUR DATA, PROTECTED' }}</span>
            <h1>{{ $isAr ? 'سياسة الخصوصية' : 'Privacy Policy' }}</h1>
            <p>{{ $isAr ? 'كيف نجمع بياناتك الشخصية ونستخدمها ونحميها على موقع corddigital.com.' : 'How we collect, use and protect your personal data on corddigital.com.' }}</p>
        </div>
    </header>
    <div class="pp" data-polish="privacy">
        @if(count($toc) > 1)
            <aside class="pp-toc" aria-label="{{ $isAr ? 'محتويات السياسة' : 'Policy contents' }}">
                <details class="pp-toc__box" open data-pp-toc>
                    <summary class="pp-toc__summary">
                        <span class="pp-toc__kicker"><i></i>{{ $isAr ? 'المحتويات' : 'CONTENTS' }}</span>
                        <span class="pp-toc__count" aria-hidden="true"><bdi dir="ltr">{{ str_pad(count($toc), 2, '0', STR_PAD_LEFT) }}</bdi></span>
                    </summary>
                    <ol class="pp-toc__list">
                        @foreach($toc as $entry)
                            <li><a href="#{{ $entry['id'] }}" data-pp-link><span aria-hidden="true">{{ $entry['num'] }}</span>{{ $entry['label'] }}</a></li>
                        @endforeach
                    </ol>
                    <div class="pp-toc__meter" aria-hidden="true"><span data-pp-meter></span></div>
                </details>
                {{-- Collapse the contents on narrow screens before first paint. --}}
                <script>if(matchMedia('(max-width: 960px)').matches){var ppToc=document.querySelector('[data-pp-toc]');if(ppToc)ppToc.open=false}</script>
            </aside>
        @endif
        <article class="pp-doc privacy-body">
            {!! $policyHtml !!}
        </article>
    </div>
@endsection
