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
                                        <li class="breadcrumb-item active" aria-current="page">- {{__('admin/clients.reports')}}</li>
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
                                            <input type="hidden" name="id" value="{{ $report->id }}">
                                            <div class="row match-height text-dark">
                                                <input type="hidden" name="user_id" value="{{ $report->client->id }}">
                                                <div class="col-xl-6 col-lg-6 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-name')}}</label>
                                                        <input type="text" class="form-control text-dark" name="campaign"
                                                            id="campaign" value="{{ $report->campaign->title }}">
                                                        @error("campaign")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>

                                                <div class="col-xl-3 col-lg-3 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.themonth')}}</label>
                                                        <input type="text" class="form-control text-dark" name="themonth"
                                                            id="themonth" @if(empty($report->themonth)) value="{{ old('themonth') }}"
                                                        @else
                                                        value="{{ \Carbon\Carbon::parse($report->themonth)->format('F Y') }}"
                                                        @endif>
                                                        @error("themonth")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-3 col-lg-3 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.rich')}}</label>
                                                        <input type="text" class="form-control text-dark" name="rich"
                                                            id="rich"
                                                            placeholder="{{__('admin/clients.rich')}}" @if(empty($report->rich)) value="{{ old('rich') }}"
                                                        @else
                                                        value="{{ $report->rich }}"
                                                        @endif>
                                                        @error("rich")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.interaction')}}</label>
                                                        <input type="text" class="form-control text-dark" name="interaction"
                                                            id="interaction"
                                                            placeholder="{{__('admin/clients.interaction')}}" @if(empty($report->interaction)) value="{{ old('interaction') }}"
                                                        @else
                                                        value="{{ $report->interaction }}"
                                                        @endif>
                                                        @error("interaction")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.followersBefore')}}</label>
                                                        <input type="text" class="form-control  text-dark" name="followersBefore"
                                                            id="followersBefore"
                                                            placeholder="{{__('admin/clients.followersBefore')}}" @if(empty($report->followersBefore)) value="0"
                                                        @else
                                                        value="{{ $report->followersBefore }}"
                                                        @endif>
                                                        <fieldset>
                                                            <!-- <div class="input-group">
                                                        <input type="text" class="touchspin"  name="followersBefore" data-bts-min="1" data-bts-max="100000000"  @if(empty($report->followersBefore)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersBefore }}"
                                                                    @endif>
                                                    </div> -->
                                                        </fieldset>
                                                        @error("followersBefore")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.followersAfter')}}</label>
                                                        <input type="text" class="form-control text-dark" name="followersAfter"
                                                            id="followersAfter"
                                                            placeholder="{{__('admin/clients.followersAfter')}}" @if(empty($report->followersAfter)) value="0"
                                                        @else
                                                        value="{{ $report->followersAfter }}"
                                                        @endif>
                                                        <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" name="followersAfter" data-bts-min="1" data-bts-max="100000000"  @if(empty($report->followersAfter)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersAfter }}"
                                                                    @endif>
                                                    </div> -->
                                                        @error("followersAfter")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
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