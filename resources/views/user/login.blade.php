<!DOCTYPE html>
<html class="loading" lang="{{ app() -> getLocale() === 'ar' ? 'ar' : 'en'}}" data-textdirection="{{ app() -> getLocale() === 'ar' ? 'rtl' : 'ltr'}}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Modern admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities with bitcoin dashboard.">
    <meta name="keywords" content="admin template, modern admin template, dashboard template, flat admin template, responsive admin template, web app, crypto dashboard, bitcoin dashboard">
    <meta name="author" content="PIXINVENT">
    <title>{{__('admin/login.btn login')}} - {{__('admin/main.dashboard')}} </title>
    <link rel="apple-touch-icon" href="{{asset('dashboard')}}/app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('dashboard')}}/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700"
        rel="stylesheet">
    <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css"
        rel="stylesheet">
    <!-- BEGIN VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/vendors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/icheck/custom.css') }}">
    <!-- END VENDOR CSS-->
    <!-- BEGIN MODERN CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/app.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/custom'.getrtl().'.css') }}">
    <!-- END MODERN CSS-->
    <!-- BEGIN Page Level CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/menu/menu-types/vertical-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/pages/login-register.css') }}">
    <!-- END Page Level CSS-->
    <!-- BEGIN Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('dashboard/assets/css/style'.getrtl().'.css') }}">
    <!-- END Custom CSS-->
</head>

<body class="vertical-layout vertical-menu 1-column  bg-cyan bg-lighten-2 menu-expanded fixed-navbar"
    data-open="click" data-menu="vertical-menu" data-col="1-column">
    <!-- fixed-top-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-dark navbar-shadow">
        <div class="navbar-wrapper">
            <div class="navbar-header">
                <ul class="nav navbar-nav flex-row">
                    <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
                    <li class="nav-item">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img class="brand-logo" alt="modern admin logo" src="{{asset('dashboard')}}/app-assets/images/logo/logo.png">
                            <h3 class="brand-text">{{ $webDetails->siteName }} | {{__('admin/login.btn login')}}</h3>
                        </a>
                    </li>
                    <li class="nav-item d-md-none">
                        <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="la la-ellipsis-v"></i></a>
                    </li>
                </ul>
            </div>
            <div class="navbar-container">
                <div class="collapse navbar-collapse justify-content-end" id="navbar-mobile">
                    <ul class="nav navbar-nav">
                        <li class="nav-item"><a class="nav-link mr-2 nav-link-label" target="_blank" href="{{ url('/') }}"><i class="ficon ft-arrow-left"></i></a></li>

                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <section class="flexbox-container">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        <div class="col-md-4 col-10 box-shadow-2 p-0">
                            <div class="card border-grey border-lighten-3 m-0">
                                <div class="card-header border-0">
                                    <div class="card-title text-center">
                                        <img src="{{asset('dashboard')}}/app-assets/images/logo/logo-dark.png" alt="branding logo">
                                    </div>
                                    <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2">
                                        <span>{{__('admin/login.ltcp')}}</span>
                                    </h6>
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
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <form class="form-horizontal" action="{{ route('user.login') }}" method="post" novalidate>
                                            @csrf
                                            <fieldset class="form-group position-relative has-icon-left">
                                                <input type="text" name="email" class="form-control input-lg" id="email" placeholder="{{__('admin/login.your email')}}"
                                                    tabindex="1" required data-validation-required-message="{{__('admin/login.P-your email')}}">
                                                <div class="form-control-position">
                                                    <i class="ft-user"></i>
                                                </div>
                                                <div class="help-block font-small-3"></div>
                                            </fieldset>
                                            <fieldset class="form-group position-relative has-icon-left">
                                                <input type="password" class="form-control input-lg" name="password" id="password" placeholder="{{__('admin/login.your password')}}"
                                                    tabindex="2" required data-validation-required-message="{{__('admin/login.P-your password')}}">
                                                <div class="form-control-position">
                                                    <i class="la la-key"></i>
                                                </div>
                                                <div class="help-block font-small-3"></div>
                                            </fieldset>
                                            <div class="form-group row">
                                                <div class="col-md-6 col-12 text-center text-md-left">
                                                    <fieldset>
                                                        <input type="checkbox" name="remember" id="remember-me" class="chk-remember">
                                                        <label for="remember-me">{{__('admin/login.rememberMe')}} </label>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 col-12 text-center text-md-right"><a href="{{ route('user.forget.password') }}" class="card-link">{{__('admin/login.forget')}}</a></div>
                                            </div>
                                            <button type="submit" class="btn btn-danger btn-block btn-lg"><i class="ft-unlock"></i> {{__('admin/login.btn login')}}</button>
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
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <footer class="footer fixed-bottom footer-dark navbar-border navbar-shadow">
        <p class="clearfix blue-grey lighten-2 text-sm-center mb-0 px-2">
      <span class="float-md-left d-block d-md-inline-block">{{__('admin/footer.Copyright')}} &copy; {{__('admin/footer.year')}} {{__('admin/footer.all rights reserved')}} </span>
        <span class="float-md-right d-block d-md-inline-blockd-none d-lg-block">{{__('admin/footer.DBY')}} <a class="text-bold-800 grey darken-2" href="http://www.site-code.com"
                                                                                     target="_blank">{{__('admin/footer.name')}} </a><i class="ft-heart pink"></i></span>
    </p>
    </footer>
    <script>
        setTimeout(() => {
            const box = document.getElementById('msg');
            // 👇️ removes element from DOM
            box.style.display = 'none';
            // box.fadeOut('slow');
            // 👇️ hides element (still takes up space on page)
            // box.style.visibility = 'hidden';
        }, 5000); // 👈️ time in milliseconds
    </script>
    <!-- BEGIN VENDOR JS-->
    <script src="{{asset('dashboard')}}/app-assets/vendors/js/vendors.min.js" type="text/javascript"></script>
    <!-- BEGIN VENDOR JS-->
    <!-- BEGIN PAGE VENDOR JS-->
    <script src="{{asset('dashboard')}}/app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"
        type="text/javascript"></script>
    <script src="{{asset('dashboard')}}/app-assets/vendors/js/forms/icheck/icheck.min.js" type="text/javascript"></script>
    <!-- END PAGE VENDOR JS-->
    <!-- BEGIN MODERN JS-->
    <script src="{{asset('dashboard')}}/app-assets/js/core/app-menu.js" type="text/javascript"></script>
    <script src="{{asset('dashboard')}}/app-assets/js/core/app.js" type="text/javascript"></script>
    <script src="{{asset('dashboard')}}/app-assets/js/scripts/customizer.js" type="text/javascript"></script>
    <!-- END MODERN JS-->
    <!-- BEGIN PAGE LEVEL JS-->
    <script src="{{asset('dashboard')}}/app-assets/js/scripts/forms/form-login-register.js" type="text/javascript"></script>
    <!-- END PAGE LEVEL JS-->
</body>

</html>