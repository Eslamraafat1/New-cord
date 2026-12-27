@extends('frontend.layouts.master')

@section('title', isset($newsCategory) ? (app()->getLocale() == 'ar' ? ($newsCategory->metaTitleAr ?? $newsCategory->name_ar) : ($newsCategory->metaTitleEn ?? $newsCategory->name_en)) : (app()->getLocale() == 'ar' ? 'أخبار التسويق' : 'Marketing News'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_mrnews_meta_ar']['ar'] ?? 'Default mrnews Meta Title (AR)') : ($settings['our_mrnews_meta_en']['en'] ?? 'Default mrnews Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_mrnews_meta_desc_ar']['ar'] ?? 'Default mrnews Meta description (AR)') : ($settings['our_mrnews_meta_desc_en']['en'] ?? 'Default mrnews Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['mrnewskey_ar']['ar'] ?? 'Default mrnews key (AR)') : ($settings['mrnewskey_en']['en'] ?? 'Default mrnews key  (EN)') }}">
@stop

@section('content')
    <header class="editorial-hero kh editorial-hero--insights">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow">{{ app()->getLocale() == 'ar' ? 'رؤى التسويق' : 'IDEAS IN MOTION' }} <i></i> {{ app()->getLocale() == 'ar' ? 'دليل التسويق' : 'The marketing desk' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'أخبار التسويق' : 'Marketing News' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'معرفة عملية وأفكار تساعد العلامات التجارية على النمو.' : 'Practical thinking and useful ideas for brands in motion.' }}</p>
            <span class="editorial-hero__index">02 <b>/</b> INSIGHTS</span>
        </div>
    </header>

    <section id="news" class="editorial-listing editorial-listing--insights">
        <div class="editorial-listing__head"><span>{{ app()->getLocale() == 'ar' ? 'من مكتبة التسويق' : 'FROM THE MARKETING LIBRARY' }}</span><i></i><span>{{ $marketingNews->total() }} {{ app()->getLocale() == 'ar' ? 'مقال' : 'ARTICLES' }}</span></div>
        <div class="editorial-grid editorial-grid--news">
            @foreach($marketingNews as $news)
                <a class="editorial-card" title="{{ $news->{'title_' . app()->getLocale()} }}" href="{{ route(app()->getLocale() == 'ar' ? 'front.marketing_news.show.ar' : 'front.marketing_news.show', ['slug' => $news->{'slug_' . app()->getLocale()}]) }}">
                    <div class="editorial-card__media"><img loading="lazy" src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->{'title_' . app()->getLocale()} }}"><span>{{ str_pad(($marketingNews->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                    <div class="editorial-card__meta"><time datetime="{{ $news->created_at->toDateString() }}">{{ $news->created_at->translatedFormat('d M Y') }}</time><span>{{ app()->getLocale() == 'ar' ? 'تسويق' : 'MARKETING' }}</span></div>
                    <h2>{{ $news->{'title_' . app()->getLocale()} }}</h2>
                    <p>{{ Str::limit(html_entity_decode(strip_tags($news->{'description_' . app()->getLocale()}), ENT_QUOTES | ENT_HTML5), 150) }}</p>
                    <span class="editorial-card__read">{{ app()->getLocale() == 'ar' ? 'اقرأ المقال' : 'Read article' }} <b>↗</b></span>
                </a>
            @endforeach
        </div>
        <div class="editorial-pagination">{{ $marketingNews->links() }}</div>
    </section>
@endsection
