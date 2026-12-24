@extends('frontend.layouts.master')

@php
    $loc = app()->getLocale();
    $ar = $loc === 'ar';
    $cat = $article->category;
    $catName = $cat ? $cat->{'name_' . $loc} : ($ar ? 'أعمالنا' : 'Portfolio');
    $catKey = $cat ? strtolower($cat->slug_en . ' ' . $cat->name_en) : '';

    // Same discipline concepts as the category listing (categories/show): each
    // detail page is the "story" counterpart of its listing.
    $layout = match (true) {
        str_contains($catKey, 'social') => 'feed',
        str_contains($catKey, 'ads') => 'billboard',
        str_contains($catKey, 'seo') => 'index',
        str_contains($catKey, 'web') => 'browser',
        str_contains($catKey, 'mobile') || str_contains($catKey, 'app') => 'devices',
        str_contains($catKey, 'graphic') || str_contains($catKey, 'photo') => 'wall',
        str_contains($catKey, 'video') || str_contains($catKey, 'multimedia') => 'cinema',
        str_contains($catKey, 'music') => 'vinyl',
        default => 'split',
    };
    $catIndex = $cat ? str_pad((int) \App\Models\Category::orderBy('id')->pluck('id')->search($cat->id) + 1, 2, '0', STR_PAD_LEFT) : '01';

    $homeUrl = url($ar ? '/ar' : '/');
    $backUrl = $cat
        ? ($ar ? url('/ar/portfolio/' . rawurlencode($cat->slug_ar ?: $cat->id)) : url('/portfolio/' . rawurlencode($cat->slug_en)))
        : $homeUrl;
    $enUrl = route('front.article.show', [optional($cat)->slug_en, $article->slug_en]);
    $arUrl = route('front.article.show.ar', [$article->slug_ar]);
    $pageUrl = $ar ? $arUrl : $enUrl;

    // Titles such as "Brand - Service" get a two-tier treatment.
    $title = trim(preg_replace('/\s+/u', ' ', (string) $article->{'title_' . $loc}));
    $titleParts = preg_split('/\s+[-–—|]\s*|\s*[-–—|]\s+/u', $title, 2);
    $brand = trim($titleParts[0] ?? '') ?: $title;
    $service = trim($titleParts[1] ?? '') ?: null;
    $initial = mb_strtoupper(mb_substr(preg_replace('/^[^\p{L}\p{N}]+/u', '', $brand) ?: 'C', 0, 1));

    $image = $article->article_image;
    if (!$image || str_contains($image, 'path/to/default-image')) {
        $image = null;
    }
    $alt = $article->{'alt_image_' . $loc} ?: $title;
    $date = $article->created_at ?? now();

    // ---- Content: clean the CMS HTML, pull out video embeds and the standfirst.
    $raw = (string) $article->{'content_' . $loc};
    $videos = [];
    $lead = null;
    $prose = '';
    $ytId = fn ($url) => preg_match('~(?:youtube(?:-nocookie)?\.com/(?:embed/|shorts/|watch\?(?:[^#]*&)?v=)|youtu\.be/)([\w-]{11})~', (string) $url, $m) ? $m[1] : null;
    $addVideo = function ($id, $label, $vertical) use (&$videos) {
        foreach ($videos as $known) {
            if ($known['id'] === $id) {
                return;
            }
        }
        $videos[] = ['id' => $id, 'title' => trim(preg_replace('/\s+/u', ' ', (string) $label)), 'vertical' => $vertical];
    };

    if (trim(strip_tags($raw, '<img><iframe>')) !== '') {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $libxmlErrors = libxml_use_internal_errors(true);
        // The XML prolog keeps libxml on UTF-8; split so the compiled template never sees a closing PHP tag.
        $dom->loadHTML('<' . '?xml encoding="UTF-8"?' . '><div>' . $raw . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($libxmlErrors);
        $xp = new \DOMXPath($dom);
        $root = $xp->query('/div')->item(0);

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
        $remove = fn (\DOMNode $node) => $node->parentNode ? $node->parentNode->removeChild($node) : null;

        if ($root) {
            foreach (iterator_to_array($xp->query('.//script|.//style|.//meta|.//link|.//noscript|.//form|.//input|.//button', $root)) as $node) {
                $remove($node);
            }

            // Video embeds become cinema-ready entries; some were pasted inside a broken <a href="http://<iframe ...">.
            foreach (iterator_to_array($xp->query('.//iframe', $root)) as $frame) {
                $id = $ytId($frame->getAttribute('src'));
                if (!$id) {
                    continue;
                }
                $w = (int) $frame->getAttribute('width');
                $h = (int) $frame->getAttribute('height');
                $addVideo($id, $frame->getAttribute('title'), $w > 0 && $h > $w);
                $holder = $frame->parentNode;
                $remove($holder instanceof \DOMElement && $holder->nodeName === 'a' && str_contains($holder->getAttribute('href'), 'iframe') ? $holder : $frame);
            }
            foreach ($xp->query('.//a[@href]', $root) as $link) {
                if ($id = $ytId($link->getAttribute('href'))) {
                    $addVideo($id, $link->textContent, false);
                }
            }

            foreach (iterator_to_array($xp->query('.//span|.//font|.//div|.//section|.//article|.//center', $root)) as $node) {
                $unwrap($node);
            }
            // h1 is reserved for the page title; editors also pasted plain paragraphs as <pre>.
            foreach (iterator_to_array($xp->query('.//h1|.//pre', $root)) as $node) {
                $swap = $dom->createElement($node->nodeName === 'h1' ? 'h2' : 'p');
                while ($node->firstChild) {
                    $swap->appendChild($node->firstChild);
                }
                $node->parentNode->replaceChild($swap, $node);
            }

            // Inline styles, classes and editor data-* attributes fight the page design.
            $keepAttrs = ['a' => ['href', 'target', 'rel', 'title'], 'img' => ['src', 'alt', 'title'], 'iframe' => ['src', 'title', 'allow', 'allowfullscreen'], 'td' => ['colspan', 'rowspan'], 'th' => ['colspan', 'rowspan'], 'ol' => ['start']];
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
                    $rel = array_unique(array_filter(preg_split('/\s+/', $link->getAttribute('rel') . ' noopener')));
                    $link->setAttribute('rel', implode(' ', $rel));
                }
            }
            foreach ($xp->query('.//img', $root) as $img) {
                $img->setAttribute('loading', 'lazy');
                $img->setAttribute('decoding', 'async');
                $img->setAttribute('data-pd-zoom', '');
                if (trim($img->getAttribute('alt')) === '') {
                    $img->setAttribute('alt', $title);
                }
            }
            foreach (iterator_to_array($xp->query('.//iframe', $root)) as $frame) {
                $frame->setAttribute('loading', 'lazy');
            }

            // Drop empty editor leftovers (bare <p>, &nbsp; runs, stray <br>).
            $isBlank = fn (\DOMNode $n) => trim(str_replace("\xC2\xA0", ' ', $n->textContent)) === ''
                && !($n instanceof \DOMElement && ($n->getElementsByTagName('img')->length || $n->getElementsByTagName('iframe')->length));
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

            // Loose inline runs left at the top level are wrapped into paragraphs.
            $blockTags = ['p', 'ul', 'ol', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'table', 'figure', 'iframe', 'hr', 'pre', 'img'];
            $run = null;
            foreach (iterator_to_array($root->childNodes) as $node) {
                if (in_array($node->nodeName, $blockTags, true)) {
                    $run = null;
                    continue;
                }
                if ($node instanceof \DOMText && trim(str_replace("\xC2\xA0", ' ', $node->textContent)) === '' && !$run) {
                    $remove($node);
                    continue;
                }
                if ($node->nodeName === 'br' && !$run) {
                    $remove($node);
                    continue;
                }
                if (!$run) {
                    $run = $dom->createElement('p');
                    $root->insertBefore($run, $node);
                }
                $run->appendChild($node);
            }

            // An external link that stands alone in its paragraph ("Visit Facebook Page", "Download
            // the App for iOS", "Visit the website") becomes a labelled chip with the network's icon.
            $networks = [
                'facebook.com' => 'fab fa-facebook-f', 'fb.com' => 'fab fa-facebook-f', 'instagram.com' => 'fab fa-instagram',
                'snapchat.com' => 'fab fa-snapchat', 'tiktok.com' => 'fab fa-tiktok', 'twitter.com' => 'fab fa-x-twitter', 'x.com' => 'fab fa-x-twitter',
                'linkedin.com' => 'fab fa-linkedin-in', 'youtube.com' => 'fab fa-youtube', 'youtu.be' => 'fab fa-youtube', 'behance.net' => 'fab fa-behance',
                'pinterest.com' => 'fab fa-pinterest-p', 'wa.me' => 'fab fa-whatsapp', 'whatsapp.com' => 'fab fa-whatsapp',
                'play.google.com' => 'fab fa-google-play', 'apps.apple.com' => 'fab fa-apple', 'appgallery.huawei.com' => 'fas fa-mobile-screen-button',
            ];
            $squash = fn ($s) => trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', (string) $s)));
            foreach (iterator_to_array($xp->query('.//a[@href]', $root)) as $link) {
                $linkHref = trim($link->getAttribute('href'));
                $linkHost = strtolower(preg_replace('/^www\./i', '', (string) parse_url($linkHref, PHP_URL_HOST)));
                if (!preg_match('~^https?://~i', $linkHref) || $linkHost === '' || str_contains($linkHost, $host)) {
                    continue;
                }
                $glyphClass = 'fas fa-globe';
                foreach ($networks as $domain => $glyph) {
                    if ($linkHost === $domain || str_ends_with($linkHost, '.' . $domain)) {
                        $glyphClass = $glyph;
                        break;
                    }
                }
                $holder = $link->parentNode;
                while ($holder instanceof \DOMElement && in_array($holder->nodeName, ['b', 'strong', 'em', 'i', 'u'], true)) {
                    $holder = $holder->parentNode;
                }
                $label = $squash($link->textContent);
                if ($label === '' || !$holder instanceof \DOMElement || !in_array($holder->nodeName, ['p', 'li'], true)
                    || $squash($holder->textContent) !== $label || $holder->getElementsByTagName('img')->length) {
                    continue;
                }
                $icon = $dom->createElement('i');
                $icon->setAttribute('class', $glyphClass);
                $icon->setAttribute('aria-hidden', 'true');
                $link->insertBefore($icon, $link->firstChild);
                $link->setAttribute('class', 'pd-social');
                $holder->setAttribute('class', 'pd-social-row');
            }

            // A short opening paragraph becomes the standfirst.
            $first = $root->firstChild;
            while ($first && !($first instanceof \DOMElement)) {
                $first = $first->nextSibling;
            }
            if ($first && $first->nodeName === 'p' && !$first->getElementsByTagName('img')->length && !$first->getElementsByTagName('a')->length) {
                $text = trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $first->textContent)));
                $count = count(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));
                if ($count >= 5 && $count <= 48) {
                    $lead = $text;
                    $remove($first);
                }
            }

            foreach ($root->childNodes as $node) {
                $prose .= $dom->saveHTML($node);
            }
            $prose = trim($prose);
            if (trim(strip_tags($prose, '<img><iframe>')) === '') {
                $prose = '';
            }
        }
    }

    // Fall back to the description only when it says more than the title.
    if (!$lead) {
        $desc = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $article->{'description_' . $loc})));
        $descWords = count(preg_split('/\s+/u', $desc, -1, PREG_SPLIT_NO_EMPTY));
        if ($descWords >= 5 && $descWords <= 48 && mb_strtolower($desc) !== mb_strtolower($title)
            && !str_contains(mb_strtolower(strip_tags($prose)), mb_strtolower(mb_substr($desc, 0, 40)))) {
            $lead = $desc;
        }
    }

    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags(preg_replace('~<img[^>]*>~i', '', $lead . ' ' . $prose))));
    $words = $plain === '' ? 0 : count(preg_split('/\s+/u', $plain));
    $minutes = max(1, (int) ceil($words / 200));
    $readLabel = $ar
        ? ($minutes === 1 ? 'دقيقة واحدة' : ($minutes === 2 ? 'دقيقتان' : $minutes . ' دقائق'))
        : $minutes . ' min';
    $hasStory = $prose !== '';
    // Search-result style snippet, cut the way a results page would.
    $snippet = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', $lead ?: html_entity_decode(strip_tags($prose), ENT_QUOTES, 'UTF-8'))), 150);

    // Words wrapped for masked or scroll-lit reveals. Arabic stays whole: words only.
    // Each masked word is an inline-block, which bidi treats as a neutral, so a run in the
    // other script (a Latin brand on an Arabic page, or the reverse) gets its own dir span
    // to keep its word order.
    $maskWords = function (?string $text, int $offset = 0) use ($ar) {
        $runs = [];
        foreach (preg_split('/\s+/u', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY) as $i => $word) {
            $dir = preg_match('/\p{Arabic}/u', $word) ? 'rtl' : (preg_match('/\p{Latin}/u', $word) ? 'ltr' : null);
            $html = '<span class="pd-mw"><span style="--wi:' . ($i + $offset) . '">' . e($word) . '</span></span>';
            $last = count($runs) - 1;
            if ($last >= 0 && (!$dir || !$runs[$last]['dir'] || $runs[$last]['dir'] === $dir)) {
                $runs[$last]['dir'] = $runs[$last]['dir'] ?: $dir;
                $runs[$last]['words'][] = $html;
            } else {
                $runs[] = ['dir' => $dir, 'words' => [$html]];
            }
        }
        $pageDir = $ar ? 'rtl' : 'ltr';
        return implode(' ', array_map(fn ($run) => $run['dir'] && $run['dir'] !== $pageDir
            ? '<span dir="' . $run['dir'] . '">' . implode(' ', $run['words']) . '</span>'
            : implode(' ', $run['words']), $runs));
    };
    $litWords = fn (?string $text) => implode(' ', array_map(fn ($w) => '<span class="pd-lw">' . e($w) . '</span>', preg_split('/\s+/u', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY)));
    $brandWordCount = count(preg_split('/\s+/u', $brand, -1, PREG_SPLIT_NO_EMPTY));

    $more = $relatedArticles->filter(fn ($r) => $r->is_published)->values()->map(function ($r) use ($loc, $ar) {
        $img = $r->article_image;
        return [
            'url' => $ar
                ? url('/ar/portfolio/' . rawurlencode($r->slug_ar))
                : url('/portfolio/' . rawurlencode(optional($r->category)->slug_en) . '/' . rawurlencode($r->slug_en)),
            'image' => ($img && !str_contains($img, 'path/to/default-image')) ? $img : null,
            'alt' => $r->{'alt_image_' . $loc} ?: $r->{'title_' . $loc},
            'title' => $r->{'title_' . $loc},
            'date' => $r->created_at,
        ];
    });

    $shareUrl = urlencode($pageUrl);
    $shareTitle = urlencode($title);
    // SEO fields fall back to the article's own title and opening text when the CMS left them empty.
    $metaTitle = trim((string) ($ar ? $article->meta_title_ar : $article->meta_title_en)) ?: $title;
    $metaDescription = trim((string) ($ar ? $article->meta_description_ar : $article->meta_description_en)) ?: $snippet;
@endphp

@section('title', $metaTitle)

@section('meta')
    <meta name="title" content="{{ $metaTitle }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $ar ? $article->keyword_ar : $article->keyword_en }}">
@stop

@section('og_type', 'article')
@section('og_image', $image ?? '')

@section('canonical')
    @include('frontend.partials.canonical', ['override' => $pageUrl])
@stop

@section('hreflang')
    @include('frontend.partials.hreflang', ['hreflang' => ['en' => $enUrl, 'ar' => $arUrl]])
@stop

@section('language-toggle-url'){{ $ar ? $enUrl : $arUrl }}@stop

@section('schema')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => array_values(array_filter([
            array_filter([
                '@type' => 'CreativeWork',
                '@id' => $pageUrl . '#work',
                'name' => $title,
                'headline' => $title,
                'description' => trim(strip_tags((string) $metaDescription)) ?: null,
                'image' => $image,
                'url' => $pageUrl,
                'inLanguage' => $loc,
                'genre' => $catName,
                'datePublished' => $date->toAtomString(),
                'dateModified' => optional($article->updated_at)->toAtomString(),
                'creator' => ['@id' => 'https://corddigital.com/#organization'],
                'publisher' => ['@id' => 'https://corddigital.com/#organization'],
                'mainEntityOfPage' => $pageUrl,
            ]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $ar ? 'الرئيسية' : 'Home', 'item' => $homeUrl],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $catName, 'item' => $backUrl],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => $pageUrl],
                ],
            ],
        ])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@stop

@section('content')
    <div class="pd pd--{{ $layout }}" data-pd="{{ $layout }}">
        @include('frontend.articles.detail.' . $layout)
        @include('frontend.articles.detail._more')
        @include('frontend.articles.detail._cta')
    </div>
@endsection
