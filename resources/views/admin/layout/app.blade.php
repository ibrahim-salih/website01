<!DOCTYPE html>
<html class="loading" lang="{{ app() -> getLocale() === 'ar' ? 'ar' : 'en'}}" data-textdirection="{{ app() -> getLocale() === 'ar' ? 'rtl' : 'ltr'}}">

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        @if(!empty($webDetails->meta_keywords))
        <meta content="{!! preg_replace('%<p(.*?)>|</p>%s','',$webDetails->meta_keywords) !!}" name="keywords">
        @endif
        @if(!empty($webDetails->meta_description))
        <meta content="{!! preg_replace('%<p(.*?)>|</p>%s','',$webDetails->meta_description) !!}" name="description">
        @endif
        @if(!empty($webDetails->siteName))
        <meta name="author" content="{{ $webDetails->siteName }}">
        @endif
        @if(!empty($webDetails->favicon))
        @if(File::exists(public_path($webDetails->favicon)))
        <link rel="apple-touch-icon" href="{{ url($webDetails->logo) }}" rel="icon">
        <link rel="shortcut icon" type="image/x-icon" href="{{ url($webDetails->logo) }}">
        @else
        <link rel="apple-touch-icon" href="{{ url('dashboard/app-assets/images/ico/apple-icon-120.png') }}" rel="icon">
        <link rel="shortcut icon" type="image/x-icon" href="{{ url('dashboard/app-assets/images/ico/favicon.ico') }}">
        @endif
        @endif
        <meta name="csrf_token" id="csrf_token" content="{{ csrf_token() }}" />
        <title>{{ !empty($webDetails->siteName) ? $webDetails->siteName : 'websitename'}} - {{__('admin/main.dashboard')}}</title>

        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700"
                rel="stylesheet">
        <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css"
                rel="stylesheet">
        <!-- BEGIN VENDOR CSS-->
        <link rel="stylesheet" type="text/css" href=".{{ url('dashboard/app-assets/vendors/css/forms/icheck/custom.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/vendors.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/toggle/bootstrap-switch.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/toggle/switchery.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/extensions/toastr.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/selects/select2.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/icheck/icheck.css') }}">

        <script src="{{asset('dashboard')}}/app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js"
                type="text/javascript"></script>
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/plugins/forms/checkboxes-radios.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/spinner/jquery.bootstrap-touchspin.css') }}">
        <!-- END VENDOR CSS-->
        <!-- BEGIN MODERN CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/app.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/custom'.getrtl().'.css') }}">
        <!-- END MODERN CSS-->
        <!-- BEGIN Page Level CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/menu/menu-types/vertical-menu-modern.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/charts/jquery-jvectormap-2.0.3.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/charts/morris.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/fonts/simple-line-icons/style.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/plugins/forms/switch.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/fonts/simple-line-icons/style.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/core/colors/palette-switch.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/bootstrap-switch-button.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/plugins/extensions/toastr.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/pages/error.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/plugins/forms/checkboxes-radios.css') }}">
        <!-- END Page Level CSS-->
        <!-- BEGIN Custom CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/assets/css/style'.getrtl().'.css') }}">
        <!-- END Custom CSS-->
</head>

<body class="vertical-layout vertical-menu-modern 2-columns   menu-expanded fixed-navbar"
        data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        @include('admin.layout.header')

        <!-- partial -->
        @include('admin.layout.sidebar')
        <!-- partial -->
        @yield('content')
        <!-- main-panel ends -->
        <!-- page-body-wrapper ends -->
        <!-- container-scroller -->
        @include('admin.layout.footer')
        <!-- BEGIN VENDOR JS-->
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/vendors.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/editors/ckeditor/ckeditor.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/select/select2.full.min.js') }}" type="text/javascript"></script>
        <!-- BEGIN VENDOR JS-->
        <!-- BEGIN PAGE VENDOR JS-->
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/bootstrap-switch.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/switchery.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/charts/chart.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/charts/raphael-min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/charts/morris.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/charts/jvector/jquery-jvectormap-2.0.3.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/charts/jvector/jquery-jvectormap-world-mill.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/data/jvector/visitor-data.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/extensions/toastr.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/icheck/icheck.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/spinner/jquery.bootstrap-touchspin.js') }}"
                type="text/javascript"></script>
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/js/gallery/photo-swipe/photoswipe.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/js/gallery/photo-swipe/default-skin/default-skin.css') }}">

        <!-- END PAGE VENDOR JS-->
        <!-- BEGIN MODERN JS-->
        <script src="{{ url('dashboard/app-assets/js/core/app-menu.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/core/app.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/customizer.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/editors/editor-ckeditor.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/select/form-select2.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/checkbox-radio.js') }}" type="text/javascript"></script>
        <!-- END MODERN JS-->
        <!-- BEGIN PAGE LEVEL JS-->
        <script src="{{ url('dashboard/app-assets/js/scripts/pages/dashboard-sales.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/switch.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/extensions/toastr.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/input-groups.js') }}" type="text/javascript"></script>
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/pages/users.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/css-rtl/pages/timeline.css') }}">
        <script src="{{ url('dashboard/app-assets/js/scripts/gallery/photo-swipe/photoswipe-script.js') }}"
                type="text/javascript"></script>
        <!-- END PAGE LEVEL JS-->

        <script src="{{ url('dashboard/app-assets/bootstrap-switch-button.min.js') }}"></script>
        
        <script src="{{ url('dashboard/app-assets/js/jquery.form.min.js') }}"></script>
        <script src="{{ url('dashboard/script/sweetalert2.js') }}"></script>
        <script src="{{ url('dashboard/script/custom'.getrtl().'.js') }}"></script>

        @yield('scripts')
        @stack('javascripts')
</body>

</html>