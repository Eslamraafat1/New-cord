{{--
    Cross-language alternate links (hreflang).

    Usage:
        @include('frontend.partials.hreflang')                         -> derived from the URL (static pages)
        @include('frontend.partials.hreflang', ['hreflang' => [        -> explicit (detail pages)
             'en' => 'https://.../news/slug-en',
             'ar' => 'https://.../ar/news/slug-ar',
        ]])
--}}
@php
    $enUrl = null;
    $arUrl = null;

    if (isset($hreflang) && is_array($hreflang)) {
        $enUrl = $hreflang['en'] ?? null;
        $arUrl = $hreflang['ar'] ?? null;
    } else {
        // Static pages: the counterpart is the same path with / ar added or removed
        $path = '/' . ltrim(request()->path(), '/');
        $path = preg_replace('#^/ar(?=/|$)#', '', $path);
        $path = ($path === '' || $path === '/') ? '' : $path;

        $enUrl = 'https://corddigital.com' . $path;
        $arUrl = 'https://corddigital.com/ar' . $path;
    }

    $clean = function ($u) {
        if (!$u) return null;
        $u = preg_replace('#^http://#i', 'https://', trim($u));
        $t = rtrim($u, '/');
        return $t !== '' ? $t : $u;
    };

    $enUrl = $clean($enUrl);
    $arUrl = $clean($arUrl);

    // Paginated listings: page N points at page N of the other language, matching the
    // self-referencing canonical (frontend.partials.canonical keeps ?page for page 2+).
    $page = (int) request()->query('page');
    if (!isset($hreflang) && $page > 1) {
        $enUrl = $enUrl ? $enUrl . '?page=' . $page : null;
        $arUrl = $arUrl ? $arUrl . '?page=' . $page : null;
    }
@endphp
@if($enUrl)
<link rel="alternate" hreflang="en" href="{{ $enUrl }}" />
<link rel="alternate" hreflang="en-EG" href="{{ $enUrl }}" />
<link rel="alternate" hreflang="en-US" href="{{ $enUrl }}" />
@endif
@if($arUrl)
<link rel="alternate" hreflang="ar" href="{{ $arUrl }}" />
<link rel="alternate" hreflang="ar-EG" href="{{ $arUrl }}" />
<link rel="alternate" hreflang="ar-SA" href="{{ $arUrl }}" />
@endif
@if($enUrl)
<link rel="alternate" hreflang="x-default" href="{{ $enUrl }}" />
@endif
