@extends('dashboard.layouts.master')

@section('title', 'Menu and design')

@php
    use App\Support\SiteParts;
    use App\Support\SiteTheme;
    $arabic = app('translator')->getLocale() === 'ar';
    $t = fn (string $en, string $ar) => $arabic ? $ar : $en;
    $sections = [
        'menu' => ['bars', $t('Top menu', 'المنيو'), $t('Order, names, new links', 'الترتيب والأسماء ولينكات جديدة')],
        'footer' => ['list', $t('Footer links', 'لينكات الفوتر'), $t('The Explore list', 'قايمة اكتشف')],
        'home' => ['th-list', $t('Home page', 'الصفحة الرئيسية'), $t('Order of its sections', 'ترتيب الأقسام')],
        'links' => ['link', $t('Links and files', 'اللينكات والملفات'), $t('Maps, PDF, badges', 'الخرائط والـ PDF والشارات')],
        'theme' => ['paint-brush', $t('Colours and fonts', 'الألوان والخطوط'), $t('The look of the whole site', 'شكل الموقع كله')],
        'messages' => ['comment-o', $t('Form messages', 'رسايل الفورم'), $t('After a form is sent', 'بعد إرسال أي فورم')],
        'finder' => ['search', $t('Search window', 'نافذة البحث'), $t('Its words in both languages', 'كلامها باللغتين')],
        'game' => ['puzzle-piece', $t('Puzzle game', 'لعبة البازل'), $t('Texts and the team email', 'الكلام وإيميل الفريق')],
        'google' => ['google', $t('Search engines', 'محركات البحث'), $t('Verification codes, robots.txt', 'أكواد التحقق و robots.txt')],
    ];
    $css = fn (string $file) => asset("assets/admin/modern/$file") . '?v=' . @filemtime(public_path("assets/admin/modern/$file"));
    $short = fn (string $url) => preg_replace('~^(tel|mailto):~', '', $url);
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ $css('settings.css') }}">
    <link rel="stylesheet" href="{{ $css('site-parts.css') }}">
@endpush

@section('content')
<div class="main-content">
<div class="content-wrapper">
    @include('dashboard.components.alert.failed-alert')
    @include('dashboard.components.alert.warning-alert')
    @include('dashboard.components.alert.success-alert')

    <form class="set" id="parts" method="post" action="{{ route('site-parts.store') }}" enctype="multipart/form-data" data-ask="{{ $t('Bring back the original look and texts of this section? You still have to save.', 'ترجّع القسم ده لأصله؟ لسه هتحتاج تحفظ.') }}">
        @csrf
        <div class="set-side">
            <nav aria-label="{{ $t('Sections', 'الأقسام') }}">
                @foreach($sections as $id => [$icon, $name, $about])
                    <a href="#{{ $id }}" data-open="{{ $id }}"><i class="fa fa-{{ $icon }}" aria-hidden="true"></i><b>{{ $name }}</b><small>{{ $about }}</small></a>
                @endforeach
            </nav>
        </div>

        <div class="set-main">
            <section class="set-pane is-open" data-pane="menu">
                @include('dashboard.settings.partials.head', ['title' => $sections['menu'][1], 'about' => $t('Use the arrows to change the order. Turn Show off to take a link out of the menu; its page stays.', 'غيّر الترتيب بالأسهم. شيل علامة ظاهر علشان اللينك يختفي من المنيو، وصفحته بتفضل موجودة.'), 'url' => url('/')])
                @include('dashboard.site-parts._list', ['list' => 'main', 'title' => $t('Main bar', 'الشريط الأساسي'), 'about' => null])
                <div class="set-two">
                    @include('dashboard.site-parts._list', ['list' => 'company', 'title' => $t('Inside Company', 'جوه الشركة'), 'about' => null])
                    @include('dashboard.site-parts._list', ['list' => 'news', 'title' => $t('Inside News', 'جوه الأخبار'), 'about' => null])
                    @include('dashboard.site-parts._list', ['list' => 'services', 'title' => $t('Inside Services', 'جوه الخدمات'), 'about' => $t('Names change from the Services page.', 'الأسماء بتتغير من صفحة الخدمات.')])
                    @include('dashboard.site-parts._list', ['list' => 'work', 'title' => $t('Inside Portfolio', 'جوه سابقة الأعمال'), 'about' => $t('Names change from Portfolio categories.', 'الأسماء بتتغير من أقسام سابقة الأعمال.')])
                </div>
            </section>

            <section class="set-pane" data-pane="footer">
                @include('dashboard.settings.partials.head', ['title' => $sections['footer'][1], 'about' => $t('The links under Explore at the bottom of every page.', 'اللينكات اللي تحت كلمة اكتشف في آخر كل صفحة.'), 'url' => url('/')])
                @include('dashboard.site-parts._list', ['list' => 'footer', 'title' => $t('Links', 'اللينكات'), 'about' => null])
            </section>

            <section class="set-pane" data-pane="home">
                @include('dashboard.settings.partials.head', ['title' => $sections['home'][1], 'about' => $t('Move a section up or down, or hide it. Sections with nothing in them, like Benefits and Gallery, show when they have content.', 'قدّم أو أخّر أي قسم، أو اخفيه. الأقسام الفاضية زي المزايا والمعرض بتظهر لما يبقى فيها محتوى.'), 'url' => url('/')])
                @include('dashboard.site-parts._list', ['list' => 'home', 'title' => $t('Sections', 'الأقسام'), 'about' => null])
            </section>

            <section class="set-pane" data-pane="links">
                @include('dashboard.settings.partials.head', ['title' => $sections['links'][1], 'about' => $t('A link changes everywhere it appears. Leave a field empty to go back to the original.', 'اللينك بيتغير في كل مكان ظاهر فيه. سيب الخانة فاضية علشان يرجع الأصلي.'), 'url' => null])
                <div class="set-two">
                    @foreach(['maps' => $t('Offices on the map', 'المكاتب على الخريطة'), 'site' => $t('Other links', 'لينكات تانية'), 'landing' => $t('WAN landing page', 'صفحة الهبوط بتاعة WAN')] as $group => $title)
                        <fieldset class="set-block">
                            <legend>{{ $title }}</legend>
                            @foreach(array_filter(SiteParts::LINKS, fn ($link) => $link[0] === $group) as $key => [, $en, $ar, $old])
                                <div class="set-field">
                                    <p class="set-label"><label for="l-{{ $key }}">{{ $t($en, $ar) }}</label></p>
                                    <input type="text" class="set-in" dir="ltr" id="l-{{ $key }}" name="links[{{ $key }}]" value="{{ $short($saved['links'][$key] ?? end($old)) }}">
                                </div>
                            @endforeach
                        </fieldset>
                    @endforeach
                    <fieldset class="set-block">
                        <legend>{{ $t('Company profile (PDF)', 'بروفايل الشركة (PDF)') }}</legend>
                        <p class="set-hint">{{ $t('The download button on the About page.', 'زرار التحميل في صفحة عن الشركة.') }}</p>
                        @foreach(array_filter(SiteParts::FILES, fn ($file) => $file[0] === 'pdf') as $key => [, $en, $ar, $old])
                            <div class="set-field part-file">
                                <p class="set-label"><label for="p-{{ $key }}">{{ $t($en, $ar) }}</label></p>
                                <a href="{{ asset($saved['files'][$key] ?? $old) }}" target="_blank" rel="noopener">{{ $t('Open the current file', 'افتح الملف الحالي') }}</a>
                                <input type="file" accept="application/pdf,.pdf" id="p-{{ $key }}" name="files[{{ $key }}]">
                                @isset($saved['files'][$key])<label><input type="checkbox" name="files_back[{{ $key }}]" value="1"> {{ $t('Go back to the original', 'رجّع الأصلي') }}</label>@endisset
                            </div>
                        @endforeach
                    </fieldset>
                </div>
                <fieldset class="set-block">
                    <legend>{{ $t('Pictures', 'الصور') }}</legend>
                    <div class="set-images">
                        @foreach(array_filter(SiteParts::FILES, fn ($file) => $file[0] === 'image') as $key => [, $en, $ar, $old])
                            <div class="set-image {{ $key === 'cordiana' ? 'is-dark' : 'is-light' }}" data-picture>
                                <label for="p-{{ $key }}">
                                    <span class="set-image__stage"><img src="{{ asset($saved['files'][$key] ?? ltrim($old, '/')) }}" alt=""><span class="set-image__do"><i class="fa fa-camera" aria-hidden="true"></i> {{ $t('Change', 'غيّر') }}</span></span>
                                    <b>{{ $t($en, $ar) }}</b>
                                </label>
                                <input type="file" accept="image/png,image/jpeg,image/webp,image/gif" id="p-{{ $key }}" name="files[{{ $key }}]">
                                @isset($saved['files'][$key])<label class="part-back"><input type="checkbox" name="files_back[{{ $key }}]" value="1"> <span>{{ $t('Go back to the original', 'رجّع الأصلي') }}</span></label>@endisset
                            </div>
                        @endforeach
                    </div>
                    <p class="set-hint">{{ $t('The main logo, the tab icon and the partner badges are in Site settings.', 'اللوجو الأساسي وأيقونة المتصفح وشارات الشركاء في إعدادات الموقع.') }} <a href="{{ route('settings.index') }}#images">{{ $t('Open them', 'افتحهم') }}</a></p>
                </fieldset>
            </section>

            <section class="set-pane" data-pane="theme">
                @include('dashboard.settings.partials.head', ['title' => $sections['theme'][1], 'about' => $t('They change on every page, day and night. Keep a clear difference between text and what is behind it.', 'بتتغير في كل الصفحات، نهاري وليلي. خلي الفرق واضح بين الكلام والخلفية اللي وراه.'), 'url' => url('/')])
                <div class="part-look" aria-hidden="true" data-look><div><b>Cord Digital</b><p>{{ $t('How the colours sit together', 'شكل الألوان مع بعض') }}</p><span>{{ $t('Button', 'زرار') }}</span></div></div>
                <div class="set-two">
                    <fieldset class="set-block">
                        <legend>{{ $t('Colours', 'الألوان') }}</legend>
                        @foreach(SiteTheme::COLORS as $key => [$en, $ar, $shades])
                            <label class="part-color"><input type="color" name="colors[{{ $key }}]" value="#{{ $saved['theme']['colors'][$key] ?? $shades[0] }}" data-base="#{{ $shades[0] }}" data-color="{{ $key }}"><span>{{ $t($en, $ar) }}</span></label>
                        @endforeach
                    </fieldset>
                    <fieldset class="set-block">
                        <legend>{{ $t('Fonts', 'الخطوط') }}</legend>
                        @foreach(SiteTheme::FONTS as $key => [$en, $ar, $now, $side])
                            <div class="set-field">
                                <p class="set-label"><label for="t-{{ $key }}">{{ $t($en, $ar) }}</label></p>
                                <select class="set-in" id="t-{{ $key }}" name="fonts[{{ $key }}]" data-base="">
                                    <option value="">{{ $now }} ({{ $t('original', 'الأصلي') }})</option>
                                    @foreach(SiteTheme::CHOICES[$side] as $font)<option @selected(($saved['theme']['fonts'][$key] ?? '') === $font)>{{ $font }}</option>@endforeach
                                </select>
                            </div>
                        @endforeach
                    </fieldset>
                </div>
                <button type="button" class="btn btn-secondary part-reset" data-reset>{{ $t('Original colours and fonts', 'الألوان والخطوط الأصلية') }}</button>
            </section>

            <section class="set-pane" data-pane="messages">
                @include('dashboard.settings.partials.head', ['title' => $sections['messages'][1], 'about' => $t('A visitor sees the one in the language of the page.', 'الزائر بيشوف الرسالة بلغة الصفحة اللي هو فيها.'), 'url' => url('Contact')])
                <div class="set-block">
                    @foreach(SiteParts::MESSAGES as $key => [$en, $ar, $textEn, $textAr])
                        <div class="set-field"><p class="set-label">{{ $t($en, $ar) }}</p>@include('dashboard.site-parts._texts', ['part' => 'messages', 'texts' => [$key => ['en' => $textEn, 'ar' => $textAr]]])</div>
                    @endforeach
                </div>
            </section>

            <section class="set-pane" data-pane="finder">
                @include('dashboard.settings.partials.head', ['title' => $sections['finder'][1], 'about' => $t('The window that opens from the search icon. Keep {q} and {n}: the page puts the search word and the number there.', 'النافذة اللي بتفتح من أيقونة البحث. سيب {q} و {n} زي ما هما: الصفحة بتحط مكانهم كلمة البحث والعدد.'), 'url' => url('/')])
                <div class="set-block">@include('dashboard.site-parts._texts', ['part' => 'finder', 'texts' => SiteParts::finder()])</div>
            </section>

            <section class="set-pane" data-pane="game">
                @include('dashboard.settings.partials.head', ['title' => $sections['game'][1], 'about' => $t('Keep the words that start with a colon, like :percent. The game puts the numbers there.', 'سيب الكلمات اللي أولها نقطتين زي :percent. اللعبة بتحط الأرقام مكانها.'), 'url' => url('depuzzle')])
                <fieldset class="set-block"><legend>{{ $t('Texts on the page', 'الكلام في الصفحة') }}</legend>@include('dashboard.site-parts._texts', ['part' => 'game', 'texts' => SiteParts::game()])</fieldset>
                <fieldset class="set-block">
                    <legend>{{ $t('Email to your team', 'الإيميل اللي بيوصل لفريقك') }}</legend>
                    <div class="set-field">
                        <p class="set-label"><label for="email-to">{{ $t('Send it to', 'يتبعت على') }}</label></p>
                        <input type="email" class="set-in" dir="ltr" id="email-to" name="email_to" value="{{ $saved['email_to'] ?? '' }}" placeholder="{{ SiteParts::mailbox() }}">
                    </div>
                    <div class="set-field set-duo">
                        @foreach(SiteParts::EMAIL as $text)<input type="text" class="set-in" dir="ltr" name="email[{{ md5($text) }}]" value="{{ $saved['email'][md5($text)] ?? $text }}" aria-label="{{ $text }}">@endforeach
                    </div>
                </fieldset>
            </section>

            <section class="set-pane" data-pane="google">
                @include('dashboard.settings.partials.head', ['title' => $sections['google'][1], 'about' => $t('A wrong code here disconnects the site from these tools. Change them only when the tool gives you a new one.', 'كود غلط هنا بيفصل الموقع عن الأدوات دي. غيّرهم بس لو الأداة ادّتك كود جديد.'), 'url' => null])
                <div class="set-block">
                    @foreach(SiteParts::CODES as $name => [$label, $code])
                        <div class="set-field">
                            <p class="set-label"><label for="c-{{ md5($name) }}">{{ $label }}</label></p>
                            <input type="text" class="set-in" dir="ltr" id="c-{{ md5($name) }}" name="codes[{{ md5($name) }}]" value="{{ $saved['codes'][$name] ?? $code }}">
                        </div>
                    @endforeach
                    <div class="set-field">
                        <p class="set-label"><label for="c-robots">robots.txt</label></p>
                        <textarea class="set-in part-code" dir="ltr" rows="12" id="c-robots" name="robots" spellcheck="false">{{ SiteParts::robots() }}</textarea>
                    </div>
                </div>
            </section>

            <div class="set-save" data-state="clean">
                <p role="status"><span data-clean>{{ $t('No unsaved changes', 'مفيش تعديلات محتاجة حفظ') }}</span><span data-dirty hidden>{{ $t('You have changes that are not saved', 'في تعديلات لسه متحفظتش') }}</span></p>
                <button type="button" class="btn btn-secondary" data-undo hidden>{{ $t('Undo changes', 'الغي التعديلات') }}</button>
                <button type="submit" class="btn btn-primary">{{ $t('Save changes', 'احفظ التعديلات') }}</button>
            </div>
        </div>
    </form>
</div>
</div>
@stop

@push('js')
    <script src="{{ $css('site-parts.js') }}"></script>
@endpush
