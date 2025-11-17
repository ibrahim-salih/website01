<header class="main-header header-style-one">
    <div class="outer-box">
        <div class="header-lower anim-fade-move" data-delay="0.25">
            <div class="inner-container">
                <!-- Main box -->
                <div class="main-box">
                    <div class="logo-box">
                        @if(!empty($webDetails->logo))
                        @if(File::exists(public_path($webDetails->logo)))
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @else
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @endif
                        @else
                        <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                        @endif
                    </div>

                    <!--Nav Box-->
                    <div class="nav-outer">
                        <nav class="nav main-menu">
                            <ul class="navigation">
                                <li class="current "><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                                <li class="dropdown "><a href="{{ route('about-us') }}">{{__('site/home.about us')}}</a>
                                    <ul>
                                        <li><a href="{{ route('team') }}">{{__('site/home.team')}}</a></li>
                                        <li><a href="{{ route('testimonials') }}">{{__('site/home.testimonials')}}</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="{{ url('/sections')}}">{{__('site/home.our service')}}</a>
                                    <ul>
                                        @foreach($headerSections as $hSection)
                                        <li><a href="{{ url('/section/'.$hSection->slug)}}">{!! html_entity_decode ($hSection->title) !!}</a></li>
                                        @endforeach
                                        <li><a href="{{ url('/sections')}}">{{__('site/home.allcategories')}}</a></li>
                                    </ul>
                                </li>
                                <li class=""><a href="{{ route('projects') }}">{{__('site/home.projects')}}</a></li>
                                <li class=""><a href="{{ route('blogs') }}">{{__('site/home.blogs')}}</a></li>
                                <li><a href="{{ route('contactUS') }}">{{__('site/home.contact-us')}}</a></li>
                                <li class="dropdown">
                                    <a href="javascript:;">
                                        @if (App::getLocale() == 'ar')
                                        اللغة
                                        @else
                                        Language
                                        @endif
                                    </a>
                                    <ul>
                                        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                        <li><a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">{{ $properties['native'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <!-- new -->
                         @if(Auth::guard('web')->check())
                        <div class="p-2 mb-1">
                            <ul class="nav navbar-nav me-auto mb-2 mb-lg-0 ">
                                <li class="dropdown nav-item">
                                    <a class="dropdown-toggle nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="mr-1">{{__('admin/header.hi')}} ,
                                            <span class="user-name text-bold-700">{{ Auth::guard('web')->user()->name }}</span>
                                        </span>
                                        <span class="avatar avatar-online">
                                            @if(Auth::guard('web')->user()->image!= null || Auth::guard('web')->user()->image!= '')
                                            @if(File::exists(public_path(Auth::guard('web')->user()->image)))
                                            <img src="{{ url(Auth::guard('web')->user()->image) }}" class="rounded" style="width: 50px;" alt="image">
                                            @else
                                            <img src="{{ url('uploads/cookers/no-image.png') }}" class="rounded" style="width: 50;" alt="image">
                                            @endif
                                            @else
                                            <img src="{{ url('uploads/cookers/no-image.png') }}" class="rounded" style="width: 50;" alt="image">
                                            @endif
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('user.welcome') }}"> <i class="fa-solid fa-user"></i> {{__('admin/main.dashboard')}}</a></li>
                                        <li><a class="dropdown-item" href="{{ route('user.logout')}}"> <i class="fas fa-power-off"></i> {{__('admin/header.logout')}}</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        @endif
                        <!-- new -->

                        <!-- Outer Box -->
                        <div class="action-box">
                            <!-- <button class="ui-btn search-btn">
                                <i class="icon fal fa-search"></i>
                            </button> -->

                            <!-- Mobile Nav toggler -->
                            <div class="mobile-nav-toggler">
                                <div class="shape-line-img"><img class="icon-img"
                                        src="{{asset('front')}}/images/icons/shape-line-icon.png" alt="" /></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        <nav class="menu-box">
            <div class="upper-box">
                <!-- <div class="nav-logo">
                    <a href="index.php"><img src="{{asset('front')}}/images/logo-2.png" alt="" /></a>
                </div> -->
                @if(!empty($webDetails->logo))
                @if(File::exists(public_path($webDetails->logo)))
                <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="image" title="{{ $webDetails->siteName }}"></a></div>
                @else
                <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="image" title="{{ $webDetails->siteName }}"></a></div>
                @endif
                @else
                <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="image" title="{{ $webDetails->siteName }}"></a></div>
                @endif
                <div class="close-btn"><i class="icon fa fa-times"></i></div>
            </div>
            <!-- new -->
                         @if(Auth::guard('web')->check())
                        <div class="p-2 mb-1">
                            <ul class="nav navbar-nav me-auto mb-2 mb-lg-0 ">
                                <li class="dropdown nav-item">
                                    <a class="dropdown-toggle nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="mr-1">{{__('admin/header.hi')}} ,
                                            <span class="user-name text-bold-700">{{ Auth::guard('web')->user()->name }}</span>
                                        </span>
                                        <span class="avatar avatar-online">
                                            @if(Auth::guard('web')->user()->image!= null || Auth::guard('web')->user()->image!= '')
                                            @if(File::exists(public_path(Auth::guard('web')->user()->image)))
                                            <img src="{{ url(Auth::guard('web')->user()->image) }}" class="rounded" style="width: 50px;" alt="image">
                                            @else
                                            <img src="{{ url('uploads/cookers/no-image.png') }}" class="rounded" style="width: 50;" alt="image">
                                            @endif
                                            @else
                                            <img src="{{ url('uploads/cookers/no-image.png') }}" class="rounded" style="width: 50;" alt="image">
                                            @endif
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('user.welcome') }}"> <i class="fa-solid fa-user"></i> {{__('admin/main.dashboard')}}</a></li>
                                        <li><a class="dropdown-item" href="{{ route('user.logout')}}"> <i class="fas fa-power-off"></i> {{__('admin/header.logout')}}</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        @endif
                        <!-- new -->
            <ul class="navigation clearfix">
                <!--Keep This Empty / Menu will come through Javascript-->
            </ul>
            <ul class="contact-list-one">
                <li>
                    <i class="icon lnr-icon-envelope1"></i>
                    <span class="title">{{__('site/home.get touch')}}</span>
                    <div class="text"><a href="javascript:;">{{ $contactDetails->email }}</a></div>
                </li>
            </ul>
            <ul class="social-links">
                <li>
                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->twitter }}"><i class="icon fab fa-twitter"></i></a>
                </li>
                <li>
                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}"><i class="icon fab fa-facebook-f"></i></a>
                </li>
                <li>
                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}"><i class="icon fab fa-instagram"></i></a>
                </li>
                <li>
                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->linkdn }}"><i class="icon fab fa-linkedin"></i></a>
                </li>
            </ul>
        </nav>
        
    </div>
    <!-- End Mobile Menu -->

    <!-- Header Search -->
    <div class="search-popup">
        <span class="search-back-drop"></span>
        <button class="close-search"><span class="fa fa-times"></span></button>

        <div class="search-inner">
            <form method="post" action="index.php">
                <div class="form-group">
                    <input type="search" name="search-field" value="" placeholder="Search333..." required="" />
                    <button type="submit"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>
    <!-- End Header Search -->

    <!-- Sticky Header  -->
    <div class="sticky-header">
        <div class="auto-container">
            <div class="inner-container">
                <!--Logo-->
                <!-- <div class="logo"><a href="index.php" title=""><img src="{{asset('front')}}/images/logo-2.png" alt="" title=""></a>
                </div> -->
                @if(!empty($webDetails->logo))
                @if(File::exists(public_path($webDetails->logo)))
                <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
                @else
                <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                @endif
                @else
                <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                @endif

                <!--Right Col-->
                <div class="nav-outer">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <div class="navbar-collapse show collapse clearfix">
                            <ul class="navigation clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </ul>
                        </div>
                    </nav>
                    <!-- Main Menu End-->

                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Sticky Menu -->
</header>