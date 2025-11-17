<section class="slider-one">
    <div class="main-slider swiper-container">
        <div class="swiper-wrapper">

            <!-- Slide -->
            @foreach($sliders as $key => $slide)
            <div class="swiper-slide">

                <div class="slider-one_image-layer" style="background-image:url({{ url('front/assets/images/main-slider/bg.jpg') }})"></div>

                <div class="auto-container">
                    <div class="row clearfix">
                        <!-- Column -->
                        <div class="column col-xl-7 col-lg-12 col-md-12 col-sm-12">
                            <!-- Content Column -->
                            <div class="slider-one_content">
                                <div class="slider-one_content-inner">
                                    <div class="slider-one_title trans-900">{{ $slide->title }}</div>
                                    <!-- <h1 class="slider-one_heading trans-900">{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),0, 10) !!} <span>{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),10,6) !!}</span> {!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),17,7) !!} <strong>{{ Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),24,14) }}</strong></h1> -->
                                    <h1 class="slider-one_heading trans-900"><strong>{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),0, 25) !!}</strong></h1>
                                    <!-- <div class="slider-one_text trans-900">{!! Str::substr(preg_replace('%<p(.*?)>|</p>%s','',$slide->description),26,100) !!}</div> -->
                                    <div class="slider-one_text trans-900">{{ strip_tags($slide->description,"<b></p>\r\n\r\n<p>%<p(.*?)>|</p>%s<span>") }}</div>
                                    <div class="slider-one_button trans-900 d-flex align-items-center flex-wrap">
                                        <a href="{{ route('contactUS') }}" class="theme-btn btn-style-one">
                                            <span class="btn-wrap">
                                                <span class="text-one">{{__('site/home.get-started')}} <i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                                <span class="text-two">{{__('site/home.get-started')}} <i class="fa-classic fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        @if(!empty($slide->link))
                                        <div class="slider-one_video trans-900">
                                            <a href="{{ $slide->link }}" class="lightbox-video play-box"><span class="fa fa-play trans-300"></span></a>
                                        </div>
                                        @else
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column -->
                        <div class="column col-xl-5 col-lg-12 col-md-12 col-sm-12">
                            <div class="slider-one_image trans-900">
                                @if(!empty($slide->image))
                                @if(File::exists(public_path($slide->image)))
                                <img src="{{ asset($slide->image) }}" alt="" />
                                @else
                                <img src="{{asset('front')}}/assets/images/main-slider/image-1.png" alt="" />
                                @endif
                                @endif
                                <div class="icon-one">
                                    <img src="{{asset('front')}}/assets/images/main-slider/icon-1.png" alt="" />
                                </div>
                                <div class="icon-two">
                                    <img src="{{asset('front')}}/assets/images/main-slider/icon-2.png" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <!-- If we need pagination -->
        <div class="slider-one_pagination"></div>

        <!-- Slider One Options -->
        <div class="slider-one_options">
            <div class="slider-one_authors">
                <ul>
                    @foreach($sliders as $key => $slide)
                    @if(!empty($slide->admin->image))
                    @if(File::exists(public_path($slide->admin->image)))
                    <li><img src="{{ asset($slide->admin->image) }}" alt="{!! html_entity_decode ($slide->admin->name) !!}" title="{!! html_entity_decode ($slide->admin->name) !!}" /></li>
                    @else
                    <li><img src="{{asset('front')}}/assets/images/main-slider/author-1.png" alt="{!! html_entity_decode ($slide->admin->name) !!}" title="{!! html_entity_decode ($slide->admin->name) !!}" /></li>
                    @endif
                    @endif
                    @endforeach
                </ul>
                <!-- <div class="slider-one_reviews">
                    125 + <br> <span>Expertise</span>
                </div> -->
            </div>
        </div>
        <!-- End Slider One Options -->

    </div>

    <!-- Slider One Socials -->
    <div class="slider-one_socials">
        <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}">{{__('site/home.facebook')}}</a>
        <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}">{{__('site/home.instagram')}}</a>
        <a rel="nofollow" target="_blank" href="{{ $contactDetails->twitter }}">{{__('site/home.twitter')}}</a>
    </div>

</section>