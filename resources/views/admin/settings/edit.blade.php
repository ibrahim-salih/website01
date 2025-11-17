@extends('admin.layout.app')
@section('title')
{{__('admin/settings.settings')}}
@endsection

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2">
                {{-- <h3 class="content-header-title">Advanced DataTable</h3>--}}
                <div class="row breadcrumbs-top">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('admin.welcome') }}">{{__('admin/main.dashboard')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('settings.index') }}">{{__('admin/sidebar.web-info')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/btn.update')}}</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="content-header-right col-md-6 col-12">

            </div>
        </div>
        <div class="content-body">
            <!-- DOM - jQuery events table -->

            <section id="dom">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{__('admin/sidebar.web-info')}}</h4>
                                <a class="heading-elements-toggle"><i
                                        class="la la-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="close"><i class="ft-x"></i></a></li>
                                    </ul>
                                </div>
                                <br>
                                @if(Session::has('error_message'))
                                <div id="msg"
                                    class="row mr-2 ml-2 alert bg-danger alert-icon-left alert-arrow-left alert-dismissible mb-2"
                                    role="alert">
                                    <span class="alert-icon"><i class="la la-thumbs-o-down"></i></span>
                                    <button id="type-error" type="button" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{Session::get('error_message')}}</strong>
                                </div>
                                @endif
                                @if(Session::has('success_message'))
                                <div id="msg"
                                    class="row mr-2 ml-2 alert bg-success alert-icon-left alert-arrow-left alert-dismissible mb-2"
                                    role="alert">
                                    <span class="alert-icon"><i class="la la-thumbs-o-up"></i></span>
                                    <button id="type-error" type="button" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{Session::get('success_message')}}</strong>
                                </div>
                                @endif
                            </div>
                            <form class="form-horizontal" action="{{ route('settings.update') }}" method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $setting->id }}" class="form-control">
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row match-height">
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/settings.status')}}<code>*</code></label>
                                                    <!-- <fieldset>
                                                        <input type="checkbox" data-toggle="switchbutton" name="toogleOnOf" value="{{ $setting->id }}" {{ $setting->status=='online' ? 'checked' : '' }} data-onlabel="{{__('admin/table.active')}}" data-offlabel="{{__('admin/table.disActive')}}" data-onstyle="outline-success" data-offstyle="outline-warning">
                                                    </fieldset> -->
                                                    <!-- <div class="row skin skin-flat"> -->
                                                        <fieldset>
                                                            <input type="radio" value="online" name="status" id="AutomaticCoupon" @if($setting->status == 'online') checked @endif>
                                                            <label for="input-radio-15" class="card-title info">{{__('admin/settings.OnLine')}}</label>
                                                        </fieldset>
                                                        <fieldset>
                                                            <input type="radio" value="offline" name="status" id="ManualCoupon" class="" @if($setting->status == 'offline') checked @endif>
                                                            <label for="input-radio-12" class="card-title danger">{{__('admin/settings.OffLine')}}</label>
                                                        </fieldset>
                                                    <!-- </div> -->
                                                    <!-- <button onclick="hideDiv();">Hide Div</button>
                                                    <button onclick="showDiv();">Show Div</button> -->
                                                    <div class="form-group" id="couponField" style="display:none;">
                                                        <label>{{__('admin/settings.soondate')}}</label>
                                                        <input type="date" class="form-control" name="soondate" id="soondate" >
                                                    </div>
                                                    @error("status")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/settings.logo')}}<code>*</code></label>
                                                    <div class="controls">
                                                        <input type="file" name="logo" id="logo"
                                                            class="form-control border-success info">
                                                    </div>
                                                    @if($setting->logo!= null ||$setting->logo!= '')
                                                    @if(File::exists(public_path($setting->logo)))
                                                    <img src="{{ url($setting->logo) }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @error("logo")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                    @error("logo")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess"> {{__('admin/settings.favicon')}}<code>*</code></label>
                                                    <div class="controls">
                                                        <input type="file" name="favicon" id="favicon"
                                                            class="form-control border-success info">
                                                    </div>
                                                    @if($setting->favicon!= null ||$setting->favicon!= '')
                                                    @if(File::exists(public_path($setting->favicon)))
                                                    <img src="{{ url($setting->favicon) }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @error("favicon")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <ul class="nav nav-tabs nav-top-border no-hover-bg">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="base-tab11" data-toggle="tab"
                                                    aria-controls="tab11"
                                                    href="#tab11"
                                                    aria-expanded="true">{{__('admin/main.ar lang')}}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="base-tab12" data-toggle="tab"
                                                    aria-controls="tab12" href="#tab12"
                                                    aria-expanded="false">{{__('admin/main.en lang')}}</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content px-1 pt-1">
                                            <div role="tabpanel" class="tab-pane active" id="tab11"
                                                aria-expanded="true"
                                                aria-labelledby="base-tab11">
                                                <p>{{__('admin/main.ar lang')}}</p>
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="danger" for="inputDanger"> {{__('admin/settings.site Name Ar')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">

                                                                    <input type="text"
                                                                        class="form-control bg-danger"
                                                                        name="name_ar"
                                                                        placeholder="{{__('admin/settings.site Name Ar')}}"
                                                                        aria-describedby="basic-addon1"
                                                                        @if(empty($setting->getTranslation('siteName', 'ar'))) value="{{ old('name_ar') }}"
                                                                    @else
                                                                    value="{{ $setting->getTranslation('siteName', 'ar') }}"
                                                                    @endif>

                                                                </div>
                                                            </fieldset>
                                                            @error("name_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <h5></h5>
                                                            <label class="blue" for="inputDanger"> {{__('admin/products.meta-d-ar')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">
                                                                    <textarea name="meta_description_ar"
                                                                        class="form-control bg-blue black"
                                                                        id="tareaColor1" rows="3"
                                                                        placeholder="{{__('admin/products.meta-d-ar-p')}}">
                                                                        @if(empty($setting->getTranslation('meta_description', 'ar'))) {{ old('meta_description_ar') }}
                                                                    @else
                                                                    {{ $setting->getTranslation('meta_description', 'ar') }}
                                                                    @endif
                                                                    </textarea>
                                                                </div>
                                                            </fieldset>
                                                            @error("meta_description_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/products.meta-k-ar')}} </label>
                                                            <fieldset>
                                                                <fieldset class="form-group position-relative">
                                                                    <textarea class="form-control bg-blue black" name="meta_keywords_ar" id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-k-ar-p')}}">
                                                                    @if(empty($setting->getTranslation('meta_keywords', 'ar'))) {{ old('meta_keywords_ar') }}
                                                                    @else
                                                                    {{ $setting->getTranslation('meta_keywords', 'ar') }}
                                                                    @endif
                                                                    </textarea>
                                                                </fieldset>
                                                            </fieldset>
                                                            @error("meta_keywords_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab12" aria-labelledby="base-tab12">
                                                <p>{{__('admin/main.en lang')}}</p>
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="danger" for="inputDanger"> {{__('admin/settings.site Name En')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">

                                                                    <input type="text"
                                                                        class="form-control bg-danger"
                                                                        name="name_en"
                                                                        placeholder="{{__('admin/settings.site Name En')}}"
                                                                        aria-describedby="basic-addon1"
                                                                        @if(empty($setting->getTranslation('siteName', 'en'))) value="{{ old('name_en') }}"
                                                                    @else
                                                                    value="{{ $setting->getTranslation('siteName', 'en') }}"
                                                                    @endif>

                                                                </div>
                                                            </fieldset>
                                                            @error("name_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/products.meta-d-en')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">
                                                                    <textarea name="meta_description_en"
                                                                        class="form-control bg-blue black"
                                                                        id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-d-en-p')}}"> @if(empty($setting->getTranslation('meta_description', 'en'))) {{ old('meta_description_en') }}
                                                                    @else
                                                                    {{ $setting->getTranslation('meta_description', 'en') }}
                                                                    @endif</textarea>
                                                                </div>
                                                            </fieldset>
                                                            @error("meta_description_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/products.meta-k-en')}} </label>
                                                            <fieldset>

                                                                <textarea name="meta_keywords_en"
                                                                    class="form-control bg-blue black"
                                                                    id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-k-en-p')}}">
                                                                    @if(empty($setting->getTranslation('meta_keywords', 'en'))) {{ old('meta_keywords_en') }}
                                                                    @else
                                                                    {{ $setting->getTranslation('meta_keywords', 'en') }}
                                                                    @endif</textarea>

                                                            </fieldset>
                                                            @error("meta_keywords_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <button type="submit"
                                                        class="btn btn-outline-success btn-min-width btn-block btn-glow mr-1 mb-1">
                                                        {{__('admin/btn.save')}}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> -->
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
<script>
    function hideDiv() {
        document.getElementById('myDiv').style.display = 'none'; // Or document.getElementById('myDiv').hidden = true;
    }

    function showDiv() {
        document.getElementById('myDiv').style.display = 'block'; // Or document.getElementById('myDiv').hidden = false;
    }

    // function showHidden() {
    //     var value = document.getElementById("ManualCoupon").value;
    //     if (value == 'offline') {
    //         // document.getElementById("couponField").style.display = '';
    //         document.getElementById("couponField").style.display = '';
    //     } else if (value == 'online') {
    //         // document.getElementById("couponField").style.display = "none";
    //         document.getElementById("couponField").style.display = 'none';
    //     }

    // }
    // $(document).ready(function() {
    //     // Hide the div initially (redundant if done in CSS, but good for clarity)
    //     $('#couponField').hide();

    //     $('input[name="status"]').change(function() {
    //         if ($(this).val() === 'online') {
    //             $('#couponField').show(); // Show the div
    //         } else {
    //             $('#couponField').hide(); // Hide the div
    //         }
    //     });
    // });

    // $(document).ready(function () {
    //         $('input[name="status"]').click(function () {
    //             const selectedValue = $(this).val();
    //             $(".couponField").css('display', 'none'); // Hide all divs
    //             $("." + selectedValue).css('display', 'block'); // Show the selected div
    //         });
    //     });
</script>
@endsection