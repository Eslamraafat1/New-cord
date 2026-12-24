{{-- Office map deck: Cairo / New York switcher, live clocks, lazy brand-tinted Google map.
     Params: $variant ('home' | 'page'), $fallbackEmbed (Cairo embed used when settings has none). --}}
@php
    $omAr = app()->getLocale() == 'ar';
    $omLocale = app()->getLocale();
    $omUsAddressEn = $settings['address_usa']['en'] ?? 'Queens Blvd, Forest Hills NY 11375, United States';
    $omOffices = [
        [
            'key' => 'cairo',
            'city' => $omAr ? 'القاهرة' : 'Cairo',
            'country' => $omAr ? 'مصر' : 'Egypt',
            'tz' => 'Africa/Cairo',
            'embed' => !empty($settings['contact_us_map']) ? $settings['contact_us_map'] : ($fallbackEmbed ?? ''),
            'address' => $settings['address'][$omLocale] ?? ($omAr ? '١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر' : '19 El-Gihad Street, Al Agouzah, Beside Lebanon Square, Giza Governorate, Egypt'),
            'email' => $settings['email'] ?? 'info@corddigital.com',
            'phones' => array_values(array_filter([$settings['phone'] ?? '', $settings['land_line'] ?? ''])),
            'open' => 'https://www.google.com/maps/place/Cord+Digital+%7C+%D8%B4%D8%B1%D9%83%D8%A9+%D8%AA%D8%B3%D9%88%D9%8A%D9%82+%D8%A7%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A+%7C+%D9%88%D9%83%D8%A7%D9%84%D8%A9+%D8%A7%D8%B9%D9%84%D8%A7%D9%86%D9%8A%E2%80%AD/@30.0603,31.192102,15z/data=!4m6!3m5!1s0x145840c792ed5471:0x2fce18eb7e30c90b!8m2!3d30.0603!4d31.192102!16s%2Fg%2F11c3tpq9np',
            'directions' => 'https://www.google.com/maps/dir/?api=1&destination=30.0603,31.192102',
            'readout' => '30.0603° N · 31.1921° E',
        ],
        [
            'key' => 'ny',
            'city' => $omAr ? 'نيويورك' : 'New York',
            'country' => $omAr ? 'الولايات المتحدة' : 'United States',
            'tz' => 'America/New_York',
            'embed' => 'https://maps.google.com/maps?q=' . urlencode($omUsAddressEn) . '&z=15&hl=' . ($omAr ? 'ar' : 'en') . '&output=embed',
            'address' => $settings['address_usa'][$omLocale] ?? $omUsAddressEn,
            'email' => $settings['email_usa'] ?? ($settings['email'] ?? 'info@corddigital.com'),
            'phones' => array_values(array_filter([$settings['phone_usa'] ?? ''])),
            'open' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($omUsAddressEn),
            'directions' => 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($omUsAddressEn),
            'readout' => 'Forest Hills · NY 11375',
        ],
    ];
@endphp
<section class="omap omap--{{ $variant ?? 'page' }}" data-omap aria-label="{{ $omAr ? 'مكاتب كورد ديجيتال' : 'Cord Digital offices' }}">
    <span class="omap__grain" aria-hidden="true"></span>
    <div class="omap__head">
        <div class="omap__intro">
            <span class="omap__kicker"><i aria-hidden="true"></i>{{ $omAr ? 'مكاتبنا' : 'Our offices' }}</span>
            <p class="omap__title">{{ $omAr ? 'تجدنا في القاهرة ونيويورك' : 'Find us in Cairo & New York' }}</p>
        </div>
        {{-- Geographic order on purpose: New York sits west (left) of Cairo in both languages. --}}
        <div class="omap__signal" dir="ltr">
            <svg class="omap__arc" viewBox="0 0 640 124" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                <path class="omap__arc-track" d="M40 104 C 200 -8 440 -8 600 104" />
                <path class="omap__arc-lit" d="M40 104 C 200 -8 440 -8 600 104" pathLength="100" />
                <circle class="omap__packet" r="3.2"><animateMotion dur="3.6s" repeatCount="indefinite" path="M40 104 C 200 -8 440 -8 600 104" /></circle>
                <circle class="omap__packet omap__packet--back" r="2.4"><animateMotion dur="3.6s" begin="1.8s" repeatCount="indefinite" keyPoints="1;0" keyTimes="0;1" calcMode="linear" path="M40 104 C 200 -8 440 -8 600 104" /></circle>
            </svg>
            <button type="button" class="omap__node omap__node--ny" data-omap-node="ny" tabindex="-1" aria-hidden="true"><i></i><span>{{ $omAr ? 'نيويورك' : 'New York' }}</span><b data-omap-clock="America/New_York" data-format="short">--:--</b></button>
            <span class="omap__gap" data-omap-gap aria-hidden="true">—</span>
            <button type="button" class="omap__node omap__node--cairo is-active" data-omap-node="cairo" tabindex="-1" aria-hidden="true"><i></i><span>{{ $omAr ? 'القاهرة' : 'Cairo' }}</span><b data-omap-clock="Africa/Cairo" data-format="short">--:--</b></button>
        </div>
    </div>

    <div class="omap__deck">
        <div class="omap__tabs" role="tablist" aria-label="{{ $omAr ? 'اختر المكتب' : 'Choose an office' }}">
            @foreach ($omOffices as $i => $office)
                <button type="button" role="tab" class="omap__tab{{ $i === 0 ? ' is-active' : '' }}" id="omap-tab-{{ $office['key'] }}" aria-controls="omap-panel-{{ $office['key'] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                        data-omap-tab="{{ $office['key'] }}" data-city="{{ $office['city'] }}" data-readout="{{ $office['readout'] }}">
                    <span class="omap__tab-index" aria-hidden="true">0{{ $i + 1 }}</span>
                    <span class="omap__tab-city">{{ $office['city'] }}</span>
                    <span class="omap__tab-country">{{ $office['country'] }}</span>
                </button>
            @endforeach
            <span class="omap__ink" aria-hidden="true"></span>
        </div>

        <div class="omap__panels">
            @foreach ($omOffices as $i => $office)
                <div class="omap__panel{{ $i === 0 ? ' is-active' : '' }}" role="tabpanel" id="omap-panel-{{ $office['key'] }}" aria-labelledby="omap-tab-{{ $office['key'] }}" data-omap-panel="{{ $office['key'] }}" @if ($i) hidden @endif>
                    <p class="omap__city" aria-hidden="true"><span>{{ $office['city'] }}</span></p>
                    <div class="omap__clock">
                        <i class="omap__sky" data-omap-sky="{{ $office['tz'] }}" aria-hidden="true"></i>
                        <span class="omap__label">{{ $omAr ? 'التوقيت المحلي' : 'Local time' }}</span>
                        <b dir="ltr" data-omap-clock="{{ $office['tz'] }}" data-format="long">--:--:--</b>
                        <small dir="ltr" data-omap-zone="{{ $office['tz'] }}"></small>
                    </div>
                    <dl class="omap__facts">
                        <div>
                            <dt>{{ $omAr ? 'العنوان' : 'Address' }}</dt>
                            <dd><address>{{ $office['address'] }}</address></dd>
                        </div>
                        <div>
                            <dt>{{ $omAr ? 'البريد الإلكتروني' : 'Email' }}</dt>
                            <dd><a href="mailto:{{ $office['email'] }}">{{ $office['email'] }}</a></dd>
                        </div>
                        @if (count($office['phones']))
                            <div>
                                <dt>{{ $omAr ? 'الهاتف' : 'Phone' }}</dt>
                                <dd>@foreach ($office['phones'] as $phone)<a dir="ltr" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@endforeach</dd>
                            </div>
                        @endif
                    </dl>
                    <div class="omap__actions">
                        <a class="omap__btn omap__btn--primary" href="{{ $office['open'] }}" target="_blank" rel="nofollow noopener">{{ $omAr ? 'افتح في خرائط جوجل' : 'Open in Google Maps' }} <span aria-hidden="true">↗</span></a>
                        <a class="omap__btn" href="{{ $office['directions'] }}" target="_blank" rel="nofollow noopener">{{ $omAr ? 'الاتجاهات' : 'Get directions' }} <span aria-hidden="true">{{ $omAr ? '←' : '→' }}</span></a>
                        <button type="button" class="omap__btn omap__btn--ghost" data-copy="{{ $office['address'] }}">{{ $omAr ? 'انسخ العنوان' : 'Copy address' }}</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="omap__stage" data-omap-stage>
            <div class="omap__bar">
                <span class="omap__live"><i aria-hidden="true"></i>{{ $omAr ? 'خريطة مباشرة' : 'Live map' }} <em aria-hidden="true">/</em> <b data-omap-stage-city>{{ $omOffices[0]['city'] }}</b></span>
                <button type="button" class="omap__tint" data-omap-tint aria-pressed="false">
                    <i aria-hidden="true"></i><span>{{ $omAr ? 'الألوان الأصلية' : 'Original colors' }}</span>
                </button>
            </div>
            <div class="omap__view">
                <div class="omap__poster" aria-hidden="true">
                    <span class="omap__rings"></span>
                    <span class="omap__status">{{ $omAr ? 'جارٍ تحديد الموقع…' : 'Locating the studio…' }}</span>
                </div>
                @foreach ($omOffices as $i => $office)
                    <iframe class="omap__frame{{ $i === 0 ? ' is-active' : '' }}" data-omap-frame="{{ $office['key'] }}" data-src="{{ $office['embed'] }}" title="{{ $omAr ? 'خريطة مكتب ' . $office['city'] : $office['city'] . ' office map' }}" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endforeach
                <span class="omap__tone" aria-hidden="true"></span>
                <span class="omap__fx" aria-hidden="true"><span class="omap__sweep"></span><span class="omap__pin"><i></i><i></i><b></b></span><span class="omap__corners"></span></span>
                <button type="button" class="omap__load" data-omap-load>{{ $omAr ? 'تحميل الخريطة' : 'Load the map' }}</button>
            </div>
            <div class="omap__readout" dir="ltr" aria-hidden="true">
                <span data-omap-readout>{{ $omOffices[0]['readout'] }}</span>
                <span data-omap-zone-active></span>
            </div>
        </div>
    </div>
</section>
