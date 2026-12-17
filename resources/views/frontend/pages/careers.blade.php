@extends('frontend.layouts.master')

@section('title', 'وظائف')
@section('canonical')
    @include('frontend.partials.canonical', ['override' => isset($pageSetting) ? (app()->getLocale() == 'ar' ? $pageSetting->canonical_url_ar : $pageSetting->canonical_url_en) : null])
@stop

@push('styles')
<style>
    #subject_field { color: #6c757d; }
    #subject_field.selected { color: #111121; }
</style>
@endpush

@section('content')
<main class="careers-page">
    <section class="careers-hero">
        <div class="careers-hero__orbit" aria-hidden="true"></div>
        <span class="careers-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'انضم إلى كورد ديجيتال' : 'CAREERS AT CORD DIGITAL' }}</span>
        <h1>{{ app()->getLocale() == 'ar' ? 'مساحة لطموحك. أثر يتجاوز الحدود.' : 'Bring your ambition. Make work that travels.' }}</h1>
        <p>{{ app()->getLocale() == 'ar' ? 'نبحث عن عقول فضولية وأشخاص يحبون صناعة الفرق. شاركنا خبرتك والفرصة التي تناسبك.' : 'We look for curious minds and people who care about making a difference. Tell us where you want to make an impact.' }}</p>
        <span class="careers-hero__index" aria-hidden="true">CD / PEOPLE</span>
    </section>

<section class="contact-1 animatedBackground careers-form-section" data-bg-img="images/animated-bg.png">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-7">
                <div class="contact-main visibility-0">
                <form method="POST" action="{{ route('front.contact.us.store') }}" accept-charset="UTF-8" id="contact-form" name="contact" class="row" enctype="multipart/form-data">
                @csrf   
                
                    <div class="messages"></div>
                    <div class="form-group col-md-6">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        id="name_field"
                        aria-describedby="emailHelp"
                        value="{{ old('name') }}"
                        placeholder="@lang('system.name') :"
                    />
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-6">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        id="email_field"
                        aria-describedby="emailHelp"
                        placeholder="@lang('system.email') :"
                        value="{{ old('email') }}"
                    /><div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-12">
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        id="phone_field"
                        aria-describedby="phoneHelp"
                        placeholder="@lang('system.phone')  :"
                        value="{{ old('phone') }}"
                        list="browsers"
                    />
                        <datalist id="browsers">         
              <option value="+20" > Egypt
                     <option value="+966">Saudi Arabia
                        <option value="+213">Algeria
                            <option value="+244">Angola
                                <option value="+54">Argentina
                                    <option value="+61">Australia
                                        <option value="+43">Democratic Republic of the Congo
                                            <option value="+973">Bahrain
                                                <option value="+880">Bangladesh
                                                    <option value="+32">Belgium
                                                        <option value="+55">Brazil
                                                            <option value="+1">Canada
                                                                <option value="+86">China
                                                                    <option value="+57">Colombia
                                                                        <option value="+506">Costa Rica
                                                                            <option value="+53">Cuba
                                                                                <option value="+45">Denmark
                                                                                    <option value="+358">Finland
                                                                                        <option value="+33">France
                                                                                            <option value="+49">Germany
                                                                                                <option value="+224">Guinea
                                                                                                    <option value="+852">Hong Kong
                                                                                                        <option value="+91">India
                                                                                                            <option value="+62">Indonesia
                                                                                                                <option value="+39">Italy
                                                                                                                    <option value="+81">Japan
                                                                                                                        <option value="+962">Jordan
                                                                                                                            <option value="+965">Kuwait
                                                                                                                                <option value="+961">Lebanon
                                                                                                                                    <option value="+218">Libya
                                                                                                                                        <option value="+52">Mexico
                                                                                                                                            <option value="+212">Morocco
                                                                                                                                                <option value="+64">New Zealand	
                                                                                                                                                    <option value="+227">Niger	
                                                                                                                                                        <option value="+850">North Korea	
                                                                                                                                                            <option value="+968">Oman	
                                                                                                                                                                <option value="+970">Palestine	
                                                                                                                                                                    <option value="+51">Peru	
                                                                                                                                                                        <option value="+63">Philippines	
                                                                                                                                                                            <option value="+48">Poland	
                                                                                                                                                                                <option value="+351">Portugal	
                                                                                                                                                                                    <option value="+974">Qatar	
                                                                                                                                                                                        <option value="+40">Romania	
                                                                                                                                                                                            <option value="+7">Russia	
                                                                                                                                                                                                <option value="+65">Singapore	
                                                                                                                                                                                                    <option value="+34">Spain	
                                                                                                                                                                                                        <option value="+249">Sudan	
                                                                                                                                                                                                            <option value="+46">Sweden	
                                                                                                                                                                                                                <option value="+963">Syria	
                                                                                                                                                                                                                    <option value="+886">Taiwan	
                                                                                                                                                                                                                        <option value="+216">Tunisia	
                                                                                                                                                                                                                            <option value="+971">United Arab Emirates	
                                                                                                                                                                                                                                <option value="+84">Vietnam	
                                                                                                                                                                                                                                    <option value="+260">Zambia	
                                                                                                                                                                                                                                        <option value="+380">Ukraine	
                                                                                                                                                                                                                                            <option value="+992">Tajikistan	
                                                                                                                                                                                                                                                <option value="+221">Senegal	
                                                                                                                                                                                                                                                    <option value="+56">Chile	
                                                                                                                                                                                                                                                        <option value="+503">El Salvador	
                        </datalist>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-12">
                    <select
                        name="subject"
                        class="form-control"
                        id="subject_field"
                    >
                        <option value="" disabled selected>{{ app()->getLocale() == 'ar' ? 'اختر النوع' : 'Select Type' }}</option>
                        <option value="موظف" {{ old('subject') == 'موظف' ? 'selected' : '' }}>{{ app()->getLocale() == 'ar' ? 'موظف' : 'Employee' }}</option>
                        <option value="تدريب" {{ old('subject') == 'تدريب' ? 'selected' : '' }}>{{ app()->getLocale() == 'ar' ? 'تدريب' : 'Internship' }}</option>
                    </select>
                    <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-12">
                    <input
                        type="text"
                        name="position"
                        class="form-control"
                        id="position_field"
                        aria-describedby="positionHelp"
                        placeholder="{{ app()->getLocale() == 'ar' ? 'الوظيفة المطلوبة :' : 'Desired Position :' }}"
                        value="{{ old('position') }}"
                    />
                    <div class="help-block with-errors"></div>
                 </div>
                    <div class="form-group col-md-12">
                    <textarea class="form-control"
                              placeholder="@lang('system.message') :"
                              rows="3"
                              name="message">{{ old('message') }}</textarea><div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group col-md-12">
        <label for="resume_field">Upload your resume:</label>
        <input
            type="file"
            name="resume"
            class="form-control"
            id="resume_field"
            aria-describedby="resumeHelp"
            
        />
        <div class="help-block with-errors"></div>
    </div>
                    <div class="col-md-12">
                        <button class="btn btn-theme btn-radius"><span>@lang('system.send')</span></button>
                    </div>
                    
                    </form>
                </div>
        
            </div>
            <div class="col-lg-5 col-md-5 ml-auto sm-mt-5">
                <ul class="contact-info list-unstyled visibility-0">
                    <li class="mb-4"><i class="fas fa-map-marked-alt"></i><span>@lang('system.address')</span>
                        <!--<p>١٩ شارع الجهاد ، حي العجوزة ، بجوار ميدان لبنان ، محافظة الجيزة، مصر</p>-->
                        <p>  {{ $settings['address'][app()->getLocale()] ?? '-' }} </p>
                        <br>
                            <!--<p> Queens Blvd, Forest Hills NY 11375, United States  </p>-->
                            <p> {{ $settings['address_usa'][app()->getLocale()] ?? '-' }}</p>
                    </li>
                    <li class="mb-4"><i class="fas fa-mail-bulk"></i><span>@lang('system.email')
                    
                    
                    
                    </span><a href="mailto:info@corddigital.com">info@corddigital.com</a> </li>
                    <li class="mb-4" style="direction: initial;"><i class="fas fa-phone-volume" style="direction: rtl;"></i><span>@lang('system.phone')</span><a href="tel:+201022088753">+201022088753</a> </li>
                </ul>
            </div>
        </div>
    </div>
</section>	
</main>
@endsection
@push('js')
  <script src="https://unpkg.com/scrollreveal"></script>
<script>
    ScrollReveal().reveal('.soma ', { origin: 'bottom' , delay: 500  });

    var selectField = document.getElementById('subject_field');
    if (selectField) {
        selectField.addEventListener('change', function() {
            if (this.value) {
                this.classList.add('selected');
            } else {
                this.classList.remove('selected');
            }
        });
    }
</script>
@endpush
