@include('website.layouts.head')
<style>
    .input-group input {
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
                    <div class="row align-items-center ">
                        @if(Session::has('success_message'))
                        <div id="msg" class="alert alert-success" role="alert">
                            {{Session::get('success_message')}}
                        </div>
                        @endif
                        @if(Session::has('error_message'))
                        <div id="msg" class="alert alert-danger mb-3 mt-3" role="alert">
                            {{Session::get('error_message')}}
                        </div>
                        @endif
                        @error('email')
                        <div id="msg" class="alert alert-warning" role="alert">
                            {{ $message }}
                        </div>
                        @enderror
                        <p id="forget-success"></p>
                        <p id="forget-error"></p>
                        <form class="form-horizontal" id="forgetPasswordUser" action="javascript:;" method="post" novalidate>
                            @csrf
                            <div class="header-text mb-4">
                                <h4>{{__('admin/login.forget')}} {{__('admin/login.P-your email')}} </h4>
                                <!-- <p>We are happy to have you back.</p> -->
                            </div>
                            <div class="input-group mb-3 ">
                                <input type="text" name="email" id="email" class="form-control text-dark" placeholder="{{__('admin/login.P-your email')}}">
                            </div>
                            <p id="forget-email" class="text-danger"></p>

                            <div class="input-group mb-3">
                                <button type="submit" class="btn btn-lg theme-btn btn-style-four w-100 fs-6">{{__('admin/login.reset')}}</button>
                            </div>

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