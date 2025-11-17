	<?php

	use App\Models\Service;
	?>
	<section class="since-one">
		<div class="auto-container">
			<div class="inner-container wow fadeInUp" data-wow-delay="150ms" data-wow-duration="1500ms">
				<div class="row clearfix">
					<!-- Column -->
					<div class="column col-lg-9 col-md-12 col-sm-12">
						<!-- Sec Title -->
						<div class="sec-title">
							<h2 class="sec-title_heading">{{__('site/home.w-a-s')}} {{ $aboutDetails->workfrom }}</h2>
							<div class="sec-title_text">{{__('site/home.w-a-s2')}}</div>
						</div>
					</div>
					<!-- Column -->
					<div class="column col-xl-3 col-lg-6 col-md-12 col-sm-12">
						<!-- Counter Block One -->
						<div class="counter-block_one">
							<div class="counter-block_one-inner">
								<div class="counter-block_one-count"><span class="odometer" data-count="{{ $aboutDetails->endprojects }}"></span>+</div>
								<div class="counter-block_one-text">{{__('site/home.p-c')}} </div>
							</div>
						</div>
					</div>
					<!-- Column -->
					<div class="column col-xl-3 col-lg-6 col-md-12 col-sm-12">
						<!-- Counter Block One -->
						<div class="counter-block_one">
							<div class="counter-block_one-inner">
								<div class="counter-block_one-count"><span class="odometer" data-count="{{ $aboutDetails->staf }}"></span>+</div>
								<div class="counter-block_one-text">{{__('site/home.v-s-c')}}</div>
							</div>
						</div>
					</div>
					<!-- Column -->
					<div class="column col-xl-3 col-lg-6 col-md-12 col-sm-12">
						<!-- Counter Block One -->
						<div class="counter-block_one">
							<div class="counter-block_one-inner">
								<div class="counter-block_one-count"><span class="odometer" data-count="{{\App\Models\Service::where('status', 'active')->count()}}"></span>+</div>
								<div class="counter-block_one-text">{{__('site/home.s-p')}}</div>
							</div>
						</div>
					</div>
					<!-- Column -->
					<div class="column col-xl-3 col-lg-6 col-md-12 col-sm-12">
						<!-- Counter Block One -->
						<div class="counter-block_one">
							<div class="counter-block_one-inner">
								<div class="counter-block_one-count"><span class="odometer" data-count="{{ $aboutDetails->newprojects }}"></span>+</div>
								<div class="counter-block_one-text">{{__('site/home.n-p')}}</div>
							</div>
						</div>
					</div>
					<!-- Column -->
					<div class="column col-xl-3 col-lg-6 col-md-12 col-sm-12">
						<!-- Phone Box -->
						<div class="since-phone_box-outer">
							<div class="since-phone_box">
								<span class="icon fa-classic fa-solid fa-phone-volume"></span>
								<i>{{__('site/home.callDemo')}}</i>
								<a href="javascript:;">{{ $contactDetails->mobile }}</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>