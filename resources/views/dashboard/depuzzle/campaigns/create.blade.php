@extends('dashboard.layouts.master')

@section('title', 'New Campaign')

@section('content')
<div class="main-content">
<div class="content-wrapper">
<div class="container-fluid py-4">
    <h2>New De-Puzzle Campaign</h2>

    @include('dashboard.depuzzle.campaigns._form', [
        'action' => route('dashboard.depuzzle.campaigns.store'),
        'method' => 'POST',
        'campaign' => null,
    ])
</div>
</div>
</div>
@endsection
