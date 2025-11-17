<!DOCTYPE html>
<html class="loading" lang="{{ app() -> getLocale() === 'ar' ? 'ar' : 'en'}}" data-textdirection="{{ app() -> getLocale() === 'ar' ? 'rtl' : 'ltr'}}">

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        @if(!empty($setting->meta_keywords))
        <meta content="{!! preg_replace('%<p(.*?)>|</p>%s','',$setting->meta_keywords) !!}" name="keywords">
        @endif
        @if(!empty($setting->meta_description))
        <meta content="{!! preg_replace('%<p(.*?)>|</p>%s','',$setting->meta_description) !!}" name="description">
        @endif
        @if(!empty($setting->siteName))
        <meta name="author" content="{{ $setting->siteName }}">
        @endif
        @if(!empty($setting->favicon))
        @if(File::exists(public_path($setting->favicon)))
        <link href="{{ url($setting->logo) }}" rel="icon">
        @else
        <link href="{{ url('front/img/favicon.ico') }}" rel="icon">
        @endif
        @endif
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ !empty($setting->siteName) ? $setting->siteName : 'websitename'}} - {{__('admin/main.dashboard')}}</title>

        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
        <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css" rel="stylesheet">
        <!-- BEGIN VENDOR CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/vendors.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/extensions/responsive.dataTables.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/extensions/colReorder.dataTables.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/tables/extensions/fixedHeader.dataTables.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/selects/select2.min.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/icheck/icheck.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/icheck/custom.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/toggle/bootstrap-switch.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/toggle/switchery.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/plugins/forms/switch.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-switch.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/forms/spinner/jquery.bootstrap-touchspin.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/vendors/css/weather-icons/climacons.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/fonts/meteocons/style.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/plugins/forms/checkboxes-radios.css') }}">
        <!-- END VENDOR CSS-->
        <!-- BEGIN MODERN CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/app.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/custom'.getrtl().'.css') }}">
        <!-- END MODERN CSS-->
        <!-- BEGIN Page Level CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/menu/menu-types/vertical-menu-modern.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/fonts/simple-line-icons/style.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">

        <link rel="stylesheet" type="text/css"
                href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/menu/menu-types/vertical-menu.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/fonts/simple-line-icons/style.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/pages/timeline.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ url('dashboard/app-assets/'.getFolderCss().'/pages/dashboard-ecommerce.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/app-assets/'.getFolderCss().'/pages/invoice.css') }}">
        <!-- END Page Level CSS-->
        <!-- BEGIN Custom CSS-->
        <link rel="stylesheet" type="text/css" href="{{ url('dashboard/assets/css/style'.getrtl().'.css') }}">
        <!-- END Custom CSS-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- <script src="{{ url('dashboard/app-assets/js/toastr.min.js') }}"></script> -->
        <style>
                .bar {
                        /* background-color: #00ff00; */
                }

                .percent {
                        position: absolute;
                        left: 50%;
                        /* color: black; */
                }
        </style>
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
        <script src="{{ url('dashboard/app-assets/js/jquery-3.6.3.min.js') }}"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/vendors.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/editors/ckeditor/ckeditor.js') }}" type="text/javascript"></script>

        <script src="{{ url('dashboard/app-assets/vendors/js/forms/select/select2.full.min.js') }}" type="text/javascript"></script>
        <!-- BEGIN VENDOR JS-->
        <!-- BEGIN PAGE VENDOR JS-->
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/datatables.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/buttons.colVis.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/dataTables.colReorder.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/tables/datatable/dataTables.fixedHeader.min.js') }}"
                type="text/javascript"></script>

        <script src="{{ url('dashboard/app-assets/vendors/js/timeline/horizontal-timeline.js') }}" type="text/javascript"></script>

        <script src="{{ url('dashboard/app-assets/vendors/js/forms/icheck/icheck.min.js') }}" type="text/javascript"></script>
        
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/bootstrap-switch.min.js') }}"
                type="text/javascript"></script>
                <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js') }}"
                type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/toggle/switchery.min.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/vendors/js/forms/spinner/jquery.bootstrap-touchspin.js') }}"
                type="text/javascript"></script>

        {{--<script src="{{ url('dashboard/app-assets/vendors/js/forms/repeater/jquery.repeater.min.js') }}"--}}
        {{-- type="text/javascript"></script>--}}
        <!-- END PAGE VENDOR JS-->
        <!-- BEGIN MODERN JS-->
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/checkbox-radio.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/switch.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/input-groups.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/core/app-menu.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/core/app.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/customizer.js') }}" type="text/javascript"></script>

        <script src="{{ url('dashboard/app-assets/js/scripts/forms/select/form-select2.js') }}" type="text/javascript"></script>
        <script src="{{ url('dashboard/app-assets/js/scripts/forms/checkbox-radio.js') }}" type="text/javascript"></script>

        {{--<script src="{{ url('dashboard/app-assets/js/scripts/forms/form-repeater.js') }}" type="text/javascript"></script>--}}
        <!-- END MODERN JS-->
        <!-- BEGIN PAGE LEVEL JS-->
        <!-- END PAGE LEVEL JS-->
        <!-- <script src="{{ url('dashboard/app-assets/js/scripts/editors/editor-ckeditor.js') }}" type="text/javascript"></script> -->
        <script src="{{ url('dashboard/app-assets/js/jquery.form.min.js') }}"></script>
        <script src="{{ url('dashboard/script/custom'.getrtl().'.js') }}"></script>
        @stack('javascripts')
</body>

</html>