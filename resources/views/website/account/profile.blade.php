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
    .newColor{
        background-color: #D9F45F !important;
    }
    .table{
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
                                        <li class="breadcrumb-item"><a href="{{ route('user.welcome') }}">{{__('admin/main.dashboard')}}</a></li>
                                        <li class="breadcrumb-item active" aria-current="page"> - {{ $page_name }}</li>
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
                                            <form class="form-horizontal" action="{{ route('updateUserDetails') }}"
                                                method="post" novalidate enctype="multipart/form-data">
                                                @csrf
                                                <div class="row match-height text-dark">
                                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/users.Name')}}</label>
                                                        <input type="text" class="form-control border-success text-dark" name="admin_name"
                                                            id="admin_name"
                                                            value="{{ Auth::guard('web')->user()->name }}"
                                                            placeholder="{{__('admin/users.Name')}}">
                                                        @error("admin_name")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </div>
                                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                                        <fieldset class="form-group">
                                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.Email')}}</label>
                                                            <input type="email" class="form-control border-success text-dark" id="helpInput7"
                                                                placeholder="{{__('admin/users.Email')}}" name="admin_email"
                                                                value="{{ Auth::guard('web')->user()->email }}">
                                                            @error("admin_email")
                                                            <p class="badge-default badge-danger block-tag text-center">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                                        <fieldset class="form-group">
                                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.Mobile')}}</label>
                                                            <input type="text" class="form-control border-success text-dark" id="helpInput9"
                                                                placeholder="{{__('admin/users.Mobile')}}" name="admin_mobile"
                                                                id="admin_mobile"
                                                                minlength="11" maxlength="12"
                                                                value="{{ Auth::guard('web')->user()->mobile }}">
                                                            @error("admin_mobile")
                                                            <p class="badge-default badge-danger block-tag text-center">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-12">
                                                        <fieldset class="form-group">
                                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.photo')}}<code>*</cod></label>
                                                            <div class="controls">
                                                                <input type="file" name="admin_image" id="admin_image"
                                                                    class="form-control border-success text-dark">
                                                            </div>
                                                            <br>
                                                            @if(Auth::guard('web')->user()->image!= null || Auth::guard('web')->user()->image!= '')
                                                            @if(File::exists(public_path(Auth::guard('web')->user()->image)))
                                                            <div class="row">
                                                                <figure class="col-md-4 col-sm-6 col-12" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                                                                    <a target="_blank" href="{{ url(Auth::guard('web')->user()->image) }}" itemprop="contentUrl" data-size="480x360">
                                                                        <img class="img-thumbnail img-fluid" src="{{ url(Auth::guard('web')->user()->image) }}"
                                                                            itemprop="thumbnail" alt="Image description" />
                                                                    </a>
                                                                </figure>
                                                            </div>
                                                            @else
                                                            <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                                alt="{{ Auth::guard('web')->user()->name }}">
                                                            @endif
                                                            @else
                                                            <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                                alt="{{ Auth::guard('web')->user()->name }}">
                                                            @endif

                                                            @error("admin_image")
                                                            <p class="badge-default badge-danger block-tag text-center">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-12"></div>
                                                    <div class="col-12">
                                                        <hr>
                                                        <div class="form-group">
                                                            <button type="submit"
                                                                class="btn btn-warning text-dark btn-mg w-100">
                                                                {{__('admin/btn.save')}}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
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