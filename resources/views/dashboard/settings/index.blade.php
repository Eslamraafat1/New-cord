@extends('dashboard.layouts.master')

@section('title', 'Main setting')

@php
    $arabic = app('translator')->getLocale() === 'ar';
    $t = fn (string $en, string $ar) => $arabic ? $ar : $en;
    $value = fn (string $key, ?string $side = null) => (string) (($side ? ($setting[$key][$side] ?? '') : ($setting[$key] ?? '')) ?: '');

    $sections = [
        'general' => ['address-card-o', $t('Contact details', 'بيانات التواصل'), $t('Name, phones, addresses, map', 'الاسم والتليفونات والعناوين والخريطة')],
        'social' => ['share-alt', $t('Social media', 'السوشيال ميديا'), $t('Links to your accounts', 'لينكات حساباتكم')],
        'about' => ['align-left', $t('About the company', 'عن الشركة'), $t('Who we are, vision, mission', 'من نحن والرؤية والرسالة')],
        'counters' => ['line-chart', $t('Numbers', 'الأرقام'), $t('Clients, projects, branches', 'العملاء والمشاريع والفروع')],
        'images' => ['picture-o', $t('Logos and images', 'اللوجو والصور'), $t('Logo, tab icon, partners', 'اللوجو وأيقونة المتصفح والشركاء')],
        'seo' => ['google', $t('On Google', 'الظهور في جوجل'), $t('Title and description of 7 pages', 'عنوان ووصف 7 صفحات')],
        'privacy' => ['lock', $t('Privacy policy', 'سياسة الخصوصية'), $t('The full page text', 'نص الصفحة بالكامل')],
    ];
    // Same order as the panel on the home page
    $counters = [
        'counter_one' => $t('Clients', 'العملاء'), 'counter_two' => $t('Projects', 'المشاريع'),
        'counter_four' => $t('Coffee cups', 'فناجين القهوة'), 'counter_three' => $t('Branches', 'الفروع'),
    ];
    // address => [name, prefix of the title and description settings, prefix of the keywords setting]
    $pages = [
        '' => [$t('Home', 'الرئيسية'), 'meta_', 'key_'],
        'About' => [$t('About us', 'عن الشركة'), 'about_meta_', 'Aboutkey_'],
        'our-team' => [$t('Our team', 'فريق العمل'), 'our_team_meta_', 'Teamkey_'],
        'clients' => [$t('Clients', 'العملاء'), 'our_clients_meta_', 'clientskey_'],
        'methodology' => [$t('Methodology', 'المنهجية'), 'our_methodology_meta_', 'methodologykey_'],
        'news' => [$t('Our news', 'أخبارنا'), 'our_news_meta_', 'newskey_'],
        'marketing_news' => [$t('Marketing news', 'أخبار التسويق'), 'our_mrnews_meta_', 'mrnewskey_'],
    ];
    $sides = ['en' => $t('English', 'إنجليزي'), 'ar' => $t('Arabic', 'عربي')];
    $sources = \App\Studio\PageMeta::map();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css">
    <link rel="stylesheet" href="{{ asset('assets/admin/modern/settings.css') }}?v={{ @filemtime(public_path('assets/admin/modern/settings.css')) }}">
@endpush

@section('content')
<div class="main-content">
<div class="content-wrapper">
    @include('dashboard.components.alert.failed-alert')
    @include('dashboard.components.alert.warning-alert')
    @include('dashboard.components.alert.success-alert')

    <form class="set" id="settings" method="post" action="{{ route('settings.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="set-side">
            <div class="set-find">
                <input type="search" id="set-find" dir="auto" autocomplete="off" placeholder="{{ $t('Find a setting', 'دوّر على إعداد') }}"
                       aria-label="{{ $t('Find a setting by its name or its text', 'دوّر على إعداد باسمه أو بالكلام اللي فيه') }}">
                <ul hidden></ul>
                <p role="status" hidden>{{ $t('No results. Try another word.', 'مفيش نتايج. جرّب كلمة تانية.') }}</p>
            </div>
            <nav aria-label="{{ $t('Settings sections', 'أقسام الإعدادات') }}">
                @foreach($sections as $id => [$icon, $name, $about])
                    <a href="#{{ $id }}" data-open="{{ $id }}" @if($loop->first) aria-current="true" @endif>
                        <i class="fa fa-{{ $icon }}" aria-hidden="true"></i><b>{{ $name }}</b><small>{{ $about }}</small>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="set-main">
            {{-- Contact details --}}
            <section class="set-pane is-open" id="pane-general" data-pane="general">
                @include('dashboard.settings.partials.head', ['title' => $sections['general'][1], 'about' => $t('They show in the footer of every page and on the contact page. The preview changes while you type.', 'بتظهر في آخر كل صفحة وفي صفحة اتصل بنا. الشكل اللي تحت بيتغير وإنت بتكتب.'), 'url' => url('Contact')])

                <div class="set-foot" aria-label="{{ $t('Preview of the site footer', 'شكل آخر الموقع') }}" data-footer data-side="{{ $arabic ? 'ar' : 'en' }}" dir="{{ $arabic ? 'rtl' : 'ltr' }}">
                    <div class="set-foot__brand">
                        @if($value('icon_image'))<img src="{{ asset($value('icon_image')) }}" alt="" width="171" height="50" data-image="icon_image">@endif
                        <p data-mirror="website_name[*]"></p>
                        <div class="set-switch" role="group" aria-label="{{ $t('Preview language', 'لغة العرض') }}">
                            @foreach($sides as $side => $name)<button type="button" data-side="{{ $side }}" aria-pressed="{{ ($side === 'ar') === $arabic ? 'true' : 'false' }}">{{ $name }}</button>@endforeach
                        </div>
                    </div>
                    @foreach([['Egypt studio', 'مصر', 'address', ['email', 'phone', 'land_line']], ['United States', 'الولايات المتحدة', 'address_usa', ['email_usa', 'phone_usa']]] as [$en, $ar, $address, $lines])
                        <div>
                            <h3><span data-only="en">{{ $en }}</span><span data-only="ar">{{ $ar }}</span></h3>
                            <p data-mirror="{{ $address }}[*]"></p>
                            @foreach($lines as $line)<p dir="ltr" data-mirror="{{ $line }}"></p>@endforeach
                        </div>
                    @endforeach
                </div>

                <div class="set-block">
                    @include('dashboard.settings.partials.pair', ['key' => 'website_name', 'label' => $t('Site name', 'اسم الموقع'), 'hint' => $t('Google and link previews read it', 'بيقراه جوجل، وبيظهر لما حد يبعت لينك من الموقع')])
                </div>
                <div class="set-two">
                    <fieldset class="set-block">
                        <legend>{{ $t('Egypt office', 'مكتب مصر') }}</legend>
                        @include('dashboard.settings.partials.pair', ['key' => 'address', 'label' => $t('Address', 'العنوان'), 'type' => 'text', 'find' => $t('Address in Egypt', 'عنوان مصر')])
                        @foreach(['email' => ['envelope-o', $t('Email', 'الإيميل'), 'email'], 'phone' => ['phone', $t('Mobile', 'الموبايل'), 'tel'], 'land_line' => ['fax', $t('Landline', 'التليفون الأرضي'), 'tel'], 'whatsapp' => ['whatsapp', $t('WhatsApp', 'واتساب'), 'tel']] as $key => [$icon, $label, $mode])
                            @include('dashboard.settings.partials.line')
                        @endforeach
                    </fieldset>
                    <fieldset class="set-block">
                        <legend>{{ $t('USA office', 'مكتب أمريكا') }}</legend>
                        @include('dashboard.settings.partials.pair', ['key' => 'address_usa', 'label' => $t('Address', 'العنوان'), 'type' => 'text', 'find' => $t('Address in USA', 'عنوان أمريكا')])
                        @foreach(['email_usa' => ['envelope-o', $t('Email USA', 'إيميل أمريكا'), 'email'], 'phone_usa' => ['phone', $t('Phone USA', 'تليفون أمريكا'), 'tel']] as $key => [$icon, $label, $mode])
                            @include('dashboard.settings.partials.line')
                        @endforeach
                    </fieldset>
                </div>
                <div class="set-block set-map">
                    <div>
                        @include('dashboard.settings.partials.line', ['key' => 'contact_us_map', 'icon' => 'map-marker', 'label' => $t('Google map', 'خريطة جوجل'), 'mode' => 'url'])
                        <p class="set-hint">{{ $t('In Google Maps press Share, then Embed a map, copy the code and paste it here.', 'من خرائط جوجل دوس مشاركة، بعدين تضمين خريطة، انسخ الكود والصقه هنا.') }}</p>
                        @error('contact_us_map')<p class="text-danger">{{ $message }}</p>@enderror
                    </div>
                    <iframe title="{{ $t('Map preview', 'شكل الخريطة') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-map></iframe>
                </div>
            </section>

            {{-- Social media --}}
            <section class="set-pane" id="pane-social" data-pane="social">
                @include('dashboard.settings.partials.head', ['title' => $sections['social'][1], 'about' => $t('The round icons in the footer and on the contact page. Add or remove as many as you like.', 'الأيقونات المدورة في آخر الموقع وفي صفحة اتصل بنا. زوّد واحذف براحتك.'), 'url' => url('/')])
                @php
                    $extras = \App\Support\SocialLinks::clean((array) ($setting['social_extra'] ?? []));
                @endphp
                <input type="hidden" name="has_social_extra" value="1">
                <div data-nets data-next="{{ count($extras) }}">
                    <ul class="set-nets">
                        @foreach(\App\Support\SocialLinks::OWN as $network)
                            @include('dashboard.settings.partials.network', ['extra' => null, 'url' => $value($network)])
                        @endforeach
                        @foreach($extras as $i => $link)
                            @include('dashboard.settings.partials.network', ['network' => $link['network'], 'extra' => $i, 'url' => $link['url'], 'name' => $link['name']])
                        @endforeach
                    </ul>
                    <div class="set-block set-add">
                        <h3>{{ $t('Add an account', 'ضيف حساب') }}</h3>
                        <p class="set-hint">{{ $t('Choose where it is, then paste its link. You can add the same one twice.', 'اختار المنصة، وبعدين الصق اللينك. تقدر تضيف نفس المنصة مرتين.') }}</p>
                        <div>
                            @foreach(\App\Support\SocialLinks::NETWORKS as $network => [$title, , $icon, $colour])
                                <button type="button" data-net-add="{{ $network }}" style="--brand: {{ $colour }}"><span aria-hidden="true">@include('dashboard.settings.partials.network-icon')</span>{{ $network === 'other' ? $t('Another link', 'لينك تاني') : $title }}</button>
                            @endforeach
                        </div>
                    </div>
                    @foreach(array_keys(\App\Support\SocialLinks::NETWORKS) as $network)
                        <template data-net="{{ $network }}">@include('dashboard.settings.partials.network', ['extra' => '__INDEX__', 'url' => '', 'name' => ''])</template>
                    @endforeach
                </div>
            </section>

            {{-- About the company --}}
            <section class="set-pane" id="pane-about" data-pane="about">
                @include('dashboard.settings.partials.head', ['title' => $sections['about'][1], 'about' => $t('Click any text to edit it.', 'دوس على أي نص علشان تعدّله.'), 'url' => url('About')])

                <div class="set-block set-split">
                    @include('dashboard.settings.partials.image', ['key' => 'about_image', 'label' => $t('About image', 'صورة عن الشركة'), 'hint' => $t('Shows on the home page and the About page', 'بتظهر في الرئيسية وصفحة عن الشركة'), 'ground' => 'photo'])
                    @include('dashboard.settings.partials.pair', ['key' => 'we-beileve', 'label' => $t('Opening line', 'الجملة الافتتاحية'), 'hint' => $t('Under the big title at the top of the page', 'تحت العنوان الكبير في أول الصفحة'), 'type' => 'rich', 'find' => $t('We believe – opening line', 'نؤمن – الجملة الافتتاحية')])
                </div>

                <fieldset class="set-block">
                    <legend>{{ $t('Who we are', 'من نحن') }}</legend>
                    @for($i = 1; $i <= 3; $i++)
                        @include('dashboard.settings.partials.pair', ['key' => "OverView$i", 'label' => $t("Pillar $i", "الركيزة $i"), 'type' => 'rich', 'find' => $t("Who we are – pillar $i (overview)", "من نحن – الركيزة $i")])
                    @endfor
                </fieldset>

                @include('dashboard.settings.partials.items-repeater', ['key' => 'vision', 'title' => $t('Vision', 'الرؤية'), 'add' => $t('Add a vision point', 'ضيف نقطة للرؤية'), 'legacy' => ['vision1', 'vision2']])
                @include('dashboard.settings.partials.items-repeater', ['key' => 'mission', 'title' => $t('Mission', 'الرسالة'), 'add' => $t('Add a mission point', 'ضيف نقطة للرسالة'), 'legacy' => ['mission1', 'mission2']])

                <fieldset class="set-block">
                    <legend>{{ $t('How marketing has changed', 'اتجاهات التسويق اتغيرت إزاي') }}</legend>
                    <p class="set-hint">{{ $t('The “from … to …” list on the About page. Leave a line empty to hide it.', 'قايمة «من … إلى …» في صفحة عن الشركة. سيب السطر فاضي لو عايز تخفيه.') }}</p>
                    <ol class="set-shift">
                        @for($i = 1; $i <= 11; $i++)
                            <li>@include('dashboard.settings.partials.pair', ['key' => "about-text-$i", 'label' => null, 'type' => 'rich', 'find' => $t("How marketing has changed – line $i", "تغيّر التسويق – سطر $i")])</li>
                        @endfor
                    </ol>
                </fieldset>

                <fieldset class="set-block">
                    <legend>{{ $t('“Why Cord Digital?” on the home page', '«لماذا تختار كورد ديجيتال؟» في الرئيسية') }}</legend>
                    @include('dashboard.settings.partials.pair', ['key' => 'why_one', 'label' => $t('First card', 'الكارت الأول'), 'type' => 'text', 'find' => $t('Why Cord – first card', 'لماذا كورد – الكارت الأول')])
                    @include('dashboard.settings.partials.pair', ['key' => 'why_two', 'label' => $t('Second card', 'الكارت التاني'), 'type' => 'text', 'find' => $t('Why Cord – second card', 'لماذا كورد – الكارت التاني')])
                </fieldset>

                <fieldset class="set-block">
                    <legend>{{ $t('Text in the footer', 'النص اللي في الفوتر') }}</legend>
                    <p class="set-hint">{{ $t('Under the logo at the bottom of every page.', 'تحت اللوجو في آخر كل صفحة.') }}</p>
                    @include('dashboard.settings.partials.pair', ['key' => 'footer_text', 'label' => null, 'type' => 'rich', 'find' => $t('Footer text', 'نص الفوتر')])
                </fieldset>
            </section>

            {{-- Numbers --}}
            <section class="set-pane" id="pane-counters" data-pane="counters">
                @include('dashboard.settings.partials.head', ['title' => $sections['counters'][1], 'about' => $t('The panel on the home page. Click a number and type the new one.', 'اللوحة اللي في الصفحة الرئيسية. دوس على الرقم واكتب الجديد.'), 'url' => url('/')])
                <div class="set-numbers">
                    @foreach($counters as $key => $name)
                        <label><span aria-hidden="true">0{{ $loop->iteration }}</span>
                            <input type="text" inputmode="numeric" dir="ltr" name="{{ $key }}" id="f-{{ $key }}" value="{{ $value($key) }}" data-find="{{ $name }}">
                            <b>{{ $name }}</b></label>
                    @endforeach
                </div>
            </section>

            {{-- Logos and images --}}
            <section class="set-pane" id="pane-images" data-pane="images">
                @include('dashboard.settings.partials.head', ['title' => $sections['images'][1], 'about' => $t('Click a picture to change it, or drop a new one on it.', 'دوس على الصورة علشان تغيّرها، أو اسحب صورة جديدة عليها.'), 'url' => url('/')])
                <div class="set-images">
                    @include('dashboard.settings.partials.image', ['key' => 'logo_image', 'label' => $t('Main logo', 'اللوجو الأساسي'), 'hint' => $t('Top of every page', 'أول كل صفحة'), 'ground' => 'light'])
                    @include('dashboard.settings.partials.image', ['key' => 'icon_image', 'label' => $t('Footer logo', 'لوجو الفوتر'), 'hint' => $t('On the dark footer: use a white logo', 'على خلفية غامقة: استخدم لوجو أبيض'), 'ground' => 'dark'])
                    @include('dashboard.settings.partials.image', ['key' => 'fav_image', 'label' => $t('Browser tab icon', 'أيقونة المتصفح'), 'hint' => $t('Next to the page name in the browser. A square picture is best', 'جنب اسم الصفحة في المتصفح. الأفضل صورة مربعة'), 'ground' => 'tab'])
                </div>
                <fieldset class="set-block">
                    <legend>{{ $t('Partner badges', 'شارات الشركاء') }}</legend>
                    <p class="set-hint">{{ $t('The small white squares at the bottom of the footer.', 'المربعات البيضا الصغيرة في آخر الفوتر.') }}</p>
                    <div class="set-badges">
                        @foreach(['google_image' => 'Google Partner', 'facebook_partner' => 'Facebook Partner', 'united_nation' => $t('United Nations', 'الأمم المتحدة'), 'women_image' => 'UN Women'] as $key => $label)
                            @include('dashboard.settings.partials.image', ['ground' => 'badge', 'hint' => null])
                        @endforeach
                    </div>
                </fieldset>
            </section>

            {{-- On Google --}}
            <section class="set-pane" id="pane-seo" data-pane="seo">
                @include('dashboard.settings.partials.head', ['title' => $sections['seo'][1], 'about' => $t('How these 7 pages look in search results. Open a page to edit it.', 'شكل الـ7 صفحات دي في نتايج البحث. افتح الصفحة علشان تعدّلها.'), 'url' => null])
                <p class="set-hint">{{ $t('Services, articles and all other pages are in', 'الخدمات والمقالات وباقي الصفحات في') }} <a href="{{ route('studio.home') }}#/seo">{{ $t('Google titles', 'عناوين جوجل') }}</a>.</p>
                @foreach($pages as $path => [$name, $meta, $keywords])
                    <details class="set-block set-page">
                        <summary><b>{{ $name }}</b><bdi data-mirror="{{ $meta }}{{ $arabic ? 'ar[ar]' : 'en[en]' }}"></bdi></summary>
                        <div class="set-duo">
                            @foreach($sides as $side => $sideName)
                                @php
                                    $address = trim(($side === 'ar' ? 'ar/' : '') . $path, '/');
                                    $over = $sources[\App\Studio\TextKey::pathHash($address)] ?? null;
                                @endphp
                                <div class="set-serp" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}">
                                    <h4 dir="{{ $arabic ? 'rtl' : 'ltr' }}">{{ $sideName }}</h4>
                                    @if(isset($over['title']) || isset($over['description']))
                                        <p class="set-note" dir="{{ $arabic ? 'rtl' : 'ltr' }}">{{ $t('This page has newer wording in Google titles, and that is what shows.', 'الصفحة دي ليها كلام أحدث في عناوين جوجل، وهو اللي بيظهر.') }}</p>
                                    @endif
                                    <div class="set-google">
                                        <small dir="ltr">corddigital.com{{ $address ? ' › ' . str_replace('/', ' › ', $address) : '' }}</small>
                                        <b data-mirror="{{ $meta }}{{ $side }}[{{ $side }}]"></b>
                                        <p data-mirror="{{ $meta }}desc_{{ $side }}[{{ $side }}]"></p>
                                    </div>
                                    @foreach([["{$meta}$side", $t('Title', 'العنوان'), 60], ["{$meta}desc_$side", $t('Description', 'الوصف'), 160], ["$keywords$side", $t('Keywords', 'الكلمات المفتاحية'), 0]] as [$key, $label, $limit])
                                        <div class="set-field">
                                            <p class="set-label" dir="{{ $arabic ? 'rtl' : 'ltr' }}"><label for="f-{{ $key }}">{{ $label }}</label>@if($limit)<small data-count="{{ $key }}[{{ $side }}]" data-limit="{{ $limit }}"></small>@endif</p>
                                            <textarea class="set-in" rows="{{ $limit === 60 ? 1 : 2 }}" id="f-{{ $key }}" name="{{ $key }}[{{ $side }}]" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" data-find="{{ $name }} – {{ $label }} ({{ $sideName }})">{{ $value($key, $side) }}</textarea>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </section>

            {{-- Privacy policy --}}
            <section class="set-pane" id="pane-privacy" data-pane="privacy">
                @include('dashboard.settings.partials.head', ['title' => $sections['privacy'][1], 'about' => $t('Click the text to edit it. For a section title choose Header 2 in the style menu.', 'دوس على النص علشان تعدّله. لعنوان قسم جديد اختار Header 2 من قايمة الستايل.'), 'url' => url($arabic ? 'ar/privacy-policy' : 'privacy-policy')])
                <div class="set-doc" data-tabs>
                    <div class="set-switch" role="group" aria-label="{{ $t('Text language', 'لغة النص') }}">
                        @foreach($sides as $side => $name)<button type="button" data-tab="{{ $side }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button>@endforeach
                    </div>
                    @foreach($sides as $side => $name)
                        <div data-page="{{ $side }}" @unless($loop->first) hidden @endunless>
                            <textarea class="set-in" rows="16" id="f-privacy_policy-{{ $side }}" name="privacy_policy[{{ $side }}]" dir="{{ $side === 'ar' ? 'rtl' : 'ltr' }}" aria-label="{{ $sections['privacy'][1] }} ({{ $name }})" data-rich="tall" data-find="{{ $sections['privacy'][1] }} ({{ $name }})">{{ $value('privacy_policy', $side) }}</textarea>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="set-save" data-state="clean">
                <p role="status"><span data-clean>{{ $t('No unsaved changes', 'مفيش تعديلات محتاجة حفظ') }}</span><span data-dirty hidden>{{ $t('Not saved yet:', 'لسه متحفظش:') }} <b></b></span></p>
                <button type="button" class="btn btn-secondary" data-undo hidden>{{ $t('Undo changes', 'الغي التعديلات') }}</button>
                <button type="submit" class="btn btn-primary">{{ $t('Save changes', 'احفظ التعديلات') }}</button>
            </div>
        </div>
    </form>
</div>
</div>
@stop

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="{{ asset('assets/admin/modern/settings.js') }}?v={{ @filemtime(public_path('assets/admin/modern/settings.js')) }}"></script>
@endpush
