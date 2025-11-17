@extends('admin.layout.app')
@section('title')
{{__('admin/admins.admins')}}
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
                                        href="{{ route('admin.welcome') }}">{{__('admin/main.dashboard')}}</a>
                                </li>
                                <li class="breadcrumb-item active">{{__('admin/sidebar.settings')}}
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

            </div>
            <div class="content-body">
                <!-- Helper Classes start -->
                <section class="helpers" id="form-helpers">
                    <div class="card">
                        <br>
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
                        
                        <div class="card-header">
                            <h4 class="card-title warning"><strong>{{__('admin/sidebar.update-password')}}</strong></h4>
                        </div>
                        <div class="card-blockdy">
                            <div class="card-body">
                                <form class="form-horizontal" action="{{ route('updateAdminPassword') }}"
                                      method="post" novalidate enctype="multipart/form-data">
                                    @csrf
                                    <div class="row match-height">
                                        <div class="col-xl-4 col-lg-6 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/users.Name')}}</label>
                                                <input type="text" class="form-control border-success info" name="admin_name"
                                                       id="admin_name"
                                                       value="{{ Auth::guard('admin')->user()->name }}"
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
                                                       value="{{ Auth::guard('admin')->user()->email }}">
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
                                                <input class="form-control border-success danger" type="password" name="current_password" id="current_password">
                                                <!-- <h5 id="check_password"></h5> -->

                                                <label class="text-right card-title danger" id="check_password" for="inputSuccess"></label>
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
                                                <input class="form-control border-success danger" type="password" name="new_password" id="new_password">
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
                                                <input class="form-control border-success danger" type="password" name="confirm_password" id="confirm_password">
                                                @error("confirm_password")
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