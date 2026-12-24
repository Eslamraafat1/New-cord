{{-- ARCHIVED 2026-12-24: orphan view, no route renders it (moved from resources/views/frontend/packages/show.blade.php). Not a live page. --}}
@extends('frontend.layouts.master')

@section('title', $package->title)

@section('content')
<div class="container">
    <h1>{{ $package->title }}</h1>
    <h4>Package Number: {{ $package->number }}</h4>
    <p>{{ $package->header_content }}</p>
    @if(is_array($package->features))
        <ul>
            @foreach($package->features as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>
    @else
        <p>No features available for this package.</p>
    @endif
</div>
@endsection
