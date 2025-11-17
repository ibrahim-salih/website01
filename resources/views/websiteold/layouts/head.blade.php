<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="csrf_token" id="csrf_token" content="{{ csrf_token() }}" />
    <title>{{ $webDetails->siteName }} | {{ $page_name }}</title>
    @if(!empty($webDetails->meta_keywords))
    <meta name="keywords" content="{!! preg_replace('%<p(.*?)>|</p>%s','',$webDetails->meta_keywords) !!}">
    @endif
    @if(!empty($webDetails->meta_description))
    <meta name="description" content="{!! preg_replace('%<p(.*?)>|</p>%s','',$webDetails->meta_description) !!}">
    @endif
    @if(!empty($webDetails->siteName))
    <meta name="author" content="{{ $webDetails->siteName }}">
    @endif
    <!-- Stylesheets -->
    @if (App::getLocale() == 'en')
    <link href="{{asset('front')}}/assets/css/bootstrap.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets/css/style.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets/css/meanmenu.min.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets/css/responsive.css" rel="stylesheet">
    @else
    <link href="{{asset('front')}}/assets-rtl/css/bootstrap.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets-rtl/css/style.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets-rtl/css/meanmenu.min.css" rel="stylesheet">
    <link href="{{asset('front')}}/assets-rtl/css/responsive.css" rel="stylesheet">
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Color Switcher Mockup -->
    <link href="{{asset('front')}}/assets/css/color-switcher-design.css" rel="stylesheet">
    <!-- Color Themes -->
    <link id="theme-color-file" href="{{asset('front')}}/assets/css/color-themes/default-color.css" rel="stylesheet">
    @if(!empty($webDetails->favicon))
    @if(File::exists(public_path($webDetails->favicon)))
    <link rel="shortcut icon" href="{{ asset($webDetails->favicon) }}" type="image/x-icon">
    <link rel="icon" href="{{ asset($webDetails->favicon) }}" type="image/x-icon">
    @else
    <link rel="shortcut icon" href="{{asset('front')}}/assets/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="{{asset('front')}}/assets/images/favicon.png" type="image/x-icon">
    @endif
    @endif
    
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
    <style id="clock-animations"></style>
</head>