	<section class="team-one">
	    <div class="side-title">{{__('site/home.team')}}</div>
	    <div class="team-one_shadow overlay-layer" style="background-image:url({{ url('front/assets/images/background/team-shadow.png') }})"></div>
	    <div class="auto-container">

	        <!-- Sec Title -->
	        <div class="sec-title centered title-anim">
	            <div class="sec-title_title">
	                {{__('site/home.team')}}
	            </div>
	            <h2 class="sec-title_heading">{{__('site/home.team2')}}</h2>
	        </div>

	        <div class="row clearfix">

	            <!-- Image Column -->
	            <div class="team-one_image-column col-lg-5 col-md-12 col-sm-12">
	                <div class="team-one_image-outer">
	                    <div class="team-one_images_outer">
	                        <!-- Image -->
	                        @foreach($teams as $key => $team)
	                        <div class="team-one_image overlay-anim {{ $key == 0 ? ' active' : ''  }}">
	                            <div class="social-outer">
	                                <div class="social-box">
	                                    <a href="{{ $team->faceLink }}"><i class="fa-brands fa-facebook-f"></i></a>
	                                    <a href="{{ $team->twLink }}"><i class="fa-brands fa-twitter"></i></a>
	                                    <a href="{{ $team->linLink }}"><i class="fa-brands fa-instagram"></i></a>
	                                    <!-- <a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a> -->
	                                </div>
	                            </div>
	                            @if(!empty($team->image))
                                    @if(File::exists(public_path($team->image)))
                                    <img src="{{ asset($team->image) }}" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                                    @else
                                    <img src="{{asset('front')}}/assets/images/resource/offer-1.jpg" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                                    @endif
	                            @endif
	                        </div>
	                        @endforeach
	                        <!-- Image -->
	                        <!-- <div class="team-one_image overlay-anim two">
	                            <div class="social-outer">
	                                <div class="social-box">
	                                    <a href="https://facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
	                                    <a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
	                                    <a href="https://youtube.com/"><i class="fa-brands fa-youtube"></i></a>
	                                    <a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a>
	                                </div>
	                            </div>
	                            <img src="{{asset('front')}}/assets/images/resource/offer-2.jpg" alt="" />
	                        </div> -->
	                        <!-- Image -->
	                        <!-- <div class="team-one_image overlay-anim three">
	                            <div class="social-outer">
	                                <div class="social-box">
	                                    <a href="https://facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
	                                    <a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
	                                    <a href="https://youtube.com/"><i class="fa-brands fa-youtube"></i></a>
	                                    <a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a>
	                                </div>
	                            </div>
	                            <img src="{{asset('front')}}/assets/images/resource/offer-3.jpg" alt="" />
	                        </div> -->
	                        <!-- Image -->
	                        <!-- <div class="team-one_image overlay-anim four">
	                            <div class="social-outer">
	                                <div class="social-box">
	                                    <a href="https://facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
	                                    <a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
	                                    <a href="https://youtube.com/"><i class="fa-brands fa-youtube"></i></a>
	                                    <a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a>
	                                </div>
	                            </div>
	                            <img src="{{asset('front')}}/assets/images/resource/offer-4.jpg" alt="" />
	                        </div> -->
	                    </div>
	                    <div class="info-outer d-flex justify-content-between align-items-center flex-wrap">
	                        <a href="javascript:;"><i class="fa-classic fa-solid fa-phone"></i> {{ $contactDetails->mobile }}</a>
	                        <a href="javascript:;"><i class="fa-classic fa-solid fa-envelope"></i> {{ $contactDetails->email }}</a>
	                    </div>
	                </div>
	            </div>

	            <!-- Content Column -->
	            <div class="team-one_content-column col-lg-7 col-md-12 col-sm-12">
	                <div class="team-one_content-outer">
	                    <div class="team-one_titles">
	                        <!-- One -->
							 <?php $i = 0; ?>
                             @foreach($teams as $key => $team)
							 <?php $i++; ?>
	                        <div class="team-one_title {{ $key == 0 ? ' active' : ''  }}">
	                            <div class="team-one_icon-outer">
	                                <span class="team-one_number">{{ $i }}</span>
	                                <div class="team-one_icon">
	                                    <img src="{{asset('front')}}/assets/images/icons/offer-1.svg" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
	                                </div>
	                            </div>
	                            <h4 class="team-one_heading"><a href="service-detail.html" alt="{{ $team->fullname }}" title="{{ $team->fullname }}">{{ $team->fullname }}</a></h4>
	                            <ul class="team-one_tags">
	                                <li><a href="javascript:;">{{ $team->job }}</a></li>
	                                <!-- <li><a href="#">Marketing</a></li>
	                                <li><a href="#">Advertisement</a></li>
	                                <li><a href="#">Planing</a></li> -->
	                            </ul>
	                            <a class="team-one_arrow" href="service-detail.html">
	                                <img src="{{asset('front')}}/assets/images/icons/offer_arrow.svg" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
	                            </a>
	                        </div>
                            @endforeach
	                        <!-- Two -->
	                        <!-- <div class="team-one_title">
	                            <div class="team-one_icon-outer">
	                                <span class="team-one_number">2</span>
	                                <div class="team-one_icon">
	                                    <img src="{{asset('front')}}/assets/images/icons/offer-2.svg" alt="" />
	                                </div>
	                            </div>
	                            <h3 class="team-one_heading"><a href="service-detail.html">Daniel F. Alak <span>/ Moxes CEO</span></a></h3>
	                            <ul class="team-one_tags">
	                                <li><a href="#">Strategy</a></li>
	                                <li><a href="#">Marketing</a></li>
	                                <li><a href="#">Advertisement</a></li>
	                                <li><a href="#">Planing</a></li>
	                            </ul>
	                            <a class="team-one_arrow" href="service-detail.html">
	                                <img src="{{asset('front')}}/assets/images/icons/offer_arrow.svg" alt="" />
	                            </a>
	                        </div> -->
	                        <!-- Three -->
	                        <!-- <div class="team-one_title">
	                            <div class="team-one_icon-outer">
	                                <span class="team-one_number">3</span>
	                                <div class="team-one_icon">
	                                    <img src="{{asset('front')}}/assets/images/icons/offer-3.svg" alt="" />
	                                </div>
	                            </div>
	                            <h3 class="team-one_heading"><a href="service-detail.html">Paul D. Silva <span>/ Moxes MD</span></a></h3>
	                            <ul class="team-one_tags">
	                                <li><a href="#">Strategy</a></li>
	                                <li><a href="#">Marketing</a></li>
	                                <li><a href="#">Advertisement</a></li>
	                                <li><a href="#">Planing</a></li>
	                            </ul>
	                            <a class="team-one_arrow" href="service-detail.html">
	                                <img src="{{asset('front')}}/assets/images/icons/offer_arrow.svg" alt="" />
	                            </a>
	                        </div> -->
	                        <!-- Four -->
	                        <!-- <div class="team-one_title">
	                            <div class="team-one_icon-outer">
	                                <span class="team-one_number">4</span>
	                                <div class="team-one_icon">
	                                    <img src="{{asset('front')}}/assets/images/icons/offer-4.svg" alt="" />
	                                </div>
	                            </div>
	                            <h3 class="team-one_heading"><a href="service-detail.html">Albert B. John <span>/ Assistant</span></a></h3>
	                            <ul class="team-one_tags">
	                                <li><a href="#">Strategy</a></li>
	                                <li><a href="#">Marketing</a></li>
	                                <li><a href="#">Advertisement</a></li>
	                                <li><a href="#">Planing</a></li>
	                            </ul>
	                            <a class="team-one_arrow" href="service-detail.html">
	                                <img src="{{asset('front')}}/assets/images/icons/offer_arrow.svg" alt="" />
	                            </a>
	                        </div> -->
	                    </div>
	                </div>
	            </div>

	        </div>
	    </div>
	</section>