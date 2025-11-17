@include('website.layouts.head')

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- Main Header-->
        @include('website.layouts.header2')

        <!-- Breadcrumb area start here -->
        <section class="page-title" style="background-image: url({{asset('front')}}/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="title-outer text-center">
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.testimonials')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.testimonials')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->
        <!-- Testimonial Section -->
        <section class="testimonial-section pt-120 pb-120">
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
                            <div class="bg-shape1"><img src="{{asset('front')}}/images/icons/shape-style6.png" alt="image"></div>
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
                                @foreach($testimonials as $val => $testimonial)
                                <div class="swiper-slide">
                                    <div class="testimonial-block">
                                        <div class="inner-box">
                                            <div class="quote-icon">
                                                <svg width="272" height="272" viewBox="0 0 272 272" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M56.0827 163.548C50.5004 177.635 41.6768 191.58 29.8606 205.002C26.1003 209.273 25.623 215.37 28.6735 220.172C31.0227 223.866 34.9738 225.97 39.1574 225.97C40.3361 225.97 41.5357 225.804 42.7185 225.46C67.762 218.142 126.179 192.153 127.748 109.078C128.354 77 104.891 49.4415 74.3404 46.337C57.5021 44.6519 40.6557 50.1221 28.1714 61.4071C15.6704 72.7044 8.49854 88.8328 8.49854 105.663C8.49854 133.74 28.4287 158.294 56.0827 163.548ZM39.5683 74.02C47.508 66.844 57.5021 63.0215 68.0982 63.0215C69.5965 63.0215 71.1072 63.0962 72.6221 63.2538C94.4407 65.466 111.188 85.4543 110.748 108.755C109.664 166.238 78.5406 192.115 52.7666 203.691C60.9221 192.659 67.3304 181.312 71.8875 169.811C73.6638 165.333 73.3692 160.327 71.0823 156.077C68.6875 151.62 64.4167 148.457 59.374 147.399C39.7427 143.294 25.4985 125.738 25.4985 105.663C25.4985 93.6348 30.6284 82.1009 39.5683 74.02Z" fill="white" fill-opacity="0.05" />
                                                    <path d="M164.42 220.173C166.769 223.866 170.721 225.971 174.904 225.971C176.083 225.971 177.278 225.805 178.465 225.46C203.509 218.143 261.921 192.153 263.49 109.079C264.088 77.0007 240.63 49.442 210.075 46.3376C193.216 44.6235 176.398 50.1186 163.914 61.4077C151.413 72.705 144.241 88.8334 144.241 105.663C144.241 133.741 164.171 158.294 191.821 163.549C186.235 177.648 177.411 191.593 165.599 205.007C161.839 209.282 161.366 215.375 164.42 220.173ZM207.626 169.82C209.402 165.342 209.112 160.336 206.829 156.086C204.43 151.625 200.163 148.462 195.117 147.4C175.485 143.295 161.241 125.739 161.241 105.663C161.241 93.6312 166.371 82.1015 175.311 74.0206C183.246 66.8446 193.241 63.0221 203.841 63.0221C205.335 63.0221 206.846 63.0968 208.365 63.2545C230.179 65.4666 246.93 85.4549 246.49 108.755C245.411 166.242 214.283 192.116 188.509 203.691C196.661 192.668 203.06 181.321 207.626 169.82Z" fill="white" fill-opacity="0.05" />
                                                </svg>
                                            </div>
                                            <div class="rating">
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                                <i class="icon fa fa-star"></i>
                                            </div>
                                            <p class="text">{!! $testimonial->description !!}</p>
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
                                <button class="arry-prev testimonial-arry-prev"><i class="fa-light fa-arrow-left-long"></i></button>
                                <button class="arry-next testimonial-arry-next"><i class="fa-light fa-arrow-right-long"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Testimonial Section -->
        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->


    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')