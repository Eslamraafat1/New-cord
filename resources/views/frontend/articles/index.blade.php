@extends('frontend.layouts.master')

@section('title', 'جميع الاخبار')

@section('content')
    <!-- BEGIN :: page header section -->
    <section class="breadcrumb_area_two">
        <div class="breadcrumb_inner" style="background-color: #222d3e3d;">
            <div class="vigo_container_two">
                <div class="row">
                    <div class="col-12">
                        <div class="page_header">
                            <h1 class="soma">جميع الاخبار</h1>
                        </div>
                        <div class="breadcrumb_text">
                            <p class="soma"><a href="{{ url('/') }}">الصفحة الرئيسية</a> | <span> جميع الاخبار </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: page header section -->

    <!-- BEGIN :: articles section -->
    <section id="blog" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                    <div class="section_title_two">
                        <div class="section_title text-center soma">
                            <h2 class="newss soma" > جميع <span> الاخبار </span></h2>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 193 26" class="svg"><path d="M95.3 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1 6.1-2.7 6.1-6.1-2.8-6.1-6.1-6.1z"></path><path d="M87.5 7.4c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.7 6.1 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1zm15.5.5c3.1 0 5.6 2.5 5.6 5.6s-2.5 5.6-5.6 5.6-5.6-2.5-5.6-5.6 2.5-5.6 5.6-5.6m0-.5c-3.3 0-6.1 2.7-6.1 6.1s2.8 6 6.1 6 6.1-2.7 6.1-6.1-2.7-6-6.1-6z"></path><path d="M109 12.6h84v.5h-84zm-109 0h82v.5H0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="all_post row">
                <div class="col-xl-12 ">
                    <div class="portfolio-inner-wrapper">
                        <div class="row all_post">
                        @foreach($articles as $article)
    @if($article->is_published)
        <!-- Display the article -->
        <div class="grid-item two col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
            <figure class="single_post">
                <a class="soma" href="{{ app()->getLocale() == 'ar' ? route('front.article.show.ar', $article->slug_ar) : route('front.article.show', [$article->category->slug_en, $article->slug_en]) }}">
                    <img src="{{ $article->article_image }}" alt="{{ $article->title }}">
                </a>
                <figcaption class="sn_post_detail">
                    <h6>
                        <a class="soma" href="{{ app()->getLocale() == 'ar' ? route('front.article.show.ar', $article->slug_ar) : route('front.article.show', [$article->category->slug_en, $article->slug_en]) }}">{{ $article->title }}</a>
                    </h6>
                    <p>
                        <a href="{{ app()->getLocale() == 'ar' ? route('front.article.show.ar', $article->slug_ar) : route('front.article.show', [$article->category->slug_en, $article->slug_en]) }}">
                            <i class="flaticon-date"></i>
                            <span class="soma">{{ $article->created_at }}</span>
                        </a>
                    </p>
                    <p class="soma">{{ Str::limit($article->description, 100) }}</p>
                    <a class="soma" href="{{ app()->getLocale() == 'ar' ? route('front.article.show.ar', $article->slug_ar) : route('front.article.show', [$article->category->slug_en, $article->slug_en]) }}" class="continue">اقرأ المزيد</a>
                </figcaption>
            </figure>
        </div>
    @endif
@endforeach
                        </div>
                    </div>
                    <div class="load_more_portfolio">
                        {{ $articles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: articles section -->
@endsection
@push('js')
    <script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500  });
</script>
@endpush
