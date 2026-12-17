@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $category->name }}</h1>
    @if($articles->count())
        <ul>
        @foreach($articles as $article)
    @if($article->is_published)
        <!-- Display the article -->
        <div class="grid-item two col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
            <figure class="single_post">
                <a class="soma" href="{{ route('front.article.show', $article->id) }}">
                    <img src="{{ $article->article_image }}" alt="{{ $article->title }}">
                </a>
                <figcaption class="sn_post_detail">
                    <h6>
                        <a class="soma" href="{{ route('front.article.show', $article->id) }}">{{ $article->title }}</a>
                    </h6>
                    <p>
                        <a href="{{ route('front.article.show', $article->id) }}">
                            <i class="flaticon-date"></i>
                            <span class="soma">{{ $article->created_at }}</span>
                        </a>
                    </p>
                    <p class="soma">{{ Str::limit($article->description, 100) }}</p>
                    <a class="soma" href="{{ route('front.article.show', $article->id) }}" class="continue">اقرأ المزيد</a>
                </figcaption>
            </figure>
        </div>
    @endif
@endforeach
        </ul>

        {{ $articles->links() }} <!-- Pagination links -->
    @else
        <p>No articles found in this category.</p>
    @endif
</div>
@endsection
