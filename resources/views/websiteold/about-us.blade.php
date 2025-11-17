@extends('website.layouts.app')
@section('title')
{{__('site/home.contact-us')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.about us')}}</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                <!-- <li>{{__('site/home.contact-us')}}</li> -->
            </ul>
            <!-- Page Title Options -->
            <!-- End Page Title Options -->
        </div>
    </div>
</section>
<!-- End Page Title -->
<!-- About One -->
<section class="about-one" style="background-image:url({{ url('front/assets/images/background/about-shadow.png') }})">
    <div class="auto-container">
        <div class="row clearfix">
            <!-- Title Column -->
            <div class="about-one_title-column col-lg-5 col-md-12 col-sm-12">
                <div class="about-one_title-outer">
                    <!-- Sec Title -->
                    <div class="sec-title title-anim">
                        <div class="sec-title_title">{{__('site/home.about us')}}</div>
                        <h2 class="sec-title_heading">{{ $aboutDetails->about_title }}</h2>
                    </div>
                    <div class="about-one_image overlay-anim img-reveal">
                        @if(!empty($aboutDetails->image))
                        @if(File::exists(public_path($aboutDetails->image)))
                        <img src="{{ asset($aboutDetails->image) }}" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                        @else
                        <img src="{{asset('front')}}/assets/images/resource/about.jpg" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                        @endif
                        @endif
                    </div>
                </div>
            </div>
            <!-- Content Column -->
            <div class="about-one_content-column col-lg-7 col-md-12 col-sm-12">
                <div class="about-one_content-outer">
                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="about-one_image overlay-anim img-reveal">
                                @if(!empty($aboutDetails->image2))
                                @if(File::exists(public_path($aboutDetails->image2)))
                                <img src="{{ asset($aboutDetails->image2) }}" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                                @else
                                <img src="{{asset('front')}}/assets/images/resource/about-2.jpg" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                                @endif
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="about-one_image overlay-anim img-reveal">
                                @if(!empty($aboutDetails->image3))
                                @if(File::exists(public_path($aboutDetails->image3)))
                                <img src="{{ asset($aboutDetails->image3) }}" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                                @else
                                <img src="{{asset('front')}}/assets/images/resource/about-3.jpg" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="content wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <!-- <p></p> -->
                        {!! $aboutDetails->about_description !!}
                    </div>
                    <div class="row clearfix wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="about-one_video" style="background-image:url({{ url('front/assets/images/resource/video-bg.jpg')}})">
                                @if(!empty($aboutDetails->vurl))
                                <a href="{{ $aboutDetails->vurl }}" class="lightbox-video play-box"><span class="fa fa-play"></span></a>
                                @else
                                <!-- <a href="javascript:;" class="lightbox-video play-box"><span class="fa fa-play "></span></a> -->
                                @endif
                                <span>{{__('site/home.watch now')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <ul class="about-one_list">
                                <li>{{__('site/home.esults-Driven Optimization')}}</li>
                                <li>{{__('site/home.Keyword Research Excellence')}}</li>
                                <li>{{__('site/home.Tailored Marketing Solutions')}}</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Lower Box -->
                    <div class="lower-box d-flex align-items-center flex-wrap wow fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">

                        <!-- Phone Box -->
                        <div class="about-phone_box">
                            <span class="icon fa-classic fa-solid fa-phone-volume"></span>
                            <i>{{__('site/home.contact-us')}}</i>
                            <a href="javascript:;">{{ $contactDetails->mobile }}</a>
                        </div>

                        <!-- Button Box -->
                        <div class="about-one_button">

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End About One -->

<section class="marketing-one">
    <div class="outer-container">
        <div class="animation_mode">
            <h1>{{__('site/home.Analytics')}}</h1>
            <span class="marketing-one_icon fa-classic fa-solid fa-certificate"></span>
            <h1 class="light">{{__('site/home.Keyword Research')}}</h1>
            <span class="marketing-one_icon fa-classic fa-solid fa-certificate"></span>
            <h1>{{__('site/home.Content Optimization')}}</h1>
            <span class="marketing-one_icon fa-classic fa-solid fa-certificate"></span>
            <!-- <h1 class="light">Mobile Optimization</h1>
					<span class="marketing-one_icon fa-classic fa-solid fa-certificate"></span> -->
        </div>
    </div>
</section>

<!-- Video One -->
<section class="video-one">
    <div class="video-one_bg" style="background-image:url({{ url('front/assets/images/background/3.jpg') }})"></div>
    <div class="auto-container">
        <div class="row clearfix">
            <!-- Column -->
            <div class="column col-lg-6 col-md-12 col-sm-12">
                <!-- Sec Title -->
                <div class="sec-title light">
                    <div class="sec-title_title">{{__('site/home.HOW IT WORK')}}</div>
                    <h2 class="sec-title_heading">{{__('site/home.Mastering')}}</h2>
                </div>
                <div class="content">
                    <h4>{{__('site/home.Elevate')}}</h4>
                    <div class="text">{{__('site/home.Drive')}}</div>
                    <div class="graph">
                        <img src="{{asset('front')}}/assets/images/icons/graph.png" alt="" />
                    </div>
                </div>
            </div>
            <!-- Column -->
            <div class="column col-lg-6 col-md-12 col-sm-12">
                <div class="video-one_play">
                    @if(!empty($aboutDetails->vurl))
                    <a href="{{ $aboutDetails->vurl }}" class="lightbox-video play-box"><span class="fa fa-play trans-300"></span></a>
                    @else
                    <!-- <a href="javascript:;" class="lightbox-video play-box"><span class="fa fa-play trans-300"></span></a> -->
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Video One -->

<!-- Team One -->
@include('website.layouts.team')
<!-- End Team One -->
<!-- Clients Three -->
<section class="clients-three">
    <div class="auto-container">
        <div class="row clearfix">

            <!-- Column -->
            <div class="title-column col-lg-4 col-md-12 col-sm-12">
                <!-- Sec Title -->
                <div class="sec-title title-anim">
                    <div class="sec-title_title">{{__('site/home.Our Clients')}}</div>
                    <h2 class="sec-title_heading">{{__('site/home.partners')}}</h2>
                    <div class="sec-title_text">{{__('site/home.expertise')}}</div>
                </div>
            </div>
            <!-- Column -->
            <div class="clients-column col-lg-8 col-md-12 col-sm-12">
                <div class="row clearfix">
                    <!-- Column -->
                    @foreach($partners as $partner)
                    <div class="column col-lg-4 col-md-4 col-sm-6">
                        <div class="client-image">
                            @if(!empty($partner->image))
                            @if(File::exists(public_path($partner->image)))
                            @if(!empty($partner->link))
                            <a href="{{ $partner->link }}"><img src="{{ asset($partner->image) }}" alt="{{ $partner->fullname }}" title="{{ $partner->fullname }}" /></a>
                            @else
                            <a href="javascript:;"><img src="{{ asset($partner->image) }}" alt="{{ $partner->fullname }}" title="{{ $partner->fullname }}" /></a>
                            @endif
                            @else
                            <a href="@if(!empty($partner->link)) {{ $partner->link }} @else javascript:; @endif"><img src="{{asset('front')}}/assets/images/clients/1.png" alt="{{ $partner->fullname }}" title="{{ $team->fullname }}" /></a>
                            @endif
                            @endif
                            <!-- <a href="#"><img src="{{asset('front')}}/assets/images/clients/1.png" alt="" /></a> -->
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Clients Three -->

<!-- Contact One -->
@include('website.layouts.contact-one')
<!-- End Contact One -->

@endsection