@include('website.layouts.head')

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div id="preloader">
            @if (App::getLocale() == 'en')
            <div class="preloader-loaded light">
                <div class="text-preloader-outer">
                    <div class="text-preloading">
                        <span class="text-split" data-text="P">P</span>
                        <span class="text-split" data-text="H">H</span>
                        <span class="text-split" data-text="A">A</span>
                        <span class="text-split" data-text="R">R</span>
                        <span class="text-split" data-text="A">A</span>
                        <span class="text-split" data-text="O">O</span>
                        <span class="text-split" data-text="H">H</span>
                        <span class="text-split" data-text="S">S</span>
                    </div>
                </div>
                <div class="preloader-slide slide-left"></div>
                <div class="preloader-slide slide-right"></div>
            </div>
            @else
            <div class="preloader-loaded light">
                <div class="text-preloader-outer">
                    <div class="text-preloading">
                        <span class="text-split" data-text="P">ا</span>
                        <span class="text-split" data-text="H">لـ</span>
                        <span class="text-split" data-text="A">فـ</span>
                        <span class="text-split" data-text="R">ر</span>
                        <span class="text-split" data-text="A">ا</span>
                        <span class="text-split" data-text="O">عـ</span>
                        <span class="text-split" data-text="H">نـ</span>
                        <span class="text-split" data-text="S">ـه</span>
                    </div>
                </div>
                <div class="preloader-slide slide-left"></div>
                <div class="preloader-slide slide-right"></div>
            </div>
            @endif
        </div>

        <!-- Wrapper Shape -->
        <div class="page-wrapper-shape">
            <div class="anim-icons">
                <div class="image-1"><img src="{{asset('front')}}/images/icons/section-bg-shape1.png" alt="" /></div>
                <div class="image-2"><img src="{{asset('front')}}/images/icons/section-bg-shape2.png" alt="" /></div>
            </div>
        </div>
        <!-- End Wrapper Shape -->
        <!-- Main Header-->
        @include('website.layouts.header')

        <!--End Main Header -->
        <!-- Banner Section One-->
        <section class="banner-section-one">
            <div class="banner-slider">
                <!-- Slide Item -->
                @foreach($sliders as $key => $slide)
                <div class="banner-slide">
                    <div class="anim-icons">
                        <img class="image-1" src="{{asset('front')}}/images/icons/shape-style1.png" alt="" />
                        <img class="image-2 tm-gsap-animate-circle" data-fade-from="top" data-fade-offset="100"
                            data-ease="bounce" src="{{asset('front')}}/images/icons/shape-style4.png" alt="" />
                        <img class="image-3" src="{{asset('front')}}/images/icons/shape-style43.png" alt="" />
                    </div>
                    <div class="container">
                        <div class="outer-box">
                            <div class="row">
                                <div class="content-box col-12">
                                    <div class="inner-box">
                                        <div class="title-box">
                                            <h1 class="title tm-split-text split-in-right">
                                                {!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->title),0, 50) !!} <img class="shape-image-2"
                                                        src="{{asset('front')}}/images/icons/shape-style3.png" alt="" />
                                                    <!-- <br />powering -->
                                                    <!-- <span><img class="shape-image-1" src="{{asset('front')}}/images/icons/shape-style2.png" alt="" />
                                                         your solutions</span> -->
                                            </h1>
                                            <!-- <h1 class="title tm-split-text split-in-right">{{ $slide->title }}</h1> -->
                                        </div>
                                        <div class="image-box">
                                            <!-- <figure class="image-1 anim-fade-move" data-fade-from="right"><img
                                                    src="{{asset('front')}}/images/banner/banner1-1.jpg" alt="Image" /></figure> -->
                                            @if(!empty($slide->image))
                                            @if(File::exists(public_path($slide->image)))
                                            <figure class="image-1 anim-fade-move" data-fade-from="right"><img
                                                    src="{{ asset($slide->image) }}" alt="Image" />
                                                @else
                                                <figure class="image-1 anim-fade-move" data-fade-from="right"><img
                                                        src="{{asset('front')}}/images/banner/banner1-1.jpg" alt="Image" /></figure>
                                                @endif
                                                @endif
                                                <div class="customer-info anim-fade-move" data-fade-from="right"
                                                    data-delay="0.05">
                                                    <div class="image-box">
                                                        <a href="page-contact.php"><img src="{{asset('front')}}/images/resource/customer1.png"
                                                                alt="" /></a>
                                                    </div>
                                                    <div class="count-outer">
                                                        <div class="count-box"><span class="count-text" data-speed="3000"
                                                                data-stop="156">0</span>k</div>
                                                        <div class="count-title">{{__('site/home.satisfied')}} <br />{{__('site/home.customers')}}</div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        <!--End Banner Section One -->
        <!-- About Section Six -->
        <section class="about-section-six">
            <div class="anim-icons">
                <div class="image-1 anim-fade-move" data-fade-from="right"><img
                        src="{{asset('front')}}/images/icons/theme-icon29.png" alt="" /></div>
                <div class="image-2 tm-gsap-img-parallax" data-fade-from="right"><img
                        src="{{asset('front')}}/images/icons/theme-icon30.png" alt="" /></div>
                <div class="image-3"><img src="{{asset('front')}}/images/icons/shape-style64.png" alt="" /></div>
            </div>
            <div class="container">
                <div class="outer-box">
                    <div class="sec-title">
                        <span class="sub-title"><img class="icon-img" src="{{asset('front')}}/images/icons/sub-title-shape.png"
                                alt="" />{{__('site/home.about us')}}</span>
                        <h2 class="title anim-text-flip-move">{{ $aboutDetails->about_title }}
                            <span class="color1">{{ $aboutDetails->about_title2 }}</span>
                        </h2>
                    </div>
                    <div class="row">
                        <div class="content-column col-lg-7">
                            <div class="inner-colmun">
                                <div class="content-box">
                                    <div class="text anim-fade-move">{!! Str::limit($aboutDetails->about_description, 247) !!}</div>
                                    <div class="user-info-box anim-fade-move">
                                        <a href="{{ route('about-us') }}" class="theme-btn btn-style-four">
                                            <span class="btn-title">{{__('site/home.readMore')}}</span>
                                            <span class="dot-box"><span class="dot-item"></span></span>
                                        </a>
                                        <div class="user-info">
                                            <div class="thumb">
                                                <img src="{{asset('front')}}/images/resource/user.png" alt="" />
                                            </div>
                                            <div class="info">
                                                <h6 class="name">{{__('site/home.Manager-Name')}}</h6>
                                                <span class="designation">{{__('site/home.Manager')}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="funfact-colmun col-lg-5">
                            <div class="inner-colmun">
                                <div class="funfact-block-two anim-fade-move" data-fade-from="left">
                                    <div class="inner-box">
                                        <div class="shape-icon">
                                            <i class="icon flaticon-scribble"></i>
                                        </div>
                                        <div class="count-box"><span class="count-text" data-speed="3000"
                                                data-stop="{{ $aboutDetails->staf }}">0</span>+</div>
                                        <div class="text">{{__('site/home.team2')}}.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End About Section Six -->
        <!-- Services Section -->
        <section class="services-section">
            <div class="anim-icons">
                <div class="image-1"><img src="{{asset('front')}}/images/icons/shape-style15.png" alt="" /></div>
            </div>
            <div class="container">
                <div class="sec-title">
                    <span class="sub-title"><img class="icon-img" src="{{asset('front')}}/images/icons/sub-title-shape.png"
                            alt="" />{{__('site/home.our service')}}</span>
                    <h2 class="title title-image anim-text-flip-move">
                        {{__('site/home.our service2')}} <br />{{__('site/home.our service4')}} <span class="color1"><img class="shape-image-1"
                                src="{{asset('front')}}/images/icons/title-image.png" alt="" /> {{__('site/home.our service3')}}</span>
                    </h2>
                </div>
                <div class="outer-box p-0">
                    <div class="swiper-outer">
                        <div class="swiper services-swiper">
                            <div class="swiper-wrapper">
                                @foreach($lastServices as $key => $lservice)
                                <div class="swiper-slide">
                                    <!-- Service Block -->
                                    <div class="service-block anim-fade-move" data-fade-from="right" data-delay="0.15">
                                        <div class="inner-box">
                                            <div class="image-box">
                                                @if(!empty($lservice->image))
                                                @if(File::exists(public_path($lservice->image)))
                                                <img src="{{ asset($lservice->image) }}" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" />
                                                <img src="{{ asset($lservice->image) }}" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" />
                                                @else
                                                <img src="{{asset('front')}}/images/resource/service1-1.jpg" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" />
                                                <img src="{{asset('front')}}/images/resource/service1-1.jpg" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" />
                                                @endif
                                                @endif
                                                <div class="icon-box">
                                                    <img class="icon-img" src="{{asset('front')}}/images/icons/theme-icon1.png"
                                                        alt="icon" />
                                                </div>
                                            </div>
                                            <div class="content-box">
                                                <h4 class="title"><a href="{{ url('/service-detail/'.$lservice->slug)}}">{{ $lservice->title }}</a></h4>
                                                <div class="text">{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$lservice->description),0, 50) !!}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="swiper-arry">
                        <button class="arry-prev swiper-arry-prev"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="arry-next swiper-arry-next"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="bottom-text anim-fade-move" data-fade-from="left">
                    <span>{{__('site/home.contact')}}</span>
                    <div class="text">{{__('site/home.ask')}}</div>
                    <a class="btn-link" href="{{ route('contactUS') }}">{{__('site/home.y-q')}}</a>
                </div>
            </div>
        </section>
        <!-- End Services Section-->
        <!-- Work Section Skills-->
        <section class="work-section">
            <div class="anim-icons">
                <div class="image-1"><img src="{{asset('front')}}/images/icons/dotted-map-4.png" alt="" /></div>
            </div>
            <!-- Marquee -->
            <div class="marquee anim-fade-move">
                <div class="marquee-group">
                    <div class="text">{{__('site/home.Skills')}} <span class="color1">&amp; {{__('site/home.Working area')}} </span></div>
                </div>
                <div aria-hidden="true" class="marquee-group">
                    <div class="text">{{__('site/home.Skills2')}} <span class="color1">&amp; {{__('site/home.Working area2')}} </span></div>
                </div>
            </div>
            <!-- End Marquee Section -->
            <div class="large-container">
                <div class="outer-box">
                    <div class="row gx-50">
                        <!-- 6 row start delay=200 -> +100 -->
                        <!-- Skill Block 1 -->
                        @foreach($skills as $val => $skill)
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                            @if($val == 0)
                            <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                                @elseif($val == 1)
                                <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                                    @elseif($val == 2)
                                    <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
                                        @elseif($val == 3)
                                        <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                                            @elseif($val == 4)
                                            <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="700">
                                                @elseif($val == 5)
                                                <div class="work-block" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                                                    @endif
                                                    <div class="inner-box">
                                                        @if(!empty($skill->image))
                                                        @if(File::exists(public_path($skill->image)))
                                                        <span class="icon"><img src="{{ asset($skill->image) }}" alt="" /></span>
                                                        @else
                                                        <span class="icon"><img src="{{asset('front')}}/images/resource/wa-sketch.png" alt="" /></span>
                                                        @endif
                                                        @endif
                                                        <span class="count">{{ $skill->total }}%</span>
                                                        <h4 class="title">{{ $skill->title }}</h4>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                            <!-- Skill Block 2-->
                                            <!-- Skill Block 3-->
                                            <!-- Skill Block 4-->
                                            <!-- Skill Block 5-->
                                            <!-- Skill Block 6-->

                                        </div>
                                    </div>
                                </div>
        </section>
        <!-- End Work Section -->
        <!-- Projects Section -->
        <section class="projects-section">
            <div class="anim-icons">
                <div class="image-1 tm-gsap-img-parallax"><img src="{{asset('front')}}/images/icons/shape-style20.png" alt="" />
                </div>
                <div class="image-2 tm-gsap-img-parallax"><img src="{{asset('front')}}/images/icons/shape-style21.png" alt="" />
                </div>
            </div>
            <div class="container">
                <div class="sec-title pb-5">
                    <div class="row content-row">
                        <div class="col-lg-6">
                            <span class="sub-title anim-text-flip-move"><img class="icon-img"
                                    src="{{asset('front')}}/images/icons/sub-title-shape.png" alt="" />{{__('site/home.projects')}}</span>
                            <h2 class="title anim-text-split-char">{{__('site/home.l projects2')}} <span class="color1">{{__('site/home.our projects')}}</span></h2>
                        </div>
                        <div class="col-lg-5 offset-lg-1">
                            <div class="left-content">
                                <div class="text anim-text-flip-move">{{__('site/home.callDemo2')}}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Project Block -->
                    @foreach($projects as $val => $project)
                    <div class="project-block scroll-text anim-fade-move col-lg-6 col-md-6" data-fade-from="top">
                        <div class="inner-box scroll-anim-top">
                            <div class="image-box">
                                <?php $image_path = 'uploads/projects/thumbnail/' . $project->image; ?>
                                @if(!empty($image_path))
                                @if(File::exists(public_path($image_path)))
                                <figure class="image">
                                    <a href="{{ url('/project-detail/'.$project->slug)}}">
                                        <img src="{{ asset($image_path) }}" alt="Image" title="{{ $project->cltname }}" />
                                        <img src="{{ asset($image_path) }}" alt="Image" title="{{ $project->cltname }}" />
                                    </a>
                                </figure>
                                @else
                                <figure class="image">
                                    <a href="{{ url('/project-detail/'.$project->slug)}}">
                                        <img src="{{asset('front')}}/images/resource/project1-1.jpg" alt="Image" title="{{ $project->cltname }}" />
                                        <img src="{{asset('front')}}/images/resource/project1-1.jpg" alt="Image" title="{{ $project->cltname }}" />
                                    </a>
                                </figure>
                                @endif
                                @endif
                            </div>
                            <div class="content-box">
                                <h4 class="title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
                                <div class="text">{{ $project->section->title }} - {{ \Carbon\Carbon::parse($project->created_at)->format('Y') }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="btn-box anim-fade-move" data-fade-from="top">
                    <a href="{{ route('projects') }}" class="btn-link anim-fade-move" data-fade-from="top"
                        data-ease="bounce">{{__('site/home.Load More')}} <img class="icon-img" src="{{asset('front')}}/images/icons/theme-icon4.png"
                            alt="" /></a>
                </div>
            </div>
        </section>
        <!--End Projects Section -->
        <!-- Video Section -->
        <section class="video-section">
            <!-- <div class="bg bg-image" style="background-image: url({{asset('front')}}/images/background/bg-video4.jpg)"></div> -->
            <div class="container">
                <!-- <div class="video-outer"> -->
                @if(!empty($aboutDetails->vurl))
                <!-- <a href="{{ $aboutDetails->vurl }}" class="play-now" data-fancybox="gallery"
                        data-caption="">
                        <i class="icon fa-solid fa-play"></i>
                        <span class="ripple"></span>
                    </a> -->
                <video autoplay muted controls class="video img-fluid" >
                    <source src="{{ asset('tabkha01.mp4') }}" type="video/mp4" >
                    <source src="{{ asset('tabkha01.mp4') }}" type="video/ogg">
                    Your browser does not support the video tag.
                </video>
                @else
                <video autoplay muted controls class="video img-fluid">
                    <source src="{{ asset('tabkha01.mp4') }}" type="video/mp4" style="max-width: 100%; height: auto;">
                    <source src="{{ asset('tabkha01.mp4') }}" type="video/ogg">
                    Your browser does not support the video tag.
                </video>
                <!-- <a href="https://www.youtube.com/watch?v=Fvae8nxzVz4" class="play-now" data-fancybox="gallery"
                    data-caption="">
                    <i class="icon fa-solid fa-play"></i>
                    <span class="ripple"></span>
                </a>

                </video> -->
                @endif
                <!-- <h2 class="title">{{__('site/home.most')}} <br />{{__('site/home.most2')}}</h2> -->
            <!-- </div> -->
    </div>
    </section>
    <!-- End Video Section -->
    <!-- Team Awards Section -->
    <section class="team-awards-section-three">
        <div class="anim-icons">
            <div class="image-1"><img src="{{asset('front')}}/images/icons/shape-style22.png" alt="" /></div>
        </div>
        <div class="container">
            <div class="outer-box">
                <div class="star-icon animation__rotateX"><img src="{{asset('front')}}/images/icons/theme-icon32.png" alt="" />
                </div>
                <div class="row">
                    <div class="content-column col-lg-12 col-xl-4">
                        <div class="sec-title">
                            <span class="sub-title wow fadeInUp"><img class="icon-img"
                                    src="{{asset('front')}}/images/icons/sub-title-shape.png" alt="" />{{__('site/home.Achievements')}} </span>
                            @if (App::getLocale() == 'en')
                            <h2 class="title wow fadeInUp">{{__('site/home.Company')}} <span
                                    class="theme-color1">{{__('site/home.Achievements')}}</span></h2>
                            @else
                            <h2 class="title wow fadeInUp">{{__('site/home.Achievements')}} <span
                                    class="theme-color1">{{__('site/home.Company')}}</span></h2>
                            @endif
                        </div>
                        <div class="text-box">
                            <!-- <div class="text">Duis aute lorem ipsum is simply free text available in the market
                                    reprehen.</div> -->
                            <figure class="image1 tm-gsap-img-parallax"><img
                                    src="{{asset('front')}}/images/resource/award2-3.png" alt="" /></figure>
                        </div>
                    </div>
                    <div class="block-clomun col-lg-12 col-xl-8">
                        <!-- Award Block -->
                        <div class="team-award-block-three anim-fade-move" data-delay="0.20">
                            <div class="inner-box active">
                                <div class="content-box">
                                    <div class="title-box">
                                        <div class="serial-no">01</div>
                                        <h4 class="title">Awwwards Interior <br />Excellence</h4>
                                    </div>
                                    <div class="award-date">2018</div>
                                    <div class="icon"><i class="fa-solid fa-plus"></i></div>
                                </div>
                            </div>
                        </div>
                        <!-- Award Block -->
                        <div class="team-award-block-three anim-fade-move" data-delay="0.40">
                            <div class="inner-box">
                                <div class="content-box">
                                    <div class="title-box">
                                        <div class="serial-no">02</div>
                                        <h4 class="title">FWA, <br />Site of the Day</h4>
                                    </div>
                                    <div class="award-date">2019</div>
                                    <div class="icon"><i class="fa-solid fa-plus"></i></div>
                                </div>
                            </div>
                        </div>
                        <!-- Award Block -->
                        <div class="team-award-block-three anim-fade-move" data-delay="0.50">
                            <div class="inner-box">
                                <div class="content-box">
                                    <div class="title-box">
                                        <div class="serial-no">03</div>
                                        <h4 class="title">Creative Agencies <br />Worldwide</h4>
                                    </div>
                                    <div class="award-date">2020</div>
                                    <div class="icon"><i class="fa-solid fa-plus"></i></div>
                                </div>
                            </div>
                        </div>
                        <!-- Award Block -->
                        <div class="team-award-block-three anim-fade-move" data-delay="0.50">
                            <div class="inner-box">
                                <div class="content-box">
                                    <div class="title-box">
                                        <div class="serial-no">04</div>
                                        <h4 class="title">Awesome <br />business models</h4>
                                    </div>
                                    <div class="award-date">2022</div>
                                    <div class="icon"><i class="fa-solid fa-plus"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Team Awards Section -->
    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <div class="outer-box">
            <div class="anim-icons">
                <div class="image-1 circleZoom"><img src="{{asset('front')}}/images/icons/shape-style50.png" alt="image" />
                </div>
                <div class="image-2"><img src="{{asset('front')}}/images/icons/shape-style51.png" alt="image" /></div>
            </div>
            <div class="container">
                <div class="sec-title">
                    <div class="row">
                        <div class="col-xxl-6 col-xl-7 col-lg-8">
                            <span class="sub-title"><img class="icon-img"
                                    src="{{asset('front')}}/images/icons/sub-title-shape.png" alt="" />{{__('site/home.testimonials')}}</span>
                            <h2 class="title">{{__('site/home.testimonials2')}} <br /> <span class="color1">{{__('site/home.testimonials3')}}</span></h2>
                        </div>
                        <div class="col-xxl-5 col-xl-5 col-lg-4 offset-xxl-1">
                            <p class="text">{{__('site/home.Tailored Marketing Solutions')}}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="review-box">
                            <div class="bg-shape1"><img src="{{asset('front')}}/images/icons/shape-style6.png" alt="image" />
                            </div>
                            <div class="title">4.8</div>
                            <div class="rating">
                                <i class="icon fa-solid fa-star"></i>
                                <i class="icon fa-solid fa-star"></i>
                                <i class="icon fa-solid fa-star"></i>
                                <i class="icon fa-solid fa-star"></i>
                                <i class="icon fa-solid fa-star"></i>
                            </div>
                            <!-- <div class="text">Eiusmod tempor incididunt ut labore et dolore magna aliqua.</div> -->
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="swiper testimonial-swiper-one">
                            <div class="swiper-wrapper">
                                @foreach($testimonials as $key => $testimonial)
                                <div class="swiper-slide">
                                    <div class="testimonial-block">
                                        <div class="inner-box">
                                            <div class="quote-icon">
                                                <svg width="272" height="272" viewBox="0 0 272 272" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M56.0827 163.548C50.5004 177.635 41.6768 191.58 29.8606 205.002C26.1003 209.273 25.623 215.37 28.6735 220.172C31.0227 223.866 34.9738 225.97 39.1574 225.97C40.3361 225.97 41.5357 225.804 42.7185 225.46C67.762 218.142 126.179 192.153 127.748 109.078C128.354 77 104.891 49.4415 74.3404 46.337C57.5021 44.6519 40.6557 50.1221 28.1714 61.4071C15.6704 72.7044 8.49854 88.8328 8.49854 105.663C8.49854 133.74 28.4287 158.294 56.0827 163.548ZM39.5683 74.02C47.508 66.844 57.5021 63.0215 68.0982 63.0215C69.5965 63.0215 71.1072 63.0962 72.6221 63.2538C94.4407 65.466 111.188 85.4543 110.748 108.755C109.664 166.238 78.5406 192.115 52.7666 203.691C60.9221 192.659 67.3304 181.312 71.8875 169.811C73.6638 165.333 73.3692 160.327 71.0823 156.077C68.6875 151.62 64.4167 148.457 59.374 147.399C39.7427 143.294 25.4985 125.738 25.4985 105.663C25.4985 93.6348 30.6284 82.1009 39.5683 74.02Z"
                                                        fill="white" fill-opacity="0.05" />
                                                    <path
                                                        d="M164.42 220.173C166.769 223.866 170.721 225.971 174.904 225.971C176.083 225.971 177.278 225.805 178.465 225.46C203.509 218.143 261.921 192.153 263.49 109.079C264.088 77.0007 240.63 49.442 210.075 46.3376C193.216 44.6235 176.398 50.1186 163.914 61.4077C151.413 72.705 144.241 88.8334 144.241 105.663C144.241 133.741 164.171 158.294 191.821 163.549C186.235 177.648 177.411 191.593 165.599 205.007C161.839 209.282 161.366 215.375 164.42 220.173ZM207.626 169.82C209.402 165.342 209.112 160.336 206.829 156.086C204.43 151.625 200.163 148.462 195.117 147.4C175.485 143.295 161.241 125.739 161.241 105.663C161.241 93.6312 166.371 82.1015 175.311 74.0206C183.246 66.8446 193.241 63.0221 203.841 63.0221C205.335 63.0221 206.846 63.0968 208.365 63.2545C230.179 65.4666 246.93 85.4549 246.49 108.755C245.411 166.242 214.283 192.116 188.509 203.691C196.661 192.668 203.06 181.321 207.626 169.82Z"
                                                        fill="white" fill-opacity="0.05" />
                                                </svg>
                                            </div>
                                            <div class="rating">
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                            </div>
                                            <p class="text">{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$testimonial->description),0, 150) !!}</p>
                                            <div class="info-box">
                                                <div class="user-thumb">
                                                    @if(!empty($testimonial->image))
                                                    @if(File::exists(public_path($testimonial->image)))
                                                    <img class="user" src="{{ asset($testimonial->image) }}"
                                                        alt="image" title="{{ $testimonial->fullname }}" />
                                                    @else
                                                    <img class="user" src="{{asset('front')}}/images/resource/testi1-1.jpg"
                                                        alt="image" title="{{ $testimonial->fullname }}" />
                                                    @endif
                                                    @endif
                                                </div>
                                                <div class="user-info">
                                                    <h4 class="name">{{ $testimonial->fullname }}</h4>
                                                    <span class="designation">{{ $testimonial->job }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="testimonial-arry">
                                <button class="arry-prev testimonial-arry-prev"><i
                                        class="fa-light fa-arrow-left-long"></i></button>
                                <button class="arry-next testimonial-arry-next"><i
                                        class="fa-light fa-arrow-right-long"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Testimonial Section -->
    <!-- Process Section -->
    <section class="process-section">
        <div class="anim-icons">
            <div class="image-1 tm-gsap-img-parallax"><img src="{{asset('front')}}/images/icons/shape-style52.png"
                    alt="image" /></div>
        </div>
        <div class="scroll-text ">
            @if (App::getLocale() == 'en')
            <div class="title-stroke-text text2 fadeInUpBig"><span>{{__('site/home.Ourg')}}</span>{{__('site/home.Process')}} </div>
            @else
            <div class="title-stroke-text  fadeInUpBig"><span>{{__('site/home.Process')}}</span>{{__('site/home.Ourg')}} </div>
            @endif
        </div>
        <div class="container">
            <div class="outer-box">
                <div class="row">
                    <!-- Project Block -->
                    <div class="process-block col-xl-3 col-md-6">
                        <div class="inner-box">
                            <div class="title-box">
                                <div class="text">{{__('site/home.Step1')}}</div>
                            </div>
                            <div class="content-box">
                                <div class="icon-box"><img class="icon-img"
                                        src="{{asset('front')}}/images/icons/theme-icon5.png" alt="image" /></div>
                                <h4 class="title"><a href="page-project-details.php">{{__('site/home.StepT1')}}</a></h4>
                                <div class="text">{{__('site/home.StepD1')}}</div>
                                <div class="hover-lines"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Project Block -->
                    <div class="process-block col-xl-3 col-md-6">
                        <div class="inner-box">
                            <div class="title-box">
                                <div class="text">{{__('site/home.Step2')}}</div>
                            </div>
                            <div class="content-box">
                                <div class="icon-box"><img class="icon-img"
                                        src="{{asset('front')}}/images/icons/theme-icon6.png" alt="image" /></div>
                                <h4 class="title"><a href="page-project-details.php">{{__('site/home.StepT2')}}</a></h4>
                                <div class="text">{{__('site/home.StepD2')}}</div>
                                <div class="hover-lines"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Project Block -->
                    <div class="process-block col-xl-3 col-md-6">
                        <div class="inner-box">
                            <div class="title-box">
                                <div class="text">{{__('site/home.Step3')}}</div>
                            </div>
                            <div class="content-box">
                                <div class="icon-box"><img class="icon-img"
                                        src="{{asset('front')}}/images/icons/theme-icon7.png" alt="image" /></div>
                                <h4 class="title"><a href="page-project-details.php">{{__('site/home.StepT3')}}</a></h4>
                                <div class="text">{{__('site/home.StepD3')}}</div>
                                <div class="hover-lines"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Project Block -->
                    <div class="process-block col-xl-3 col-md-6">
                        <div class="inner-box">
                            <div class="title-box">
                                <div class="text">{{__('site/home.Step4')}}</div>
                            </div>
                            <div class="content-box">
                                <div class="icon-box"><img class="icon-img"
                                        src="{{asset('front')}}/images/icons/theme-icon8.png" alt="image" /></div>
                                <h4 class="title"><a href="page-project-details.php">{{__('site/home.StepT4')}}</a></h4>
                                <div class="text">{{__('site/home.StepD4')}}</div>
                                <div class="hover-lines"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Projects Section -->
    <!-- Blog Section -->
    <section class="blog-section">
        <div class="container">
            <div class="sec-title">
                <div class="row">
                    <div class="col-lg-7">
                        <span class="sub-title wow fadeInUp"><img class="icon-img"
                                src="{{asset('front')}}/images/icons/sub-title-shape.png" alt="image" /> {{__('site/home.blogs1')}}</span>
                        <h2 class="title wow fadeInUp">{{__('site/home.blogs2')}} <br />{{__('site/home.blogs3')}} <span>& {{__('site/home.blogs4')}}</span>
                        </h2>
                    </div>
                    <div class="col-lg-5">
                        <div class="text ps-lg-5 mt-lg-5">{{__('site/home.expertise')}}</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- News Block delay ++ 200 -->
                @foreach($blogs as $key => $blog)
                @if($key == 0)
                <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    @elseif($key == 1)
                    <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                        @elseif($key == 2)
                        <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                            @endif
                            <div class="inner-box">
                                <div class="image-box">
                                    @if(!empty($blog->image))
                                    @if(File::exists(public_path($blog->image)))
                                    <figure class="image">
                                        <a href="{{ url('/blog-detail/'.$blog->slug)}}">
                                            <img src="{{ asset($blog->image) }}" alt="Image" />
                                            <img src="{{ asset($blog->image) }}" alt="Image" />
                                        </a>
                                    </figure>
                                    @else
                                    <figure class="image">
                                        <a href="{{ url('/blog-detail/'.$blog->slug)}}">
                                            <img src="{{asset('front')}}/images/resource/blog1-1.jpg" alt="Image" />
                                            <img src="{{asset('front')}}/images/resource/blog1-1.jpg" alt="Image" />
                                        </a>
                                    </figure>
                                    @endif
                                    @endif
                                </div>
                                <div class="content-box">
                                    <h4 class="title"><a href="{{ url('/blog-detail/'.$blog->slug)}}">{{ $blog->title }}</a></h4>
                                    <a class="btn-link-style1" href="{{ url('/blog-detail/'.$blog->slug)}}"><span class="btn-title">{{__('site/home.Load More')}}</span> <i class="icon fa-light fa-arrow-down-right"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <!-- News Block -->
                    </div>
                </div>
    </section>
    <!--End Blog Section -->
    <!-- Call To Action Section Two -->
    <section class="cta-section-two">
        <div class="anim-icons">
            <div class="image-1 tm-gsap-animate-circle"><img src="{{asset('front')}}/images/icons/shape-style23.png"
                    alt="image" />
            </div>
            <div class="image-2"><img src="{{asset('front')}}/images/icons/dotted-map-5.png" alt="" /></div>
        </div>
        <div class="container">
            <div class="outer-box">
                <div class="sec-title text-center">
                    <h2 class="title">{{__('site/home.payOnce')}} <br /><span class="color1">{{__('site/home.payYear')}}</span></h2>
                </div>
                <a href="{{ route('contactUS') }}" class="link-btn">
                    <span class="btn-title">{{__('site/home.contact-us')}}</span>
                    <img class="icon" src="{{asset('front')}}/images/icons/arrow-border.png" alt="image" />
                </a>
            </div>
        </div>
    </section>
    <!-- End Call To Action Section Two -->
    <!-- Client Section -->
    <section class="clients-section">
        <div class="container">
            <div class="sec-title text-center">
                <h6 class="text"><span>{{__('site/home.partners')}}</span></h6>
            </div>
            <div class="carousel-outer">
                <div class="swiper clients-carousel">
                    <div class="swiper-wrapper">
                        @foreach($partners as $partner)
                        <div class="swiper-slide">
                            <!-- client block -->
                            <div class="client-block">
                                <div class="inner-box">
                                    <div class="image-box">
                                        @if(!empty($partner->image))
                                        @if(File::exists(public_path($partner->image)))
                                        @if(!empty($partner->link))
                                        <figure class="image">
                                            <a href="{{ $partner->link }}"><img src="{{ asset($partner->image) }}"
                                                    alt="Image" title="{{ $partner->fullname }}" /></a>
                                        </figure>
                                        @else
                                        <figure class="image">
                                            <a href="javascript:;"><img src="{{ asset($partner->image) }}"
                                                    alt="Image" title="{{ $partner->fullname }}" /></a>
                                        </figure>
                                        @endif
                                        @else
                                        <figure class="image">
                                            <a href="@if(!empty($partner->link)) {{ $partner->link }} @else javascript:; @endif"><img src="{{asset('front')}}/images/resource/client1-1.png"
                                                    alt="Image" title="{{ $partner->fullname }}" /></a>
                                        </figure>
                                        @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Client Section -->
    <!-- Main Footer -->
    @include('website.layouts.footer')

    <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')

</body>

</html>