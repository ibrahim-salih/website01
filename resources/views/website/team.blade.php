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
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.team')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.team')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->
        <!-- Team Section -->
        <section class="team-section-three pb-50">
            <div class="container">
                <div class="row">
                    @foreach($teams as $val => $team)
                    <div class="col-lg-4 col-md-6">
                        <!-- Service Block -->
                        <!-- <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200"> -->
                        @if($val == 0)
                        <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                            @elseif($val == 1)
                            <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                                @elseif($val == 2)
                                <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                                    @elseif($val == 3)
                                    <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                                        @elseif($val == 4)
                                        <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1000">
                                            @elseif($val == 5)
                                            <div class="team-block-three" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1200">
                                                @endif
                                                <div class="inner-box text-center">
                                                    <div class="image-box">
                                                        <figure class="image">
                                                            <a href="javascript:;" rel="nofollow">
                                                                @if($team->image!= null || $team->image!= '')
                                                                @if(File::exists(public_path($team->image)))
                                                                <img src="{{ url($team->image) }}" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                                                                @else
                                                                <img src="{{asset('front')}}/assets/images/resource/team-1.jpg" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                                                                @endif
                                                                @endif
                                                            </a>
                                                            <svg class="shape-style1" width="304" height="543" viewBox="0 0 304 543" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M304 0H103.746L0 288.319H86.8571L14.4762 543L265.397 192.212H176.127L304 0Z" />
                                                            </svg>
                                                            <ul class="social-icon-list1">
                                                                <li><a href="{{ $team->faceLink }}" rel="nofollow" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                                                <li><a href="{{ $team->twLink }}" rel="nofollow" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                                                <li><a href="{{ $team->linLink }}" rel="nofollow" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                                            </ul>
                                                        </figure>
                                                    </div>
                                                    <div class="content-box">
                                                        <h4 class="name"><a href="javascript:;" rel="nofollow">{{ $team->fullname }}</a></h4>
                                                        <span class="designation">{{ $team->job }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
        </section>
        <!-- End Team Section-->
        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->


    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')