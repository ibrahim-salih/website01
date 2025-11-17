@include('website.layouts.head')
<style>
    .container-2 {
        /* width: 100%;
        padding-right: var(--bs-gutter-x, 0.75rem);
        padding-left: var(--bs-gutter-x, 0.75rem);
        margin-right: auto;
        margin-left: auto;
        max-width: 1350px;
        margin: auto; */
    }

    .sidebar02 {
        /* position: fixed; */
        top: 0;
        left: 0;
        /* height: 100%; */
        width: 200px;
        padding-top: 20px;
        background-color: #D9F45F;
        transition: width 0.5s;
    }

    .sidebar02 .nav-link {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 10px 20px;
        color: #222222;
    }

    .sidebar02 .description {
        font-size: 16px;
    }

    .sidebar02 .nav-link:hover {
        background-color: #d8a602;
    }

    .sidebar02 .sub-menu {
        background-color: #ffffff;
        padding-left: 3%;
    }

    .sidebar02 .active {
        background-color: #d8a602;
    }

    .main-content {
        /* height: 100%; */
        /* margin-left: 200px; */
        padding: 20px;
        background-color: #D9F45F;
    }

    @media (max-width: 480px) {
        .sidebar02 {
            width: 60px;
        }

        .sidebar02 .description {
            display: none;
        }

        .sidebar02 .nav-link {
            justify-content: center;
        }

        .main-content {
            margin-left: 60px;
            margin-top: 0;
        }

        .form-control {
            color: #d8a602 !important;
        }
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
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-xs-12">
                        <main class="main-content tab-content" id="v-pills-tabContent">
                            @if(Session::has('error_message'))
                            <div id="msg" class="alert alert-danger " role="alert">
                                <strong>{{Session::get('error_message')}}</strong>
                            </div>
                            @endif
                            @if(Session::has('success_message'))
                            <div id="msg" class="alert alert-success " role="alert">
                                <strong>{{Session::get('success_message')}}</strong>
                            </div>
                            @endif
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                <div class="dashboard-account-area ">
                                    <p class="title" style="color:#222222; important;">{{__('admin/header.hi')}} @if(!empty(Auth::guard('web')->user()->name)) {{ Auth::guard('web')->user()->name }} @endif (Not Raisa?) <a href="{{ route('user.logout') }}">{{__('admin/header.logout')}}</a></p>
                                    <p class="disc text-dark">
                                        From your account dashboard
                                    </p>
                                    <!-- <div class="card" style="width:18rem;">
                                        <img src="#" alt="" class="card-img top">
                                        <div class="card-body bg-dark">
                                            <h5 class="card-title text-warning">title</h5>
                                            <p class="card-text text-light">dddddddddddddddddddddddd</p>
                                            <a href="" class="btn btn-danger">link</a>
                                        </div>
                                    </div> -->
                                    <!-- <div class="container">
                                        <div class="row align-items-start"> -->
                                            <!-- <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12 pb-2">
                                                <div class="card">
                                                    <img src="{{asset('website')}}/images/orders.jfif" class="card-img-top rounded" style="height: 150px;" alt="...">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{__('admin/clients.campaigns')}}</h5>
                                                        <p class="card-text">لمشاهدة التفاصيل اضغط على عرض</p>
                                                        <div class="d-grid gap-2">
                                                            <a href="{{ route('user.campaigns') }}" class="btn btn-outline-danger">عرض</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="card">
                                                    <img src="{{asset('website')}}/images/info.png" class="card-img-top rounded " style="height: 150px;" alt="...">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{__('admin/clients.reports')}}</h5>
                                                        <p class="card-text">لمشاهدة التفاصيل اضغط على عرض</p>
                                                        <div class="d-grid gap-2">
                                                            <a href="{{ route('user.reports') }}" class="btn btn-outline-danger">عرض</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="card">
                                                    <img src="{{asset('website')}}/images/sign-in.png" class="card-img-top rounded " style="height: 150px;" alt="...">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{__('admin/header.profile user')}} </h5>
                                                        <p class="card-text">لمشاهدة التفاصيل اضغط على عرض</p>
                                                        <div class="d-grid gap-2">
                                                            <a href="{{ url('account') }}" class="btn btn-outline-danger">عرض</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="card">
                                                    <img src="{{asset('website')}}/images/sign-in.png" class="card-img-top rounded " style="height: 150px;" alt="...">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{__('admin/sidebar.update-password')}} </h5>
                                                        <p class="card-text">لمشاهدة التفاصيل اضغط على عرض</p>
                                                        <div class="d-grid gap-2">
                                                            <a href="{{ route('user.userPassword') }}" class="btn btn-outline-danger">عرض</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <!-- <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6 col-xs-12"></div> -->
                                        <!-- </div>
                                    </div> -->

                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                                <div class="profile-table-account">
                                    <div class=" title text-cente text-dark">{{__('admin/sidebar.update-details')}}
                                        <hr>
                                    </div>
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
                                <!-- profile -->
                            </div>
                            <div class="tab-pane fade" id="v-pills-password" role="tabpanel" aria-labelledby="v-pills-password-tab" tabindex="0">
                                <div class="password-table-account">
                                    <div class=" title text-cente text-dark">{{__('admin/sidebar.update-password')}}
                                    </div>
                                    <hr>
                                    <form class="form-horizontal" action="{{ route('updateUserPassword') }}"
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
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/users.Current Password')}}</label>
                                                    <input type="password" class="form-control border-success text-dark" id="helpInput7"
                                                         name="current_password"
                                                        id="current_password_user" >
                                                        <label class="text-right card-title danger" id="check_user_password" for="inputSuccess"></label>
                                                    @error("current_password")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/users.New Password')}}</label>
                                                    <input type="password" class="form-control border-success text-dark" id="helpInput7"
                                                        placeholder="{{__('admin/users.New Password')}}" name="new_password"
                                                        id="new_password" >
                                                    @error("new_password")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/users.Confirm Password')}}</label>
                                                    <input type="password" class="form-control border-success text-dark" id="helpInput7"
                                                         name="confirm_password"
                                                        id="confirm_password" >
                                                    @error("confirm_password")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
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
                                <!-- password -->
                            </div>
                            <div class="tab-pane fade" id="v-pills-campaigns" role="tabpanel" aria-labelledby="v-pills-campaigns-tab" tabindex="0">
                                <div class="campaigns-table-account ">
                                    <div class=" title text-cente text-dark">{{__('admin/clients.campaigns')}}
                                    </div>
                                    <div class="row match-height text-dark">
                                    <div class="table-responsive form-horizontal">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Order</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Total</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>#1357</td>
                                                    <td>March 45, 2020</td>
                                                    <td>Processing</td>
                                                    <td>$125.00 for 2 item</td>
                                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>#2468</td>
                                                    <td>June 29, 2020</td>
                                                    <td>Completed</td>
                                                    <td>$364.00 for 5 item</td>
                                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>#2366</td>
                                                    <td>August 02, 2020</td>
                                                    <td>Completed</td>
                                                    <td>$280.00 for 3 item</td>
                                                    <td><a href="#" class="btn-small d-block">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                                <!-- campaigns -->
                            </div>
                            <div class="tab-pane fade" id="v-pills-reports" role="tabpanel" aria-labelledby="v-pills-reports-tab" tabindex="0">
                                <div class="reports-table-account">
                                    <div class=" title text-cente text-dark">{{__('admin/clients.reports')}}
                                    </div>
                                </div>
                            </div>
                        </main>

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