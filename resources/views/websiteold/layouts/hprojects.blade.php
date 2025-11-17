	<section class="project-one">
		<div class="auto-container">

			<!-- Sec Title -->
			<div class="sec-title centered">
				<div class="sec-title_title">{{__('site/home.l projects')}}</div>
				<h2 class="sec-title_heading">{{__('site/home.l projects2')}}</h2>
			</div>

			<div class="masonry-items-container row clearfix">
				@foreach($projects as $val => $project)
				<!-- Gallery Block One 1-3 -->
				@if($val == 0)
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@if($val == 1)
				<!-- Gallery Block One 2 -->
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail2/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@if($val == 2)
				<!-- Gallery Block One 1-3 -->
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@if($val == 3)
				<!-- Gallery Block One 4-6 -->
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@if($val == 4)
				<!-- Gallery Block One 5 -->
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail2/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@if($val == 5)
				<!-- Gallery Block One 4-6 -->
				<div class="gallery-block-one masonry-item col-lg-4 col-md-6 col-sm-12">
					<div class="gallery-block-one_inner">
						<div class="gallery-block_one-image">
							<?php $image_path = 'uploads/projects/thumbnail2/' . $project->image; ?>
							@if(!empty($image_path))
							@if(File::exists(public_path($image_path)))
							<img class="trans-500" src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@else
							<img class="trans-500" src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
							@endif
							@endif
							<div class="gallery-block_one-overlay">
								<div class="gallery-block_one-designation">{{ $project->cltname }}</div>
								<h4 class="gallery-block-one_title"><a href="{{ url('/project-detail/'.$project->slug)}}">{{ $project->title }}</a></h4>
							</div>
						</div>
						<a class="gallery-block_one-arrow" href="{{ url('/project-detail/'.$project->slug)}}">
							<span class="fa-classic fa-solid fa-arrow-right"></span>
						</a>
					</div>
				</div>
				@endif
				@endforeach
			</div>

			<!-- Button Box -->
			<div class="project-one_button text-center">
				<a href="{{ route('projects') }}" class="theme-btn btn-style-two">
					<span class="btn-wrap">
						<span class="text-one">{{__('site/home.Load More')}} <i class="fa-classic fa-solid fa-arrow-right"></i></span>
						<span class="text-two">{{__('site/home.Load More')}} <i class="fa-classic fa-solid fa-arrow-right"></i></span>
					</span>
				</a>
			</div>

		</div>
	</section>