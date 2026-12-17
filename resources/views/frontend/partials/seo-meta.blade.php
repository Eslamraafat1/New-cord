{{-- Social share tags (Open Graph / Twitter) and site-wide structured data. Values come from the page's own title/meta sections and the dashboard settings. --}}
@php
    $seoIsAr = app()->getLocale() === 'ar';
    $seoSettings = $settings ?? [];
    $seoClean = function ($value) {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8')));
    };
    $seoJson = function ($data) {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    };

    $seoTitle = $seoClean($__env->yieldContent('title')) ?: ($seoIsAr ? 'كورد ديجيتال' : 'Cord Digital');

    $seoDesc = '';
    if (preg_match('/<meta[^>]+name=["\']description["\'][^>]*content=["\']([^"\']*)["\']/i', $__env->yieldContent('meta'), $seoM)) {
        $seoDesc = $seoClean($seoM[1]);
    }
    if ($seoDesc === '') {
        $seoDesc = $seoIsAr
            ? 'كورد ديجيتال شركة متكاملة في التسويق الرقمي وتطوير المواقع والتطبيقات وأنظمة ERP، تأسست في مصر عام 2015.'
            : 'Cord Digital is a full-service digital marketing and software development agency founded in Egypt in 2015.';
    }

    $seoImage = trim($__env->yieldContent('og_image'));
    if ($seoImage === '') {
        $seoImage = asset('storage/seo/og-default.jpg');
    } elseif (!preg_match('#^https?://#i', $seoImage)) {
        $seoImage = url($seoImage);
    }
    $seoType = trim($__env->yieldContent('og_type')) ?: 'website';
    $seoUrl = url()->current();
    $seoTwitterUser = preg_match('#twitter\.com/([A-Za-z0-9_]+)#', (string) ($seoSettings['twitter'] ?? ''), $seoTw) ? '@' . $seoTw[1] : null;

    // ---- Organization + WebSite
    $seoSameAs = [];
    foreach (['facebook', 'instagram', 'twitter', 'linkedin', 'youtube', 'pinterest', 'behance', 'tiktok'] as $seoKey) {
        $seoLink = trim((string) ($seoSettings[$seoKey] ?? ''));
        if ($seoLink !== '') {
            $seoSameAs[] = preg_replace('/\?.*$/', '', $seoLink);
        }
    }
    $seoPhones = array_values(array_filter([
        $seoSettings['phone'] ?? null,
        $seoSettings['land_line'] ?? null,
        $seoSettings['phone_usa'] ?? null,
    ]));
    $seoLogo = isset($seoSettings['logo_image']) && is_string($seoSettings['logo_image']) ? url($seoSettings['logo_image']) : asset('storage/seo/og-default.jpg');
    $seoOrg = [
        '@type' => ['Organization', 'ProfessionalService'],
        '@id' => 'https://corddigital.com/#organization',
        'name' => 'Cord Digital',
        'alternateName' => ['كورد ديجيتال', 'CORD digital'],
        'url' => 'https://corddigital.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => $seoLogo],
        'image' => asset('storage/seo/og-default.jpg'),
        'description' => 'Cord Digital is a full-service digital marketing and software development agency founded in Egypt in 2015, with a branch in New York City since 2024. Official supplier to the United Nations and creator of the Cordiana ERP system.',
        'foundingDate' => '2015',
        'founder' => ['@type' => 'Person', 'name' => 'Ahmed Ragaie', 'jobTitle' => 'Founder & CEO'],
        'email' => $seoSettings['email'] ?? 'info@corddigital.com',
        'telephone' => $seoPhones[0] ?? '+201022088753',
        'address' => [
            [
                '@type' => 'PostalAddress',
                'streetAddress' => $seoSettings['address']['en'] ?? '19 El-Gihad Street, Al Agouzah, Beside Lebanon Square, Giza Governorate',
                'addressLocality' => 'Giza',
                'addressCountry' => 'EG',
            ],
            [
                '@type' => 'PostalAddress',
                'streetAddress' => $seoSettings['address_usa']['en'] ?? 'Queens Blvd',
                'addressLocality' => 'Forest Hills',
                'addressRegion' => 'NY',
                'postalCode' => '11375',
                'addressCountry' => 'US',
            ],
        ],
        'contactPoint' => array_map(function ($phone) {
            return ['@type' => 'ContactPoint', 'telephone' => $phone, 'contactType' => 'customer service', 'availableLanguage' => ['Arabic', 'English']];
        }, $seoPhones),
        'areaServed' => ['Egypt', 'Saudi Arabia', 'United States'],
        'knowsAbout' => ['Digital marketing', 'SEO', 'Web development', 'Mobile app development', 'Graphic design', 'Video production', 'ERP software', 'Business plans'],
        'sameAs' => $seoSameAs,
    ];
    $seoGraph = [
        $seoOrg,
        [
            '@type' => 'WebSite',
            '@id' => 'https://corddigital.com/#website',
            'url' => 'https://corddigital.com/',
            'name' => 'Cord Digital',
            'inLanguage' => ['en', 'ar'],
            'publisher' => ['@id' => 'https://corddigital.com/#organization'],
        ],
    ];

    // ---- FAQPage (home and About pages show the FAQ section)
    $seoFaq = null;
    if (request()->is('/', 'ar', 'About', 'ar/About')) {
        try {
            $seoFaqItems = [];
            foreach (\App\Models\Faq::orderBy('order')->get() as $seoRow) {
                $seoQ = $seoClean($seoIsAr ? $seoRow->question_ar : $seoRow->question_en);
                $seoA = $seoClean($seoIsAr ? $seoRow->answer_ar : $seoRow->answer_en);
                if ($seoQ !== '' && $seoA !== '') {
                    $seoFaqItems[] = ['@type' => 'Question', 'name' => $seoQ, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $seoA]];
                }
            }
            if ($seoFaqItems) {
                $seoFaq = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $seoFaqItems];
            }
        } catch (\Throwable $seoError) {
            $seoFaq = null;
        }
    }
@endphp
<meta property="og:site_name" content="Cord Digital">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:locale" content="{{ $seoIsAr ? 'ar_AR' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ $seoIsAr ? 'en_US' : 'ar_AR' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
@if($seoTwitterUser)
<meta name="twitter:site" content="{{ $seoTwitterUser }}">
@endif
<script type="application/ld+json">{!! $seoJson(['@context' => 'https://schema.org', '@graph' => $seoGraph]) !!}</script>
@if($seoFaq)
<script type="application/ld+json">{!! $seoJson($seoFaq) !!}</script>
@endif
