{{--
    Emits exactly ONE <link rel="canonical"> per page.

    Usage:
        @include('frontend.partials.canonical')                        -> self-referencing
        @include('frontend.partials.canonical', ['override' => $url])  -> explicit URL

    Rules:
      - always absolute
      - always https
      - query string stripped
      - trailing slash removed (except the bare domain)
--}}
@php
    $c = isset($override) ? trim((string) $override) : '';

    if ($c === '') {
        // Self-referencing: current path, no query string
        $c = url()->current();
    } elseif (! preg_match('#^https?://#i', $c)) {
        // Relative value coming from the DB / settings
        $c = url('/' . ltrim($c, '/'));
    }

    // Never emit http://
    $c = preg_replace('#^http://#i', 'https://', $c);

    // Drop a trailing slash unless it is the domain root
    $trimmed = rtrim($c, '/');
    if ($trimmed !== '') {
        $c = $trimmed;
    }

    // Keep pagination addressable: page 2+ must not canonicalise to page 1
    $page = request()->query('page');
    if ($page !== null && (int) $page > 1) {
        $c .= '?page=' . (int) $page;
    }
@endphp
<link rel="canonical" href="{{ $c }}">
