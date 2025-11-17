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
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.blogs')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.blogs')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->

        <!-- Blog Section -->
        <section class="blog-section pt-120 pb-60">
            <div class="container">
                <div class="row">
                    <!-- News Block -->
                    @if($blogs->count())
                    @foreach($blogs as $key => $blog)
                    @if($key == 0)
                    <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                        @elseif($key == 1)
                        <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                            @elseif($key == 2)
                            <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                                @elseif($key == 3)
                                <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                                    @elseif($key == 4)
                                    <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1000">
                                        @elseif($key == 5)
                                        <div class="blog-block col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1200">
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
                                                    <a class="btn-link-style1" href="{{ url('/blog-detail/'.$blog->slug)}}"><span class="btn-title">{{__('site/home.readMore')}}</span> <i class="icon fa-light fa-arrow-down-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        {{ $blogs->links('pagination::bootstrap-5') }}
                                        @else
                                        @endif
                                    </div>
                                </div>
        </section>
        <!--End Blog Section -->

        <!-- Main Footer -->
        @include('website.layouts.footer')
        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')