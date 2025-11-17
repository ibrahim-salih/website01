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
                                        <li class="breadcrumb-item active" aria-current="page">- {{__('admin/clients.campaigns')}}</li>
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

                                            <div class="row match-height">
                                                <!-- <input type="hidden" name="user_id" value="{{ $campaign->user_id }}"> -->
                                                <div class="col-xl-6 col-lg-6 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-name')}}</label>
                                                        <input type="text" class="form-control text-dark" name="name"
                                                            id="name"
                                                            placeholder="{{__('admin/clients.campaign-name')}}" @if(empty($campaign->title)) value="{{ old('name') }}"
                                                        @else
                                                        value="{{ $campaign->title }}"
                                                        @endif>
                                                        @error("name")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>

                                                <div class="col-xl-6 col-lg-6 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-type')}}</label>
                                                        <input type="text" class="form-control text-dark" name="type"
                                                            id="type"
                                                            placeholder="{{__('admin/clients.campaign-type')}}" @if(empty($campaign->type)) value="{{ old('type') }}"
                                                        @else
                                                        value="{{ $campaign->type }}"
                                                        @endif>
                                                        @error("type")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.image')}}</label>
                                                        
                                                        @if($campaign->image!= null || $campaign->image!= '')
                                                        @if(File::exists(public_path($campaign->image)))
                                                        <!-- <img src="{{ url($campaign->image) }}" class="height-150"
                                                    alt="{{ $campaign->image }}" title="{{ $campaign->image }}"> -->

                                                        <div class="row">
                                                            <figure class="col-md-6 col-sm-6 col-12" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                                                                <a target="_blank" href="{{ url($campaign->image) }}" itemprop="contentUrl" data-size="480x360">
                                                                    <img class="img-thumbnail img-fluid" src="{{ url($campaign->image) }}"
                                                                        itemprop="thumbnail" alt="Image description" />
                                                                </a>
                                                            </figure>
                                                        </div>
                                                        @else
                                                        <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="height-150"
                                                            alt="{{ $campaign->image }}">
                                                        @endif
                                                        @else
                                                        <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="height-150"
                                                            alt="{{ $campaign->image }}">
                                                        @endif
                                                        @error("image")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.title-res')}}</label>
                                                        <input type="text" class="form-control text-dark" name="titleres"
                                                            id="titleres"
                                                            placeholder="{{__('admin/clients.title-res')}}" @if(empty($campaign->titleofresult)) value="{{ old('title-res') }}"
                                                        @else
                                                        value="{{ $campaign->titleofresult }}"
                                                        @endif>
                                                        @error("titleres")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.cost1res')}}</label>
                                                        <input type="text" class="form-control text-dark" name="costres"
                                                            id="costres"
                                                            placeholder="{{__('admin/clients.cost1res')}}" @if(empty($campaign->costofresult)) value="{{ old('costres') }}"
                                                        @else
                                                        value="{{ $campaign->costofresult }}"
                                                        @endif>
                                                        <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="costres" id="costres" @if(empty($campaign->costofresult)) value="{{ old('costres') }}"
                                                        @else
                                                        value="{{ $campaign->costofresult }}"
                                                        @endif>
                                                    </div> -->
                                                        @error("costres")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.totalcost')}}</label>
                                                        <input type="text" class="form-control text-dark" name="totalcost"
                                                            id="totalcost"
                                                            placeholder="{{__('admin/clients.totalcost')}}" @if(empty($campaign->total)) value="{{ old('totalcost') }}"
                                                        @else
                                                        value="{{ $campaign->total }}"
                                                        @endif>
                                                        <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="totalcost" id="totalcost" @if(empty($campaign->total)) value="{{ old('totalcost') }}"
                                                        @else
                                                        value="{{ $campaign->total }}"
                                                        @endif>
                                                    </div> -->
                                                        @error("totalcost")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.bank')}}</label>
                                                        <input type="text" class="form-control text-dark" name="bank"
                                                            id="bank"
                                                            placeholder="{{__('admin/clients.bank')}}" @if(empty($campaign->bank)) value="{{ old('bank') }}"
                                                        @else
                                                        value="{{ $campaign->bank }}"
                                                        @endif>
                                                        <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="bank" id="bank" @if(empty($campaign->bank)) value="{{ old('bank') }}"
                                                        @else
                                                        value="{{ $campaign->bank }}"
                                                        @endif>
                                                    </div> -->
                                                        @error("bank")
                                                        <p class="badge-default badge-danger block-tag text-center">
                                                            <small class="block-area white">{{$message}}</small>
                                                        </p>
                                                        @enderror
                                                    </fieldset>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-12">
                                                    <fieldset class="form-group">
                                                        <label class="card-title success" for="inputSuccess">{{__('admin/clients.taxes')}}</label>
                                                        <input type="text" class="form-control text-dark" name="taxes"
                                                            id="taxes"
                                                            placeholder="{{__('admin/clients.taxes')}}" @if(empty($campaign->tax)) value="{{ old('taxes') }}"
                                                        @else
                                                        value="{{ $campaign->tax }}"
                                                        @endif>
                                                        <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="taxes" id="taxes" @if(empty($campaign->tax)) value="{{ old('taxes') }}"
                                                        @else
                                                        value="{{ $campaign->tax }}"
                                                        @endif>
                                                    </div> -->
                                                        @error("taxes")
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