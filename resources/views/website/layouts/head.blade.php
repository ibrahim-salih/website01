<!DOCTYPE html>
<html lang="en" dir="{{ app() -> getLocale() === 'ar' ? 'rtl' : 'ltr'}}">

<head>
    <meta charset="utf-8" />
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
    <link href="{{asset('front')}}/css/bootstrap.min.css" rel="stylesheet" />
    @if (App::getLocale() == 'en')
    <link href="{{asset('front')}}/css/style.css" rel="stylesheet">
    <link href="{{asset('front')}}/css/style-dark.css" rel="stylesheet">
    @else
    <link href="{{asset('front')}}/css/style-rtl.css" rel="stylesheet">
    <link href="{{asset('front')}}/css/style-dark.css" rel="stylesheet">
    @endif
    @if(!empty($webDetails->favicon))
    @if(File::exists(public_path($webDetails->favicon)))
    <link rel="shortcut icon" href="{{ asset($webDetails->favicon) }}" type="image/x-icon">
    <link rel="icon" href="{{ asset($webDetails->favicon) }}" type="image/x-icon">
    @else
    <link rel="shortcut icon" href="{{asset('front')}}/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="{{asset('front')}}/images/favicon.png" type="image/x-icon">
    @endif
    @endif

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>