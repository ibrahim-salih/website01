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
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.our service')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.our service')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->
        <!-- Services Section -->
        <section class="services-section-seven pb-90">
            <div class="inner-section">
                <div class="anim-icons"><img class="images-shape1" src="{{asset('front')}}/images/icons/shape-style45.png" alt=""></div>
                <div class="container">
                    <div class="sec-title">
                        <div class="row">
                            <div class="col-lg-7">
                                <span class="sub-title wow fadeInUp"><img class="icon-img" src="{{asset('front')}}/images/icons/sub-title-shape.png" alt=""> {{__('site/home.our service')}}</span>
                                <h2 class="title mb-lg-0 wow fadeInUp">{{__('site/home.our service2')}} <br> <span>{{ $section->title }}</span></h2>
                            </div>
                            <div class="col-lg-5">
                                <!-- <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</div> -->
                                <a href="{{ url('/sections')}}" class="theme-btn btn-style-four">
                                    <span class="btn-title">{{__('site/home.allcategories')}}</span>
                                    <span class="dot-box"><span class="dot-item"></span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="outer-box">
                        <!-- Service Block -->
                        @if($services->count())
                        @foreach($services as $val => $service)
                        <div class="service-block-seven">
                            <div class="inner-box @if($val == 0) active @endif">
                                <div class="title-box">
                                    <div class="number">{<span>{{ $services->firstItem()+$loop->index }}</span>}</div>
                                    <div class="title">{{ $service->title }}</div>
                                </div>
                                <div class="content-box">
                                    <div class="image-column">
                                        <div class="inner-column">
                                            <figure class="image">
                                                @if($service->image!= null || $service->image!= '')
                                                @if(File::exists(public_path($service->image)))
                                                <img src="{{ url($service->image) }}" alt="{{ $service->title }}" title="{{ $service->title }}">
                                                @else
                                                <img src="{{asset('front')}}/images/resource/service5-1.jpg" alt="{{ $service->title }}" title="{{ $service->title }}">
                                                @endif
                                                @endif
                                            </figure>
                                            <div class="icon-box">
                                                <div class="inner">
                                                    <a href="{{ url('/service-detail/'.$service->slug)}}"><i class="icon flaticon-right-down"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-column">
                                        <!-- <div class="inner-column">
                                            <div class="info-list">
                                                <div class="list-item"><span>Branding identity</span> UI/UX Design</div>
                                                <div class="list-item"><span>Strategy and planning</span> Wireframe & prototype</div>
                                                <div class="list-item"><span>rebrand</span> motion</div>
                                                <div class="list-item"><span>pitchdesk</span></div>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="row">
                            <div class="col-lg-7">
                        {{ $services->links('pagination::bootstrap-5') }}
                        </div>
                        <div class="col-lg-5"></div>
                        </div>
                        @else
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!--End Services Section -->

        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->


    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')