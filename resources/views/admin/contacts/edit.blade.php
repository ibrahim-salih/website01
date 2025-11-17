@extends('admin.layout.app')
@section('title')
اعدادات اتصل بنا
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
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/sidebar.contact-us')}}</a>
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
                                <h4 class="card-title">{{__('admin/sidebar.contact-us')}} </h4>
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
                            <div class="card-content collapse show">
                                <div class="card-body card-dashboard">
                                    <form class="form-horizontal" action="{{ route('contacts.update') }}"
                                        method="post" novalidate enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $contacts->id }}"
                                            class="form-control">
                                        <div class="row match-height">
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/home.address_ar')}}</label>
                                                <input type="text" name="address_ar" class="form-control "
                                                    @if(empty($contacts->getTranslation('address', 'ar'))) value="{{ old('address_ar') }}"
                                                @else
                                                value="{{ $contacts->getTranslation('address', 'ar') }}"
                                                @endif >
                                                @error("address_ar")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/home.address_en')}} </label>
                                                <input type="text" name="address_en" class="form-control "
                                                    @if(empty($contacts->getTranslation('address', 'en'))) value="{{ old('address_en') }}"
                                                @else
                                                value="{{ $contacts->getTranslation('address', 'en') }}"
                                                @endif >
                                                @error("address_en")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/home.location')}} </label>
                                                <textarea name="location" id="location" class="form-control">
                                                    @if(empty($contacts->location)) {{ old('location') }}
                                                @else
                                                {{ $contacts->location }}
                                                @endif
                                                </textarea>
                                                @error("location")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/login.email')}} </label>
                                                <input type="text" name="email" class="form-control "
                                                    @if(empty($contacts->email)) value="{{ old('email') }}"
                                                @else
                                                value="{{ $contacts->email }}"
                                                @endif >
                                                @error("email")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.mobile')}}</label>
                                                    <input type="text" name="mobile" class="form-control "
                                                        @if(empty($contacts->mobile)) value="{{ old('mobile') }}"
                                                    @else
                                                    value="{{ $contacts->mobile }}"
                                                    @endif >
                                                    @error("mobile")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.watsapp')}}</label>
                                                    <input type="text" name="watsapp" class="form-control "
                                                        @if(empty($contacts->watsapp)) value="{{ old('watsapp') }}"
                                                    @else
                                                    value="{{ $contacts->watsapp }}"
                                                    @endif >
                                                    @error("watsapp")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.facebook')}}</label>
                                                    <input type="text" name="facebook" class="form-control "
                                                        @if(empty($contacts->facebook)) value="{{ old('facebook') }}"
                                                    @else
                                                    value="{{ $contacts->facebook }}"
                                                    @endif >
                                                    @error("facebook")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.twitter')}}</label>
                                                    <input type="text" name="twitter" class="form-control "
                                                        @if(empty($contacts->twitter)) value="{{ old('twitter') }}"
                                                    @else
                                                    value="{{ $contacts->twitter }}"
                                                    @endif >
                                                    @error("twitter")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.linkdn')}}</label>
                                                    <input type="text" name="linkdn" class="form-control "
                                                        @if(empty($contacts->linkdn)) value="{{ old('linkdn') }}"
                                                    @else
                                                    value="{{ $contacts->linkdn }}"
                                                    @endif >
                                                    @error("linkdn")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.google')}}</label>
                                                    <input type="text" name="google" class="form-control "
                                                        @if(empty($contacts->google)) value="{{ old('google') }}"
                                                    @else
                                                    value="{{ $contacts->google }}"
                                                    @endif >
                                                    @error("google")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.youtube')}}</label>
                                                    <input type="text" name="youtube" class="form-control "
                                                        @if(empty($contacts->youtube)) value="{{ old('youtube') }}"
                                                    @else
                                                    value="{{ $contacts->youtube }}"
                                                    @endif >
                                                    @error("youtube")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/login.instagram')}}</label>
                                                    <input type="text" name="instagram" class="form-control "
                                                        @if(empty($contacts->instagram)) value="{{ old('instagram') }}"
                                                    @else
                                                    value="{{ $contacts->instagram }}"
                                                    @endif >
                                                    @error("instagram")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                        </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button type="submit"
                                                class="btn btn-outline-primary btn-min-width btn-block btn-glow mr-1 mb-1">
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
        </section>
    </div>
</div>
</div>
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

@endsection