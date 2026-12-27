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
    @php
        $isAr = app()->getLocale() == 'ar';
        $categoryName = $isAr ? $category->name_ar : $category->name_en;
        // Each discipline gets its own way of showing work.
        $key = strtolower($category->slug_en . ' ' . $category->name_en);
        $layout = match (true) {
            str_contains($key, 'social') => 'feed',
            str_contains($key, 'ads') => 'billboard',
            str_contains($key, 'seo') => 'index',
            str_contains($key, 'web') => 'browser',
            str_contains($key, 'mobile') || str_contains($key, 'app') => 'devices',
            str_contains($key, 'graphic') || str_contains($key, 'photo') => 'wall',
            str_contains($key, 'video') || str_contains($key, 'multimedia') => 'cinema',
            str_contains($key, 'music') => 'vinyl',
            default => 'split',
        };
        $allCategories = \App\Models\Category::orderBy('id')->get();
        $startIndex = ($articles->currentPage() - 1) * $articles->perPage();
    @endphp

    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow">{{ $isAr ? 'كورد ديجيتال' : 'CORD DIGITAL' }} <i></i> {{ $isAr ? 'من أعمالنا' : 'Selected work' }}</span>
            <h1>{{ $categoryName }}</h1>
            <span class="editorial-hero__index">CD <b>/</b> {{ $isAr ? 'سابقة الأعمال' : 'PORTFOLIO' }}</span>
        </div>
    </header>

    <nav class="pf-tabs" aria-label="{{ $isAr ? 'سابقة الأعمال' : 'Portfolio' }}" data-lenis-prevent>
        <div class="pf-tabs__track">
            @foreach($allCategories as $tab)
                <a class="pf-tab{{ $tab->id === $category->id ? ' is-current' : '' }}" @if($tab->id === $category->id) aria-current="page" @endif
                   href="{{ $isAr ? url('/ar/portfolio/' . rawurlencode($tab->slug_ar ?: $tab->id)) : url('/portfolio/' . rawurlencode($tab->slug_en)) }}">
                    <b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>{{ $isAr ? $tab->name_ar : $tab->name_en }}
                </a>
            @endforeach
        </div>
    </nav>

    <section class="pf-stage pf-stage--{{ $layout }}" data-pf-layout="{{ $layout }}" aria-label="{{ $categoryName }}">
        <div class="pf-stage__head">
            <span>{{ $isAr ? 'أحدث المشاريع' : 'LATEST PROJECTS' }}</span><i></i><span><b>{{ $articles->total() }}</b> {{ $isAr ? 'مشروع' : 'PROJECTS' }}</span>
        </div>

        @if($articles->count())
            <div class="pf-grid pf-grid--{{ $layout }}" data-pf-grid>
                @foreach($articles as $article)
                    @if($article->is_published)
                        @php
                            $cardTitle = $isAr ? $article->title_ar : $article->title_en;
                            $cardDesc = $isAr ? $article->description_ar : $article->description_en;
                            $cardUrl = $isAr
                                ? url('/ar/portfolio/' . rawurlencode($article->slug_ar))
                                : url('/portfolio/' . rawurlencode($category->slug_en) . '/' . rawurlencode($article->slug_en));
                            $cardImage = $article->article_image;
                            $cardNum = str_pad($startIndex + $loop->iteration, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <a class="pf-card" href="{{ $cardUrl }}" title="{{ $cardTitle }}" data-pf-card data-image="{{ $cardImage }}" style="--i: {{ $loop->index }}">
                            <span class="pf-card__frame">
                                <span class="pf-card__chrome" aria-hidden="true"><i></i><i></i><i></i><em>corddigital.com</em></span>
                                <span class="pf-card__notch" aria-hidden="true"></span>
                                {{-- Uploads are full-size originals: only the first visible card loads up front (the index list hides its frames). --}}
                                @php $cardEager = $loop->first && $layout !== 'index'; @endphp
                                <span class="pf-card__media"><img src="{{ $cardImage }}" alt="{{ $cardTitle }}" loading="{{ $cardEager ? 'eager' : 'lazy' }}" @if($cardEager) fetchpriority="high" @endif decoding="async"></span>
                                <span class="pf-card__disc" aria-hidden="true"></span>
                                <span class="pf-card__play" aria-hidden="true"></span>
                                <span class="pf-card__perf" aria-hidden="true"></span>
                            </span>
                            <span class="pf-card__body">
                                <span class="pf-card__meta"><b>{{ $cardNum }}</b><time>{{ $article->created_at->format('d-m-Y') }}</time></span>
                                <h2 class="pf-card__title">{{ $cardTitle }}</h2>
                                @if($cardDesc)
                                    <span class="pf-card__desc">{{ \Illuminate\Support\Str::limit(strip_tags($cardDesc), 110) }}</span>
                                @endif
                                <span class="pf-card__read">{{ $isAr ? 'المزيد' : 'Read More' }} <i aria-hidden="true">↗</i></span>
                            </span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="editorial-pagination">{{ $articles->links() }}</div>
    </section>
@endsection
