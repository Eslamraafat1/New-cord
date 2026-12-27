@extends('frontend.layouts.master')

@section('title', app()->getLocale() == 'ar' ? 'الباقات' : 'Packages')
@section('meta')
    <meta name="description" content="{{ app()->getLocale() == 'ar' ? 'باقات كورد ديجيتال للتسويق عبر مواقع التواصل الاجتماعي وإعلانات جوجل وتحسين محركات البحث وتصميم المواقع والتطبيقات والجرافيك والفيديو والإنتاج الموسيقي. اختر الباقة المناسبة لكل خدمة.' : 'Cord Digital packages for social media, Google Ads, SEO, websites, mobile apps, graphics, video and music production. Pick the right plan for each service.' }}">
@stop

@section('content')

    <!-- Begin :: Partners section -->
    <section class="editorial-hero kh">
        <div class="editorial-hero__inner">
            <span class="editorial-hero__eyebrow"><i></i> {{ app()->getLocale() == 'ar' ? 'خطط واضحة' : 'CLEAR PLANS' }}</span>
            <h1>{{ app()->getLocale() == 'ar' ? 'الباقات' : 'Packages' }}</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'اختر الباقة المناسبة لكل خدمة، من التواصل الاجتماعي حتى الإنتاج الموسيقي.' : 'Pick the right plan for each service — from social media to music production.' }}</p>
        </div>
    </section>
{{-- Category chips; polish/pages.js adds a floating section dock that tracks the category in view. --}}
<section class="pk-chips" data-polish="packages"
         data-dock-label="{{ app()->getLocale() == 'ar' ? 'أقسام الباقات' : 'Package categories' }}"
         data-more="{{ app()->getLocale() == 'ar' ? 'اقرأ المزيد' : 'Read more' }}"
         data-less="{{ app()->getLocale() == 'ar' ? 'عرض أقل' : 'Show less' }}">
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

                                     {{ app()->getLocale() == 'ar' ? '    جرافيكس وتصوير      ' : 'Graphics & Photography  ' }}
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

                                {{ app()->getLocale() == 'ar' ? '   تصميم الفيديو ' : ' Video & Multimedia     ' }}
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
                                {{ app()->getLocale() == 'ar' ? 'الإنتاج الموسيقي' : ' Music Production  ' }}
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


        <div class="packages-plans">






       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '     الباقة الاساسية' : 'Basic Package ' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? 'تتضمن منصة واحدة' : '1 Social Media Platform' }}
			  </div>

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

	    {{ app()->getLocale() == 'ar' ? '  التقرير والدعم الفني.' : 'Reporting & Support'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  دعم الإيميل على مدار الساعة. ' : '24/7 Email Support'}}
	    </strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 12 منشور مع تصميمات خاصة و 1 GIF (صور متحركة).' : '12  Posts With Art Work Including 1 GIF'}}
	    </strong></li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan' }}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '    الباقة المتخصصة    ' : 'Professional Package' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   2 &nbsp;

			  {{ app()->getLocale() == 'ar' ? ' منصات' : 'Social Media Platform  ' }}
			  </div>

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

	    {{ app()->getLocale() == 'ar' ? ' التقرير والدعم الفني.' : 'Reporting & Support ' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 18  منشور مع تصميمات خاصة و 2 GIF (صور متحركة).' : '18  Posts With Art Work Including 2 Gif' }}
	    </strong></li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan' }}
                        </button>
                </div>





                <div class="pricing-item">
                    <div class="pricing-deco recommended   ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الفائقة  ' : 'Premium Package     ' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i> {{ app()->getLocale() == 'ar' ? 'تتضمن 3 منصات' : '3 Social Media Platform' }}</div>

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

	    {{ app()->getLocale() == 'ar' ? '- التقرير والدعم الفني.' : 'Reporting & Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- 22 منشور مع تصميمات خاصة و 3 GIF (صور متحركة) وفيديو قصير.' : '22  Posts With Art Work Including 3 Gif and One Short Video' }}
	    </strong></li>
</ul>       <p></p>

            </div>

    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan' }}
        </button>
    </div>



						 					 						 					 											 	 </div><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? ' الباقة الملكية ' : 'Royal Package' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

		        {{ app()->getLocale() == 'ar' ? '    تتضمن 4 منصات    ' : ' 4  Social Media Platform   ' }}
			  </div>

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

	    {{ app()->getLocale() == 'ar' ? '- التقرير والدعم الفني.' : 'Reporting & Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '- دعم الإيميل على مدار الساعة.' : '24/7 Email Support' }}
	</strong><br>
	&nbsp;</li>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? ' 27  منشور مع تصميمات خاصة ، 3 GIF (صور متحركة) ، 2 فيديو قصير ، 1 فيديو رسوم متحركة.' : '27 Posts With Art Work Including 3 Gif, 2 Short Video and 1 Motion Graphic' }}
	    </strong></li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div>

         </section>




         <section id="GoogleAds" class="price">
        <div class="packages-title">



             <h2>

             {{ app()->getLocale() == 'ar' ? '    إعلانات جوجل  ' : 'Google Ads'}}
             </h2>


  						 					   						 					         </div>


        <div class="packages-plans">
















       <div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '    تستات - حملة اعلانات جوجل       ' : 'Testat App - Google Ads '}}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? '   Testat application - حملة اعلانات جوجل | Cord Digital    ' : 'Testat application  - Google Display | Cord Digital    '}}
			  </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>






                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   اعلانات البحث بالكلمة' : 'Google Search Ads '}}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>  {{ app()->getLocale() == 'ar' ? '   اعلانات البحث بالكلمة' : 'Google Search Ads '}} </div>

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

	    {{ app()->getLocale() == 'ar' ? 'انشاء صفحة هبوط' : 'Create Landing Page '}}
	    </span></li>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'كلمات مفتاحية متعددة' : ' Various Keywords Plans  '}}
	    </span></li>
	<li style="text-align:center"><span style="font-family:Arial">

	    {{ app()->getLocale() == 'ar' ? 'خطط مختلفة علي حسب كل مجال' : 'Various Plans For Each Niche '}}
	    </span></li>
</ul>

<p>&nbsp;</p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   اعلانات جوجل المبوبة      ' : 'Google Display Ads      '}}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>  {{ app()->getLocale() == 'ar' ? '   اعلانات جوجل المبوبة      ' : 'Google Display Ads      '}}   </div>

                         <p>    </p><p>&nbsp;</p>


                    <p style="text-align:center">

                    {{ app()->getLocale() == 'ar' ? 'إنه خيار استهداف يتيح عرض رسالتك بشكل استراتيجي للعملاء المحتملين' : ' Targeting option that lets your msg to be strategically shown to potential customers  '}}
                    </p>

                    <p style="text-align:center">
                    {{ app()->getLocale() == 'ar' ? ' في المكان المناسب وفي الوقت المناسب. ' : 'at the right place and at the right time. '}}
                    </p>

<ul>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء اعلانات ممولة ' : 'Create Sponsored Ads '}}
	    </li>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء مشاهدات للفيديو ' : 'Create Views '}}
	    </li>
	<li style="text-align:center">
	    {{ app()->getLocale() == 'ar' ? ' انشاء زيارات لصفحات الهبوط ' : 'Create Landing Page Visits ' }}

	</li>
	<li style="text-align:center">

	    {{ app()->getLocale() == 'ar' ? ' انشاء تحميل ابلكشين ' : ' Create App Install ' }}
	    <br>
	&nbsp;</li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>



						 					 						 					 											 	 </div><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    اعلانات يوتيوب ' : ' Youtube Ads ' }}
                             </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '    اعلانات يوتيوب ' : ' Youtube Ads ' }}   </div>

                         <p>    </p><p style="text-align:center">

                         {{ app()->getLocale() == 'ar' ? ' افضل منصة لعرض الفيديو التسويقي الخاص ' : ' Best platform for promoting your video marketing ' }}
                         </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? '  .بك او اي فيديو اخر ' : ' or any video you provide. ' }}
    </p>

<ul>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? ' انشاء مقاطع فيديو  ' : ' Create Videos ' }}
	    </li>
	<li style="text-align: center;">
	{{ app()->getLocale() == 'ar' ? ' انشاء اعلانات ممولة  ' : ' Create Sponsored Ads ' }}
	</li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? '   انشاء مشاهدات للفيديو  ' : ' Create Video Views ' }}

	    </li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? ' انشاء زيارات لصفحات الهبوط ' : ' Create Landing Page Visits ' }}
	    </li>
	<li style="text-align: center;">

	    {{ app()->getLocale() == 'ar' ? 'انشاء تحميل ابلكشين ' : ' Create App Install '}}
	    </li>
</ul>

<p>&nbsp;</p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div>

        </section>


        <section id="SEO" class="price">
        <div class="packages-title">





             <h2>

                     {{ app()->getLocale() == 'ar' ? '     تحسين محركات البحث  ' : 'SEO'}}
                     </h2>




        </div>

        <div class="packages-plans">
















       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco   		    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الاساسية ' : 'Basic Package ' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
            			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

            			  {{ app()->getLocale() == 'ar' ? '       من 6 : 8 كلمات بحثية    ' : 'From 6 : 8 Keywords ' }}
            			  </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   		    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    الباقة المتخصصة' : 'Professional Package    '}}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? ' من 10 : 12  كلمات بحثية  ' : 'From 10 : 12 Keywords   '}}
			  </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}

                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco   		recommended    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? ' الباقة الفائقة ' : 'Premium Package '}}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '    من 15 : 20 كلمات بحثية    ' : 'From 15 : 20 Keywords  '}}

			  </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}

                        </button>
                </div>



						 					 						 					 											 	 </div><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   		    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">

                        {{ app()->getLocale() == 'ar' ? '   الباقة الملكية      ' : 'Royal Package ' }}
                        </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>

			  {{ app()->getLocale() == 'ar' ? '    من 25 : 40 كلمات بحثية    ' : 'From  25 : 40 Keywords  '}}
			  </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one"> {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}</button>
                </div>



						 					 						 					 											 	 </div></div>



    </section>
    <section id="Web" class="price">
        <div class="packages-title">



             <h2>

             {{ app()->getLocale() == 'ar' ? '     تصميم موقع الكتروني  ' : 'Web'}}

             </h2>


  						 					   						 					         </div>

        <div class="packages-plans">
















       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">   WORDPRESS      </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   WORDPRESS   </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  recommended    ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">   NATIVE CODE      </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   NATIVE CODE   </div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>





                <div class="pricing-item ">
                    <div class="pricing-deco      ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">{{ app()->getLocale() == 'ar' ? 'التجارة والتعليم الإلكتروني' : 'E-COMMERCE & E-LEARNING' }}</h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i> {{ app()->getLocale() == 'ar' ? 'التجارة والتعليم الإلكتروني' : 'E-COMMERCE & E-LEARNING' }}</div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                        </button>
                </div>



				</div><div class="pricing pricing-palden item">




                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco      ">
                        <div class="pricing-price"><span class="pricing-currency"></span>4
                        </div>
                        <h3 class="pricing-title">{{ app()->getLocale() == 'ar' ? 'صفحة هبوط' : 'Landing page' }}</h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i> {{ app()->getLocale() == 'ar' ? 'صفحة هبوط' : 'Landing page' }}</div>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan  '}}
                    </button>
                </div>



						 					 						 					 											 	 </div></div>

         </section>


         <section id="MobileApp" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '  تطبيقات الهاتف ' : 'Mobile App  '}}
             </h2>


  						 					   						 					         </div>


        <div class="packages-plans">














       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">   ANDROID      </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   ANDROID   </div>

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
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO & VIDEO STREAMING'}}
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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">

                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   recommended   ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">   ANDROID &amp; IOS      </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   ANDROID &amp; IOS   </div>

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
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO & VIDEO STREAMING'}}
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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco      ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">   IOS      </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   IOS   </div>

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
	{{ app()->getLocale() == 'ar' ? 'تقنية الاوديو والفيديو ستريمينج ' : 'AUDIO & VIDEO STREAMING'}}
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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one"> {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}</button>
                </div>



						 					 						 					 											 	 </div></div>

         </section>
         <section id="GraphicsPhotography" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '    جرافيكس وتصوير ' : 'Graphics & Photography'}}
              </h2>


  						 					   						 					         </div>


        <div class="packages-plans">














       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco   ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    التصوير الفوتوغرافي ' : 'Photography'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '    التصوير الفوتوغرافي ' : 'Photography'}}   </div>

                         <p>    </p><p style="text-align:center">
                             {{ app()->getLocale() == 'ar' ? ' تصوير منتجات ' : 'Products Photos '}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? 'تصوير متاجر وخدمات ' : 'Business Photos'}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'تصوير اماكن ' : 'Places Photos'}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' تصوير ديكورات ' : 'Decore Photos '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'تصوير اشخاص ' : 'Personal Photos '}}
</p>

<p style="text-align:center">&nbsp;</p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco   ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصميم اللوجو و هوية الشركة' : 'Logo & Corporate Identity '}}
                             </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			            {{ app()->getLocale() == 'ar' ? '    تصميم اللوجو و هوية الشركة' : 'Logo & Corporate Identity '}}

			  </div>

                         <p>    </p><p style="text-align:center">

                             {{ app()->getLocale() == 'ar' ? 'تصميم اللوجو ' : 'Logo '}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? 'خريطة التصميم ' : 'Logo Guidelines '}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'بروفايل الشركة ' : 'Profile or Portfolio '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الكروت الشخصية ' : 'Bussiness Cards '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الورق الرسمي ' : 'Letterhead '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الاظرف  ' : 'Envelops '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? 'الاظرف  ' : 'Flyers '}}
</p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' غلاف صفحات التواصل الاجتماعي  ' : 'Social Media Pages Covers'}}
</p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                    {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                    </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco   ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   تصميمات التغليف ' : 'Packaging Designs '}}
                             </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '   تصميمات التغليف ' : 'Packaging Designs '}}   </div>

                         <p>    </p><p style="text-align:center">
                             {{ app()->getLocale() == 'ar' ? ' علب  ' : 'Boxes '}}
                             </p>

<p style="text-align:center">
    {{ app()->getLocale() == 'ar' ? ' اكياس   ' : 'Bags '}}
    </p>

<p style="text-align:center">
{{ app()->getLocale() == 'ar' ? ' هدايا دعائية   ' : 'Gift Items '}}
</p>

<p>&nbsp;</p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan'}}
                        </button>
                </div>



						 					 						 					 											 	 </div></div>

        </section>

        <section id="VideoMultimedia" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? '    تصميم الفيديو ' : 'Video & Multimedia'}}
              </h2>


  						 					   						 					         </div>


        <div class="packages-plans">














       <div class="pricing pricing-palden item">




                <div class="pricing-item">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصوير + مونتاج  ' : 'Photography + Montage'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '   Start From 30s  ' : 'Start From 30s '}}
			    </div>

                         <p>    </p><ul>
	<li style="text-align:center"><strong>

	    {{ app()->getLocale() == 'ar' ? '  تصوير منتجاتك بالشكل الذي تريده.' : 'Plan & Photograph More Than You Need To'}}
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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                    {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : ' Choose Plan'}}
                    </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? 'فيديو موشن + تعليق صوتي' : ' Motion Graphic + Voice Over'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? '' : ' Start From 30s'}}
			     </div>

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
	    {{ app()->getLocale() == 'ar' ? 'تصميم التحريكات داخل الفيديو.' : 'Create The Animation '}}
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
	    {{ app()->getLocale() == 'ar' ? 'عمل موسيقى خاصة للحفاظ على حقوق الملكية ' : 'Create your exclusive music to protect your copyrights '}}
	    </strong></li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                    {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan '}}
                    </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    تصوير فيديو + المونتاج       ' : 'Video Shooting + Montage'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i> {{ app()->getLocale() == 'ar' ? 'تبدأ من 10 ثوانٍ' : 'Start From 10s' }}</div>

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
	    {{ app()->getLocale() == 'ar' ? 'عمل موسيقى خاصة للحفاظ على حقوق الملكية ' : 'Create your exclusive music to protect your copyrights '}}
	    </strong></li>
</ul>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan '}}
                    </button>
                </div>



						 					 						 					 											 	 </div></div>

        </section>

        <section id="MusicProduction" class="price">
        <div class="packages-title">



             <h2>
             {{ app()->getLocale() == 'ar' ? 'الإنتاج الموسيقي' : 'Music Production'}}
              </h2>


  						 					   						 					         </div>


        <div class="packages-plans">














       <div class="pricing pricing-palden item">




                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>1
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '    التأليف والموسيقى التصويرية ' : 'Composing & Soundtrack'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i> {{ app()->getLocale() == 'ar' ? 'التأليف والموسيقى التصويرية' : 'Composing & Soundtrack' }}</div>

                         <p>    </p><h4>{{ app()->getLocale() == 'ar' ? '    التأليف والموسيقى التصويرية ' : 'Composing & Soundtrack'}}</h4>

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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan '}}
                        </button>
                </div>





                <div class="pricing-item

    pricing__item--featured

    pricing__item--featured
     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>2
                        </div>
                        <h3 class="pricing-title">
                        {{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}
                              </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>   {{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}   </div>

                         <p>    </p><h4>{{ app()->getLocale() == 'ar' ? '   الكتاب الصوتي      ' : 'Audio Book'}}</h4>

<p>
{{ app()->getLocale() == 'ar' ? '  - ترجمة كاملة لأي كتاب ' : '- Complete transcription for any book'}}
</p>

<p>
    {{ app()->getLocale() == 'ar' ? '- أكثر من لغة' : '- More than one language.'}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- سعر مميز' : '- Attractive price'}}
    </p>       <p></p>

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">
                        {{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan '}}
                        </button>
                </div>





                <div class="pricing-item


     ">
                    <div class="pricing-deco  ">
                        <div class="pricing-price"><span class="pricing-currency"></span>3
                        </div>
                        <h3 class="pricing-title">
                            {{ app()->getLocale() == 'ar' ? 'الهوية الصوتية' : 'Sonic Branding' }}
                                     </h3>
                    </div>
                    <div class="pricing-feature-list">
			  <div class="pricing-feature pricing-feature-check"><i class="fa fa-check"></i>
			  {{ app()->getLocale() == 'ar' ? 'الهوية الصوتية' : 'Sonic Branding' }}   </div>

                         <p>    </p><h4>{{ app()->getLocale() == 'ar' ? 'الهوية الصوتية' : 'Sonic Branding' }}</h4>

<p>
    {{ app()->getLocale() == 'ar' ? '- زيادة المعرفة بالمنتج' : ' - Increases Familiarity. '}}
    </p>

<p>
    {{ app()->getLocale() == 'ar' ? '- تربط قيم المنتج بالمشتري' : ' - Connects Product Values to Buyers. '}}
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

                    </div>

                    <button type="button" class="btn btn-theme price-btn" data-toggle="modal" data-target="#package-one">{{ app()->getLocale() == 'ar' ? 'اختر الباقة' : 'Choose Plan '}}
                    </button>
                </div>



    </div></div>

        </section>
    <!-- END :: Partners section -->
@endsection

@push('js')
    <script>
        // The hard-coded plan lists contain spacer rows (only &nbsp; / empty <strong>), which render as blank
        // check-marked lines in the cards; hide them so every visible row carries real text.
        document.querySelectorAll('.pricing-feature-list li, .pricing-feature-list p').forEach(function (row) {
            if (!row.textContent.replace(/[\s\u00a0\u200b]/g, '') && !row.querySelector('img, svg, video, iframe')) row.hidden = true;
        });
        // "Choose Plan" targeted a Bootstrap modal (#package-one) that is not on the page, and Bootstrap's JS
        // is not loaded, so the buttons did nothing. They now open the contact form with the service and the
        // plan prefilled in its subject field (the contact page reads ?subject=).
        document.addEventListener('click', function (event) {
            var btn = event.target.closest && event.target.closest('.pricing-palden .price-btn, .price .price-btn');
            if (!btn) return;
            event.preventDefault();
            var section = btn.closest('section.price');
            var item = btn.closest('.pricing-item');
            var parts = [section && section.querySelector('.packages-title h2'), item && item.querySelector('.pricing-title')]
                .map(function (el) { return el ? el.textContent.replace(/\s+/g, ' ').trim() : ''; })
                .filter(Boolean);
            var url = @json(route(app()->getLocale() == 'ar' ? 'front.contact.us.page.ar' : 'front.contact.us.page'));
            window.location.href = url + (parts.length ? '?subject=' + encodeURIComponent(parts.join(' — ')) : '');
        });
    </script>
@endpush
