<header class="main-header {{ Session::get('page') === 'index' ? 'header-style-one' : 'header-style-two'}}">

    <!-- Header Lower -->
    <div class="header-lower">
        <div class="auto-container">
            <div class="inner-container">
                <div class="d-flex justify-content-between align-items-center">

                    <!-- Logo Box -->
                    <div class="logo-box">
                        @if(!empty($webDetails->logo))
                        @if(File::exists(public_path($webDetails->logo)))
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @else
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @endif
                        @else
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @endif
                    </div>

                    <div class="nav-outer d-flex flex-wrap">
                        <!-- Main Menu -->
                        <nav class="main-menu navbar-expand-md">
                            <div class="navbar-header">
                                <!-- Toggle Button -->
                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>

                            <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li class=""><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                                    <li class="dropdown"><a href="{{ route('about-us') }}">{{__('site/home.about us')}}</a>
                                        <ul>
                                            <li><a href="{{ route('about-us') }}">{{__('site/home.about us')}}</a></li>
                                            <li><a href="{{ route('ourTeam') }}">{{__('site/home.team')}}</a></li>
                                            <li><a href="{{ route('testimonials') }}">{{__('site/home.testimonials')}}</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="{{ route('sections')}}">{{__('site/home.our service')}}</a>
                                        <ul>
                                            @foreach($headerSections as $hSection)
                                            <li><a href="{{ url('/section/'.$hSection->slug)}}">{!! html_entity_decode ($hSection->title) !!}</a></li>
                                            @endforeach
                                            <li><a href="{{ url('/sections')}}">{{__('site/home.allcategories')}}</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('projects') }}">{{__('site/home.projects')}}</a></li>

                                    <li><a href="{{ route('videos') }}">{{__('site/home.videos')}}</a></li>
                                    <li><a href="{{ route('contactUS') }}">{{__('site/home.contact-us')}}</a></li>
                                    <li class="dropdown"><a href="javascript:;">
                                            @if (App::getLocale() == 'ar')
                                            اللغة
                                            @else
                                            language
                                            @endif
                                        </a>
                                        <ul>
                                            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                            <li><a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">{{ $properties['native'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>

                    <!-- Main Menu End-->
                    <div class="outer-box d-flex align-items-center flex-wrap">

                        <!-- Phone Box -->
                        <a href="javascript:;" class="header-phone_box">
                            <span class="fa-classic fa-solid fa-phone"></span>
                            {{ $contactDetails->mobile }}
                        </a>

                        <!-- Search Btn -->
                        <!-- <div class="search-box-btn search-box-outer"><span class="icon fa fa-search"></span></div> -->

                        <!-- About Widget -->
                        <span class="about-widget">
                            <span class="hamburger">
                                <span class="top-bun"></span>
                                <span class="meat"></span>
                                <span class="bottom-bun"></span>
                            </span>
                        </span>

                        <!-- Button Box -->
                        <div class="main-header_button">
                            <a href="{{ route('about-us') }}" class="theme-btn btn-style-one">
                                <span class="btn-wrap">
                                    <span class="text-one">{{__('site/home.get touch')}}<i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                    <span class="text-two">{{__('site/home.get touch')}}<i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>

                        <!-- Mobile Navigation Toggler -->
                        <div class="mobile-nav-toggler"><span class="icon fa-classic fa-solid fa-bars fa-fw"></span></div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--End Header Lower-->

    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <div class="close-btn"><span class="icon fa-xmark"></span></div>

        <nav class="menu-box">
            @if(!empty($webDetails->logo))
            @if(File::exists(public_path($webDetails->logo)))
            <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
            @else
            <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
            @endif
            @endif
            <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
        </nav>
    </div>
    <!-- End Mobile Menu -->

</header>