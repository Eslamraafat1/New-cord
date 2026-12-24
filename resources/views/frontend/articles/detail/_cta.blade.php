<section class="pd-cta" id="contact" aria-labelledby="pd-cta-title">
    <div class="pd-cta__orbit" aria-hidden="true"><i></i><i></i></div>
    <div class="pd-shell pd-cta__grid">
        <div class="pd-cta__intro">
            <span class="pd-kicker">{{ $ar ? 'ابدأ مشروعك' : 'Start a project' }}</span>
            <h2 id="pd-cta-title" class="pd-cta__title">
                {{ $ar ? 'لديك مشروع مثل' : 'Have a project like' }} <em>{{ $brand }}</em>{{ $ar ? '؟' : '?' }}
            </h2>
            <p class="pd-cta__text">{{ $ar ? 'أخبرنا بما تعمل عليه وسيتواصل معك فريقنا.' : 'Tell us what you are building and our team will get back to you.' }}</p>
            @php
                // Contact details come from the dashboard settings (as in the footer and the Contact page),
                // in the page language; the previous fixed values remain only as a fallback.
                $ctaLoc = $ar ? 'ar' : 'en';
                $ctaOffices = array_values(array_filter([
                    $settings['address'][$ctaLoc] ?? ($ar ? '١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر' : '19 El-Gihad Street, Al Agouzah, Beside Lebanon Square, Giza Governorate, Egypt'),
                    $settings['address_usa'][$ctaLoc] ?? ($settings['address_usa']['en'] ?? 'Queens Blvd, Forest Hills NY 11375, United States'),
                ]));
                $ctaEmail = $settings['email'] ?? 'info@corddigital.com';
                $ctaPhone = $settings['phone'] ?? '+201022088753';
            @endphp
            <ul class="pd-cta__info">
                <li>
                    <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                    <span>{{ $ar ? 'العنوان' : 'Address' }}</span>
                    @foreach($ctaOffices as $ctaOffice)
                        <p>{{ $ctaOffice }}</p>
                    @endforeach
                </li>
                <li>
                    <i class="fas fa-mail-bulk" aria-hidden="true"></i>
                    <span>{{ $ar ? 'البريد الالكتروني' : 'Email' }}</span>
                    <a href="mailto:{{ $ctaEmail }}" dir="ltr">{{ $ctaEmail }}</a>
                </li>
                <li>
                    <i class="fas fa-phone-volume" aria-hidden="true"></i>
                    <span>{{ $ar ? 'الهاتف' : 'Phone' }}</span>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $ctaPhone) }}" dir="ltr">{{ $ctaPhone }}</a>
                </li>
            </ul>
        </div>

        <form method="POST" action="{{ route($ar ? 'front.contact.us.store.ar' : 'front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="pd-form" data-pd-rv>
            @csrf
            <div class="messages"></div>

            <label class="pd-form__field pd-form__field--half">
                <span class="pd-sr">{{ $ar ? 'الاسم' : 'Name' }}</span>
                <input type="text" name="name" id="name_field" value="{{ old('name') }}" placeholder="{{ $ar ? 'الاسم' : 'Name' }}" autocomplete="name">
                <span class="help-block with-errors"></span>
            </label>

            <label class="pd-form__field pd-form__field--half">
                <span class="pd-sr">{{ $ar ? 'البريد الالكتروني' : 'Email' }}</span>
                <input type="email" name="email" id="email_field" value="{{ old('email') }}" placeholder="{{ $ar ? 'البريد الإلكتروني' : 'Email' }}" autocomplete="email">
                <span class="help-block with-errors"></span>
            </label>

            <label class="pd-form__field">
                <span class="pd-sr">{{ $ar ? 'الهاتف' : 'Phone' }}</span>
                <input type="text" name="phone" id="phone_field" value="{{ old('phone') }}" placeholder="{{ $ar ? 'الهاتف' : 'Phone' }}" list="browsers" autocomplete="tel" dir="ltr">
                <datalist id="browsers">
                    <option value="+20">{{ $ar ? 'مصر' : 'Egypt' }}</option>
                    <option value="+966">{{ $ar ? 'السعودية' : 'Saudi Arabia' }}</option>
                </datalist>
                <span class="help-block with-errors"></span>
            </label>

            <label class="pd-form__field">
                <span class="pd-sr">{{ $ar ? 'الموضوع' : 'Subject' }}</span>
                <input type="text" name="subject" id="subject_field" value="{{ old('subject') }}" placeholder="{{ $ar ? 'الموضوع' : 'Subject' }}">
            </label>

            <label class="pd-form__field">
                <span class="pd-sr">{{ $ar ? 'الرسالة' : 'Message' }}</span>
                <textarea name="message" rows="4" placeholder="{{ $ar ? 'احكِ لنا عن مشروعك' : 'Tell us about your project' }}">{{ old('message') }}</textarea>
                <span class="help-block with-errors"></span>
            </label>

            <button class="pd-form__send" type="submit">
                <span>{{ $ar ? 'ارسل' : 'Send' }}</span>
                <i aria-hidden="true">{{ $ar ? '←' : '→' }}</i>
            </button>
        </form>
    </div>
</section>
