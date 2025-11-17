@extends('website.layouts.app')
@section('title')
{{__('site/home.contact-us')}}
@endsection
@section('content')
<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.contact-us')}}</h2>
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

<!-- Contact One -->
<section class="contact-one" id="contact">
    <div class="auto-container">

        <div class="row clearfix">
            <!-- Content Column -->
            <div class="contact-one_title-column col-lg-4 col-md-12 col-sm-12">
                <div class="contact-one_title-outer">
                    <!-- Sec Title -->
                    <div class="sec-title">
                        <div class="sec-title_title">{{__('site/home.g-i-n')}}</div>
                        <h3 class="sec-title_heading tx-split-text split-in-right">{{__('site/home.contact-us')}}</h3>
                        <div class="sec-title_text">{{__('site/home.g-p')}}</div>
                    </div>
                    <ul class="contact-one_info-list">
                        <li>
                            <span class="icon flaticon-location"></span>
                            {{__('site/home.v-t')}}
                            <strong>{{ $contactDetails->address }}</strong>
                        </li>
                        <li>
                            <span class="icon flaticon-open"></span>
                            {{__('site/home.email')}}
                            <strong>{{ $contactDetails->email }}</strong>
                        </li>
                        <li>
                            <span class="icon flaticon-phone-call"></span>
                            {{__('site/home.y-q')}}
                            <strong>{{ $contactDetails->mobile }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Content Column -->
            <div class="contact-one_form-column col-lg-8 col-md-12 col-sm-12">
                <div class="contact-one_form-outer">
                    <!-- Sec Title -->
                    <div class="sec-title">
                        <div class="sec-title_title">{{__('site/home.ask')}}</div>
                        <h3 class="sec-title_heading tx-split-text split-in-right">{{__('site/home.send mail')}}</h3>
                    </div>

                    <!-- Contact Form -->
                    <div class="contact-form">
                        <form id="contactFormH" action="javascript:;" id="contact-form">
                            @csrf
                            <div class="row clearfix">

                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                    <input type="text" name="name" id="name" placeholder="{{__('site/home.y-name')}}" >
                                    <small id="contact-name"></small>
                                </div>

                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                    <input type="text" name="phone" id="phone" placeholder="{{__('site/home.y-phone')}}" >
                                    <small id="contact-phone"></small>
                                </div>

                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                    <input type="email" name="mail" id="mail" placeholder="{{__('site/home.y-mail')}}" >
                                    <small id="contact-mail"></small>
                                </div>

                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                    <input type="text" name="subject" id="subject" placeholder="{{__('site/home.y-sub')}}" >
                                    <small id="contact-subject"></small>
                                </div>

                                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                    <textarea class="" name="message" id="message" placeholder="{{__('site/home.y-msg')}}"></textarea>
                                    <small id="contact-message"></small>
                                </div>

                                <div class="form-group">
                                    <!-- Button Box -->
                                    <button type="submit" class="theme-btn btn-style-two">
                                        <span class="btn-wrap">
                                            <span class="text-one">{{__('site/home.y-send')}}<i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                            <span class="text-two">{{__('site/home.y-send')}}<i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </button>
                                </div>

                            </div>
                        </form>
                        <small id="contact-success"></small>
                        <small id="res"></small>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Contact One -->

<!-- Map One -->
<section class="map-one">
    <iframe src="{{ $contactDetails->location }}" allowfullscreen=""></iframe>
</section>
<!-- End Map One -->

@endsection