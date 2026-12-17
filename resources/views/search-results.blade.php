@extends('frontend.layouts.master')

@section('content')
<div class="container my-5 dirciton-rtl"> 
    <h2>{{ app()->getLocale() == 'ar' ? 'نتائج البحث عن' : 'Search Results for' }} "{{ $query }}"</h2>

    @if($results->isEmpty())
        <p>{{ app()->getLocale() == 'ar' ? 'لم يتم العثور على نتائج.' : 'No results found.' }}</p>
    @else
        <div class="row mt-4">
            @foreach($results as $result)
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <a href="{{ $result->url }}" class="text-decoration-none text-dark">
                            <div class="row no-gutters">
                                <!-- Display Image if available -->
                                @if($result->image)
                                    <div class="col-md-4">
                                        <img src="{{ asset('storage/' . $result->image) }}" alt="{{ $result->alt_image }}" class="card-img" style="height: 100%; object-fit: cover;">
                                    </div>
                                @endif
                                
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <!-- Title -->
                                        <h5 class="card-title">{{ $result->title }}</h5>

                                        <!-- Description (optional) -->
                                        <p class="card-text text-muted">
                                            {{ Str::limit(strip_tags($result->description), 150) }}
                                        </p>

                                        <!-- Full Content -->
                                        <p class="card-text">
                                            {{ Str::limit(strip_tags($result->content), 300) }}
                                        </p>

                                        <!-- Link -->
                                        <p class="card-text">
                                            <small class="text-muted">{{ app()->getLocale() == 'ar' ? 'إقرأ المزيد' : 'Read more' }}</small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
