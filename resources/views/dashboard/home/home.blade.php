@extends('dashboard.layouts.master')

@section('title', 'Home')

@section('content')
    <div class="main-content">
        <div class="content-wrapper home">
            <div class="home-hero">
                <div>
                    <h1>Hello, <bdi>{{ auth()->user()->name }}</bdi></h1>
                    <p>Want to change a word on the site? Open the page and click it.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('studio.home') }}#/editor">Edit on the page</a>
            </div>

            <ul class="tiles">
                @foreach($counts as $item)
                    <li><a href="{{ $item['url'] }}">
                        <i class="fa fa-{{ $item['icon'] }}" aria-hidden="true"></i>
                        <strong>{{ $item['count'] }}</strong>
                        <span>{{ $item['label'] }}</span>
                    </a></li>
                @endforeach
                <li><a href="{{ route('studio.home') }}#/changes">
                    <i class="fa fa-history" aria-hidden="true"></i>
                    <strong>{{ $edits->live }}</strong>
                    <span>Edited texts</span>
                    @if($edits->drafts)<span><b>{{ $edits->drafts }}</b> <span>waiting as drafts</span></span>@endif
                </a></li>
            </ul>

            <div class="home-inbox">
                @foreach($inbox as $box)
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">{{ $box['label'] }}</h2>
                            <a href="{{ route($box['route'] . '.index') }}">View all</a>
                        </div>
                        <p class="home-note"><b>{{ $box['month'] }}</b> <span>in the last 30 days</span></p>
                        <ul>
                            @forelse($box['latest'] as $row)
                                <li><a href="{{ route($box['route'] . '.show', $row->id) }}">
                                    <b dir="auto">{{ $row->name ?: 'No name' }}</b>
                                    <time>{{ $row->created_at ? \Illuminate\Support\Carbon::parse($row->created_at)->locale(app('translator')->getLocale())->diffForHumans() : '' }}</time>
                                    <span dir="auto">{{ \Illuminate\Support\Str::limit(strip_tags((string) $row->message), 110) }}</span>
                                </a></li>
                            @empty
                                <li class="home-note">Nothing yet.</li>
                            @endforelse
                        </ul>
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@stop
