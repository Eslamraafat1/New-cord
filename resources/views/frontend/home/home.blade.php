@extends('frontend.layouts.master')

@section('title')
    @if(app()->getLocale() == 'ar')
        {!! $settings['meta_ar']['ar'] ?? 'Default Arabic Title' !!}
    @else
        {!! $settings['meta_en']['en'] ?? 'Default English Title' !!}
    @endif
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['meta_ar']['ar'] ?? 'Default Home Meta Title (AR)') : ($settings['meta_en']['en'] ?? 'Default Home Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['meta_desc_ar']['ar'] ?? 'Default Home Meta description (AR)') : ($settings['meta_desc_en']['en'] ?? 'Default Home Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['key_ar']['ar'] ?? 'Default Home key (AR)') : ($settings['key_en']['en'] ?? 'Default Home key  (EN)') }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop



@push('styles')
    <!-- External stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .owl-theme{
        direction: ltr !important;
}

.owl-home .owl-next{
        right: 40px;
        left:unset;
}
    </style>
@endpush

@section('content')
    @include('frontend.home.sections')
@endsection
