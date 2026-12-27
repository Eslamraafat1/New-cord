@extends('frontend.layouts.master')

@section('title', isset($newsCategory) ? (app()->getLocale() == 'ar' ? ($newsCategory->meta_title_ar ?? $newsCategory->name_ar) : ($newsCategory->meta_title_en ?? $newsCategory->name_en)) : (app()->getLocale() == 'ar' ? 'أخبار كورد' : 'Cord News'))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() === 'ar' ? ($settings['our_news_meta_ar']['ar'] ?? 'Default news Meta Title (AR)') : ($settings['our_news_meta_en']['en'] ?? 'Default news Meta Title (EN)') }}">
    <meta name="description" content="{{ app()->getLocale() === 'ar' ? ($settings['our_news_meta_desc_ar']['ar'] ?? 'Default news Meta description (AR)') : ($settings['our_news_meta_desc_en']['en'] ?? 'Default news Meta description (EN)') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'ar' ? ($settings['newskey_ar']['ar'] ?? 'Default news key (AR)') : ($settings['newskey_en']['en'] ?? 'Default news key  (EN)') }}">
@stop

@section('content')
    <header class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow">{{ app()->getLocale() == 'ar' ? 'الأخبار' : 'CORD JOURNAL' }} <i></i> {{ app()->getLocale() == 'ar' ? 'من قلب الشركة' : 'Stories from the studio' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'اخبار كورد' : 'Our News' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'أفكار ومشاريع وأخبار من كورد ديجيتال.' : 'Ideas, projects and perspectives from Cord Digital.' }}</p>
            <span class="editorial-hero__index">01 <b>/</b> JOURNAL</span>
        </div>
    </header>

    <section id="news" class="editorial-listing" aria-label="{{ app()->getLocale() == 'ar' ? 'أخبار كورد ديجيتال' : 'Cord Digital news' }}">
        <div class="editorial-listing__head"><span>{{ app()->getLocale() == 'ar' ? 'أحدث القصص' : 'LATEST STORIES' }}</span><i></i><span>{{ $news->total() }} {{ app()->getLocale() == 'ar' ? 'قصة' : 'STORIES' }}</span></div>
        <div class="editorial-grid editorial-grid--news">
            @foreach($news as $singleNews)
                @php
                    $cardDesc = $singleNews->{'description_' . app()->getLocale()};
                    $cardTitle = $singleNews->{'title_' . app()->getLocale()};
                    $cardText = ($cardDesc && trim($cardDesc) !== trim($cardTitle))
                        ? Str::limit(html_entity_decode(strip_tags($cardDesc), ENT_QUOTES | ENT_HTML5), 100)
                        : Str::limit(html_entity_decode(strip_tags($singleNews->{'content_' . app()->getLocale()}), ENT_QUOTES | ENT_HTML5), 100);
                @endphp
                <a class="editorial-card" title="{{ $singleNews->{'title_' . app()->getLocale()} }}" href="{{ app()->getLocale() == 'ar' ? url('ar/news/' . $singleNews->slug_ar) : url('news/' . $singleNews->slug_en) }}">
                    <div class="editorial-card__media"><img loading="lazy" src="{{ asset('storage/' . $singleNews->image) }}" alt="{{ $singleNews->{'title_' . app()->getLocale()} }}"><span>{{ str_pad(($news->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}</span><i>↗</i></div>
                    <div class="editorial-card__meta"><time datetime="{{ $singleNews->created_at->toDateString() }}">{{ $singleNews->created_at->translatedFormat('d M Y') }}</time><span>{{ app()->getLocale() == 'ar' ? 'كورد ديجيتال' : 'CORD JOURNAL' }}</span></div>
                    <h2>{{ $singleNews->{'title_' . app()->getLocale()} }}</h2>
                    <p>{{ $cardText }}</p>
                    <span class="editorial-card__read">{{ app()->getLocale() == 'ar' ? 'اقرأ القصة' : 'Read story' }} <b>↗</b></span>
                </a>
            @endforeach
        </div>
        <div class="editorial-pagination">{{ $news->links() }}</div>
    </section>
@endsection
