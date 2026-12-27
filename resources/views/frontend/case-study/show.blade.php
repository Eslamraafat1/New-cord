@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? ($caseStudy->meta_title_ar ?? $caseStudy->title_ar) : ($caseStudy->meta_title_en ?? $caseStudy->title_en))

@section('meta')
    <meta name="title" content="{{ app()->getLocale() == 'ar' ? ($caseStudy->meta_title_ar ?? $caseStudy->title_ar) : ($caseStudy->meta_title_en ?? $caseStudy->title_en) }}">
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? ($caseStudy->meta_description_ar ?? $caseStudy->description_ar) : ($caseStudy->meta_description_en ?? $caseStudy->description_en) }}">
@stop

@section('og_type', 'article')
@section('og_image', $caseStudy->header_image ? asset('storage/' . $caseStudy->header_image) : '')

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => [
        'en' => url('/case-study/' . rawurlencode($caseStudy->slug_en)),
        'ar' => url('/ar/case-study/' . rawurlencode($caseStudy->slug_ar)),
    ]])
@stop

{{-- Inline form: no whitespace or newlines end up inside the switch link's href. --}}
@section('language-toggle-url', app()->getLocale() == 'ar' ? url('/case-study/' . rawurlencode($caseStudy->slug_en)) : url('/ar/case-study/' . rawurlencode($caseStudy->slug_ar)))

@section('schema')
@php
    // Built as data and JSON-encoded: titles such as "Hilton & Premedion" stay valid JSON
    // (Blade's {{ }} wrote &amp; into the JSON). A missing publish date falls back to the
    // date the case study was added, so datePublished is never an empty string.
    $csAr = app()->getLocale() == 'ar';
    $csClean = fn ($value) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $csPublished = $caseStudy->publish_date
        ? \Illuminate\Support\Carbon::parse($caseStudy->publish_date)->toDateString()
        : optional($caseStudy->created_at)->toIso8601String();
    $csOrg = [
        '@type' => 'Organization',
        '@id' => 'https://corddigital.com/#organization',
        'name' => 'Cord Digital',
        'url' => 'https://corddigital.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://corddigital.com/images/logo.png'],
    ];
    $csSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $csClean($csAr ? $caseStudy->title_ar : $caseStudy->title_en),
        'description' => $csClean($csAr ? ($caseStudy->meta_description_ar ?: $caseStudy->description_ar) : ($caseStudy->meta_description_en ?: $caseStudy->description_en)) ?: null,
        'image' => $caseStudy->header_image ? asset('storage/' . $caseStudy->header_image) : null,
        'datePublished' => $csPublished,
        'dateModified' => optional($caseStudy->updated_at)->toIso8601String(),
        'author' => $csOrg,
        'publisher' => $csOrg,
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        'inLanguage' => $csAr ? 'ar' : 'en',
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($csSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@stop

@push('studio-styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/case-study.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/case-study.css')), 0, 10) }}">
@endpush

@section('content')
@php
    $isAr = app()->getLocale() == 'ar';
    $loc = $isAr ? 'ar' : 'en';
    $t = fn ($en, $ar) => $isAr ? $ar : $en;
    $title = $isAr ? $caseStudy->title_ar : $caseStudy->title_en;
    $client = ($isAr ? ($caseStudy->client_name_ar ?: $caseStudy->client_name_en) : $caseStudy->client_name_en) ?: null;
    $summary = $isAr ? $caseStudy->description_ar : $caseStudy->description_en;
    $services = array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $caseStudy->services_provided)))));
    // The full-bleed ticker loops by sliding half its track, so each half must outsize the
    // widest screen: short lists are repeated, and the duration keeps one speed for every case.
    $tickerSet = array_sum(array_map(fn ($s) => mb_strlen($s) * 19 + 66, $services)) ?: 1;
    $tickerReps = max(1, (int) ceil(2900 / $tickerSet));
    $tickerTime = round($tickerReps * $tickerSet / 70, 1);
    $listUrl = route($isAr ? 'case.study.ar' : 'case.study');
    $caseUrl = fn ($cs) => $isAr ? url('ar/case-study/' . $cs->slug_ar) : url('case-study/' . $cs->slug_en);
    $monthYear = fn ($date) => \Carbon\Carbon::parse($date)->locale($loc)->translatedFormat('M Y');

    // Period / status.
    $start = $caseStudy->start_date ? $monthYear($caseStudy->start_date) : null;
    $end = (!$caseStudy->is_ongoing && $caseStudy->end_date) ? $monthYear($caseStudy->end_date) : null;
    $ongoing = (bool) $caseStudy->is_ongoing;
    $period = $start ? ($ongoing ? $t('Since ', 'منذ ') . $start : ($end ? $start . ' — ' . $end : $start)) : null;

    // Words for kinetic type. Arabic is never split below word level; a run of
    // words in the other script stays together in one isolated segment so bidi
    // keeps its order (inline-blocks count as neutrals).
    $segments = function ($text) {
        $text = trim(preg_replace('/\s+/u', ' ', (string) $text));
        if ($text === '') {
            return [];
        }
        preg_match('/\p{L}/u', $text, $first);
        $base = isset($first[0]) && preg_match('/\p{Arabic}/u', $first[0]) ? 'rtl' : 'ltr';
        $out = [];
        foreach (explode(' ', $text) as $token) {
            $dir = preg_match('/\p{Arabic}/u', $token) ? 'rtl' : (preg_match('/\p{L}/u', $token) ? 'ltr' : null);
            $lastKey = array_key_last($out);
            $foreign = $dir !== null && $dir !== $base;
            $prevForeign = $lastKey !== null && $out[$lastKey]['foreign'];
            if (($foreign || ($dir === null && $prevForeign)) && $prevForeign) {
                $out[$lastKey]['text'] .= ' ' . $token;
            } else {
                $out[] = ['text' => $token, 'dir' => $foreign ? $dir : $base, 'foreign' => $foreign];
            }
        }
        return $out;
    };
    $dirOf = fn ($text) => (preg_match('/\p{L}/u', (string) $text, $m) && preg_match('/\p{Arabic}/u', $m[0])) ? 'rtl' : 'ltr';
    $clientWords = $segments($client ?: $title);
    $clientLen = mb_strlen($client ?: $title);
    $clientSize = $clientLen <= 10 ? 'xl' : ($clientLen <= 18 ? 'l' : ($clientLen <= 30 ? 'm' : 's'));

    // ---- CMS content: cleaned, chaptered, media turned into components.
    $raw = (string) ($isAr ? $caseStudy->content_ar : $caseStudy->content_en);
    $ytId = fn ($url) => preg_match('~(?:youtube(?:-nocookie)?\.com/(?:embed/|shorts/|watch\?(?:[^#]*&)?v=)|youtu\.be/)([\w-]{11})~', (string) $url, $m) ? $m[1] : null;
    $lead = null;
    $statement = null;
    $intro = '';
    $chapters = [];
    $figureCount = 0;

    if (trim(strip_tags($raw, '<img><iframe>')) !== '') {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $libxmlErrors = libxml_use_internal_errors(true);
        // The XML prolog keeps libxml on UTF-8; split so the compiled template never sees a closing PHP tag.
        $dom->loadHTML('<' . '?xml encoding="UTF-8"?' . '><div>' . $raw . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_PARSEHUGE);
        libxml_clear_errors();
        libxml_use_internal_errors($libxmlErrors);
        $xp = new \DOMXPath($dom);
        $root = $xp->query('/div')->item(0);
        $remove = fn (\DOMNode $node) => $node->parentNode ? $node->parentNode->removeChild($node) : null;
        $unwrap = function (\DOMNode $node) {
            $parent = $node->parentNode;
            if (!$parent) {
                return;
            }
            while ($node->firstChild) {
                $parent->insertBefore($node->firstChild, $node);
            }
            $parent->removeChild($node);
        };
        $rename = function (\DOMElement $node, $tag) use ($dom) {
            $swap = $dom->createElement($tag);
            while ($node->firstChild) {
                $swap->appendChild($node->firstChild);
            }
            $node->parentNode->replaceChild($swap, $node);
            return $swap;
        };
        $isBlank = fn (\DOMNode $n) => trim(str_replace("\xC2\xA0", ' ', $n->textContent)) === ''
            && !($n instanceof \DOMElement && ($n->getElementsByTagName('img')->length || $n->getElementsByTagName('iframe')->length));

        if ($root) {
            foreach (iterator_to_array($xp->query('.//script|.//style|.//meta|.//link|.//noscript|.//form|.//input|.//button', $root)) as $node) {
                $remove($node);
            }
            foreach (iterator_to_array($xp->query('.//span|.//font|.//div|.//section|.//article|.//center', $root)) as $node) {
                $unwrap($node);
            }
            foreach (iterator_to_array($xp->query('.//h1|.//pre', $root)) as $node) {
                $rename($node, $node->nodeName === 'h1' ? 'h2' : 'p');
            }
            // Inline styles and classes fight the page design.
            $keepAttrs = ['a' => ['href', 'target', 'rel', 'title'], 'img' => ['src', 'alt', 'title', 'width', 'height'], 'iframe' => ['src', 'title'], 'td' => ['colspan', 'rowspan'], 'th' => ['colspan', 'rowspan'], 'ol' => ['start']];
            foreach ($xp->query('.//*', $root) as $el) {
                $allowed = $keepAttrs[$el->nodeName] ?? [];
                foreach (iterator_to_array($el->attributes) as $attr) {
                    if (!in_array($attr->name, $allowed, true)) {
                        $el->removeAttribute($attr->name);
                    }
                }
            }
            $host = request()->getHost();
            foreach (iterator_to_array($xp->query('.//a', $root)) as $link) {
                $href = trim($link->getAttribute('href'));
                if ($href === '' || str_contains($href, '<') || preg_match('~^\s*javascript:~i', $href)) {
                    $unwrap($link);
                    continue;
                }
                if (preg_match('~^https?://~i', $href) && !str_contains(parse_url($href, PHP_URL_HOST) ?? '', $host)) {
                    $link->setAttribute('target', '_blank');
                    $link->setAttribute('rel', 'noopener');
                }
            }

            // Media blocks are lifted to the top level: video embeds become click-to-load
            // slots, and every image becomes its own block.
            foreach (iterator_to_array($xp->query('.//iframe', $root)) as $frame) {
                $id = $ytId($frame->getAttribute('src'));
                $slot = $dom->createElement('div');
                if ($id) {
                    $slot->setAttribute('data-slot', 'yt');
                    $slot->setAttribute('data-id', $id);
                    $slot->setAttribute('data-title', trim($frame->getAttribute('title')));
                } else {
                    $slot->setAttribute('data-slot', 'embed');
                    $slot->setAttribute('data-src', $frame->getAttribute('src'));
                    $slot->setAttribute('data-title', trim($frame->getAttribute('title')));
                }
                $holder = $frame;
                while ($holder->parentNode && $holder->parentNode !== $root && $holder->parentNode->nodeName !== 'li') {
                    $holder = $holder->parentNode;
                }
                if ($holder === $frame) {
                    $frame->parentNode->replaceChild($slot, $frame);
                } else {
                    $root->insertBefore($slot, $holder);
                    $remove($frame);
                }
            }
            foreach (iterator_to_array($xp->query('.//img', $root)) as $img) {
                if (trim($img->getAttribute('alt')) === '') {
                    $img->setAttribute('alt', $title);
                }
                $holder = $img;
                while ($holder->parentNode && $holder->parentNode !== $root && $holder->parentNode->nodeName !== 'li') {
                    $holder = $holder->parentNode;
                }
                if ($holder !== $img && $holder->parentNode === $root) {
                    // Image inside a paragraph: lift it out, before the rest of that paragraph.
                    $slot = $dom->createElement('div');
                    $slot->setAttribute('data-slot', 'img');
                    $root->insertBefore($slot, $holder);
                    $slot->appendChild($img);
                } elseif ($holder === $img) {
                    $slot = $dom->createElement('div');
                    $slot->setAttribute('data-slot', 'img');
                    $img->parentNode->replaceChild($slot, $img);
                    $slot->appendChild($img);
                }
            }

            // Drop empty editor leftovers.
            for ($pass = 0; $pass < 3; $pass++) {
                foreach (iterator_to_array($xp->query('.//p|.//b|.//strong|.//em|.//i|.//u|.//a|.//li|.//ul|.//ol|.//h2|.//h3|.//h4|.//h5|.//h6|.//blockquote', $root)) as $node) {
                    if ($isBlank($node)) {
                        $remove($node);
                    }
                }
            }
            foreach (iterator_to_array($xp->query('.//p|.//li|.//h2|.//h3|.//h4', $root)) as $block) {
                foreach (['firstChild' => 'nextSibling', 'lastChild' => 'previousSibling'] as $edge => $step) {
                    $node = $block->{$edge};
                    while ($node && ($node->nodeName === 'br' || ($node instanceof \DOMText && trim(str_replace("\xC2\xA0", ' ', $node->textContent)) === ''))) {
                        $next = $node->{$step};
                        $block->removeChild($node);
                        $node = $next;
                    }
                }
            }

            // Top-level blocks only from here on.
            $blocks = [];
            foreach (iterator_to_array($root->childNodes) as $node) {
                if ($node instanceof \DOMText && trim(str_replace("\xC2\xA0", ' ', $node->textContent)) === '') {
                    continue;
                }
                if (!($node instanceof \DOMElement)) {
                    $p = $dom->createElement('p');
                    $p->appendChild($node->cloneNode(true));
                    $node = $p;
                }
                $blocks[] = $node;
            }

            // The opening h2 is the case statement; the first short paragraph is the lead.
            $plain = fn (\DOMNode $n) => trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $n->textContent)));
            if (isset($blocks[0]) && $blocks[0]->nodeName === 'h2') {
                $statement = $plain(array_shift($blocks));
            }
            if (isset($blocks[0]) && $blocks[0]->nodeName === 'p' && !$blocks[0]->getElementsByTagName('a')->length) {
                $words = count(preg_split('/\s+/u', $plain($blocks[0]), -1, PREG_SPLIT_NO_EMPTY));
                if ($words >= 6 && $words <= 70) {
                    $lead = $dom->saveHTML(array_shift($blocks));
                    $lead = preg_replace('~^<p>|</p>$~', '', trim($lead));
                }
            }

            // Render a run of blocks; consecutive images form a filmstrip of screens,
            // consecutive videos a pair.
            // Intrinsic size of an article image (data URI or local file), so the browser reserves its
            // box before it decodes and scroll-linked positions further down stay correct.
            $dims = function ($img) {
                $w = (int) $img->getAttribute('width');
                $h = (int) $img->getAttribute('height');
                if ($w > 0 && $h > 0) return ' width="' . $w . '" height="' . $h . '"';
                $src = $img->getAttribute('src');
                $size = false;
                try {
                    if (preg_match('~^data:image/[a-z0-9.+-]+;base64,~i', $src, $m)) {
                        $bin = base64_decode(substr($src, strlen($m[0])), true);
                        if ($bin !== false) $size = @getimagesizefromstring($bin);
                    } else {
                        $path = parse_url($src, PHP_URL_PATH);
                        $host = parse_url($src, PHP_URL_HOST);
                        if ($path && (!$host || $host === request()->getHost())) {
                            $file = public_path(ltrim(rawurldecode($path), '/'));
                            if (is_file($file)) $size = @getimagesize($file);
                        }
                    }
                } catch (\Throwable $e) {
                    $size = false;
                }
                return $size && $size[0] > 0 ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '';
            };
            $render = function (array $run) use ($dom, &$figureCount, $t, $dims) {
                $html = '';
                $count = count($run);
                for ($i = 0; $i < $count; $i++) {
                    $node = $run[$i];
                    $slot = $node instanceof \DOMElement ? $node->getAttribute('data-slot') : '';
                    if ($slot === 'img') {
                        $group = [];
                        while ($i < $count && $run[$i] instanceof \DOMElement && $run[$i]->getAttribute('data-slot') === 'img') {
                            $group[] = $run[$i]->getElementsByTagName('img')->item(0);
                            $i++;
                        }
                        $i--;
                        if (count($group) > 1) {
                            $html .= '<div class="csd-screens" data-csd-screens><div class="csd-screens__track" data-csd-track tabindex="0" role="group" aria-label="' . e($t('Screens', 'لقطات الشاشة')) . '">';
                            foreach ($group as $n => $img) {
                                $html .= '<figure class="csd-screen"><span class="csd-screen__bar" aria-hidden="true"><i></i><i></i><i></i><b>' . str_pad($n + 1, 2, '0', STR_PAD_LEFT) . ' / ' . str_pad(count($group), 2, '0', STR_PAD_LEFT) . '</b></span>'
                                    . '<button type="button" class="csd-zoom" data-csd-zoom aria-label="' . e($t('Enlarge image', 'تكبير الصورة')) . '"><img src="' . e($img->getAttribute('src')) . '" alt="' . e($img->getAttribute('alt')) . '"' . $dims($img) . ' loading="lazy" decoding="async"></button></figure>';
                            }
                            $html .= '</div><div class="csd-screens__nav"><button type="button" class="csd-round" data-csd-prev aria-label="' . e($t('Previous', 'السابق')) . '"><span aria-hidden="true">←</span></button><button type="button" class="csd-round" data-csd-next aria-label="' . e($t('Next', 'التالي')) . '"><span aria-hidden="true">→</span></button></div></div>';
                        } elseif ($group) {
                            $img = $group[0];
                            $figureCount++;
                            $html .= '<figure class="csd-figure"><button type="button" class="csd-zoom" data-csd-zoom aria-label="' . e($t('Enlarge image', 'تكبير الصورة')) . '"><img src="' . e($img->getAttribute('src')) . '" alt="' . e($img->getAttribute('alt')) . '"' . $dims($img) . ' loading="lazy" decoding="async"></button>'
                                . '<figcaption><b>' . e($t('Fig.', 'شكل')) . ' ' . str_pad($figureCount, 2, '0', STR_PAD_LEFT) . '</b><span dir="auto">' . e($img->getAttribute('alt')) . '</span></figcaption></figure>';
                        }
                        continue;
                    }
                    if ($slot === 'yt' || $slot === 'embed') {
                        $group = [];
                        while ($i < $count && $run[$i] instanceof \DOMElement && in_array($run[$i]->getAttribute('data-slot'), ['yt', 'embed'], true)) {
                            $group[] = $run[$i];
                            $i++;
                        }
                        $i--;
                        $html .= '<div class="csd-videos' . (count($group) > 1 ? ' csd-videos--pair' : '') . '">';
                        foreach ($group as $v) {
                            $label = $v->getAttribute('data-title');
                            $label = ($label === '' || stripos($label, 'youtube video') !== false) ? $t('Play video', 'تشغيل الفيديو') : $label;
                            if ($v->getAttribute('data-slot') === 'yt') {
                                $id = $v->getAttribute('data-id');
                                $html .= '<div class="csd-video" data-csd-yt="' . e($id) . '" style="--thumb: url(\'https://i.ytimg.com/vi/' . e($id) . '/hqdefault.jpg\')"><button type="button" class="csd-video__play" aria-label="' . e($t('Play video', 'تشغيل الفيديو')) . '"><span class="csd-video__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span><span class="csd-video__label">' . e($label) . '</span></button></div>';
                            } else {
                                $html .= '<div class="csd-video csd-video--embed"><iframe src="' . e($v->getAttribute('data-src')) . '" title="' . e($label) . '" loading="lazy" allowfullscreen></iframe></div>';
                            }
                        }
                        $html .= '</div>';
                        continue;
                    }
                    $html .= $dom->saveHTML($node);
                }
                return $html;
            };

            // Chapters start at each remaining h2 / h3.
            $current = null;
            $introRun = [];
            foreach ($blocks as $node) {
                if (in_array($node->nodeName, ['h2', 'h3'], true)) {
                    if ($current) {
                        $chapters[] = $current;
                    }
                    $current = ['title' => $plain($node), 'title_html' => trim(preg_replace('~^<h[23][^>]*>|</h[23]>$~', '', $dom->saveHTML($node))), 'run' => []];
                    continue;
                }
                if ($current) {
                    $current['run'][] = $node;
                } else {
                    $introRun[] = $node;
                }
            }
            if ($current) {
                $chapters[] = $current;
            }
            $intro = $render($introRun);
            foreach ($chapters as $k => $chapter) {
                $chapters[$k]['html'] = $render($chapter['run']);
                unset($chapters[$k]['run']);
            }
        }
    }
    // The opening statement becomes the manifest stage. "Client - claim" splits into
    // a client line and the claim that lights up word by word.
    $statementWho = null;
    $statementClaim = $statement;
    if ($statement && preg_match('/^(.{2,90}?)\s+[-–—]\s+(.+)$/u', $statement, $sm)) {
        $statementWho = $sm[1];
        $statementClaim = $sm[2];
    }
    $claimWords = $statementClaim ? $segments($statementClaim) : [];

    // Gallery uploads and the video fields.
    $gallery = ($caseStudy->images ?? collect())->filter(fn ($img) => $img->image_path)->values();
    $fieldYt = $ytId($caseStudy->youtube_link);
    $tiktokId = preg_match('~/video/(\d+)~', (string) $caseStudy->tiktok_link, $tm) ? $tm[1] : null;

    // "Up next": the next case in display order among the related ones, else the first.
    $related = $relatedStudies->values();
    $next = $related->first(fn ($r) => (int) $r->display_order > (int) $caseStudy->display_order) ?? $related->first();
    $more = $related->reject(fn ($r) => $next && $r->id === $next->id)->values();
    $nameOf = fn ($cs) => ($isAr ? ($cs->client_name_ar ?: $cs->client_name_en) : $cs->client_name_en) ?: ($isAr ? $cs->title_ar : $cs->title_en);
@endphp

<div class="csd" data-csd>
    {{-- ============ Hero ============ --}}
    <section class="csd-hero" data-csd-hero aria-labelledby="csd-title">
        @if($caseStudy->header_image)
            <div class="csd-hero__amb" aria-hidden="true" style="background-image: url('{{ asset('storage/' . $caseStudy->header_image . (is_file(public_path('storage/' . $caseStudy->header_image . '.webp')) ? '.webp' : '')) }}')"></div>
        @endif
        <div class="csd-hero__top" data-csd-in>
            <a class="csd-back" href="{{ $listUrl }}"><span aria-hidden="true">←</span>{{ $t('All case studies', 'كل دراسات الحالة') }}</a>
            @if($period)
                <span class="csd-status {{ $ongoing ? 'is-live' : '' }}"><i aria-hidden="true"></i>{{ $ongoing ? $t('Ongoing', 'مستمر') . ' · ' : '' }}{{ $period }}</span>
            @endif
        </div>

        <div class="csd-hero__grid">
            <div class="csd-hero__copy">
                <p class="csd-eyebrow" data-csd-in><i></i><span>{{ $t('Case file', 'ملف الحالة') }}@if($client) <b>/</b> <bdi>{{ $client }}</bdi>@endif</span></p>
                <h1 id="csd-title" class="csd-hero__title" dir="auto" data-csd-in>{{ $title }}</h1>
                @if($summary)<p class="csd-hero__lead" dir="auto" data-csd-in>{{ $summary }}</p>@endif
                <div class="csd-hero__actions" data-csd-in>
                    <a class="csd-btn" href="#csd-story" data-csd-magnet><span>{{ $t('Read the story', 'اقرأ القصة') }}</span><i aria-hidden="true">↓</i></a>
                    @if($caseStudy->project_url)
                        <a class="csd-btn csd-btn--ghost" href="{{ $caseStudy->project_url }}" target="_blank" rel="noopener" data-csd-magnet><span>{{ $t('Visit website', 'زيارة الموقع') }}</span><i class="csd-arrow" aria-hidden="true">↗</i></a>
                    @endif
                </div>
            </div>
            @if($caseStudy->header_image)
                <figure class="csd-hero__media" data-csd-media>
                    <div class="csd-hero__card" data-csd-tilt>
                        @include('frontend.case-study.partials.stage', ['path' => $caseStudy->header_image, 'alt' => $title, 'eager' => true, 'initial' => mb_substr($client ?: $title, 0, 1)])
                        <span class="csd-hero__glare" aria-hidden="true"></span>
                    </div>
                </figure>
            @endif
        </div>

        <p class="csd-hero__client csd-size--{{ $clientSize }}" dir="{{ $dirOf($client ?: $title) }}" aria-hidden="true" data-csd-client>
            <span class="csd-hero__client-in csd-hero__client-in--line">@foreach($clientWords as $w => $word)<span class="csd-mask"><span class="csd-word" dir="{{ $word['dir'] }}" style="--d: {{ $w }}">{{ $word['text'] }}</span></span> @endforeach</span>
            <span class="csd-hero__client-in csd-hero__client-in--fill" data-csd-sweep>@foreach($clientWords as $w => $word)<span class="csd-mask"><span class="csd-word" dir="{{ $word['dir'] }}" style="--d: {{ $w }}">{{ $word['text'] }}</span></span> @endforeach</span>
        </p>

        @if(count($services))
            <div class="csd-ticker" aria-hidden="true">
                <div class="csd-ticker__track" style="--t: {{ $tickerTime }}s">
                    @for($r = 0; $r < 2 * $tickerReps; $r++)
                        <span class="csd-ticker__set">@foreach($services as $service)<span dir="ltr">{{ $service }}</span><i>✦</i>@endforeach</span>
                    @endfor
                </div>
            </div>
        @endif
    </section>

    {{-- ============ Manifest: the case assembles from particles, then its line lights up ============ --}}
    @if($claimWords)
        <section class="csd-manifest" data-csd-manifest aria-labelledby="csd-manifest-title">
            <div class="csd-manifest__pin" data-csd-mf-pin>
                <div class="csd-manifest__field" data-csd-mf-field aria-hidden="true">
                    @if($caseStudy->header_image)
                        <div class="csd-manifest__still" data-csd-mf-still>
                            @include('frontend.case-study.partials.stage', ['path' => $caseStudy->header_image, 'alt' => '', 'amb' => false, 'initial' => mb_substr($client ?: $title, 0, 1), 'class' => 'cs-stage--bare'])
                        </div>
                    @endif
                </div>
                <div class="csd-manifest__hud" aria-hidden="true">
                    <span class="csd-eyebrow"><i></i>{{ $t('Case file', 'ملف الحالة') }}</span>
                    <span class="csd-manifest__meter"><i data-csd-mf-bar></i></span>
                </div>
                <h2 id="csd-manifest-title" class="csd-manifest__text" dir="{{ $dirOf($statement) }}">
                    @if($statementWho)
                        <span class="csd-manifest__who" dir="{{ $dirOf($statementWho) }}" data-csd-mf-who>{{ $statementWho }}</span><span class="sr-only"> - </span>
                    @endif
                    <span class="csd-manifest__claim">@foreach($claimWords as $word)<span class="csd-lit" dir="{{ $word['dir'] }}">{{ $word['text'] }}</span> @endforeach</span>
                </h2>
            </div>
        </section>
    @endif

    {{-- ============ Story + case file ============ --}}
    <section id="csd-story" class="csd-body" aria-label="{{ $t('Case study', 'دراسة الحالة') }}">
        <aside class="csd-file" aria-label="{{ $t('Case file', 'ملف الحالة') }}">
            <div class="csd-file__card" data-csd-file>
                <div class="csd-file__head">
                    <span class="csd-file__label">{{ $t('Case file', 'ملف الحالة') }}</span>
                    <svg class="csd-file__ring" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="17"></circle><circle class="csd-file__arc" cx="20" cy="20" r="17" pathLength="100" data-csd-progress></circle></svg>
                </div>
                <dl class="csd-file__facts">
                    @if($client)
                        <div><dt>{{ $t('Client', 'العميل') }}</dt><dd><bdi>{{ $client }}</bdi></dd></div>
                    @endif
                    @if($period)
                        <div><dt>{{ $t('Period', 'الفترة') }}</dt><dd>@if($ongoing)<i class="csd-dot" aria-hidden="true"></i>@endif{{ $period }}</dd></div>
                    @endif
                    @if($ongoing)
                        <div><dt>{{ $t('Status', 'الحالة') }}</dt><dd>{{ $t('Ongoing', 'مستمر') }}</dd></div>
                    @endif
                    @if(count($services))
                        <div><dt>{{ $t('Services', 'الخدمات') }}</dt><dd><ul class="csd-tags">@foreach($services as $service)<li dir="ltr">{{ $service }}</li>@endforeach</ul></dd></div>
                    @endif
                    @if($caseStudy->project_url)
                        <div><dt>{{ $t('Website', 'الموقع') }}</dt><dd><a class="csd-file__link" href="{{ $caseStudy->project_url }}" target="_blank" rel="noopener"><span dir="ltr">{{ preg_replace('~^https?://(www\.)?|/$~', '', $caseStudy->project_url) }}</span><i class="csd-arrow" aria-hidden="true">↗</i></a></dd></div>
                    @endif
                </dl>
                @if(count($chapters) > 1)
                    <nav class="csd-toc" aria-label="{{ $t('Chapters', 'الفصول') }}">
                        <span class="csd-toc__label">{{ $t('Chapters', 'الفصول') }}</span>
                        <ol>
                            @foreach($chapters as $k => $chapter)
                                <li><a href="#csd-ch-{{ $k + 1 }}" data-csd-toc="{{ $k }}"><b>{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</b><span dir="auto">{{ $chapter['title'] }}</span></a></li>
                            @endforeach
                        </ol>
                    </nav>
                @endif
            </div>
        </aside>

        <article class="csd-article" data-csd-article>
            @if($lead)
                <p class="csd-lead" dir="auto" data-csd-rv>{!! $lead !!}</p>
            @endif
            @if($intro !== '')
                <div class="csd-prose" data-csd-rv>{!! $intro !!}</div>
            @endif

            @foreach($chapters as $k => $chapter)
                <section class="csd-chapter" id="csd-ch-{{ $k + 1 }}" data-csd-chapter="{{ $k }}">
                    <div class="csd-chapter__head" data-csd-rv>
                        <span class="csd-chapter__num" aria-hidden="true">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 dir="auto">{!! $chapter['title_html'] !!}</h3>
                    </div>
                    @if($chapter['html'] !== '')
                        <div class="csd-prose">{!! $chapter['html'] !!}</div>
                    @endif
                </section>
            @endforeach

            @if($gallery->count())
                <section class="csd-chapter csd-gallery" aria-labelledby="csd-gallery-title">
                    <div class="csd-chapter__head" data-csd-rv>
                        <span class="csd-chapter__num" aria-hidden="true">✦</span>
                        <h3 id="csd-gallery-title">{{ $t('Gallery', 'معرض الصور') }}</h3>
                    </div>
                    <div class="csd-screens csd-screens--gallery" data-csd-screens>
                        <div class="csd-screens__track" data-csd-track tabindex="0" role="group" aria-label="{{ $t('Gallery', 'معرض الصور') }}">
                            @foreach($gallery as $g => $image)
                                <figure class="csd-shot">
                                    <button type="button" class="csd-zoom" data-csd-zoom aria-label="{{ $t('Enlarge image', 'تكبير الصورة') }}">
                                        <img src="{{ asset('storage/' . $image->image_path . (is_file(public_path('storage/' . $image->image_path . '.webp')) ? '.webp' : '')) }}" alt="{{ $title }} — {{ $g + 1 }}" loading="lazy" decoding="async">
                                    </button>
                                </figure>
                            @endforeach
                        </div>
                        @if($gallery->count() > 1)
                            <div class="csd-screens__nav">
                                <button type="button" class="csd-round" data-csd-prev aria-label="{{ $t('Previous', 'السابق') }}"><span aria-hidden="true">←</span></button>
                                <button type="button" class="csd-round" data-csd-next aria-label="{{ $t('Next', 'التالي') }}"><span aria-hidden="true">→</span></button>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            @if($fieldYt || $tiktokId || $caseStudy->tiktok_link)
                <section class="csd-chapter csd-watch" aria-labelledby="csd-watch-title">
                    <div class="csd-chapter__head" data-csd-rv>
                        <span class="csd-chapter__num" aria-hidden="true">▶</span>
                        <h3 id="csd-watch-title">{{ $t('Watch', 'شاهد') }}</h3>
                    </div>
                    <div class="csd-videos {{ ($fieldYt && ($tiktokId || $caseStudy->tiktok_link)) ? 'csd-videos--mixed' : '' }}">
                        @if($fieldYt)
                            <div class="csd-video" data-csd-yt="{{ $fieldYt }}" style="--thumb: url('https://i.ytimg.com/vi/{{ $fieldYt }}/hqdefault.jpg')">
                                <button type="button" class="csd-video__play" aria-label="{{ $t('Play video', 'تشغيل الفيديو') }}"><span class="csd-video__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span><span class="csd-video__label">YouTube</span></button>
                            </div>
                        @endif
                        @if($tiktokId)
                            <div class="csd-video csd-video--tall" data-csd-tiktok="{{ $tiktokId }}">
                                <button type="button" class="csd-video__play" aria-label="{{ $t('Play video', 'تشغيل الفيديو') }}"><span class="csd-video__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span><span class="csd-video__label">TikTok</span></button>
                            </div>
                        @elseif($caseStudy->tiktok_link)
                            <a class="csd-btn csd-btn--ghost csd-btn--dark" href="{{ $caseStudy->tiktok_link }}" target="_blank" rel="noopener"><span>TikTok</span><i class="csd-arrow" aria-hidden="true">↗</i></a>
                        @endif
                    </div>
                </section>
            @endif

            <div class="csd-about" data-csd-rv>
                @if($isAr)
                    <h4>عن كورد ديجيتال</h4>
                    <p>
                        <strong>كورد ديجيتال</strong> هي شركة متكاملة في مجال التسويق الرقمي وتطوير البرمجيات، تأسست في مصر عام 2015.
                        في عام 2024، توسعت الشركة بافتتاح فرع جديد في مدينة نيويورك بالولايات المتحدة الأمريكية.
                        كورد ديجيتال مورد رسمي لـ<strong>الأمم المتحدة</strong> ومبتكرة نظام <strong><bdi>Cordiana ERP</bdi></strong>.
                    </p>
                @else
                    <h4>About Cord Digital</h4>
                    <p>
                        <strong>Cord Digital</strong> is a full-service digital marketing and software development agency founded in Egypt in 2015.
                        In 2024, the company expanded with a new branch in New York City, USA.
                        Cord Digital is an official supplier to the <strong>United Nations</strong> and the creator of <strong>Cordiana ERP</strong>.
                    </p>
                @endif
                @include('frontend.case-study.partials.about-services')
            </div>
        </article>
    </section>

    {{-- ============ Up next ============ --}}
    @if($next)
        <section class="csd-next" aria-labelledby="csd-next-title" data-csd-next>
            <a class="csd-next__link" href="{{ $caseUrl($next) }}">
                <div class="csd-next__top">
                    <h2 id="csd-next-title" class="csd-next__label">{{ $t('Up next', 'الحالة التالية') }}</h2>
                    <span class="csd-next__go" aria-hidden="true"><i class="csd-arrow">↗</i></span>
                </div>
                <span class="csd-next__name {{ $dirOf($nameOf($next)) === 'rtl' ? 'is-arabic' : '' }}"><bdi>{{ $nameOf($next) }}</bdi></span>
                <span class="csd-next__title" dir="auto">{{ $isAr ? $next->title_ar : $next->title_en }}</span>
                <span class="csd-next__media" aria-hidden="true">@include('frontend.case-study.partials.stage', ['path' => $next->header_image, 'alt' => '', 'initial' => mb_substr($nameOf($next), 0, 1)])</span>
                <span class="csd-next__fill" aria-hidden="true"></span>
            </a>
        </section>
    @endif

    @if($more->count())
        <section class="csd-more" aria-labelledby="csd-more-title">
            <div class="csd-more__head">
                <p class="csd-eyebrow"><i></i>{{ $t('Case files', 'ملفات الحالات') }}</p>
                <h2 id="csd-more-title">{{ $t('More case studies', 'دراسات حالة أخرى') }}</h2>
                <a class="csd-btn csd-btn--ghost csd-btn--dark" href="{{ $listUrl }}"><span>{{ $t('All case studies', 'كل دراسات الحالة') }}</span><i class="csd-arrow" aria-hidden="true">↗</i></a>
            </div>
            <div class="csd-more__grid">
                @foreach($more as $rel)
                    <a class="csd-card" href="{{ $caseUrl($rel) }}" data-csd-rv>
                        <span class="csd-card__media">@include('frontend.case-study.partials.stage', ['path' => $rel->header_image, 'alt' => $isAr ? $rel->title_ar : $rel->title_en, 'initial' => mb_substr($nameOf($rel), 0, 1)])</span>
                        <span class="csd-card__body">
                            <span class="csd-card__client"><bdi>{{ $nameOf($rel) }}</bdi></span>
                            <span class="csd-card__title" dir="auto">{{ $isAr ? $rel->title_ar : $rel->title_en }}</span>
                            <span class="csd-card__go">{{ $t('Open case file', 'افتح ملف الحالة') }} <i class="csd-arrow" aria-hidden="true">↗</i></span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Lightbox for every enlargeable image on the page --}}
    <dialog class="csd-lightbox" data-csd-lightbox aria-label="{{ $t('Image viewer', 'عارض الصور') }}">
        <div class="csd-lightbox__stage">
            <img alt="" data-csd-lb-img>
        </div>
        <p class="csd-lightbox__caption"><b data-csd-lb-count></b><span data-csd-lb-caption dir="auto"></span></p>
        <button type="button" class="csd-round csd-lightbox__close" data-csd-lb-close aria-label="{{ $t('Close', 'إغلاق') }}"><span aria-hidden="true">✕</span></button>
        <button type="button" class="csd-round csd-lightbox__prev" data-csd-lb-prev aria-label="{{ $t('Previous', 'السابق') }}"><span aria-hidden="true">←</span></button>
        <button type="button" class="csd-round csd-lightbox__next" data-csd-lb-next aria-label="{{ $t('Next', 'التالي') }}"><span aria-hidden="true">→</span></button>
    </dialog>
</div>
@endsection
