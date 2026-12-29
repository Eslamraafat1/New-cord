@extends('dashboard.layouts.master')

@section('title', 'Site texts')
@section('body-class', 'adm-studio')

@php
    $manifest = json_decode(@file_get_contents(public_path('studio-build/manifest.json')) ?: '[]', true);
    $entry = $manifest['resources/studio/main.js'] ?? null;
@endphp

@push('styles')
    @foreach($entry['css'] ?? [] as $css)
        <link rel="stylesheet" href="{{ asset('studio-build/' . $css) }}">
    @endforeach
@endpush

@section('content')
    <div id="studio"></div>
    @unless($entry)
        <p class="p-4">This screen is not built yet. Run: <code dir="ltr">npm run build:studio</code></p>
    @endunless
@endsection

@if($entry)
    @push('js')
        <script type="module" src="{{ asset('studio-build/' . $entry['file']) }}"></script>
    @endpush
@endif
