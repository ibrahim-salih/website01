@include('website.layouts.head')
<style>
    .sidebar02 {
        /* position: fixed; */
        /* top: 0;
        left: 0; */
        /* height: 100%; */
        /* width: 200px; */
        padding-top: 20px;
        background-color: #D9F45F;
        transition: width 0.5s;
    }

    .sidebar02 .nav-item {
        /* display: flex;*/
        align-items: center;
        gap: 20px;
        /* padding: 10px 20px; */
        color: #222222;
    }

    .sidebar02 .nav-item,
    .breadcrumb a {
        color: #222222;
    }

    .sidebar02 .description {
        font-size: 16px;
    }

    .sidebar02 .nav-item:hover {
        background-color: #d8a602;
    }

    .sidebar02 .sub-menu {
        background-color: #ffffff;
        /* padding-left: 3%; */
    }

    .sidebar02 .nav-item .active {
        background-color: #d8a602;
    }

    .main-content {
        /* height: 100%; */
        /* margin-left: 200px; */
        padding: 20px;
        background-color: #D9F45F;
    }

    .newColor {
        background-color: #D9F45F !important;
    }

    .card {
        /* --bs-card-bg: !important; */
        /* background-color: #D9F45F; */
    }

    .card h3,
    p {
        color: #222222 !important;
    }
</style>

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
        <section class="blog-section pt-120 pb-60">

            <div class="container ">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-xs-12">
                        @include('website.layouts.menu')
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-xs-12 ">
                        <div class="card mt-2 newColor">
                            <div class="card-header">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('user.welcome') }}">{{__('admin/main.dashboard')}}</a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('user.calenders') }}">&nbsp;&nbsp;{{__('admin/clients.calenders')}}</a></li>
                                        <!-- <li class="breadcrumb-item"><a href="{{ route('user.calenders') }}">&nbsp;&nbsp;{{ $calender->title }}</a></li> -->
                                        <li class="breadcrumb-item"><a href="{{ route('user.calender', $calender->id) }}">&nbsp;&nbsp;{{ $calender->title }}&nbsp;&nbsp;{{__('admin/calenders.posts')}}</a></li>
                                        <li class="active" aria-current="page">&nbsp;&nbsp;{{ $post->title }}</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="card-body">
                                <div class="container">
                                    <div class="row align-items-start">
                                        @if(Session::has('success_message'))
                                        <div id="msg" class="alert alert-success" role="alert">
                                            {{Session::get('success_message')}}
                                        </div>
                                        @endif
                                        @if(Session::has('error_message'))
                                        <div id="msg" class="alert alert-danger " role="alert">
                                            {{Session::get('error_message')}}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="container">
                                    <div class="row align-items-start">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="row match-height text-dark">
                                                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                                    @if(Auth::guard('web')->user()->image!= null || Auth::guard('web')->user()->image!= '')
                                                        @if(File::exists(public_path(Auth::guard('web')->user()->image)))
                                                        <img class="rounded-circle pb-2" src="{{ url(Auth::guard('web')->user()->image) }}" width="75" height="50" alt="avatar"><i></i>
                                                        @else
                                                        <img class="rounded-circle pb-2" src="{{asset('dashboard')}}/app-assets/images/portrait/small/avatar-s-19.png" alt="avatar"><i></i>
                                                        @endif
                                                    @endif
                                                    <br>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                                                    <div class="">
                                                        <div class="bottom-0 start-0">
                                                            <p></p>
                                                            <p class="bottom-0 start-0">{{ Auth::guard('web')->user()->name }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-2 col-sm-12 col-xs-12"></div>
                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div id="carouselExampleInicators" class="carousel slide">
                                                        <div class="carousel-indicators">
                                                            @foreach($post->images as $key => $img)
                                                            <button type="button" data-bs-target="#carouselExampleInicators" data-bs-slide-to="{{ $key }}" class="@if($key==0) active @endif" aria-current="true" aria-label="{{ $key }}"></button>
                                                            @endforeach
                                                            <!-- <button type="button" data-bs-target="#carouselExampleInicators" data-bs-slide-to="1" aria-label="slide 2"></button>
                                                            <button type="button" data-bs-target="#carouselExampleInicators" data-bs-slide-to="2" aria-label="slide 3"></button> -->
                                                        </div>
                                                        <div class="carousel-inner">
                                                            @foreach($post->images as $key => $img)
                                                            <div class="carousel-item @if($key==0) active @endif">
                                                                <img width="100%" class="d-block w-100" src="{{ asset($img->image) }}" alt="{{ $calender->title }}" />
                                                            </div>
                                                            @endforeach
                                                            <!-- <div class="carousel-item ">
                                                                <img width="100%" class="d-block w-100" src="{{asset('dashboard')}}/app-assets/images/gallery/25.jpg" alt="img25" />
                                                            </div>
                                                            <div class="carousel-item ">
                                                                <img width="100%" class="d-block w-100" src="{{asset('dashboard')}}/app-assets/images/gallery/25.jpg" alt="img25" />
                                                            </div> -->
                                                        </div>
                                                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInicators" data-bs-slide="prev">
                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                            <span class="visually-hidden">Previous</span>
                                                        </button>
                                                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInicators" data-bs-slide="next">
                                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                            <span class="visually-hidden">next</span>
                                                        </button>
                                                    </div>
                                                    <!-- <img width="100%" src="{{asset('dashboard')}}/app-assets/images/gallery/25.jpg" alt="img25" /> -->
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                                    <div class="gap-2 p-2">
                                                        <i class="fa-solid fa-heart form-control-lg"></i>
                                                        <i class="fa-solid fa-comment form-control-lg"></i>
                                                        <i class="fa-solid fa-repeat form-control-lg"></i>
                                                        <i class="fa-solid fa-paper-plane form-control-lg"></i>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                                </div>
                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <p>{{ $calender->title }}</p>
                                                    {!! $post->description !!}
                                                </div>
                                                <!-- <div class="col-xl-6 col-lg-6 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/calenders.calender-name')}}</label>
                                                        <input type="text" class="form-control text-dark" name="campaign"
                                                            id="campaign" value="{{ $calender->title }}">
                                                    </fieldset>
                                                </div> -->

                                                <!-- <div class="col-xl-3 col-lg-3 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/calenders.post-type')}}</label>
                                                        <input type="text" class="form-control text-dark" name="interaction"
                                                            id="interaction"
                                                            value="{{ $post->type }}">
                                                    </fieldset>
                                                </div> -->

                                                <!-- <div class="col-xl-6 col-lg-6 col-md-12">
                                                    @if(!empty($post->video))
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/home.youtubelink')}}</label>
                                                        <a href="{{ $post->video }}" class="play-now" data-fancybox="gallery" data-caption="">
                                                            <i class="icon fa-solid fa-play"></i>
                                                            <span class="ripple"></span>
                                                        </a>
                                                    </fieldset>
                                                    @else
                                                    @endif
                                                </div> -->
                                                <!-- <div class="col-xl-6 col-lg-6 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/calenders.images')}}</label>
                                                        @foreach($post->images as $img)
                                                        <img style="width: 100px;height: 100px;"
                                                            src="{{ asset($img->image) }}">
                                                        @endforeach
                                                    </fieldset>
                                                    
                                                    <p class="icon-links">
                                                    <i class="fa-solid fa-heart"></i>
                                                    <i class="fa-solid fa-comment"></i>
                                                    <i class="fa-solid fa-repeat"></i>
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                    
                                                    </p>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">

                                                </div> -->

                                                <!-- </div> -->

                                                <!-- <div class="blog-details__content">
                                                <ul class="list-unstyled blog-details__meta">
                                                    <li><a href="javascript:;"><i class="fas fa-user-circle"></i> {{ $post->admin->name }}</a></li>
                                                    <li><a href="news-details.php"><i class="fas fa-comments"></i> 02 Comments</a></li>
                                                </ul>
                                                <h3 class="blog-details__title">{{ $post->title }}</h3>
                                                <p class="blog-details__text-2">{!! $post->description !!}</p>
                                            </div> -->

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
        </section>
        <!-- rts register area end -->
        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')
    <script>
        setTimeout(() => {
            const box = document.getElementById('msg');
            // 👇️ removes element from DOM
            box.style.display = 'none';
            // box.fadeOut('slow');
            // 👇️ hides element (still takes up space on page)
            // box.style.visibility = 'hidden';
        }, 3000); // 👈️ time in milliseconds
    </script>
</body>

</html>                                                                                                                                                                                                                                                                   