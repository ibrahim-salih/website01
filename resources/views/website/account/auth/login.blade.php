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
        <!-- Login Start -->
        <!----------------------- Main Container -------------------------->
        <div class="container d-flex justify-content-center align-items-center min-vh-100 mt-5 mb-5">
            <!----------------------- Login Container -------------------------->
            <div class="row border rounded-5 p-3  shadow box-area">
                <!--------------------------- Left Box ----------------------------->
                <div class="col-md-4 rounded-4 d-flex justify-content-center align-items-center flex-column left-box" style="background: #D9F45F;">
                    <div class="featured-image mb-3">
                        <img src="{{asset('front')}}/images/login2.png" class="img-fluid" style="width: 250px;">
                    </div>
                    <!-- <p class="text-white fs-2" style="font-family: 'Courier New', Courier, monospace; font-weight: 600;">{{__('admin/login.btn login')}}</p> -->
                    <!-- <small class="text-white text-wrap text-center" style="width: 17rem;font-family: 'Courier New', Courier, monospace;">وتابع طلباتك</small> -->
                </div>
                <!-------------------- ------ Right Box ---------------------------->

                <div class="col-md-8 right-box">
                    <div class="row align-items-center">
                        @if(Session::has('error_status'))
                        <div id="msg" class="row mr-2 ml-2 alert bg-danger alert-icon-left alert-arrow-left alert-dismissible mb-2"
                            role="alert">
                            <span class="alert-icon"><i class="la la-thumbs-o-down"></i></span>
                            <button id="type-error" type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong>{{Session::get('error_message')}}</strong>
                        </div>
                        @endif
                        <form class="form-horizontal" action="{{ route('user.login') }}" method="post" novalidate>
                            @csrf
                            <div class="header-text mb-4">
                                <h2>{{__('admin/login.btn login')}} </h2>
                                <!-- <p>We are happy to have you back.</p> -->
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" name="email" id="email" class="form-control form-control-lg bg-light fs-6" placeholder="{{__('admin/login.your email')}}">
                            </div>
                            <div class="input-group mb-1">
                                <input type="password" name="password" id="password" class="form-control form-control-lg bg-light fs-6" placeholder="{{__('admin/login.P-your password')}}">
                            </div>
                            <div class="input-group mb-5 d-flex justify-content-between">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" id="remember-me" class="form-check-input" id="formCheck">
                                    <label for="formCheck" class="form-check-label text-secondary"><small>{{__('admin/login.rememberMe')}}</small></label>
                                </div>
                                <div class="forgot">
                                    <small><a href="{{ route('user.forget.password') }}" class="form-check-label text-secondary"> {{__('admin/login.forget')}}</a></small>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <button type="submit" class="btn btn-lg theme-btn btn-style-four w-100 fs-6">{{__('admin/login.btn login')}}</button>
                            </div>
                            <!-- <div class="input-group mb-3">
                        <button class="btn btn-lg btn-light w-100 fs-6"><img src="images/google.png" style="width:20px" class="me-2"><small>Sign In with Google</small></button>
                    </div> -->
                            <!-- <div class="row">
                        <small>ليس لديك حساب ؟ <a href="#">سجل الان</a></small>
                    </div> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Login End -->
        <!-- rts register area end -->
        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')

</body>

</html>