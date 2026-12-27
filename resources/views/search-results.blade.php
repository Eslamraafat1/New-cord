@extends('frontend.layouts.master')

@php
    $isAr = app()->getLocale() === 'ar';
    $t = fn (string $en, string $ar) => $isAr ? $ar : $en;
    $q = trim(preg_replace('/\s+/u', ' ', (string) ($query ?? '')));
    $count = $results->count();
    $countLabel = $isAr
        ? ($count === 0 ? 'لا نتائج' : ($count === 1 ? 'نتيجة واحدة' : ($count === 2 ? 'نتيجتان' : ($count <= 10 ? $count . ' نتائج' : $count . ' نتيجة'))))
        : ($count === 1 ? '1 result' : $count . ' results');
    $searchAction = $isAr && \Illuminate\Support\Facades\Route::has('search.ar') ? route('search.ar') : route('search');
    $typeLabels = [
        'news' => $t('News', 'الأخبار'),
        'marketing_news' => $t('Marketing news', 'أخبار التسويق'),
    ];

    // Highlight the query (and each of its words) in plain text; everything is escaped.
    // Arabic words skip two-letter particles (في، من، ال) and match the usual spelling
    // variants (أ/إ/آ/ا, ى/ي, ة/ه, ؤ/و) with any tashkeel or tatweel in between.
    $hasArabic = fn ($s) => preg_match('/\p{Arabic}/u', $s) === 1;
    $terms = collect(preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY))
        ->filter(fn ($term) => mb_strlen($term) >= ($hasArabic($term) ? 3 : 2))
        ->push($q)
        ->filter()
        ->unique()
        ->sortByDesc(fn ($term) => mb_strlen($term))
        ->values()
        ->all();
    $termPattern = function (string $term) use ($hasArabic) {
        if (!$hasArabic($term)) {
            return preg_quote($term, '/');
        }
        $marks = '[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{0640}]';
        $alef = '[اأإآٱ]';
        $variants = ['ا' => $alef, 'أ' => $alef, 'إ' => $alef, 'آ' => $alef, 'ٱ' => $alef, 'ي' => '[يىئ]', 'ى' => '[يىئ]', 'ئ' => '[يىئ]', 'ه' => '[هة]', 'ة' => '[هة]', 'و' => '[وؤ]', 'ؤ' => '[وؤ]'];
        $parts = [];
        foreach (preg_split('//u', $term, -1, PREG_SPLIT_NO_EMPTY) as $char) {
            if (preg_match('/^' . $marks . '$/u', $char)) {
                continue;
            }
            $parts[] = $variants[$char] ?? preg_quote($char, '/');
        }
        return implode($marks . '*', $parts);
    };
    $pattern = $terms ? '/(' . implode('|', array_map($termPattern, $terms)) . ')/iu' : null;
    // Character offset of the first highlighted hit in $text, or false.
    $firstHit = function (string $text) use ($pattern) {
        if (!$pattern || $text === '' || !@preg_match($pattern, $text, $m, PREG_OFFSET_CAPTURE)) {
            return false;
        }
        return mb_strlen(substr($text, 0, $m[0][1]));
    };
    $hl = function ($text) use ($pattern) {
        $text = (string) $text;
        if (!$pattern || $text === '') {
            return e($text);
        }
        $parts = @preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return e($text);
        }
        $out = '';
        foreach ($parts as $i => $part) {
            $out .= $i % 2 ? '<mark>' . e($part) . '</mark>' : e($part);
        }
        return $out;
    };

    // The search selects locale columns under aliases (title, description, content, slug,
    // alt_image). The News model has same-named accessors that read title_en/title_ar etc.,
    // which were not selected, so $result->title is null for news rows. Read the selected
    // (raw) values instead; fall back to normal property access for plain objects.
    $field = function ($result, string $key) {
        if ($result instanceof \Illuminate\Database\Eloquent\Model) {
            $raw = $result->getAttributes();
            return array_key_exists($key, $raw) ? $raw[$key] : $result->getAttribute($key);
        }
        return $result->{$key} ?? null;
    };
    // Article URL from the selected slug (the controller builds it from the empty accessor,
    // which points news rows at the news index); its own url is kept when there is no slug.
    $hrefOf = function ($result) use ($field, $isAr) {
        $slug = trim((string) $field($result, 'slug'));
        if ($slug === '') {
            return $result->url;
        }
        $name = ($field($result, 'type') === 'marketing_news' ? 'front.marketing_news.show' : 'front.news.show') . ($isAr ? '.ar' : '');
        return \Illuminate\Support\Facades\Route::has($name)
            ? route($name, ['slug' => $slug])
            : url(($isAr ? '/ar' : '') . '/' . ($field($result, 'type') === 'marketing_news' ? 'marketing_news' : 'news') . '/' . $slug);
    };

    // Plain-text excerpt, centred on the first match in the body when the summary has none.
    // Article bodies can be megabytes (some embed base64 images), so inline data: URIs are
    // dropped and only the first 60 KB (cut on a character boundary) is stripped and scanned.
    $plain = function ($html) {
        $html = (string) $html;
        if (strlen($html) > 60000) {
            $html = preg_replace('#data:[a-z]+/[a-z0-9.+-]+;base64,[A-Za-z0-9+/=\s]+#i', '', $html) ?? $html;
            $html = mb_strcut($html, 0, 60000, 'UTF-8');
        }
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    };
    $excerpt = function ($result) use ($plain, $field, $firstHit) {
        $summary = $plain($field($result, 'description'));
        $body = $plain($field($result, 'content'));
        $inSummary = $firstHit($summary) !== false;
        $pos = $inSummary ? false : $firstHit($body);
        if (!$inSummary && $pos !== false) {
            $start = max(0, $pos - 70);
            if ($start > 0) {
                $space = mb_strpos($body, ' ', $start);
                $start = ($space !== false && $space < $pos) ? $space + 1 : $start;
            }
            return ($start > 0 ? '… ' : '') . mb_substr($body, $start, 230) . (mb_strlen($body) > $start + 230 ? ' …' : '');
        }
        return \Illuminate\Support\Str::limit($summary !== '' ? $summary : $body, 230);
    };
    $quote = fn ($text) => $isAr ? '«' . $text . '»' : '“' . $text . '”';
@endphp

@section('title'){{ $t('Search results for ', 'نتائج البحث عن ') . $quote(\Illuminate\Support\Str::limit($q, 60)) . ' | ' . $t('Cord Digital', 'كورد ديجيتال') }}@endsection

@section('meta')
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="{{ $t('Search results across Cord Digital news and marketing news.', 'نتائج البحث في أخبار كورد ديجيتال وأخبار التسويق.') }}">
@endsection

{{-- A POST-only results page has no language counterpart to point search engines at. --}}
@section('hreflang')
    <!-- search results: POST-only, no language alternates -->
@endsection

{{-- No canonical either: the URL only answers POST, so a canonical would send crawlers to a 405. --}}
@section('canonical')
    <!-- search results: noindex, no canonical -->
@endsection

@section('language-toggle-url'){{ route($isAr ? 'front.home' : 'front.home.ar') }}@endsection

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/search-results.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/search-results.css')), 0, 10) }}">
@endpush

@section('content')
<div class="sr" data-sr-page data-query="{{ $q }}">
    <section class="sr-hero" aria-labelledby="sr-title">
        <div class="sr-hero__inner">
            <p class="sr-kicker"><span>{{ $t('Search', 'البحث') }}</span><i aria-hidden="true"></i><span>{{ $countLabel }}</span></p>
            <h1 class="sr-title" id="sr-title">
                <span class="sr-title__lead">{{ $t('Results for', 'نتائج البحث عن') }}</span>
                <span class="sr-title__q"><span class="sr-title__mark" aria-hidden="true">{{ $isAr ? '«' : '“' }}</span><bdi>{{ $q }}</bdi><span class="sr-title__mark" aria-hidden="true">{{ $isAr ? '»' : '”' }}</span></span>
            </h1>
            <div class="sr-count" aria-hidden="true"><b>{{ str_pad((string) $count, 2, '0', STR_PAD_LEFT) }}</b></div>
            <form class="sr-form" action="{{ $searchAction }}" method="POST" role="search" data-sr-form>
                @csrf
                <label class="sr-sr" for="sr-q">{{ $t('Search news and articles', 'ابحث في الأخبار والمقالات') }}</label>
                <svg class="sr-form__glyph" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/></svg>
                <input type="text" id="sr-q" name="q" value="{{ $q }}" pattern="[^'\x22]+" required maxlength="120" autocomplete="off" spellcheck="false" enterkeyhint="search" placeholder="{{ $t('Search news and articles…', 'ابحث في الأخبار والمقالات…') }}">
                <button type="submit"><span>{{ $t('Search again', 'ابحث مجددًا') }}</span><i aria-hidden="true">→</i></button>
            </form>
        </div>
        @if($q !== '')
            @php
                // The loop shifts the track by half its width, so each half must be wider than
                // the widest screen: short queries need more copies than long ones.
                $marqueeText = \Illuminate\Support\Str::limit($q, 40);
                $marqueeCopies = 2 * max(4, (int) ceil(24 / max(1, mb_strlen($marqueeText))));
            @endphp
            <div class="sr-marquee" data-sr-marquee aria-hidden="true">
                <div class="sr-marquee__track">
                    @for($i = 0; $i < $marqueeCopies; $i++)<span>{{ $marqueeText }}</span>@endfor
                </div>
            </div>
        @endif
    </section>

    <section class="sr-body">
        <div class="sr-pages" data-sr-pages hidden>
            <p class="sr-head"><span>{{ $t('Pages on the site', 'صفحات في الموقع') }}</span><button type="button" class="sr-head__find" data-cx-find>{{ $t('Search all pages', 'ابحث في كل الصفحات') }} <kbd aria-hidden="true">/</kbd></button></p>
            <div class="sr-pages__list" data-sr-pages-list></div>
        </div>

        @if($count)
            <p class="sr-head"><span>{{ $t('From the newsroom', 'من الأخبار والمقالات') }}</span><span>{{ $countLabel }}</span></p>
            <div class="sr-grid">
                @foreach($results as $result)
                    @php
                        $type = $field($result, 'type') === 'marketing_news' ? 'marketing_news' : 'news';
                        $title = trim((string) $field($result, 'title'));
                        if ($title === '') {
                            $title = \Illuminate\Support\Str::limit($plain($field($result, 'description')), 90);
                        }
                        $image = $field($result, 'image');
                    @endphp
                    <a class="sr-card{{ $loop->first ? ' sr-card--lead' : '' }}" href="{{ $hrefOf($result) }}" data-sr-reveal style="--k: {{ $loop->first ? 0 : ($loop->index - 1) % 3 }}">
                        <span class="sr-card__media{{ $image ? '' : ' is-fallback' }}">
                            @if($image)
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $field($result, 'alt_image') ?: $title }}" width="800" height="500" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async" onerror="this.parentNode.classList.add('is-fallback');this.remove()">
                            @endif
                            <span class="sr-card__ph" aria-hidden="true">{{ $isAr ? 'كورد' : 'Cord' }}</span>
                            <b class="sr-card__num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>
                        </span>
                        <span class="sr-card__body">
                            <span class="sr-card__badge sr-card__badge--{{ $type === 'marketing_news' ? 'marketing' : 'news' }}">{{ $typeLabels[$type] ?? $typeLabels['news'] }}</span>
                            <span class="sr-card__title">{!! $hl($title) !!}</span>
                            <span class="sr-card__excerpt">{!! $hl($excerpt($result)) !!}</span>
                            <span class="sr-card__more">{{ $t('Read more', 'إقرأ المزيد') }} <i aria-hidden="true">→</i></span>
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="sr-empty" data-sr-reveal>
                <div class="sr-empty__zero" aria-hidden="true">0</div>
                <div class="sr-empty__copy">
                    <h2>{{ $t('Nothing in the newsroom matched ', 'لم نجد في الأخبار ما يطابق ') }}<bdi>{{ $quote($q) }}</bdi></h2>
                    <p>{{ $t('Try a shorter or different word, or go straight to one of these:', 'جرّب كلمة أقصر أو مختلفة، أو انتقل مباشرة إلى:') }}</p>
                    <nav class="sr-empty__links" aria-label="{{ $t('Suggestions', 'اقتراحات') }}">
                        <a href="{{ route($isAr ? 'front.offers.index.ar' : 'front.offers.index') }}">{{ $t('Services', 'الخدمات') }}</a>
                        <a href="{{ route($isAr ? 'front.articles.index.ar' : 'front.articles.index') }}">{{ $t('Portfolio', 'سابقة الأعمال') }}</a>
                        <a href="{{ route($isAr ? 'case.study.ar' : 'case.study') }}">{{ $t('Case Studies', 'دراسات الحالة') }}</a>
                        <a href="{{ route($isAr ? 'front.news.index.ar' : 'front.news.index') }}">{{ $t('Our News', 'أخبار كورد') }}</a>
                        <a href="{{ route($isAr ? 'front.marketing_news.index.ar' : 'front.marketing_news.index') }}">{{ $t('Marketing News', 'أخبار التسويق') }}</a>
                        <a href="{{ route($isAr ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}">{{ $t('Contact Us', 'اتصل بنا') }}</a>
                    </nav>
                    <button type="button" class="sr-empty__find" data-cx-find>{{ $t('Search the site’s pages', 'ابحث في صفحات الموقع') }} <kbd aria-hidden="true">/</kbd></button>
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
