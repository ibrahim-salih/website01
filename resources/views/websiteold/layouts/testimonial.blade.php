	<section class="testimonial-one">
	    <div class="auto-container">
	        <div class="inner-container">
	            <!-- If we need pagination -->
	            <div class="testimonial-one_pagination"></div>

	            <div class="testimonial-one_bg overlay-layer" style="background-image:url({{ url('front/assets/images/background/testimonial-bg.jpg') }})"></div>
	            <div class="row clearfix">

	                <!-- Title Column -->
	                <div class="testimonial-one-title_column col-lg-6 col-md-12 col-sm-12">
	                    <div class="testimonial-one-title_outer">
	                        <!-- Sec Title -->
	                        <div class="sec-title light">
	                            <div class="sec-title_title">
	                                {{__('site/home.testimonials')}}
	                            </div>
	                            <h2 class="sec-title_heading">{{__('site/home.testimonials2')}}</h2>
	                            <div class="sec-title_text">
	                                <!-- Collaborate Consulting exists to find the place where to <br> being seemingly disparate interests meet. -->
	                            </div>
	                        </div>

	                        <div class="testimonial-one_talk d-flex"><span class="{{ app() -> getLocale() === 'ar' ? '' : 'up-down_animation'}}">{{__('site/home.letsTalk')}}</span> <i><img src="{{asset('front')}}/assets/images/icons/hand-shake.png" alt="" /></i></div>

	                    </div>
	                </div>

	                <!-- Carousel Column -->
	                <div class="testimonial-one-carousel_column col-lg-6 col-md-12 col-sm-12">
	                    <div class="testimonial-one-carousel_outer">

	                        <div class="testimonial-one_slider swiper-container">
	                            <div class="swiper-wrapper">

	                                <!-- Slide -->
	                                @foreach($testimonials as $key => $testimonial)
	                                <div class="swiper-slide">
	                                    <!-- Testimonial Block One -->
	                                    <div class="testimonial-block_one">
	                                        <div class="testimonial-block_one-inner">
	                                            <div class="testimonial-block_one-rating">
	                                                <span class="fa fa-star"></span>
	                                                <span class="fa fa-star"></span>
	                                                <span class="fa fa-star"></span>
	                                                <span class="fa fa-star"></span>
	                                                <span class="fa fa-star"></span>
	                                            </div>
	                                            <div class="testimonial-block_one-text">{{ strip_tags($testimonial->description,"<b></p>\r\n\r\n<p>%<p(.*?)>|</p>%s<span>") }}</div>
	                                            <div class="testimonial-block_one-author">
	                                                @if(!empty($testimonial->image))
                                                        @if(File::exists(public_path($testimonial->image)))
                                                        <div class="testimonial-block_one-image"><img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->fullname }}" title="{{ $testimonial->fullname }}" /></div>
                                                        @else
                                                        <div class="testimonial-block_one-image"><img src="{{asset('front')}}/assets/images/resource/author-1.png" alt="{{ $testimonial->fullname }}" title="{{ $testimonial->fullname }}" /></div>
                                                        @endif
	                                                @endif
	                                                {{ $testimonial->fullname }} <span>{{ $testimonial->job }}</span>
	                                            </div>
	                                            <div class="testimonial-block_one-quote">
	                                                <img src="{{asset('front')}}/assets/images/icons/quote.svg" alt="{{ $testimonial->fullname }}" />
	                                            </div>
	                                        </div>
	                                    </div>
	                                </div>
	                                @endforeach

	                            </div>
	                        </div>

	                    </div>
	                </div>

	            </div>
	        </div>
	    </div>
	</section>