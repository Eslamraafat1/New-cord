@extends('frontend.layouts.master')

@section('title')
    @if(app()->getLocale() == 'ar')
        {{ $settings['meta_ar']['ar'] ?? 'Default Arabic Title' }}
    @else
        {{ $settings['meta_en']['en'] ?? 'Default English Title' }}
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
    {{-- The owl stage translates in LTR on both languages (the carousel runs without rtl:true). --}}
    <style>
        .owl-theme{
        direction: ltr !important;
}
    </style>
@endpush

@section('content')
    @include('frontend.home.sections')
@endsection
