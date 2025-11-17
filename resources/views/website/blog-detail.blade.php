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
        <!--Blog Details Start-->
        <section class="blog-details pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="blog-details__left">
                            <div class="blog-details__img">
                                @if($details->image!= null || $details->image!= '')
                                @if(File::exists(public_path($details->image)))
                                <img src="{{ url($details->image) }}" alt="{{ $details->title }}" title="{{ $details->title }}" />
                                @else
                                <img src="{{asset('front')}}/assets/images/resource/news-2.jpg" alt="{{ $details->title }}" title="{{ $details->title }}" />
                                @endif
                                @endif
                                <div class="blog-details__date">
                                    <span class="day">{!! $details->created_at->format('d') !!}</span>
                                    <span class="month">{!! $details->created_at->format('M') !!}</span>
                                </div>
                            </div>
                            <div class="blog-details__content">
                                <ul class="list-unstyled blog-details__meta">
                                    <li><a href="news-details.php"><i class="fas fa-user-circle"></i> {{ $details->admin->name }}</a></li>
                                    <!-- <li><a href="news-details.php"><i class="fas fa-comments"></i> 02 Comments</a></li> -->
                                </ul>
                                <h3 class="blog-details__title">{{ $details->title }}</h3>
                                <p class="blog-details__text-2">{!! $details->description !!}</p>
                            </div>

                            <div class="blog-details__bottom">
                                <!-- <p class="blog-details__tags">
                                    <span>Tags</span>
                                    <a href="news-details.php">Business</a>
                                    <a href="news-details.php">Agency</a>
                                </p> -->
                                <!-- <div class="blog-details__social-list">
                                    <a href="#"><i class="fa fa-x"></i></a>
                                    <a href="#"><i class="fab fa-facebook"></i></a>
                                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                </div> -->
                            </div>

                            <!-- <div class="nav-links">
                                <div class="prev">
                                    <a href="news-details.php" rel="prev">Bring to the table win-win survival strategies</a>
                                </div>
                                <div class="next">
                                    <a href="news-details.php" rel="next">How to lead a healthy &amp; well-balanced life</a>
                                </div>
                            </div> -->


                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-5">
                        <div class="sidebar">


                            <div class="sidebar__single sidebar__post">
                                <h3 class="sidebar__title">Latest Posts</h3>
                                <ul class="sidebar__post-list list-unstyled">
                                    @foreach($lastBlog as $val => $item)
                                    <li>
                                        <div class="sidebar__post-image">
                                            @if($item->image!= null || $item->image!= '')
                                            @if(File::exists(public_path($item->image)))
                                            <img src="{{ url($item->image) }}" alt="{{ $item->title }}" title="{{ $item->title }}" />
                                            @else
                                            <img src="{{asset('front')}}/assets/images/resource/news-2.jpg" alt="{{ $item->title }}" title="{{ $item->title }}" />
                                            @endif
                                            @endif
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3><span class="sidebar__post-content-meta"><i class="fas fa-user-circle"></i> {{ $item->admin->name }}</span> <a href="{{ url('/blog-detail/'.$item->slug)}}">{{ $item->title }}</a></h3>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="sidebar__single sidebar__category">
                                <h3 class="sidebar__title">{{__('site/home.categories')}}</h3>
                                <ul class="sidebar__category-list list-unstyled">
                                    @foreach($sectionsCount as $val => $section)
                                    <li><a href="{{ url('/section/'.$section->slug)}}">{{ $section->title }} <span>({{ $section->services_count }})</span></a></li>
                                    @endforeach
                                </ul>
                            </div>


                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--Blog Details End-->
        <!-- Main Footer -->
        @include('website.layouts.footer')
        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')