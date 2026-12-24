{{-- ARCHIVED 2026-12-24: orphan view, no route renders it (moved from resources/views/frontend/packages/index.blade.php). Not a live page. --}}
@extends('frontend.layouts.master')

@section('title', 'Packages')

@section('content')

<div class="container packages-btns">
    <div class="row">
        @foreach($packageCategories as $category)
            @if($category->packages->isNotEmpty())
                <div class="col-md-2 service-show-drop">
                    <div class="filter-packages-btns">
                        <a href="#category{{ $category->id }}" class="category-btn" data-category-id="{{ $category->id }}">
                            <div class="packages-title">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                                <p>{{ $category->name }}</p>
                                <span>المزيد</span>
                            </div>
                        </a>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

@foreach($packageCategories as $category)
    @if($category->packages->isNotEmpty())
        <section id="category{{ $category->id }}" class="package-section mt-5">
            <div class="container">
                <div class="packages-title">
                    <h2>{{ $category->name }}</h2>
                </div>

                <div id="carouselCategory{{ $category->id }}" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($category->packages as $index => $package)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="d-flex justify-content-center">
                                    <div class='pricing pricing-palden item'>
                                        <div class='pricing-item'>
                                            <div class='pricing-deco'>
                                                <svg class='pricing-deco-img' enable-background='new 0 0 300 100' height='100px' id='Layer_1' preserveAspectRatio='none' version='1.1' viewBox='0 0 300 100' width='300px' x='0px' xml:space='preserve' xmlns:xlink='http://www.w3.org/1999/xlink' xmlns='http://www.w3.org/2000/svg' y='0px'>
                                                    <path class='deco-layer deco-layer--1' d='M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z' fill='#FFFFFF' opacity='0.6'></path>
                                                    <path class='deco-layer deco-layer--2' d='M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z' fill='#FFFFFF' opacity='0.6'></path>
                                                    <path class='deco-layer deco-layer--3' d='M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716H42.401L43.415,98.342z' fill='#FFFFFF' opacity='0.7'></path>
                                                    <path class='deco-layer deco-layer--4' d='M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z' fill='#FFFFFF'></path>
                                                </svg>
                                                <div class='pricing-price'><span class='pricing-currency'></span>{{ $package->number }}</div>
                                                <h3 class='pricing-title'>{{ $package->title }}</h3>
                                            </div>
                                            @php
    $features = json_decode($package->features, true);
@endphp

<ul class='pricing-feature-list'>
    @if(is_array($features))
        @foreach($features as $feature)
            <li class='pricing-feature pricing-feature-check'><i class="fa fa-check"></i> {{ $feature }}</li>
        @endforeach
    @else
        <li>No features available</li>
    @endif
</ul>


                                            <button type="button" class='btn btn-theme price-btn' data-toggle="modal" data-target="#package-one">اختار النظام</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Controls -->
                    <a class="carousel-control-prev" href="#carouselCategory{{ $category->id }}" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true">  <p style="font-size:35px;"> > </p></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselCategory{{ $category->id }}" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"> <p style="font-size:35px;"> < </p> </span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>
    @endif
@endforeach

@endsection
