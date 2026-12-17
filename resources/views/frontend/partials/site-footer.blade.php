<footer class="agency-footer" id="agency-footer">
    <div class="agency-footer__glow" aria-hidden="true"></div>
    <div class="agency-footer__lead">
        <div>
            <span class="agency-footer__eyebrow">{{ app()->getLocale() == 'ar' ? 'لنبني شيئًا يستحق أن يُرى' : 'Good things start with a conversation' }}</span>
            <h2>{{ app()->getLocale() == 'ar' ? 'فكرتك التالية تبدأ هنا.' : 'Let’s make your next move matter.' }}</h2>
        </div>
        <a class="agency-footer__contact magnetic-link" href="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}">
            {{ app()->getLocale() == 'ar' ? 'ابدأ مشروعك' : 'Start a project' }} <span aria-hidden="true">↗</span>
        </a>
    </div>

    <div class="agency-footer__grid">
        <section class="agency-footer__brand">
            <a href="{{ url('/') }}" class="agency-footer__logo"><img src="{{ isset($settings['icon_image']) ? asset( $settings['icon_image']) : '' }}" alt="Cord Digital"></a>
            <p class="show-en">Cord Digital is the way to <strong>Communicate Globalize.</strong><br><strong>Communicate</strong> (Feasibility Studies , Business Plans , Digital Marketing, Web Apps , Visuals , Music Production)<br><strong>Globalize</strong> (Outsourcing servcies , collborating wih ESMO company in Italy).</p>
            <p class="show-ar" dir="RTL">كورد ديجيتال هى بوابتين&nbsp;<strong>التواصل</strong>&nbsp;<strong>والعولمة</strong></p>
            <p class="show-ar" dir="RTL"><strong>&nbsp;التواصل</strong>&nbsp;(، درلسات الجدوى ، الخطط التسويقية ،&nbsp;التسويق الالكترونى ،&nbsp;&nbsp;برمجة المواقع وتطبيقات الهاتف ،&nbsp;الجرافيكس والتصوير ،&nbsp;الفيديو والملتيميديا ،&nbsp;تاليف موسيقي ).</p>
            <p class="show-ar" dir="RTL">&nbsp;<strong>العولمة</strong>&nbsp;( تقديم الخدمات التجارية وتسهيل فتح اسواق في الاتحاد الاوروبي بالتعاون مع شركة " &nbsp;ESMO &nbsp; " الايطالية، احدى شركاء الاتحاد الاوروبي )&nbsp;</p>
            <a class="agency-footer__text-link" href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? 'عن كورد ديجيتال' : 'More about Cord Digital' }} <span aria-hidden="true">↗</span></a>
            <div class="agency-footer__socials" aria-label="{{ app()->getLocale() == 'ar' ? 'تابعنا' : 'Follow Cord Digital' }}">
                <a rel="nofollow" target="_blank" href="{{ $settings['facebook'] ?? '-' }}" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['twitter'] ?? '-' }}" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['linkedin'] ?? '-' }}" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['instagram'] ?? '-' }}" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['youtube'] ?? '-' }}" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['pinterest'] ?? '-' }}" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['behance'] ?? '-' }}" aria-label="Behance"><i class="fab fa-behance"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $settings['tiktok'] ?? '-' }}" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </section>

        <nav class="agency-footer__nav" aria-label="{{ app()->getLocale() == 'ar' ? 'روابط مفيدة' : 'Useful links' }}">
            <h3>{{ app()->getLocale() == 'ar' ? 'اكتشف' : 'Explore' }}</h3>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'front.about_us.page.ar' : 'front.about_us.page') }}">{{ app()->getLocale() == 'ar' ? 'الشركة' : 'Company' }}</a>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'front.partner.page.ar' : 'front.partner.page') }}">{{ app()->getLocale() == 'ar' ? 'الإدارة' : 'Top Management' }}</a>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'front.news.index.ar' : 'front.news.index') }}">{{ app()->getLocale() == 'ar' ? 'أخبار كورد' : 'Our News' }}</a>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'case.study.ar' : 'case.study') }}">{{ app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case Studies' }}</a>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'careers.page.ar' : 'careers.page') }}">{{ app()->getLocale() == 'ar' ? 'وظائف' : 'Careers' }}</a>
            <a href="{{ route(app()->getLocale() == 'ar' ? 'front.contact.us.page.ar' : 'front.contact.us.page') }}">{{ app()->getLocale() == 'ar' ? 'اتصل بنا' : 'Contact' }}</a>
            <a target="_blank" rel="nofollow" href="https://art.corddigital.com/cord-art/public/">{{ app()->getLocale() == 'ar' ? 'أعمالنا الفنية' : 'Our Art' }} ↗</a>
            <a target="_blank" rel="nofollow" href="https://art.corddigital.com/cord-art/public/category/Composing-Soundtracks">{{ app()->getLocale() == 'ar' ? 'موسيقى حصرية' : 'Exclusive Music' }} ↗</a>
            <a target="_blank" rel="nofollow" href="https://cordiana-sys.com/"><img class="agency-footer__cordiana" src="{{ asset('assets/frontend/images/cordiana.png') }}" alt="Cordiana System"></a>
        </nav>

        <div class="agency-footer__offices">
            <section>
                <h3>{{ app()->getLocale() == 'ar' ? 'مصر' : 'Egypt studio' }}</h3>
                <p><span>{{ app()->getLocale() == 'ar' ? 'العنوان' : 'Address' }}</span><a rel="nofollow" target="_blank" href="https://www.google.com/maps/place/Cord+Digital+%7C+%D8%B4%D8%B1%D9%83%D8%A9+%D8%AA%D8%B3%D9%88%D9%8A%D9%82+%D8%A7%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A+%7C+%D9%88%D9%83%D8%A7%D9%84%D8%A9+%D8%A7%D8%B9%D9%84%D8%A7%D9%86%D9%8A%E2%80%AD/@30.0603,31.192102,15z/data=!4m6!3m5!1s0x145840c792ed5471:0x2fce18eb7e30c90b!8m2!3d30.0603!4d31.192102!16s%2Fg%2F11c3tpq9np?entry=ttu&g_ep=EgoyMDI0MDkxOC4xIKXMDSoASAFQAw%3D%3D">{{ $settings['address'][app()->getLocale()] ?? '-' }}</a></p>
                <a href="mailto:{{ $settings['email'] ?? '-' }}">{{ $settings['email'] ?? '-' }}</a>
                <a dir="ltr" href="tel:{{ $settings['phone'] ?? '' }}">{{ $settings['phone'] ?? '' }}</a>
                <a dir="ltr" href="tel:{{ $settings['land_line'] ?? '' }}">{{ $settings['land_line'] ?? '' }}</a>
            </section>
            <section>
                <h3>{{ app()->getLocale() == 'ar' ? 'الولايات المتحدة' : 'United States' }}</h3>
                <p><span>{{ app()->getLocale() == 'ar' ? 'العنوان' : 'Address' }}</span><a rel="nofollow" target="_blank" href="https://www.google.com/maps/place/Cord+Digital+US/@46.7699292,-130.1798503,3z/data=!4m6!3m5!1s0x8bc91092004c98c3:0x40f937c2fee093bb!8m2!3d46.423669!4d-129.9427086!16s%2Fg%2F11w9fj92n8?entry=ttu&g_ep=EgoyMDI0MDkxOC4xIKXMDSoASAFQAw%3D%3D">{{ $settings['address_usa'][app()->getLocale()] ?? '-' }}</a></p>
                <a href="mailto:{{ $settings['email_usa'] ?? '' }}">{{ $settings['email_usa'] ?? '' }}</a>
                <a dir="ltr" href="tel:{{ $settings['phone_usa'] ?? '' }}">{{ $settings['phone_usa'] ?? '' }}</a>
            </section>
        </div>
    </div>

    <div class="agency-footer__trust" aria-label="{{ app()->getLocale() == 'ar' ? 'شركاء معتمدون' : 'Trusted partners' }}">
        <img src="{{ isset($settings['google_image']) ? asset( $settings['google_image']) : '' }}" alt="Google Partner" loading="lazy">
        <img src="{{ isset($settings['facebook_partner']) ? asset( $settings['facebook_partner']) : '' }}" alt="Facebook Partner" loading="lazy">
        <img src="{{ isset($settings['united_nation']) ? asset( $settings['united_nation']) : '' }}" alt="United Nations" loading="lazy">
        <img src="{{ isset($settings['women_image']) ? asset( $settings['women_image']) : '' }}" alt="Women owned business" loading="lazy">
    </div>

    <div class="agency-footer__newsletter">
        <div><span>{{ app()->getLocale() == 'ar' ? 'رسائل خفيفة، أفكار كبيرة' : 'Notes from the studio' }}</span><strong>{{ app()->getLocale() == 'ar' ? 'اشترك في نشرتنا' : 'Get the Cord newsletter' }}</strong></div>
        <form action="{{ route('front.leads.store') }}" method="post" id="footer-newsletter" class="agency-footer__form">
            @csrf
            <label class="visually-hidden" for="footer-email">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email address' }}</label>
            <input type="email" name="email" id="footer-email" aria-describedby="emailHelp" placeholder="@lang('system.email')" required>
            <button class="show-en" type="submit" name="subscribe" value="NewsLetter">Subscribe <span aria-hidden="true">↗</span></button>
            <button class="show-ar" type="submit" name="subscribe" value="تابعنا">تابعنا <span aria-hidden="true">↗</span></button>
            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
        </form>
    </div>

    <div class="agency-footer__bottom">
        <span>{{ app()->getLocale() == 'ar' ? 'جميع الحقوق محفوظة © ' : 'All Rights Reserved © ' }}Cord Digital</span>
        <span>{{ app()->getLocale() == 'ar' ? 'من القاهرة، للعالم' : 'Made in Cairo. Connected everywhere.' }}</span>
        <a href="#home-version-1" aria-label="Back to top">↑</a>
    </div>
</footer>
