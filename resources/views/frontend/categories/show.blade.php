@extends('frontend.layouts.master')

@section('title')
    {{ app()->getLocale() == 'ar' ? $category->meta_title_ar : $category->meta_title_en }}
@stop

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? $category->meta_title_ar : $category->meta_title_en }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? $category->meta_desc_ar : $category->meta_desc_en }}">
    <meta name="keywords" content="{{ app()->getLocale() == 'ar' ? $category->meta_keyword_ar : $category->meta_keyword_en }}">
@stop

@section('canonical')
    @include('frontend.partials.canonical', ['override' => app()->getLocale() == 'ar'
        ? url('/ar/portfolio/' . rawurlencode($category->slug_ar ?: $category->id))
        : url('/portfolio/' . rawurlencode($category->slug_en))])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/portfolio/' . rawurlencode($category->slug_en)),
        'ar' => url('/ar/portfolio/' . rawurlencode($category->slug_ar ?: $category->id)),
    ]])
@stop

@section('language-toggle-url')
    {{ app()->getLocale() == 'ar'
        ? url('/portfolio/' . rawurlencode($category->slug_en))
        : url('/ar/portfolio/' . rawurlencode($category->slug_ar ?: $category->id)) }}
@stop

@section('content')

    <!-- BEGIN :: portfolio section -->
    <section id="portfolio" class="portfolio_area_two section_padding_two">
        <div class="vigo_container_two">
            <div class="section_title_two animatedBackground">
                <div class="section_title text-center soma">
                    <!-- Dynamic Category Title based on Locale -->
                    <h2 class="newss soma">{{ app()->getLocale() == 'ar' ? $category->name_ar : $category->name_en }}</h2>
                </div>
            </div>
            <div class="all_post row">
                <div class="col-xl-12">
                    <div class="portfolio-inner-wrapper">
                        <div class="row all_post">
                            @foreach($articles as $article)
                                @if($article->is_published)
                                    <!-- Display the article with locale-based URL -->
                                    <div class="col-md-6">
                                        <a href="{{ app()->getLocale() == 'ar'
                                            ? url('/ar/portfolio/' . rawurlencode($article->slug_ar))
                                            : url('/portfolio/' . rawurlencode($article->category->slug_en) . '/' . rawurlencode($article->slug_en)) }}">
                                            <div class="portfolio-item">
                                                <div class="portfolio-item-img" style="background-image: linear-gradient(to top, #0d0f2700 30px, #0d062900),url('{{ $article->article_image }}');">
                                                </div>
                                                <div class="portfolio-item-desc">
                                                    <span class="date">{{ $article->created_at->format('d-m-Y') }}</span>
                                                    <!-- Locale-based Article Title -->
                                                    <h2>{{ app()->getLocale() == 'ar' ? $article->title_ar : $article->title_en }}</h2>
                                                    <span>{{ app()->getLocale() == 'ar' ? 'المزيد' : 'Read More' }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <!-- Pagination Links -->
                    <div class="load_more_portfolio">
                        {{ $articles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END :: portfolio section -->
@endsection

@push('js')
    <script src="https://unpkg.com/scrollreveal"></script>
    <script>
        ScrollReveal().reveal('.soma', { origin: 'bottom', delay: 500 });
    </script>
@endpush
