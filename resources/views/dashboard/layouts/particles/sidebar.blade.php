<div data-active-color="white" data-background-color="man-of-steel" data-image="app-assets/img/sidebar-bg/01.jpg" class="app-sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="logo clearfix">
            <a href="{{ route('admin.home') }}" class="logo-text float-left">
                <span class="text align-middle"> Dashboard</span>
            </a>

            <a id="sidebarToggle" href="javascript:;" class="nav-toggle d-none d-sm-none d-md-none d-lg-block">
                <i data-toggle="expanded" class="toggle-icon ft-toggle-right"></i>
            </a>

            <a id="sidebarClose" href="javascript:;" class="nav-close d-block d-md-block d-lg-none d-xl-none"><i class="ft-x"></i></a>
        </div>
    </div>
    <!-- Sidebar Header Ends -->

    <div class="sidebar-content">
        <div class="nav-container">
            @php
                $userId = auth()->user()->id;
            @endphp

            <ul id="main-menu-navigation" data-menu="menu-navigation" data-scroll-to-active="true" class="navigation navigation-main">

                <!-- Dashboard (accessible by all users) -->
                <li class="nav-item {{ request()->is('admin') ? 'active' : '' }}">
                    <a href="{{ route('admin.home') }}">
                        <i class="ft-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>

                <!-- Conditions for User ID 1 (can access all tabs) -->
                @if($userId == 1)
                    <!-- Page Settings -->
                    <li class="nav-item {{ request()->is('admin/page_settings*') ? 'active' : '' }}">
                        <a href="{{ route('page_settings.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Page Canonical</span>
                        </a>
                    </li>

                    <!-- Services -->
                    <li class="nav-item {{ request()->is('admin/offers*') ? 'active' : '' }}">
                        <a href="{{ route('offers.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Services</span>
                        </a>
                    </li>

                    <!-- Business History Categories -->
                    <li class="nav-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                        <a href="{{ route('categories.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Portfolio Categories</span>
                        </a>
                    </li>

                    <!-- Business History Elements -->
                    <li class="nav-item {{ request()->is('admin/articles*') ? 'active' : '' }}">
                        <a href="{{ route('articles.index') }}">
                            <i class="fa fa-newspaper-o"></i>
                            <span class="menu-title">Portfolio Elements</span>
                        </a>
                    </li>

                    <!-- Our News Categories -->
                    <li class="nav-item {{ request()->is('admin/news-categories*') ? 'active' : '' }}">
                        <a href="{{ route('news-categories.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Our News Categories</span>
                        </a>
                    </li>

                    <!-- Our News -->
                    <li class="nav-item {{ request()->is('admin/news*') ? 'active' : '' }}">
                        <a href="{{ route('news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Our News</span>
                        </a>
                    </li>

                    <!-- Marketing News Categories -->
                    <li class="nav-item {{ request()->is('admin/marketing_news_categories*') ? 'active' : '' }}">
                        <a href="{{ route('marketing_news_categories.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Marketing News Categories</span>
                        </a>
                    </li>

                    <!-- Marketing News -->
                    <li class="nav-item {{ request()->is('admin/marketing-news*') ? 'active' : '' }}">
                        <a href="{{ route('marketing-news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Marketing News</span>
                        </a>
                    </li>

                    <!-- Packages Categories -->
                    <li class="nav-item {{ request()->is('admin/package_categories*') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.package_categories.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Packages Categories</span>
                        </a>
                    </li>

                    <!-- Packages -->
                    <li class="nav-item {{ request()->is('admin/packages*') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.packages.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Packages</span>
                        </a>
                    </li>

                    <!-- Sliders -->
                    <li class="nav-item {{ request()->is('admin/sliders*') ? 'active' : '' }}">
                        <a href="{{ route('sliders.index') }}">
                            <i class="fa fa-file-image-o"></i>
                            <span class="menu-title">@lang('Sliders')</span>
                        </a>
                    </li>

                    <!-- Partners -->
                    <li class="nav-item {{ request()->is('admin/partners*') ? 'active' : '' }}">
                        <a href="{{ route('partners.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Board</span>
                        </a>
                    </li>

                    <!-- Clients -->
                    <li class="nav-item {{ request()->is('admin/clients*') ? 'active' : '' }}">
                        <a href="{{ route('clients.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Clients</span>
                        </a>
                    </li>

                    <!-- Methodologies -->
                    <li class="nav-item {{ request()->is('admin/methodologies*') ? 'active' : '' }}">
                        <a href="{{ route('methodologies.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Methodologies</span>
                        </a>
                    </li>

                    <!-- Leads -->
                    <li class="nav-item {{ request()->is('admin/leads*') ? 'active' : '' }}">
                        <a href="{{ route('leads.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Leads</span>
                        </a>
                    </li>

                    <!-- Contact Us -->
                    <li class="nav-item {{ request()->is('admin/contact-us*') ? 'active' : '' }}">
                        <a href="{{ route('contact-us.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Contact Us</span>
                        </a>
                    </li>

                    <!-- Users -->
                    <li class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}">
                            <i class="fa fa-user-secret"></i>
                            <span class="menu-title">@lang('Users')</span>
                        </a>
                    </li>
<!-- FAQ Dropdown لكل المستخدمين -->
<li class="nav-item has-sub {{ request()->is('admin/faqs*') || request()->is('admin/faqs-section*') ? 'open' : '' }}">
    <a href="javascript:void(0)">
        <i class="fa fa-question-circle"></i>
        <span class="menu-title">FAQ</span>
    </a>
    <ul class="menu-content">
        <li class="{{ request()->is('admin/faqs-section*') ? 'active' : '' }}">
            <a href="{{ route('faqs.editSection') }}">
                <i class="fa fa-circle"></i>
                FAQ Section
            </a>
        </li>
        <li class="{{ request()->is('admin/faqs*') ? 'active' : '' }}">
            <a href="{{ route('faqs.index') }}">
                <i class="fa fa-circle"></i>
                FAQ Items
            </a>
        </li>
    </ul>
</li>

<!-- De-Puzzle Game -->
<li class="nav-item has-sub {{ request()->is('admin/dashboard/depuzzle*') ? 'open' : '' }}">
    <a href="javascript:void(0)">
        <i class="fa fa-puzzle-piece"></i>
        <span class="menu-title">De-Puzzle</span>
    </a>
    <ul class="menu-content">
        <li class="{{ request()->is('admin/dashboard/depuzzle/campaigns*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.depuzzle.campaigns.index') }}">
                <i class="fa fa-circle"></i>
                Campaigns
            </a>
        </li>
        <li class="{{ request()->is('admin/dashboard/depuzzle/leads*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.depuzzle.leads.index') }}">
                <i class="fa fa-circle"></i>
                Leads
            </a>
        </li>
    </ul>
</li>
            <!-- Case Study Update Button -->
<li class="nav-item {{ request()->is('admin/case-study/edit') ? 'active' : '' }}">
    <a href="{{ route('dashboard.case-study.index') }}">
        <i class="fa fa-pencil"></i>
        <span class="menu-title">Case Studies</span>
    </a>
</li>

<!-- QR Business Cards -->
                    <li class="nav-item {{ request()->is('admin/business-cards*') ? 'active' : '' }}">
                        <a href="{{ route('business-cards.index') }}">
                            <i class="fa fa-qrcode"></i>
                            <span class="menu-title">QR Business Cards</span>
                        </a>
                    </li>

                    <!-- Settings -->
                    <li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}">
                            <i class="fa fa-cogs"></i>
                            <span class="menu-title">@lang('Settings')</span>
                        </a>
                    </li>
                @endif

                <!-- Conditions for User ID 2 -->
                @if($userId == 2)
                    <!-- Access to settings, news, marketing news, services, sliders, business history -->
                    <li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}">
                            <i class="fa fa-cogs"></i>
                            <span class="menu-title">@lang('Settings')</span>
                        </a>
                    </li>

                    <!-- News, Marketing News, Services, Business History -->
                    <li class="nav-item {{ request()->is('admin/news*') ? 'active' : '' }}">
                        <a href="{{ route('news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Our News</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/marketing-news*') ? 'active' : '' }}">
                        <a href="{{ route('marketing-news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Marketing News</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/offers*') ? 'active' : '' }}">
                        <a href="{{ route('offers.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Services</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/sliders*') ? 'active' : '' }}">
                        <a href="{{ route('sliders.index') }}">
                            <i class="fa fa-file-image-o"></i>
                            <span class="menu-title">@lang('Sliders')</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                        <a href="{{ route('categories.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Business History Categories</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/articles*') ? 'active' : '' }}">
                        <a href="{{ route('articles.index') }}">
                            <i class="fa fa-newspaper-o"></i>
                            <span class="menu-title">Business History Elements</span>
                        </a>
                    </li>
                @endif

                <!-- Conditions for User ID 3 -->
                @if($userId == 3)
                    <!-- Access to settings, news, marketing news, services, sliders, business history, leads, contact us -->
                    <!--<li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">-->
                    <!--    <a href="{{ route('settings.index') }}">-->
                    <!--        <i class="fa fa-cogs"></i>-->
                    <!--        <span class="menu-title">@lang('Settings')</span>-->
                    <!--    </a>-->
                    <!--</li>-->

                    <li class="nav-item {{ request()->is('admin/news*') ? 'active' : '' }}">
                        <a href="{{ route('news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Our News</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/marketing-news*') ? 'active' : '' }}">
                        <a href="{{ route('marketing-news.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Marketing News</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->is('admin/offers*') ? 'active' : '' }}">
                        <a href="{{ route('offers.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Services</span>
                        </a>
                    </li>

                    <!--<li class="nav-item {{ request()->is('admin/sliders*') ? 'active' : '' }}">-->
                    <!--    <a href="{{ route('sliders.index') }}">-->
                    <!--        <i class="fa fa-file-image-o"></i>-->
                    <!--        <span class="menu-title">@lang('system.sliders')</span>-->
                    <!--    </a>-->
                    <!--</li>-->

                    <!--<li class="nav-item {{ request()->is('admin/categories*') ? 'active' : '' }}">-->
                    <!--    <a href="{{ route('categories.index') }}">-->
                    <!--        <i class="fa fa-list"></i>-->
                    <!--        <span class="menu-title">Business History Categories</span>-->
                    <!--    </a>-->
                    <!--</li>-->

                    <!--<li class="nav-item {{ request()->is('admin/articles*') ? 'active' : '' }}">-->
                    <!--    <a href="{{ route('articles.index') }}">-->
                    <!--        <i class="fa fa-newspaper-o"></i>-->
                    <!--        <span class="menu-title">Business History Elements</span>-->
                    <!--    </a>-->
                    <!--</li>-->

                    <!-- Leads -->
                    <li class="nav-item {{ request()->is('admin/leads*') ? 'active' : '' }}">
                        <a href="{{ route('leads.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Leads</span>
                        </a>
                    </li>

                    <!-- Contact Us -->
                    <li class="nav-item {{ request()->is('admin/contact-us*') ? 'active' : '' }}">
                        <a href="{{ route('contact-us.index') }}">
                            <i class="fa fa-list"></i>
                            <span class="menu-title">Contact Us</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</div>
