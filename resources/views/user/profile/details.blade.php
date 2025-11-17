@extends('user.layout.app')
@section('title')
{{ __('dashboard.home')}}
@endsection
@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                <div class="row breadcrumbs-top d-inline-block">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a
                                    href="{{ route('user.welcome') }}">{{__('admin/main.dashboard')}}</a>
                            </li>
                            <li class="breadcrumb-item active">{{__('admin/sidebar.settings')}}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

        </div>
        <div class="content-body">
            @if(Session::has('error_message'))
            <div id="msg" class="row mr-2 ml-2 alert bg-danger alert-icon-left alert-arrow-left alert-dismissible mb-2"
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
            <div id="msg" class="row mr-2 ml-2 alert bg-success alert-icon-left alert-arrow-left alert-dismissible mb-2"
                role="alert">
                <span class="alert-icon"><i class="la la-thumbs-o-up"></i></span>
                <button id="type-error" type="button" class="close" data-dismiss="alert"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <strong>{{Session::get('success_message')}}</strong>
            </div>
            @endif
            <!-- Helper Classes start -->
            <section class="helpers" id="form-helpers">
                <div class="card">
                    <br>


                    <div class="card-header">
                        <h4 class="card-title warning"><strong>{{__('admin/sidebar.update-details')}}</strong></h4>
                    </div>

                    <div class="card-blockdy">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('updateUserDetails') }}"
                                method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <div class="row match-height">
                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                        <fieldset class="form-group">
                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.Name')}}</label>
                                            <input type="text" class="form-control border-success info" name="admin_name"
                                                id="admin_name"
                                                value="{{ Auth::guard('web')->user()->name }}"
                                                placeholder="{{__('admin/users.Name')}}">
                                            @error("admin_name")
                                            <p class="badge-default badge-danger block-tag text-center">
                                                <small class="block-area white">{{$message}}</small>
                                            </p>
                                            @enderror
                                        </fieldset>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                        <fieldset class="form-group">
                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.Email')}}</label>
                                            <input type="email" class="form-control border-success info" id="helpInput7"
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
                                            <input type="text" class="form-control border-success info" id="helpInput9"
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
                                    <div class="col-xl-4 col-lg-6 col-md-12">
                                        <fieldset class="form-group">
                                            <label class="card-title success" for="inputSuccess">{{__('admin/users.photo')}}<code>*</cod></label>
                                            <div class="controls">
                                                <input type="file" name="admin_image" id="admin_image"
                                                    class="form-control border-success info">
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
            </section>
            <!-- Helper Classes end -->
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