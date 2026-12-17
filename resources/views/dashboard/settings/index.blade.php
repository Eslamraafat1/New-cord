@extends('dashboard.layouts.master')

@section('title', 'Main setting')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/custom/dropify/dist/css/dropify.min.css') }}">
@endpush

@section('content')
    <div class="main-content">
        <div class="content-wrapper">
            <!-- Basic form layout section start -->
            <section id="basic-form-layouts">

                <!-- BEGIN :: include page content header -->
                @include('dashboard.components.pages.content-header', ['title' => 'Main Setting'])
                <!-- END :: include page content header -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.failed-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert error section -->
                                @include('dashboard.components.alert.warning-alert')
                                <!-- END :: include alert error section -->

                                <!-- BEGIN :: include alert success section -->
                                @include('dashboard.components.alert.success-alert')
                                <!-- END :: include alert success section -->
                            </div>

                            <div class="card-content">
                                <div class="px-3">
                                    <form class="form" method="post" action="{{ route('settings.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <ul class="settings-tabs" id="settingsTabs">
                                        <li><button type="button" class="active" data-target="general"><i class="fa fa-sliders"></i> General</button></li>
                                        <li><button type="button" data-target="social"><i class="fa fa-share-alt"></i> Social Media</button></li>
                                        <li><button type="button" data-target="about"><i class="fa fa-building-o"></i> About Us</button></li>
                                        <li><button type="button" data-target="counters"><i class="fa fa-sort-numeric-asc"></i> Counters</button></li>
                                        <li><button type="button" data-target="images"><i class="fa fa-picture-o"></i> Images</button></li>
                                        <li><button type="button" data-target="seo"><i class="fa fa-search"></i> SEO &amp; Meta</button></li>
                                        <li><button type="button" data-target="privacy"><i class="fa fa-lock"></i> Privacy Policy</button></li>
                                    </ul>

                                    <!-- BEGIN :: include admin details section -->
                                        <div class="form-body">
                                        <div class="settings-tabs-content"><div class="tab-pane active" data-pane="general">
                                            <h4 class="form-section" style="color:#2c5aa5">
                                                <i class="fa fa-sliders"></i>
                                                Main setting :
                                            </h4>

                                           <!-- Site Name -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Site Name (EN)</label>
                                                <input type="text" name="website_name[en]" value="{{ $setting['website_name']['en'] ?? '' }}" class="form-control" placeholder="Site Name (EN)" />
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Site Name (AR)</label>
                                                <input type="text" name="website_name[ar]" value="{{ $setting['website_name']['ar'] ?? '' }}" class="form-control" placeholder="Site Name (AR)" />
                                            </div>
                                        </div>
                                    </div>
                                    
                             

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Email</label>

                                                        <input type="text"
                                                               name="email"
                                                               value="{{ $setting['email'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Email" />
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="control-label">Email USA</label>

                                                        <input type="text"
                                                               name="email_usa"
                                                               value="{{ $setting['email_usa'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Email usa" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">

                                                        <label class="control-label">Phone</label>

                                                        <input type="text"
                                                               name="phone"
                                                               value="{{ $setting['phone'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Phone" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">

                                                        <label class="control-label">Land Line</label>

                                                        <input type="text"
                                                               name="land_line"
                                                               value="{{ $setting['land_line'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="land line" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">

                                                        <label class="control-label">Phone in USA</label>

                                                        <input type="text"
                                                               name="phone_usa"
                                                               value="{{ $setting['phone_usa'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Phone USA" />
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">

                                                        <label class="control-label">Whatsapp</label>

                                                        <input type="text"
                                                               name="whatsapp"
                                                               value="{{ $setting['whatsapp'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Whatsapp" />
                                                    </div>
                                                </div>

                                               <!-- Address in Egypt -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">Address in Egypt</label>
                                            <input type="text" name="address[en]" value="{{ $setting['address']['en'] ?? '' }}" class="form-control" placeholder="Address in Egypt (EN)" />
                                            <input type="text" name="address[ar]" value="{{ $setting['address']['ar'] ?? '' }}" class="form-control mt-1" placeholder="Address in Egypt (AR)" />
                                        </div>
                                    </div>

                                    <!-- Address in USA -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">Address in USA</label>
                                            <input type="text" name="address_usa[en]" value="{{ $setting['address_usa']['en'] ?? '' }}" class="form-control" placeholder="Address in USA (EN)" />
                                            <input type="text" name="address_usa[ar]" value="{{ $setting['address_usa']['ar'] ?? '' }}" class="form-control mt-1" placeholder="Address in USA (AR)" />
                                        </div>
                                    </div>
                                        </div><div class="tab-pane" data-pane="social">
                                            <hr>

                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">Social Media :</h3>
                                            <hr>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-facebook"></i>
                                                            Facebook
                                                        </label>

                                                        <input type="text"
                                                               name="facebook"
                                                               value="{{ $setting['facebook'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Facebook" />
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-instagram"></i>
                                                            Instagram
                                                        </label>

                                                        <input type="text"
                                                               name="instagram"
                                                               value="{{ $setting['instagram'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Instagram" />
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-twitter"></i>
                                                            Twitter
                                                        </label>

                                                        <input type="text"
                                                               name="twitter"
                                                               value="{{ $setting['twitter'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="Twitter" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-linkedin"></i>
                                                            linkedin
                                                        </label>

                                                        <input type="text"
                                                               name="linkedin"
                                                               value="{{ $setting['linkedin'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="linkedin" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-youtube"></i>
                                                            Youtube
                                                        </label>

                                                        <input type="text"
                                                               name="youtube"
                                                               value="{{ $setting['youtube'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="youtube" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-pinterest"></i>
                                                            pinterest
                                                        </label>

                                                        <input type="text"
                                                               name="pinterest"
                                                               value="{{ $setting['pinterest'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="pinterest" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-behance"></i>
                                                            Behance
                                                        </label>

                                                        <input type="text"
                                                               name="behance"
                                                               value="{{ $setting['behance'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="behance" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">
                                                            <i class="fa fa-tiktok"></i>
                                                            Tiktok
                                                        </label>

                                                        <input type="text"
                                                               name="tiktok"
                                                               value="{{ $setting['tiktok'] ?? '' }}"
                                                               class="form-control"
                                                               placeholder="tiktok" />
                                                    </div>
                                                </div>
                                            </div>

                                        </div><div class="tab-pane" data-pane="about">
                                            <hr>

                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">About US :</h3>
                                            <hr>

                                            <!-- Why Section 1 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Why Section 1 (EN)</label>
                                                <textarea rows="4" name="why_one[en]" class="form-control" placeholder="Why One (EN)">{{ $setting['why_one']['en'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Why Section 1 (AR)</label>
                                                <textarea rows="4" name="why_one[ar]" class="form-control" placeholder="Why One (AR)">{{ $setting['why_one']['ar'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Why Section 2 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Why Section 2 (EN)</label>
                                                <textarea rows="4" name="why_two[en]" class="form-control" placeholder="Why Two (EN)">{{ $setting['why_two']['en'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Why Section 2 (AR)</label>
                                                <textarea rows="4" name="why_two[ar]" class="form-control" placeholder="Why Two (AR)">{{ $setting['why_two']['ar'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>


                                       <div class="row">         <!-- About Us Footer -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">About Us: Footer (EN)</label>
                                            <textarea rows="4" name="about_us_footer[en]" class="form-control" placeholder="About Us Footer (EN)">{{ $setting['about_us_footer']['en'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">About Us: Footer (AR)</label>
                                            <textarea rows="4" name="about_us_footer[ar]" class="form-control" placeholder="About Us Footer (AR)">{{ $setting['about_us_footer']['ar'] ?? '' }}</textarea>
                                        </div>
                                    </div>
</div>
                                    <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                    <label for="contact_us_map">Contact Us Map URL</label>
                                                    <input
                                                        type="text"
                                                        name="contact_us_map"
                                                        class="form-control"
                                                        id="contact_us_map"
                                                        value="{{ $setting['contact_us_map'] ?? '' }}"
                                                        placeholder="Enter Google Maps embed URL">
                                                    
                                                    @error('contact_us_map')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-12">

                                                <div class="row"> 
    <div class="form-group col-md-6">
        <label class="control-label">OverView About 1 (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView1[en]"
                  class="form-control rich-editor"
                  placeholder="OverView (EN)">{{ $setting['OverView1']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-6">
        <label class="control-label">OverView About 1 (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView1[ar]"
                  class="form-control rich-editor"
                  placeholder="OverView (AR)">{{ $setting['OverView1']['ar'] ?? '' }}</textarea>
    </div>
</div>
                                                <div class="row">
  <div class="form-group col-md-6">
        <label class="control-label">OverView About 2 (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView2[en]"
                  class="form-control rich-editor"
                  placeholder="OverView (EN)">{{ $setting['OverView2']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-6">
        <label class="control-label">OverView About 2 (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView2[ar]"
                  class="form-control rich-editor"
                  placeholder="OverView (AR)">{{ $setting['OverView2']['ar'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-6">
        <label class="control-label">OverView About 3 (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView3[en]"
                  class="form-control rich-editor"
                  placeholder="OverView (EN)">{{ $setting['OverView3']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-6">
        <label class="control-label">OverView About 3 (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="OverView3[ar]"
                  class="form-control rich-editor"
                  placeholder="OverView (AR)">{{ $setting['OverView3']['ar'] ?? '' }}</textarea>
    </div>
                                                </div>
</div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="we-beileve-en">We Believe (EN):</label>
            <textarea rows="2" name="we-beileve[en]" class="form-control rich-editor" id="we-beileve-en" placeholder="We Believe">{{ $setting['we-beileve']['en'] ?? '' }}</textarea>
            @error('we-beileve.en')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="we-beileve-ar">We Believe (AR):</label>
            <textarea rows="2" name="we-beileve[ar]" class="form-control rich-editor" id="we-beileve-ar" placeholder="We Believe">{{ $setting['we-beileve']['ar'] ?? '' }}</textarea>
            @error('we-beileve.ar')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>


@include('dashboard.settings.partials.items-repeater', ['key' => 'vision', 'title' => 'Vision', 'icon' => 'fa-eye', 'legacy' => ['vision1', 'vision2']])
@include('dashboard.settings.partials.items-repeater', ['key' => 'mission', 'title' => 'Mission', 'icon' => 'fa-bullseye', 'legacy' => ['mission1', 'mission2']])
<div class="row">
@for ($i = 1; $i <= 11; $i++)
    <div class="col-md-6">
        <div class="form-group">
            <label for="about-text-{{ $i }}-en">Main About Text {{ $i }} (EN):</label>
            <textarea type="text"
                      rows="1"
                      name="about-text-{{ $i }}[en]"
                      class="form-control rich-editor"
                      placeholder="Main About Text {{ $i }} (EN)">{{ $setting["about-text-$i"]['en'] ?? '' }}</textarea>
            @error("about-text-{{ $i }}.en")
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="about-text-{{ $i }}-ar">Main About Text {{ $i }} (AR):</label>
            <textarea type="text"
                      rows="1"
                      name="about-text-{{ $i }}[ar]"
                      class="form-control rich-editor"
                      placeholder="Main About Text {{ $i }} (AR)">{{ $setting["about-text-$i"]['ar'] ?? '' }}</textarea>
            @error("about-text-{{ $i }}.ar")
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    @if ($i % 6 == 0 && $i != 11)
        </div><div class="row">
    @endif
@endfor
</div>




                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body @error('about_image') has-danger @enderror">
                                                            <h4 class="card-title">About Image</h4>

                                                            <input type="file"
                                                                   name="images[about_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['about_image']) ? asset($setting['about_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('about_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                        
                                                    </div>
                                                                                               </div>

                                            </div>
                                        </div><div class="tab-pane" data-pane="counters">
                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">Counters :</h3>
                                            <hr>

                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">clients counter : </label>

                                                        <textarea type="text"
                                                                  rows="1"
                                                                  name="counter_one"
                                                                  class="form-control"
                                                                  placeholder="counter one">{!! $setting['counter_one'] ?? ''  !!}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">work history counter : </label>

                                                        <textarea type="text"
                                                                  rows="1"
                                                                  name="counter_two"
                                                                  class="form-control"
                                                                  placeholder="counter two">{!! $setting['counter_two'] ?? ''  !!}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Branches counter : </label>

                                                        <textarea type="text"
                                                                  rows="1"
                                                                  name="counter_three"
                                                                  class="form-control"
                                                                  placeholder="counter three">{!! $setting['counter_three'] ?? ''  !!}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label"> Coffe counter  : </label>

                                                        <textarea type="text"
                                                                  rows="1"
                                                                  name="counter_four"
                                                                  class="form-control"
                                                                  placeholder="counter four">{!! $setting['counter_four'] ?? ''  !!}</textarea>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                        </div><div class="tab-pane" data-pane="images">
                                            <hr>

                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">Images :</h3>
                                            <hr>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body @error('logo_image') has-danger @enderror">
                                                            <h4 class="card-title">Logo Image</h4>

                                                            <input type="file"
                                                                   name="images[logo_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['logo_image']) ? asset($setting['logo_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('logo_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body @error('icon_image') has-danger @enderror">
                                                            <h4 class="card-title">Footer Logo Image</h4>

                                                            <input type="file"
                                                                   name="images[icon_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['icon_image']) ? asset($setting['icon_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('icon_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body @error('fav_image') has-danger @enderror">
                                                            <h4 class="card-title">favicon image</h4>

                                                            <input type="file"
                                                                   name="images[fav_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['fav_image']) ? asset($setting['fav_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('fav_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body @error('facebook_partner') has-danger @enderror">
                                                            <h4 class="card-title">facebook partner Image</h4>

                                                            <input type="file"
                                                                   name="images[facebook_partner]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['facebook_partner']) ? asset($setting['facebook_partner']) : '' }}"
                                                                   class="dropify" />

                                                            @error('facebook_partner')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body @error('united_nation') has-danger @enderror">
                                                            <h4 class="card-title">United Nations Image</h4>

                                                            <input type="file"
                                                                   name="images[united_nation]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['united_nation']) ? asset($setting['united_nation']) : '' }}"
                                                                   class="dropify" />

                                                            @error('united_nation')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body @error('google_image') has-danger @enderror">
                                                            <h4 class="card-title">google Image</h4>

                                                            <input type="file"
                                                                   name="images[google_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['google_image']) ? asset($setting['google_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('google_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body @error('women_image') has-danger @enderror">
                                                            <h4 class="card-title">women  Image</h4>

                                                            <input type="file"
                                                                   name="images[women_image]"
                                                                   id="input-file-now-custom-1"
                                                                   data-default-file="{{ isset($setting['women_image']) ? asset($setting['women_image']) : '' }}"
                                                                   class="dropify" />

                                                            @error('women_image')
                                                                <small class="form-control-feedback"> {{ $message }} </small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                        </div></div>
                                        </div>
                                        <!-- END :: include admin details section -->
                                        
                                        <div class="settings-tabs-content"><div class="tab-pane" data-pane="seo">
                                         <hr>

                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">Meta Ttiles & Meta Description :</h3>
                                            <hr>
   <!--Home meta title and desc keywords-->
   <div class="" style="background-color: #b5b4b24f; padding: 40px;">
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Home Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="meta_en[en]"
                  class="form-control"
                  placeholder="meta_en (EN)">{{ $setting['meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Home Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="meta_ar[ar]"
                  class="form-control"
                  placeholder="meta_ar (AR)">{{ $setting['meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Home Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="meta_desc_en[en]"
                  class="form-control"
                  placeholder="meta_desc_en (EN)">{{ $setting['meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Home Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="meta_desc_ar (AR)">{{ $setting['meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    
                                     <div class="form-group col-md-3">
        <label class="control-label">Home key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="key_en[en]"
                  class="form-control"
                  placeholder="key_en (EN)">{{ $setting['key_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Home key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="key_ar[ar]"
                  class="form-control"
                  placeholder="key_ar (AR)">{{ $setting['key_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
    
  
                                        </div>
                                <!--Home meta title and desc-->

                                <!--About meta title and desc-->
                                
                                 <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">About Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="about_meta_en[en]"
                  class="form-control"
                  placeholder="about_meta_en (EN)">{{ $setting['about_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">About Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="about_meta_ar[ar]"
                  class="form-control"
                  placeholder="about_meta_ar (AR)">{{ $setting['about_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">About Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="about_meta_desc_en[en]"
                  class="form-control"
                  placeholder="meta_desc_en (EN)">{{ $setting['about_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">About Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="about_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="about_meta_desc_ar (AR)">{{ $setting['about_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    
                                        <div class="form-group col-md-3">
        <label class="control-label">About key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="Aboutkey_en[en]"
                  class="form-control"
                  placeholder="Aboutkey_en (EN)">{{ $setting['Aboutkey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">About key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="Aboutkey_ar[ar]"
                  class="form-control"
                  placeholder="About key_ar (AR)">{{ $setting['Aboutkey_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>          
                                <!--About meta title and desc-->

                                <!--our-team meta title and desc-->
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our Team Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_team_meta_en[en]"
                  class="form-control"
                  placeholder="our_team_meta_en (EN)">{{ $setting['our_team_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our Team Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_team_meta_ar[ar]"
                  class="form-control"
                  placeholder="our_team_meta_ar (AR)">{{ $setting['our_team_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our Team Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_team_meta_desc_en[en]"
                  class="form-control"
                  placeholder="our_team_meta_desc_en (EN)">{{ $setting['our_team_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our Team Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_team_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="our_team_meta_desc_ar (AR)">{{ $setting['our_team_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
                                   
         <div class="form-group col-md-3">
        <label class="control-label">Team key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="Teamkey_en[en]"
                  class="form-control"
                  placeholder="Team key_en (EN)">{{ $setting['Teamkey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Team key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="Teamkey_ar[ar]"
                  class="form-control"
                  placeholder="Team key_ar (AR)">{{ $setting['Teamkey_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                <!--our-team meta title and desc-->

                                <!--clients meta title and desc-->
                                
                                
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our clients Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_clients_meta_en[en]"
                  class="form-control"
                  placeholder="our_clients_meta_en (EN)">{{ $setting['our_clients_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our clients Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_clients_meta_ar[ar]"
                  class="form-control"
                  placeholder="our_clients_meta_ar (AR)">{{ $setting['our_clients_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our clients Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_clients_meta_desc_en[en]"
                  class="form-control"
                  placeholder="our_clients_meta_desc_en (EN)">{{ $setting['our_clients_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our clients Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_clients_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="our_clients_meta_desc_ar (AR)">{{ $setting['our_clients_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    
     <div class="form-group col-md-3">
        <label class="control-label">clients key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="clientskey_en[en]"
                  class="form-control"
                  placeholder="clients key_en (EN)">{{ $setting['clientskey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">clients key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="clientskey_ar[ar]"
                  class="form-control"
                  placeholder="clients key_ar (AR)">{{ $setting['clientskey_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                <!--clients meta title and desc-->



                                <!--methodology meta title and desc-->
                                
                                
                                       <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">methodology Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_methodology_meta_en[en]"
                  class="form-control"
                  placeholder="our_methodology_meta_en (EN)">{{ $setting['our_methodology_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">methodology Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_methodology_meta_ar[ar]"
                  class="form-control"
                  placeholder="our_methodology_meta_ar (AR)">{{ $setting['our_methodology_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">methodology Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_methodology_meta_desc_en[en]"
                  class="form-control"
                  placeholder="our_methodology_meta_desc_en (EN)">{{ $setting['our_methodology_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">methodology Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_methodology_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="our_methodology_meta_desc_ar (AR)">{{ $setting['our_methodology_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">methodology key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="methodologykey_en[en]"
                  class="form-control"
                  placeholder="methodology key_en (EN)">{{ $setting['methodologykey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">methodology key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="methodologykey_ar[ar]"
                  class="form-control"
                  placeholder="methodology key_ar (AR)">{{ $setting['methodologykey_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                  <div>              
                                        </div>
                                <!--methodology meta title and desc-->

 <!--news meta title and desc-->
                                
                                
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our news Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_news_meta_en[en]"
                  class="form-control"
                  placeholder="our_news_meta_en (EN)">{{ $setting['our_news_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our news Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_news_meta_ar[ar]"
                  class="form-control"
                  placeholder="our_news_meta_ar (AR)">{{ $setting['our_news_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our news Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_news_meta_desc_en[en]"
                  class="form-control"
                  placeholder="our_news_meta_desc_en (EN)">{{ $setting['our_news_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our news Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_news_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="our_news_meta_desc_ar (AR)">{{ $setting['our_news_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    
     <div class="form-group col-md-3">
        <label class="control-label">news key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="newskey_en[en]"
                  class="form-control"
                  placeholder="news key_en (EN)">{{ $setting['newskey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">news key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="newskey_ar[ar]"
                  class="form-control"
                  placeholder="news key_ar (AR)">{{ $setting['newskey_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                <!--news meta title and desc-->
                                
                                
                                 <!--marketing news meta title and desc-->
                                
                                
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our marketing news Meta title (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_mrnews_meta_en[en]"
                  class="form-control"
                  placeholder="our_mrnews_meta_en (EN)">{{ $setting['our_mrnews_meta_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our mrnews Meta title (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_mrnews_meta_ar[ar]"
                  class="form-control"
                  placeholder="our_mrnews_meta_ar (AR)">{{ $setting['our_mrnews_meta_ar']['ar'] ?? '' }}</textarea>
    </div>
    </div>
                                      <div class="row">
                                    <div class="form-group col-md-3">
        <label class="control-label">Our mrnews Meta description (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="our_mrnews_meta_desc_en[en]"
                  class="form-control"
                  placeholder="our_mrnews_meta_desc_en (EN)">{{ $setting['our_mrnews_meta_desc_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">Our mrnews Meta description (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="our_mrnews_meta_desc_ar[ar]"
                  class="form-control"
                  placeholder="our_mrnews_meta_desc_ar (AR)">{{ $setting['our_mrnews_meta_desc_ar']['ar'] ?? '' }}</textarea>
    </div>
    
     <div class="form-group col-md-3">
        <label class="control-label">mrnews key words (EN):</label>
        <textarea type="text"
                  rows="2"
                  name="mrnewskey_en[en]"
                  class="form-control"
                  placeholder="mrnews key_en (EN)">{{ $setting['mrnewskey_en']['en'] ?? '' }}</textarea>
    </div>
    <div class="form-group col-md-3">
        <label class="control-label">mrnews key words (AR):</label>
        <textarea type="text"
                  rows="2"
                  name="mrnewskey_ar[ar]"
                  class="form-control"
                  placeholder="mrnews key_ar (AR)">{{ $setting['mrnewskey_ar']['ar'] ?? '' }}</textarea>
    </div>
    
    
    </div>
    
                                <!--marketing news meta title and desc-->
                                        </div></div>
                                        <div class="settings-tabs-content"><div class="tab-pane" data-pane="privacy">
                                            <h3 class="card-title mt-20 p-b-10" style="color:#2c5aa5">Privacy Policy :</h3>
                                            <small class="rich-hint">Shown on the public Privacy Policy page (/privacy-policy and /ar/privacy-policy). Use the "Paragraph" style menu to make section headings (Heading 2).</small>
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label class="control-label">Privacy Policy (EN):</label>
                                                    <textarea rows="12" name="privacy_policy[en]" class="form-control rich-editor rich-tall" placeholder="Privacy Policy (EN)">{{ $setting['privacy_policy']['en'] ?? '' }}</textarea>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label class="control-label">Privacy Policy (AR):</label>
                                                    <textarea rows="12" name="privacy_policy[ar]" class="form-control rich-editor rich-tall" placeholder="Privacy Policy (AR)">{{ $setting['privacy_policy']['ar'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div></div>
                                        <div class="form-actions">
                                            <button type="submit"
                                                    class="btn btn-raised btn-info btn-min-width mr-1">
                                                <i class="fa fa-pencil"></i>
                                                save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@stop

@push('js')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <script>
        $('#summernote-privacy-policy').summernote({
            placeholder: 'Privacy And Policy',
            tabsize: 10,
            height: 300
        });
    </script>

    <script src="{{ asset('assets/admin/custom/dropify/dist/js/dropify.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Basic
            $('.dropify').dropify();
        });
    </script>
@endpush

@push('styles')
<style>
    .settings-tabs { display: flex; flex-wrap: wrap; gap: 6px; list-style: none; padding: 6px; margin: 0 0 26px; background: #f1f4f9; border-radius: 14px; }
    .settings-tabs li { margin: 0; }
    .settings-tabs button { border: 0; background: transparent; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 14px; color: #5b6577; cursor: pointer; transition: all .2s ease; }
    .settings-tabs button i { margin-right: 6px; }
    .settings-tabs button:hover { color: #2c5aa5; background: rgba(255,255,255,.6); }
    .settings-tabs button.active { background: #fff; color: #2c5aa5; box-shadow: 0 2px 10px rgba(44,90,165,.15); }
    .settings-tabs button:focus { outline: none; }

    .settings-tabs-content .tab-pane { display: none; }
    .settings-tabs-content .tab-pane.active { display: block; animation: settingsFade .25s ease; }
    @keyframes settingsFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

    .settings-tabs-content h3.card-title, .settings-tabs-content h4.form-section { font-size: 18px; font-weight: 700; margin: 4px 0 14px !important; padding-bottom: 10px; border-bottom: 2px solid #e8edf5; }
    .settings-tabs-content hr { display: none; }
    .settings-tabs-content .form-group label, .settings-tabs-content .control-label { font-weight: 600; font-size: 13px; color: #3b4456; }
    .settings-tabs-content .form-control { border: 1px solid #dfe3ec; border-radius: 10px; transition: border-color .15s, box-shadow .15s; }
    .settings-tabs-content .form-control:focus { border-color: #2c5aa5; box-shadow: 0 0 0 3px rgba(44,90,165,.12); }
    .settings-tabs-content .card { border-radius: 12px; }

    .form-actions { position: sticky; bottom: 0; z-index: 20; margin: 28px -16px 0; padding: 14px 16px; background: rgba(255,255,255,.96); border-top: 1px solid #e8edf5; box-shadow: 0 -6px 18px rgba(20,30,60,.06); text-align: right; }

    .items-card { border: 1px solid #e6e9f0; border-radius: 14px; padding: 18px 18px 8px; background: #fafbfd; margin: 6px 0 24px; }
    .items-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
    .items-card__title { margin: 0 0 2px; font-weight: 700; color: #2c5aa5; }
    .items-card__title i { margin-right: 8px; }
    .items-card__hint { color: #7b8496; }
    .btn-add-item { border: 0; background: #2c5aa5; color: #fff; border-radius: 10px; padding: 9px 18px; font-weight: 600; cursor: pointer; transition: transform .15s, box-shadow .15s; }
    .btn-add-item:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(44,90,165,.3); }
    .items-list { counter-reset: itemrow; }
    .item-row { counter-increment: itemrow; display: grid; grid-template-columns: 34px 1fr 1fr 42px; gap: 12px; align-items: end; background: #fff; border: 1px solid #e6e9f0; border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; }
    .item-row__num::before { content: counter(itemrow); display: inline-flex; width: 28px; height: 28px; align-items: center; justify-content: center; background: #eaf0fb; color: #2c5aa5; border-radius: 50%; font-weight: 700; font-size: 13px; }
    .item-row__num { align-self: center; }
    .item-row__field label { display: block; font-size: 12px; margin-bottom: 4px; color: #7b8496; font-weight: 600; }
    .item-row .form-control { margin: 0; }
    .btn-remove-item { border: 0; background: #fdecec; color: #d64545; width: 40px; height: 38px; border-radius: 10px; cursor: pointer; transition: background .15s; }
    .btn-remove-item:hover { background: #f9d3d3; }
    .items-empty { color: #8a93a5; text-align: center; padding: 14px 0 18px; margin: 0; }
    @media (max-width: 768px) { .item-row { grid-template-columns: 1fr; } .item-row__num { display: none; } .btn-remove-item { width: 100%; } }
</style>
@endpush

@push('js')
<script>
(function () {
    // ---- Tabs ----
    var tabs = document.querySelectorAll('#settingsTabs button');
    var panes = document.querySelectorAll('.settings-tabs-content .tab-pane');
    function openTab(name) {
        var found = false;
        panes.forEach(function (p) { var on = p.getAttribute('data-pane') === name; p.classList.toggle('active', on); if (on) found = true; });
        if (!found) return;
        tabs.forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-target') === name); });
        try { localStorage.setItem('settingsTab', name); } catch (e) {}
        if (history.replaceState) history.replaceState(null, '', '#' + name);
    }
    tabs.forEach(function (b) { b.addEventListener('click', function () { openTab(b.getAttribute('data-target')); }); });
    var start = (location.hash || '').replace('#', '');
    if (!start) { try { start = localStorage.getItem('settingsTab') || ''; } catch (e) {} }
    if (start) openTab(start);
    // if a field in a hidden tab fails validation, jump to that tab
    document.addEventListener('invalid', function (e) {
        var pane = e.target.closest && e.target.closest('.tab-pane');
        if (pane && !pane.classList.contains('active')) openTab(pane.getAttribute('data-pane'));
    }, true);

    // ---- Add / remove rows (Vision, Mission) ----
    document.querySelectorAll('[data-items-card]').forEach(function (card) {
        var list = card.querySelector('[data-list]');
        var tpl = card.querySelector('template[data-template]');
        var empty = card.querySelector('[data-empty]');
        var next = parseInt(card.getAttribute('data-next-index'), 10) || 0;
        function refresh() { empty.style.display = list.querySelector('[data-row]') ? 'none' : ''; }
        card.querySelector('[data-add]').addEventListener('click', function () {
            var wrap = document.createElement('div');
            wrap.innerHTML = tpl.innerHTML.replace(/__INDEX__/g, next++);
            var row = wrap.firstElementChild;
            list.appendChild(row);
            refresh();
            var input = row.querySelector('input');
            if (input) input.focus();
        });
        list.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-remove]');
            if (!btn) return;
            btn.closest('[data-row]').remove();
            refresh();
        });
    });
})();
</script>
@endpush

@push('styles')
<style>
    .settings-tabs-content .note-editor.note-frame { border: 1px solid #dfe3ec; border-radius: 10px; box-shadow: none; margin-bottom: 4px; }
    .settings-tabs-content .note-editor.note-frame .note-toolbar { background: #f6f8fb; border-bottom: 1px solid #e6e9f0; border-radius: 10px 10px 0 0; padding: 4px 6px; }
    .settings-tabs-content .note-editor .note-editable { padding: 10px 12px; font-size: 14px; line-height: 1.7; min-height: 56px; }
    .settings-tabs-content .note-editor .note-editable p { margin: 0 0 4px; }
    .settings-tabs-content .note-editor.note-frame:focus-within { border-color: #2c5aa5; box-shadow: 0 0 0 3px rgba(44,90,165,.12); }
    .settings-tabs-content .note-editor .note-statusbar { display: none; }
    .rich-hint { display: block; margin: -4px 0 14px; color: #7b8496; font-size: 12px; }
</style>
@endpush

@push('js')
<script>
(function () {
    if (typeof jQuery === 'undefined' || !jQuery.fn.summernote) { return; }
    var $ = jQuery;
    var toolbar = [
        ['style', ['bold', 'italic', 'underline', 'clear']],
        ['font', ['fontsize', 'color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link']],
        ['view', ['codeview']]
    ];

    var toolbarTall = [
        ['para', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['font2', ['fontsize', 'color']],
        ['para2', ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'table']],
        ['view', ['codeview']]
    ];

    function initRich(scope) {
        $(scope || document).find('textarea.rich-editor').each(function () {
            var $ta = $(this);
            if ($ta.next('.note-editor').length) { return; }
            var tall = $ta.hasClass('rich-tall');
            $ta.summernote({
                height: null,
                minHeight: tall ? 360 : 80,
                toolbar: tall ? toolbarTall : toolbar,
                styleTags: ['p', 'h2', 'h3'],
                fontSizes: ['12', '14', '16', '18', '20', '24', '28', '32'],
                disableDragAndDrop: true,
                placeholder: $ta.attr('placeholder') || ''
            });
            if (/\[ar\]$/.test($ta.attr('name') || '')) {
                $ta.next('.note-editor').find('.note-editable').attr('dir', 'rtl').css('text-align', 'right');
            }
        });
    }

    var started = false;
    function initAbout() { if (started) { return; } started = true; initRich(document); }

    document.querySelectorAll('#settingsTabs button[data-target="about"], #settingsTabs button[data-target="privacy"]').forEach(function (btn) {
        btn.addEventListener('click', initAbout);
    });
    var active = document.querySelector('.settings-tabs-content .tab-pane.active');
    if (active && ['about', 'privacy'].indexOf(active.getAttribute('data-pane')) !== -1) { initAbout(); }

    // rows added with the "Add Vision / Add Mission" buttons
    document.addEventListener('click', function (e) {
        var add = e.target.closest && e.target.closest('[data-add]');
        if (add) { setTimeout(function () { initRich(add.closest('[data-items-card]')); }, 0); }
    });

    // keep the textareas in sync (and clean empty editors) right before the form is sent
    var form = document.querySelector('form.form');
    if (form) {
        form.addEventListener('submit', function () {
            $(form).find('textarea.rich-editor').each(function () {
                var $ta = $(this);
                if (!$ta.next('.note-editor').length) { return; }
                if ($ta.summernote('codeview.isActivated')) { $ta.summernote('codeview.deactivate'); }
                var html = $ta.summernote('code');
                var text = $('<div>').html(html).text().replace(/ /g, ' ').trim();
                if (text === '' && !/<(img|a)\b/i.test(html)) { html = ''; }
                $ta.val(html);
            });
        });
    }
})();
</script>
@endpush
