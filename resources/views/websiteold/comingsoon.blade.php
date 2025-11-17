@extends('website.layouts.app')
@section('title')
{{__('site/home.soon')}}
@endsection
@section('content')


<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.soon')}}</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
            </ul>
            <!-- Page Title Options -->
            <div class="page-title_options">
                <!-- <div class="page-title_authors">
                    <ul>
                        <li><img src="{{asset('front')}}/assets/images/main-slider/author-1.png" alt="" /></li>
                        <li><img src="{{asset('front')}}/assets/images/main-slider/author-2.png" alt="" /></li>
                        <li><img src="{{asset('front')}}/assets/images/main-slider/author-3.png" alt="" /></li>
                        <li><img src="{{asset('front')}}/assets/images/main-slider/author-4.png" alt="" /></li>
                    </ul>
                    <div class="page-title_reviews">
                        125 + <br> <span>Expertise</span>
                    </div>
                </div> -->
            </div>
            <!-- End Page Title Options -->
        </div>
    </div>
</section>
<!-- End Page Title -->

<!-- Coming Soon -->
<section class="coming-soon">
    <div class="content">
        <div class="content-inner">
            <div class="auto-container">
                @if(!empty($webDetails->logo))
                    @if(File::exists(public_path($webDetails->logo)))
                    <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
                    @else
                    <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo-2.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                    @endif
                @else
                <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo-2.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                @endif
                <div class="time-counter">
                    <!-- Time Countdown -->
                    <div class="time-countdown clearfix" data-countdown="{{ $webDetails->soondate }}"></div>

                    <!-- Clock / Bg Clock -->
                    <div class="clock-wrapper">
                        <div class="clock-base">
                            <div class="click-indicator">
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                                <div><span></span></div>
                            </div>
                            <div class="clock-hour"></div>
                            <div class="clock-minute"></div>
                            <div class="clock-second"></div>
                            <div class="clock-center"></div>
                        </div>
                    </div>
                </div>
                <!--Emailed Form-->
                <div class="emailed-form">
                    <h3>{{__('site/home.oursoon')}}</h3>
                    <div class="text">{{__('site/home.oursoonstay')}} </div>
                    <!-- <form method="post" action="index.html">
                        <div class="form-group">
                            <input type="email" name="email" value="" placeholder="Your Email" required>
                            <button type="submit"><span class="fa fa-paper-plane"></span></button>
                        </div>
                    </form> -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Coming Soon -->


@endsection