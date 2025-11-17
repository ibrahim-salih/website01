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

    .sidebar02 .nav-item a{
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
    .newColor{
        background-color: #D9F45F !important;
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
                                        <!-- <li class="breadcrumb-item "><a href="{{ route('user.welcome') }}">{{__('admin/main.dashboard')}}</a></li> -->
                                        <li class="breadcrumb-item active" aria-current="page">{{ $page_name }}</li>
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
                                <div class="container ">
                                    <div class="row align-items-start">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="card newColor">
                                                <img src="{{asset('website')}}/images/campaing.jpg" class="card-img-top rounded" style="height: 150px;" alt="...">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{__('admin/clients.campaigns')}}</h5>
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('user.campaigns') }}" class="btn btn-warning text-dark btn-mg w-100">{{__('admin/table.show')}}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="card newColor">
                                                <img src="{{asset('website')}}/images/calender.jpg" class="card-img-top rounded" style="height: 150px;" alt="...">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{__('admin/clients.calenders')}}</h5>
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('user.calenders') }}" class="btn btn-warning text-dark btn-mg w-100">{{__('admin/table.show')}}</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="card newColor">
                                                <img src="{{asset('website')}}/images/report.jpg" class="card-img-top rounded " style="height: 150px;" alt="...">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{__('admin/clients.reports')}}</h5>
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('user.reports') }}" class="btn btn-warning text-dark btn-mg w-100">{{__('admin/table.show')}}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="card newColor">
                                                <img src="{{asset('website')}}/images/account.jpg" class="card-img-top rounded " style="height: 150px;" alt="...">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{__('admin/header.profile user')}} </h5>
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('user.userDetails') }}" class="btn btn-warning text-dark btn-mg w-100">{{__('admin/table.show')}}</a>
                                                    </div>
                                                </div>
                                            </div>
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

</html>