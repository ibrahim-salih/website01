	<section class="about-one" style="background-image:url({{asset('front')}}/assets/images/background/about-shadow.png)">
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
								<div class="about-one_video" style="background-image:url({{asset('front')}}/assets/images/resource/video-bg.jpg)">
									@if(!empty($aboutDetails->vurl))
									<a href="{{ $aboutDetails->vurl }}" class="lightbox-video play-box"><span class="fa fa-play "></span></a>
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
								<a href="{{ route('about-us') }}" class="theme-btn btn-style-two">
									<span class="btn-wrap">
										<span class="text-one">{{__('site/home.readMore')}}<i class="fa-classic fa-solid fa-arrow-right"></i></span>
										<span class="text-two">{{__('site/home.readMore')}} <i class="fa-classic fa-solid fa-arrow-right"></i></span>
									</span>
								</a>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>