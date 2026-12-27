@extends('frontend.layouts.master')

@php
    $loc = app()->getLocale();
    $isAr = $loc == 'ar';
    // The repository paginates every article, drafts included, so the total and the page
    // links over-count. Re-run the same listing (same order and page size) on published
    // work only, with categories eager-loaded for the card links.
    $articles = \App\Models\Article::where('is_published', 1)
        ->with(['media', 'category'])
        ->orderBy('id', 'desc')
        ->paginate($articles->perPage());
    $listDescription = $isAr ? 'مشاريع وقصص من أعمال كورد ديجيتال.' : 'Projects and stories from the Cord Digital portfolio.';
@endphp

@section('title', $isAr ? 'جميع المقالات' : 'All Articles')

@section('meta')
    <meta name="description" content="{{ $listDescription }}">
@stop

@section('content')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ $isAr ? 'من أعمالنا' : 'FROM OUR WORK' }}</span>
            <h1>{{ $isAr ? 'جميع المقالات' : 'All Articles' }}</h1>
            <p>{{ $listDescription }}</p>
        </div>
    </header>

    <section id="blog" class="editorial-listing" aria-label="{{ $isAr ? 'جميع المقالات' : 'All articles' }}">
        <div class="editorial-listing__head"><span>{{ $isAr ? 'أحدث الأعمال' : 'LATEST WORK' }}</span><i></i><span>{{ $articles->total() }}</span></div>
        <div class="editorial-grid">
            @foreach($articles as $article)
                @php
                    $category = $article->category;
                    // English URLs need the category slug; without one the card has nowhere to go.
                    $href = $isAr
                        ? ($article->slug_ar ? route('front.article.show.ar', $article->slug_ar) : null)
                        : ($category && $category->slug_en && $article->slug_en ? route('front.article.show', [$category->slug_en, $article->slug_en]) : null);
                    $title = $article->{'title_' . $loc};
                @endphp
                @if($href)
                    <a class="editorial-card" href="{{ $href }}" title="{{ $title }}">
                        <div class="editorial-card__media"><img loading="lazy" decoding="async" src="{{ $article->article_image }}" alt="{{ $article->{'alt_image_' . $loc} ?: $title }}"><span>{{ str_pad(($articles->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                        <div class="editorial-card__meta"><time datetime="{{ optional($article->created_at)->toDateString() }}">{{ optional($article->created_at)->format('d-m-Y') }}</time><span>{{ optional($category)->{'name_' . $loc} }}</span></div>
                        <h2>{{ $title }}</h2>
                        <p>{{ Str::limit(html_entity_decode(strip_tags($article->{'description_' . $loc}), ENT_QUOTES | ENT_HTML5), 100) }}</p>
                        <span class="editorial-card__read">{{ $isAr ? 'اقرأ المزيد' : 'Read more' }} <b>↗</b></span>
                    </a>
                @endif
            @endforeach
        </div>
        <div class="editorial-pagination">{{ $articles->links() }}</div>
    </section>
@endsection
