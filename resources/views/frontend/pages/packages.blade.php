@extends('frontend.layouts.master')

@section('title',  'packages' )
@section('meta')

@stop
@push('styles')
    <style>
        /* Add your custom styles here */

        .pricing {
            .pricing {

    display: -webkit-box !important;
    display: -ms-flexbox !important;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 100%;
    margin: 0 auto 3em;
}
        }
    </style>
@endpush

@section('content')

    <!-- Begin :: Partners section -->
    <section id="our-board" class="animatedBackground" data-bg-img="images/animated-bg.png">
    <div class="container">
        <div class="text-center">
         <h1 class="new-space">
         {{ app()->getLocale() == 'ar' ? 'الانظمه' : 'packages' }}
         </h1>
        </div>
    </div>
</section>
<section>
    <div class="container packages-btns">
        <div class="row">



            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#SocialMedia">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/1533835843md_5ab8da4005c20.png" alt="Social Media">
                                <p> {{ app()->getLocale() == 'ar' ? 'التسويق عبر مواقع التواصل الاجتماعي' : 'Social Media' }}   </p>

                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>

            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#GoogleAds">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/384368760adwords.png" alt="Google Ads">
                                <p>
                                {{ app()->getLocale() == 'ar' ? 'اعلانات جوجل ' : 'Google Ads ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>


            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#SEO">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/181587044seo.png" alt="SEO">
                                <p>

                                {{ app()->getLocale() == 'ar' ? ' تحسين محركات البحث    ' : 'SEO ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>

            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#Web">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/1290569756domain.png" alt="Web">
                                <p>

                                {{ app()->getLocale() == 'ar' ? '  تصميم موقع الكتروني       ' : 'Web ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>

            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#MobileApp">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/1400871542outsourcing.png" alt="Mobile App">

                                 <p>

                                {{ app()->getLocale() == 'ar' ? '   تطبيقات الهاتف   ' : 'Mobile App ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>

            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#GraphicsPhotography">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/1419050041photo-camera.png" alt="Graphics &amp; Photography">
                                <p>

                                     {{ app()->getLocale() == 'ar' ? '    جرافيكس وتصوير      ' : 'Graphics &amp; Photography  ' }}
                                     </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>


            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#VideoMultimedia">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/540066326video-player.png" alt="Video &amp; Multimedia">
                                <p>

                                {{ app()->getLocale() == 'ar' ? '   تصميم الفيديو ' : ' Video &amp; Multimedia     ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>


            </div>




            <div class="col-md-2 service-show-drop">

                <div class="filter-packages-btns">
                    <a href="#MusicProduction">
                        <div class="packages-title">
                            <img src="https://corddigital.com/images/-164-Music-Icon.png" alt="Music Production">
                                <p>
                                {{ app()->getLocale() == 'ar' ? '    الانتاج الموسيقي ' : ' Music Production  ' }}
                                </p>
                            <span> {{ app()->getLocale() == 'ar' ? 'المزيد ' : 'More' }}  </span>
                        </div>
                    </a>
                </div>


            </div>






           </div>
    </div>
</section>
<div class="package-divider"><hr></div>
<section id="SocialMedia" class="price">
        <div class="packages-title">
             <h2>
              {{ app()->getLocale() == 'ar' ? 'التسويق عبر مواقع التواصل الاجتماعي' : 'Social Media' }}
             </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">






       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 3385px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '     الباقة الاساسية' : 'Basic Package ' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   &nbsp;1 &nbsp;

			  {{ app()->getLocale() == 'ar' ? '     تتضمن منصة واحدة  ' : 'Social Media Platform ' }}
			  </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '    حملات إعلانية ودعائية.  ' : '  Branding Campaigns ' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  إدارة السوشيال ميديا. ' : 'Social Managements ' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  جذب عملاء محتملين (Leads). ' : 'Generate Leads' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' تحليل يومي لرؤى الصفحة وتفاعلها. ' : 'Daily Insights' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  إدارة الإعلانات.' : 'Platforms Ads Management' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  تحليل يومي للجمهور المستهدف.' : 'Daily Audience Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  التقرير والدعم الفني.' : 'Reporting &amp; Support'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  دعم الإيميل على مدار الساعة. ' : '24/7 Email Support'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 12 منشور مع تصميمات خاصة و 1 GIF (صور متحركة).' : '12&nbsp;&nbsp;Posts With Art Work Including 1 GIF'}}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="8xq385">

                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan' }}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '    الباقة المتخصصة    ' : 'Professional Package' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   2 &nbsp;

			  {{ app()->getLocale() == 'ar' ? ' منصات' : 'Social Media Platform  ' }}
			  </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  حملات إعلانية ودعائية.' : 'Branding Campaigns' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  إدارة السوشيال ميديا.' : 'Social Management' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  جذب عملاء محتملين (Leads).' : 'Generate Leads' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' تحليل يومي لرؤى الصفحة وتفاعلها.' : 'Daily Insights' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '' : 'Platforms Ads Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' تحليل يومي للجمهور المستهدف.' : 'Daily Audience Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' التقرير والدعم الفني.' : 'Reporting &amp; Support ' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 18  منشور مع تصميمات خاصة و 2 GIF (صور متحركة).' : '18&nbsp;&nbsp;Posts With Art Work Including 2&nbsp;Gif' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="kgixov">

                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan' }}
                        </button>
                </div>





                <div class="pricing-item">
                    <div class="pricing-deco recommended   ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الفائقة  ' : 'Premium Package     ' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   &nbsp;3 &nbsp;Social Media Platform   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' - حملات إعلانية ودعائية.' : 'Branding Campaigns' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' - إدارة السوشيال ميديا.' : 'Social Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' - جذب عملاء محتملين (Leads).' : 'Generate leads' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحليل يومي لرؤى الصفحة وتفاعلها.' : 'Daily Insights' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- إدارة الإعلانات.' : 'Platforms Ads Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحليل يومي للجمهور المستهدف.' : 'Daily Audience Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- التقرير والدعم الفني.' : 'Reporting &amp; Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- 22 منشور مع تصميمات خاصة و 3 GIF (صور متحركة) وفيديو قصير.' : '22&nbsp; Posts With Art Work Including 3&nbsp;Gif and One Short Video' }}
	    </strong></li>
</ul>       <p></p>

            </ul>

    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="k5w9h">

        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan' }}
        </button>
    </div>



						 					 						 					 											 	 </div></div><div class="owl-item" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? ' الباقة الملكية ' : 'Royal Package' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

		        {{ app()->getLocale() == 'ar' ? '    تتضمن 4 منصات    ' : '&nbsp;4 &nbsp;Social Media Platform   ' }}
			  </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' حملات إعلانية ودعائية. ' : 'Branding Campaigns' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  إدارة السوشيال ميديا. ' : 'Social Management' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' - جذب عملاء محتملين (Leads).' : 'Generate leads' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحليل يومي لرؤى الصفحة وتفاعلها.' : 'Daily Insights' }}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- إدارة الإعلانات.' : 'Platforms Ads Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحليل يومي للجمهور المستهدف.' : 'Daily Audience Management' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- التقرير والدعم الفني.' : 'Reporting &amp; Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 27  منشور مع تصميمات خاصة ، 3 GIF (صور متحركة) ، 2 فيديو قصير ، 1 فيديو رسوم متحركة.' : '27 Posts With Art Work Including 3&nbsp;Gif, 2 Short Video&nbsp;and 1 Motion Graphic' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan'}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev disabled" fdprocessedid="p74269"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next" fdprocessedid="lmszwf"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

         </section>




         <section id="GoogleAds" class="price">
        <div class="packages-title">



             <h2>

             {{ app()->getLocale() == 'ar' ? '    إعلانات جوجل  ' : 'Google Ads'}}
             </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">
















       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: 0.25s; width: 3385px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '    تستات - حملة اعلانات جوجل       ' : 'Testat App - Google Ads '}}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? '   Testat application - حملة اعلانات جوجل | Cord Digital    ' : 'Testat application  - Google Display | Cord Digital    '}}
			  </li>

                         <p>    </p>



<p style="text-align:center"><span style="font-family:Arial">

    {{ app()->getLocale() == 'ar' ? ' موقع وتطبيق تستات العصا السحرية للمدرس، والصديق الوفي للطالب والعين الساهرة لولي الأمر. منصة تعليمية تفاعلية تمثل البديل الحديث للأنظمة التقليدية المتبعة في المذاكرة والمراجعة والتدريبات والاختبارات التراكمية والامتحانات الشاملة. يحتوى التطبيق على أحدث التقنيات والتطبيقات الذكية المتوفرة عالميًا في مجال التعليم، بالإضافة إلى مجموعة من التقنيات المطورة خصيصًا لتتناسب مع المحتوى التعليمى المقدم في مصر والوطن العربى، لنوفر بيئة تعليمية مبتكرة وشيقة ومناسبة لتوجهات وميول الجيل الجديد بيئة تعليمية تضمن لهم الأمان التام، والجودة الفائقة، وتوفر عليهم كثرة النفقات وتساعدهم في المحافظة على الأوقات، والنجاح والتفوق والحصول على أعلى الدرجات.  ' : 'The website and application of the magic wand test for the teacher, the loyal friend of the student and the watchful eye of the guardian. An interactive educational platform that represents the modern alternative to the traditional systems used in studying, reviewing, exercises, cumulative tests, and comprehensive exams. The application contains the latest technologies and smart applications available globally in the field of education, in addition to a set of technologies specially developed to suit the educational content provided in Egypt and the Arab world, to provide an innovative and interesting educational environment suitable for the orientations and tendencies of the new generation, an educational environment that guarantees them complete safety and superior quality, It saves them a lot of expenses and helps them keep times, succeed, excel and get the highest grades. '}}
    </span></p>

<ul>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'بدأت رحلة نجاحنا مع تطبيق تستات في وقت مبكر في عام 2022 من خلال الكثير من الدراسات والأبحاث للتحضير لإطلاق العلامة التجارية الجديدة للسوق المصري ، مع العلم أن المعيار كان مليئًا بالمنافسين الكبار والعلامات التجارية المعروفة في نفس المجال ، لكن فريق البحث الخاص بـ كورد ديجيتال كان مستعدًا لتجاوز التوقعات القياسية لجميع مؤشرات النجاح المشار إليها والمحددة مسبقا ، والتي تعتبر بذرة لقصة النجاح ، والحصاد المبكر لعائد الاستثمار . ' : ' Our success journey with Testat App started early time in 2022 through a lot of studies and research to prepare the launching of the fresh brand to the Egyptian market, knowing that the benchmark was full of great competitors and well-known brands on the same field, but Cord Digital research team was ready to go above the standard expectations of all the indicated kpis, which is considered the seed of a great success story, and the early harvest of the assigned ROI. '}}
	    </span></li>
	<li style="text-align:center"><span style="font-family:Arial"><p style="text-align:justify"><a href="https://testat-app.com/">

	    {{ app()->getLocale() == 'ar' ? '  قم بزيارة موقع تستات ' : 'Visit Testat Website'}}
	    </a></p>
</span></li>
</ul>

<p>&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="lqd79">

                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>






                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   اعلانات البحث بالكلمة' : 'Google Search Ads '}}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>  {{ app()->getLocale() == 'ar' ? '   اعلانات البحث بالكلمة' : 'Google Search Ads '}} </li>

                         <p>    </p><p style="text-align:center"><span style="font-family:Arial">

                             {{ app()->getLocale() == 'ar' ? 'يمكننا إظهار إعلاناتك مع نتائج بحث جوجل وعلى مواقع البحث الأخرى' : 'We can show your ads with Google search results '}}
                            </span></p>

<p style="text-align:center"><span style="font-family:Arial">

    {{ app()->getLocale() == 'ar' ? '' : 'and on other search sites when your keywords '}}
</span></p>

<p style="text-align:center"><span style="font-family:Arial">
        <!--{{ app()->getLocale() == 'ar' ? 'يمكننا إظهار إعلاناتك مع نتائج بحث جوجل وعلى مواقع البحث الأخرى' : 'We can show your ads with Google search results '}}-->

    {{ app()->getLocale() == 'ar' ? 'عندما تكون كلماتك الرئيسية ذات صلة ببحث المستخدم.' : "are relevant to the user's search."}}
    </span></p>

<ul>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'انشاء صفحة هبوط' : 'Create&nbsp;Landing Page '}}
	    </span></li>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'كلمات مفتاحية متعددة' : '&nbsp;Various Keywords Plans&nbsp; '}}
	    </span></li>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'خطط مختلفة علي حسب كل مجال' : 'Various Plans For Each Niche '}}
	    </span></li>
</ul>

<p>&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="lqd79">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   اعلانات جوجل المبوبة      ' : 'Google Display Ads      '}}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>  {{ app()->getLocale() == 'ar' ? '   اعلانات جوجل المبوبة      ' : 'Google Display Ads      '}}   </li>

                         <p>    </p><p>&nbsp;</p>


                    <p style="text-align:center">

                    {{ app()->getLocale() == 'ar' ? 'إنه خيار استهداف يتيح عرض رسالتك بشكل استراتيجي للعملاء المحتملين' : '&nbsp;Targeting option that lets your msg to be strategically shown to potential customers  '}}
                    </p>

                    <p style="text-align:center">
                    {{ app()->getLocale() == 'ar' ? ' في المكان المناسب وفي الوقت المناسب. ' : 'at the right place and at the right time. '}}
                    </p>

<ul>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء اعلانات ممولة ' : 'Create Sponsored Ads&nbsp;'}}
	    </li>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء مشاهدات للفيديو ' : 'Create Views&nbsp;'}}
	    </li>
	<li style="text-align:center">
	    {{ app()->getLocale() == 'ar' ? ' انشاء زيارات لصفحات الهبوط ' : 'Create Landing Page Visits&nbsp;' }}

	</li>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء تحميل ابلكشين ' : ' Create App Install&nbsp;' }}
	    <br>
	&nbsp;</li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="dugams">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div><div class="owl-item" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    اعلانات يوتيوب ' : ' Youtube Ads ' }}
                             </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '    اعلانات يوتيوب ' : ' Youtube Ads ' }}   </li>

                         <p>    </p><p style="text-align:center">

                         {{ app()->getLocale() == 'ar' ? ' افضل منصة لعرض الفيديو التسويقي الخاص ' : ' Best platform for promoting your video marketing ' }}
                         </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? '  .بك او اي فيديو اخر ' : ' or any video you provide. ' }}
    </p>

<ul>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? ' انشاء مقاطع فيديو  ' : ' Create Videos&nbsp;' }}
	    </li>
	<li style="text-align: center;">
	{{ app()->getLocale() == 'ar' ? ' انشاء اعلانات ممولة  ' : ' Create Sponsored Ads&nbsp;' }}
	</li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? '   انشاء مشاهدات للفيديو  ' : ' Create Video Views&nbsp;' }}

	    </li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? ' انشاء زيارات لصفحات الهبوط ' : ' Create Landing Page Visits&nbsp;' }}
	    </li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? 'انشاء تحميل ابلكشين ' : ' Create App Install&nbsp;'}}
	    </li>
</ul>

<p>&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="a86x1j">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev disabled" fdprocessedid="80vepj"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next" fdprocessedid="4fmtuu"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

        </section>


        <section id="SEO" class="price">
        <div class="packages-title">





             <h2>

                     {{ app()->getLocale() == 'ar' ? '     تحسين محركات البحث  ' : 'SEO'}}
                     </h2>




        </div>

        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">
















       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 3385px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco   		    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الاساسية ' : 'Basic Package ' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
            			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

            			  {{ app()->getLocale() == 'ar' ? '       من 6 : 8 كلمات بحثية    ' : 'From 6 : 8 Keywords ' }}
            			  </li>

                         <p>    </p><ul>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? ' الكلمات الدلالية الأكثر بحثاً.' : 'Keyword Research ' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? '- تحليل الشركات المنافسة. ' : 'Competitor Analysis ' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? '- تحسين الموقع داخلياً من خلال (On-page SEO)' : 'On Pages Optimization' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? '- تحليل مشاكل الأكواد. ' : 'Analyze Coding Issues' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? '- تحسين الموقع خارجياً من خلال (Off-page SEO) ' : 'Off-Page Optimization' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>

                	    {{ app()->getLocale() == 'ar' ? '- أدوات بحث متقدمة مدفوعة.' : 'Paid Tools' }}
                	    </strong><br>
                	&nbsp;</li>
                	<li style="text-align:center"><strong>
                	    {{ app()->getLocale() == 'ar' ? '- تقرير شهري.' : 'Monthly Report' }}

                	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="ipnmej">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   		    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    الباقة المتخصصة' : 'Professional Package    '}}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? ' من 10 : 12  كلمات بحثية  ' : 'From 10 : 12 Keywords   '}}
			  </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? ' الكلمات الدلالية الأكثر بحثاً.' : 'Keyword Research ' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل الشركات المنافسة. ' : 'Competitor Analysis ' }}
    	    </strong><br>
    	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحسين الصفحات. ' : 'Pages Optimization' }}
	    </strong><br>
	&nbsp;</li>
  	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل مشاكل الأكواد. ' : 'Analyze Coding Issues' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحسين الموقع خارجياً من خلال (Off-page SEO) ' : 'Off-Page Optimization' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- أدوات بحث متقدمة مدفوعة.' : 'Paid Tools' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>
    	    {{ app()->getLocale() == 'ar' ? '- تقرير شهري.' : 'Monthly Report' }}

    	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="rop0ii">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}

                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco   		recommended    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? ' الباقة الفائقة ' : 'Premium Package '}}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '    من 15 : 20 كلمات بحثية    ' : 'From 15 : 20 Keywords  '}}

			  </li>

                         <p>    </p><ul>
                	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? ' الكلمات الدلالية الأكثر بحثاً.' : 'Keyword Research ' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل الشركات المنافسة. ' : 'Competitor Analysis ' }}
    	    </strong><br>
    	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحسين الصفحات. ' : 'Pages Optimization' }}
	    </strong><br>
	&nbsp;</li>
  	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل مشاكل الأكواد. ' : 'Analyze Coding Issues' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحسين الموقع خارجياً من خلال (Off-page SEO) ' : 'Off-Page Optimization' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- أدوات بحث متقدمة مدفوعة.' : 'Paid Tools' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>
    	    {{ app()->getLocale() == 'ar' ? '- تقرير شهري.' : 'Monthly Report' }}

    	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="t831c">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}

                        </button>
                </div>



						 					 						 					 											 	 </div></div><div class="owl-item" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   		    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الملكية      ' : 'Royal Package ' }}
                        </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? '    من 25 : 40 كلمات بحثية    ' : 'From  25 : 40 Keywords  '}}
			  </li>

                         <p>    </p><ul>
 	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? ' الكلمات الدلالية الأكثر بحثاً.' : 'Keyword Research ' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل الشركات المنافسة. ' : 'Competitor Analysis ' }}
    	    </strong><br>
    	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- تحسين الصفحات. ' : 'Pages Optimization' }}
	    </strong><br>
	&nbsp;</li>
  	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحليل مشاكل الأكواد. ' : 'Analyze Coding Issues' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- تحسين الموقع خارجياً من خلال (Off-page SEO) ' : 'Off-Page Optimization' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>

    	    {{ app()->getLocale() == 'ar' ? '- أدوات بحث متقدمة مدفوعة.' : 'Paid Tools' }}
    	    </strong><br>
    	&nbsp;</li>
    	<li style="text-align:center"><strong>
    	    {{ app()->getLocale() == 'ar' ? '- تقرير شهري.' : 'Monthly Report' }}

    	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one"> {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}</button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev disabled" fdprocessedid="ocirne"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next" fdprocessedid="xqxu3f"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>



    </section>
    <section id="Web" class="price">
        <div class="packages-title">



             <h2>

             {{ app()->getLocale() == 'ar' ? '     تصميم موقع الكتروني  ' : 'Web'}}

             </h2>


  						 					   						 					         </div>

        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">
















       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 3385px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">   WORDPRESS      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   WORDPRESS   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' موقع ديناميكي ' : 'DYNAMIC'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  توفير اسم النطاق ' : 'DOMAIN'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' مناسب مع كل الاجهزة  ' : 'RESPONSIVE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' صفحات غير محدودة ' : 'UNLIMITED PAGES'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'لغة ١ او اكثر حسب طلبك' : '1 LANGUAGE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'انشاء بريد الكتروني ' : 'E-MAILS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' هيكل لتحسين محركات البحث ' : 'SEO STRUCTURE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' دعم فني متكامل ' : 'TECHNICAL SUPPORT'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط منصات التواصل الاجتماعي  ' : 'SOCIAL MEDIA INTEGRATION'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' مدونة ' : 'BLOG'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  - Cpanel  لوحة تحكم كاملة ' : 'C-PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' لوحة للادارة ' : 'ADMIN PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' لغة اضافية - رسوم إضافية' : 'Extra language = Extra fees ' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="j6agp">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  recommended    ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">   NATIVE CODE      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   NATIVE CODE   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' موقع ديناميكي ' : 'DYNAMIC'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  توفير اسم النطاق ' : 'DOMAIN'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' مناسب مع كل الاجهزة  ' : 'RESPONSIVE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' صفحات غير محدودة ' : 'UNLIMITED PAGES'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'لغة ١ او اكثر حسب طلبك' : '1 LANGUAGE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'انشاء بريد الكتروني ' : 'E-MAILS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' هيكل لتحسين محركات البحث ' : 'SEO STRUCTURE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' دعم فني متكامل ' : 'TECHNICAL SUPPORT'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط منصات التواصل الاجتماعي  ' : 'SOCIAL MEDIA INTEGRATION'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' مدونة ' : 'BLOG'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  - Cpanel  لوحة تحكم كاملة ' : 'C-PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' لوحة للادارة ' : 'ADMIN PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' لغة اضافية - رسوم إضافية' : 'Extra language = Extra fees ' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="cm9moj">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item ">
                    <div class="pricing-deco      ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">   E-COMMERCE &amp; E-LEARNING      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   E-COMMERCE &amp; E-LEARNING   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'صفحات للمنتجات بدفع الكتروني ' : 'Product page'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' عروض خاصة ' : 'Special offers'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'خرائط للموقع ' : 'Location maps'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' محرر المحتوى' : 'Content editor'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' مشاركة إجتماعية' : 'Social sharing'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' دعم للعملاء ' : 'Customer support'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' دفع اونلاين' : 'Online payments'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'انشاء بريد الكتروني' : 'Email integration'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' ' : 'Search keywords'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'إصدار فواتير ' : 'Invoices'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  - Cpanel  لوحة تحكم كاملة ' : 'C-PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' بانرات اعلانية ' : 'Category banners'}}
	</strong><br>
	&nbsp;</li>
		<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' لغة اضافية - رسوم إضافية' : 'Extra language = Extra fees ' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="v5m7wuj">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                        </button>
                </div>



				</div></div><div class="owl-item" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco      ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">   Landing page      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   Landing page   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' موقع ديناميكي ' : 'DYNAMIC'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  توفير اسم النطاق ' : 'DOMAIN'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' مناسب مع كل الاجهزة  ' : 'RESPONSIVE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' صفحات غير محدودة ' : 'UNLIMITED PAGES'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'لغة ١ او اكثر حسب طلبك' : '1 LANGUAGE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'انشاء بريد الكتروني ' : 'E-MAILS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' هيكل لتحسين محركات البحث ' : 'SEO STRUCTURE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' دعم فني متكامل ' : 'TECHNICAL SUPPORT'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط منصات التواصل الاجتماعي  ' : 'SOCIAL MEDIA INTEGRATION'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' مدونة ' : 'BLOG'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  - Cpanel  لوحة تحكم كاملة ' : 'C-PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' لوحة للادارة ' : 'ADMIN PANEL'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' لغة اضافية - رسوم إضافية' : 'Extra language = Extra fees ' }}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan  '}}
                    </button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev disabled" fdprocessedid="01wq1n"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next" fdprocessedid="4ced2"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

         </section>


         <section id="MobileApp" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '  تطبيقات الهاتف ' : 'Mobile App  '}}
             </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">














       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 1693px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">   ANDROID      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   ANDROID   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '   شهادة اعتماد للتطبيق ' : 'APP STORE CERTIFICATION AND APPROVAL'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'التطبيقات غير المتصلة ' : 'OFFLINE APPLICATIONS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تتبع الموقع جغرافيا ' : 'DEDICATION OF USERS PER LOCATION'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO &amp; VIDEO STREAMING'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'منصة اعلانية لأجهزة المحمول' : 'MOBILE ADVERTISEMENT PLATFORM'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' دمج وسائل التواصل الاجتماعي ' : 'INTEGRATION WITH SOCIAL COMMUNITIES'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اتصالات متكاملة ' : 'INTEGRATED CONTACTS'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تخصيص وحداتك لتناسب صناعتك ' : 'PERSONALIZE YOUR MODULES TO FIT YOUR INDUSTRY'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '  تعزيز تجربة العملاء الخاصة بك مع تطبيقات متعددة اللغات ' : 'ENHANCE YOUR CUSTOMER EXPERIENCE WITH MULTILINGUAL APPS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'تصميم واجهة للمستخدم ' : 'DESIGNER USER FRIENDLY INTERFACE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط التطبيق بموقعك على الانترنت ' : 'CONNECT APP WITH YOUR OWN WEBSITE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' ' : 'AUGMENTED REALITY'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اداة الماسح الضوئي' : 'QR CODE SCANNER'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'الدعم الفني المتكامل ' : 'TECHNICAL SUPPORT'}}
	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="f5d71a">

                        {{ app()->getLocale() == 'ar' ? 'اختار النظام ' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   recommended   ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">   ANDROID &amp; IOS      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   ANDROID &amp; IOS   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'شهادة اعتماد للتطبيق' : 'APP STORE CERTIFICATION AND APPROVAL'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'التطبيقات غير المتصلة ' : 'OFFLINE APPLICATIONS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تتبع الموقع جغرافيا' : 'DEDICATION OF USERS PER LOCATION'}}
	</strong><br>
	&nbsp;</li>
<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO &amp; VIDEO STREAMING'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'منصة اعلانية لأجهزة المحمول' : 'MOBILE ADVERTISEMENT PLATFORM'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' دمج وسائل التواصل الاجتماعي ' : 'INTEGRATION WITH SOCIAL COMMUNITIES'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اتصالات متكاملة ' : 'INTEGRATED CONTACTS'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تخصيص وحداتك لتناسب صناعتك ' : 'PERSONALIZE YOUR MODULES TO FIT YOUR INDUSTRY'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '  تعزيز تجربة العملاء الخاصة بك مع تطبيقات متعددة اللغات ' : 'ENHANCE YOUR CUSTOMER EXPERIENCE WITH MULTILINGUAL APPS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'تصميم واجهة للمستخدم ' : 'DESIGNER USER FRIENDLY INTERFACE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط التطبيق بموقعك على الانترنت ' : 'CONNECT APP WITH YOUR OWN WEBSITE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' ' : 'AUGMENTED REALITY'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اداة الماسح الضوئي' : 'QR CODE SCANNER'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'الدعم الفني المتكامل ' : 'TECHNICAL SUPPORT'}}
	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="akoh3r">
                        {{ app()->getLocale() == 'ar' ? 'اختار النظام ' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">   IOS      </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   IOS   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'شهادة اعتماد للتطبيق' : 'APP STORE CERTIFICATION AND APPROVAL'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'التطبيقات غير المتصلة ' : 'OFFLINE APPLICATIONS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تتبع الموقع جغرافيا' : 'DEDICATION OF USERS PER LOCATION'}}
	</strong><br>
	&nbsp;</li>
<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO &amp; VIDEO STREAMING'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'منصة اعلانية لأجهزة المحمول' : 'MOBILE ADVERTISEMENT PLATFORM'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' دمج وسائل التواصل الاجتماعي ' : 'INTEGRATION WITH SOCIAL COMMUNITIES'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اتصالات متكاملة ' : 'INTEGRATED CONTACTS'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تخصيص وحداتك لتناسب صناعتك ' : 'PERSONALIZE YOUR MODULES TO FIT YOUR INDUSTRY'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '  تعزيز تجربة العملاء الخاصة بك مع تطبيقات متعددة اللغات ' : 'ENHANCE YOUR CUSTOMER EXPERIENCE WITH MULTILINGUAL APPS'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'تصميم واجهة للمستخدم ' : 'DESIGNER USER FRIENDLY INTERFACE'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? '  ربط التطبيق بموقعك على الانترنت ' : 'CONNECT APP WITH YOUR OWN WEBSITE'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' ' : 'AUGMENTED REALITY'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? ' اداة الماسح الضوئي' : 'QR CODE SCANNER'}}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	{{ app()->getLocale() == 'ar' ? 'الدعم الفني المتكامل ' : 'TECHNICAL SUPPORT'}}
	</strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="96gj2i"> {{ app()->getLocale() == 'ar' ? 'اختار النظام ' : 'Choose Plan'}}</button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev disabled"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next disabled"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

         </section>
         <section id="GraphicsPhotography" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '    جرافيكس وتصوير ' : 'Graphics &amp; Photography'}}
              </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">














       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 1693px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco   ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    التصوير الفوتوغرافي ' : 'Photography'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '    التصوير الفوتوغرافي ' : 'Photography'}}   </li>

                         <p>    </p><p style="text-align:center">
                             {{ app()->getLocale() == 'ar' ? ' تصوير منتجات ' : 'Products Photos&nbsp;'}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? 'تصوير متاجر وخدمات ' : 'Business Photos'}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'تصوير اماكن ' : 'Places Photos'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' تصوير ديكورات ' : 'Decore Photos&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'تصوير اشخاص ' : 'Personal Photos&nbsp;'}}
</p>

<p style="text-align:center">&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="7u54uw">
                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصميم اللوجو و هوية الشركة' : 'Logo &amp; Corporate Identity '}}
                             </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			            {{ app()->getLocale() == 'ar' ? '    تصميم اللوجو و هوية الشركة' : 'Logo &amp; Corporate Identity '}}

			  </li>

                         <p>    </p><p style="text-align:center">

                             {{ app()->getLocale() == 'ar' ? 'تصميم اللوجو ' : 'Logo&nbsp;'}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? 'خريطة التصميم ' : 'Logo Guidelines&nbsp;'}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'بروفايل الشركة ' : 'Profile or Portfolio&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الكروت الشخصية ' : 'Bussiness Cards&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الورق الرسمي ' : 'Letterhead&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الاظرف  ' : 'Envelops&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الاظرف  ' : 'Flyers&nbsp;'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' غلاف صفحات التواصل الاجتماعي  ' : 'Social Media Pages Covers'}}
</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="9fz6d5">
                    {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan'}}
                    </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco   ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   تصميمات التغليف ' : 'Packaging Designs '}}
                             </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '   تصميمات التغليف ' : 'Packaging Designs '}}   </li>

                         <p>    </p><p style="text-align:center">
                             {{ app()->getLocale() == 'ar' ? ' علب  ' : 'Boxes&nbsp;'}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? ' اكياس   ' : 'Bags&nbsp;'}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' هدايا دعائية   ' : 'Gift Items&nbsp;'}}
</p>

<p>&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="d8u77j">
                        {{ app()->getLocale() == 'ar' ? ' اختار النظام' : 'Choose Plan'}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev disabled"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next disabled"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

        </section>

        <section id="VideoMultimedia" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '    تصميم الفيديو ' : 'Video &amp; Multimedia'}}
              </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">














       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 1693px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصوير + مونتاج  ' : 'Photography + Montage'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '   Start From 30s  ' : 'Start From 30s '}}
			    </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  تصوير منتجاتك بالشكل الذي تريده.' : 'Plan &amp; Photograph More Than You Need To'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'البحث عن وصف جاذب للصور.' : 'Look For Lines in Your Composition'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '' : 'Manage Your Images Well'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '  إعادة تحجيم صورك لتناسب منصات التواصل المختلفة.' : 'Resize Your Photos'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '  تصميم لوحات "كانفا" لصورك.' : 'Create Your Photoshop ‘Canvas’'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' توريد صورك بشكل احترافي.' : 'Import Your Photos'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '   إعداد المونتاج والتعديل بصورك..' : 'Hide Layers to Finish Your Photomontage'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' إبراز مطبوعاتك.' : 'Lay Out Your Prints'}}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="gznzje">
                    {{ app()->getLocale() == 'ar' ? 'اختار النظام' : ' Choose Plan'}}
                    </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? 'فيديو موشن + تعليق صوتي' : ' Motion Graphic + Voice Over'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '' : ' Start From 30s'}}
			     </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? 'إعداد قصة الفيديو من خلال العصف الذهني.' : ' Storyboard as you Brainstorm the Visual Treatment'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تنفيذ القصة في شكل تصاميم مختلفة.' : ' Take the Storyboards into Design'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' كتابة الحوار القصصي.' : ' Create Script'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تصميم الفيديو.' : ' Create Video Graphics'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'تصميم التحريكات داخل الفيديو.' : 'Create The Animation&nbsp;'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' تسجيل وتعليق صوتي.' : ' Create Voice Over in our Digital Studio'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? ' ضبط التوقيت بين الصوت والصورة.' : 'Timing Issues'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'عمل موسيقى خاصة للحفاظ على حقوق الملكية ' : 'Create&nbsp;your exclusive music to protect your copyrights&nbsp;'}}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="6wtwe">
                    {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan '}}
                    </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصوير فيديو + المونتاج       ' : 'Video Shooting + Montage'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   Start From 10s   </li>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '(مدة زمنية غير محددة) ' : 'Create Storyboard'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- إعداد قصة الفيديو. ' : 'Create Shooting Script'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- كتابة الحوار داخل الفيديو.' : 'Prep Your Presenters or Interview Subjects'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- تحضير أسئلة البرنامج/ الفيديو.' : 'Know What B-Roll Footage You Need'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- تصوير كادارات مختلفة. ' : 'Shoot Multiple Takes'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- تجميع قطع الخام المختلفة قبل البدء في العمل. ' : 'Assemble the Rough Cut Before Working Out Any'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? '- ضبط التوقيت بين الصوت والصورة.' : 'Timing Issues'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>
	    {{ app()->getLocale() == 'ar' ? 'عمل موسيقى خاصة للحفاظ على حقوق الملكية ' : 'Create&nbsp;your exclusive music to protect your copyrights&nbsp;'}}
	    </strong></li>
</ul>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="8v5lv8">
                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan '}}
                    </button>
                </div>



						 					 						 					 											 	 </div></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev disabled"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next disabled"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

        </section>

        <section id="MusicProduction" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '     الانتاج الموسيقي ' : 'Music Production'}}
              </h2>


  						 					   						 					         </div>


        <div class="owl-carousel owl-packages owl-theme owl-loaded owl-drag">














       <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all; width: 1693px;"><div class="owl-item active" style="width: 1692.44px;"><div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    التأليف والموسيقى التصويرية ' : 'Composing &amp; Soundtrack'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   Composing &amp; Soundtrack   </li>

                         <p>    </p><h2>{{ app()->getLocale() == 'ar' ? '    التأليف والموسيقى التصويرية ' : 'Composing &amp; Soundtrack'}}</h2>

<p>
    {{ app()->getLocale() == 'ar' ? '- حقوق الملكية لأنها قطعة فريدة ' : '- Copyright protection as it is an original piece'}}
    </p>

        <p>
            {{ app()->getLocale() == 'ar' ? '- متواصلة بشكل مباشر مع الرسالة ' : '- Relates directly to the message you want to relay'}}
            </p>

        <p>
            {{ app()->getLocale() == 'ar' ? '- قطع موسيقية فريدة من نوعها ' : '- Creative and unique music pieces.'}}
            </p>

        <p>
        {{ app()->getLocale() == 'ar' ? '- تعطي الاعلان شكل مختلف ' : '- Provides a vision for your adverts.'}}
        </p>

        <p>
        {{ app()->getLocale() == 'ar' ? ' ' :'- Length can be customized as per individual need.'}}
        </p>

        <p>
        {{ app()->getLocale() == 'ar' ? ' ' :'- Attractive prices/sec.'}}
        </p>

<p>&nbsp;</p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="sx5eut">
                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}
                              </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}   </li>

                         <p>    </p><h2>{{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}</h2>

<p>
{{ app()->getLocale() == 'ar' ? '  - ترجمة كاملة لأي كتاب ' : '- Complete transcription for any book'}}
</p>

<p>
    {{ app()->getLocale() == 'ar' ? '- أكثر من لغة' : '- More than one language.'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- سعر مميز' : '- Attractive price'}}
    </p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="hiac5">
                        {{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan '}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <svg class="pricing-deco-img" enable-background="new 0 0 300 100" height="100px" id="Layer_1" preserveAspectRatio="none" version="1.1" viewBox="0 0 300 100" width="300px" x="0px" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" y="0px">
                            <path class="deco-layer deco-layer--1" d="M30.913,43.944c0,0,42.911-34.464,87.51-14.191c77.31,35.14,113.304-1.952,146.638-4.729
	c48.654-4.056,69.94,16.218,69.94,16.218v54.396H30.913V43.944z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--2" d="M-35.667,44.628c0,0,42.91-34.463,87.51-14.191c77.31,35.141,113.304-1.952,146.639-4.729
	c48.653-4.055,69.939,16.218,69.939,16.218v54.396H-35.667V44.628z" fill="#FFFFFF" opacity="0.6"></path>
                            <path class="deco-layer deco-layer--3" d="M43.415,98.342c0,0,48.283-68.927,109.133-68.927c65.886,0,97.983,67.914,97.983,67.914v3.716
	H42.401L43.415,98.342z" fill="#FFFFFF" opacity="0.7"></path>
                            <path class="deco-layer deco-layer--4" d="M-34.667,62.998c0,0,56-45.667,120.316-27.839C167.484,57.842,197,41.332,232.286,30.428
	c53.07-16.399,104.047,36.903,104.047,36.903l1.333,36.667l-372-2.954L-34.667,62.998z" fill="#FFFFFF"></path>
                        </svg>
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                            {{ app()->getLocale() == 'ar' ? 'اختار النظام' : ' Sonic Branding'}}
                                     </h3>
                    </div>
                    <ul class="pricing-feature-list">
			  <li class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? 'اختار النظام' : ' Sonic Branding'}}   </li>

                         <p>    </p><h2>{{ app()->getLocale() == 'ar' ? 'اختار النظام' : ' Sonic Branding'}}</h2>

<p>
    {{ app()->getLocale() == 'ar' ? '- زيادة المعرفة بالمنتج' : ' - Increases Familiarity.&nbsp;'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- تربط قيم المنتج بالمشتري' : ' - Connects Product Values to Buyers.&nbsp;'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- تربط المشاعر بالمنتج' : '     - Emotionally Connects People.'}}
</p>

<p>
    {{ app()->getLocale() == 'ar' ? '- خلق دافع عن طريق رد فعل جسدي' : '- Creates Emotions Through Physical Response.'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- علامات صوتية مميزة' : '- Creative and unique watermarks'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- أسعار مغرية' : '- Attractive price'}}
    </p>       <p></p>

                    </ul>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one" fdprocessedid="9dxah">{{ app()->getLocale() == 'ar' ? 'اختار النظام' : 'Choose Plan '}}
                    </button>
                </div>



    </div></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev disabled"><i class="fas fa-arrow-left"></i></button><button type="button" role="presentation" class="owl-next disabled"><i class="fas fa-arrow-right"></i></button></div><div class="owl-dots disabled"></div></div>

        </section>
    <!-- END :: Partners section -->
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>

    <script>
        (function ($) {
            "use strict";
            // Latest-news-carousel
            $(".latest-news-carousel").owlCarousel({
                autoplay: true,
                smartSpeed: 2000,
                center: false,
                dots: true,
                loop: true,
                margin: 25,
                nav : true,
                navText : [
                    '<i class="bi bi-arrow-left"></i>',
                    '<i class="bi bi-arrow-right"></i>'
                ],
                responsiveClass: true,
                responsive: {
                    0:{
                        items:1
                    },
                    576:{
                        items:1
                    },
                    768:{
                        items:2
                    },
                    992:{
                        items:3
                    },
                    1200:{
                        items:4
                    }
                }
            });
        })(jQuery);
    </script>
@endpush
