@extends('website.layouts.app')
@section('title')
{{__('site/home.main')}}
@endsection
@section('content')

<!-- Slider One -->
@include('website.layouts.slider')
<!-- End Main Slider Section -->

<!-- About One -->
@include('website.layouts.indabout')
<!-- End About One -->

<!-- Marketing One -->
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
<!-- End Marketing One -->

<!-- Faq One -->

<!-- End Faq One -->

<!-- Process One -->

<!-- End Process One -->

<!-- Clients One -->
<section class="clients-one">
    <div class="auto-container">
        <div class="inner-container">
            <div class="clients-one_slider swiper-container">
                <div class="swiper-wrapper">

                    <!-- Slide -->
                    @foreach($partners as $partner)
                    <div class="swiper-slide">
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
                        </div>
                    </div>
                    @endforeach

                    <!-- Slide -->
                    <!-- <div class="swiper-slide">
							<div class="client-image">
								<a href="#"><img src="{{asset('front')}}/assets/images/clients/2.png" alt="" /></a>
							</div>
						</div> -->



                </div>

            </div>
        </div>
    </div>
</section>
<!-- End Clients One -->

<!-- Project One -->
@include('website.layouts.hprojects')
<!-- End Project One -->

<!-- Marketing Two -->
<section class="marketing-two">
    <div class="outer-container">
        <div class="animation_mode">
            <h1>{{__('site/home.Analytics')}}</h1>
            <span class="marketing-one_icon"><img src="{{asset('front')}}/assets/images/resource/marque.jpg" alt="" /></span>
            <h1 class="light">{{__('site/home.Tracking')}}</h1>
            <span class="marketing-one_icon"><img src="{{asset('front')}}/assets/images/resource/marque.jpg" alt="" /></span>
            <h1>{{__('site/home.Keyword Research')}}</h1>
            <span class="marketing-one_icon"><img src="{{asset('front')}}/assets/images/resource/marque.jpg" alt="" /></span>
            <h1 class="light">{{__('site/home.Content Optimization')}} </h1>
            <span class="marketing-one_icon"><img src="{{asset('front')}}/assets/images/resource/marque.jpg" alt="" /></span>
            <!-- <h1 class="light">Mobile Optimization</h1> -->
        </div>
    </div>
</section>
<!-- End Marketing Two -->

<!-- Since One -->
@include('website.layouts.since')
<!-- End Since One -->

<!-- Pricing One -->

<!-- End Pricing One -->

<!-- Team One -->
@include('website.layouts.team')
<!-- End Team One -->

<!-- Testimonial One -->
@include('website.layouts.testimonial')
<!-- End Testimonial One -->

<!-- News One -->
@include('website.layouts.lst-services')
<!-- End News One -->

<!-- Contact One -->
@include('website.layouts.contact-one')
<!-- End Contact One -->

@endsection