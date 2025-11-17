	<section class="news-one">
	    <div class="auto-container">
	        <!-- Sec Title -->
	        <div class="sec-title centered title-anim">
	            <div class="sec-title_title">
	                {{__('site/home.our service')}}
	            </div>
	            <h2 class="sec-title_heading">{{__('site/home.latest services')}}</h2>
	        </div>
	        <div class="row clearfix">

	            <!-- News Block -->
	            @foreach($lastServices as $key => $lservice)
	            <div class="news-block_one col-lg-4 col-md-6 col-sm-12">
	                <div class="news-block_one-inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
	                    <div class="news-block_one-image_outer">
	                        <div class="news-block_one-date"><span class="fa-classic fa-solid fa-calendar-days"></span> {!! $lservice->created_at->format('d , M') !!}</div>
	                        <div class="news-block_one-image">
	                            @if(!empty($lservice->image))
                                    @if(File::exists(public_path($lservice->image)))
                                    <a href="{{ url('/service-detail/'.$lservice->slug)}}"><img src="{{ asset($lservice->image) }}" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" /></a>
                                    <img src="{{ asset($lservice->image) }}" alt="{{ $lservice->title }}" title="{{ $lservice->title }}" />
                                    @else
                                    <a href="{{ url('/service-detail/'.$lservice->slug)}}"><img src="{{asset('front')}}/assets/images/resource/news-1.jpg" alt="{{ $lservice->title }}" title="{{ $lservice->title }}"/></a>
                                    <img src="{{asset('front')}}/assets/images/resource/news-1.jpg" alt="{{ $lservice->title }}"  title="{{ $lservice->title }}"/>
                                    @endif
	                            @endif
	                        </div>
	                    </div>
	                    <div class="news-block_one-content">
	                        <ul class="news-block_one-meta">
	                            <li><span class="icon fa-regular fa-comments fa-fw"></span>{!! html_entity_decode ($lservice->admin->name) !!}</li>
	                            <!-- <li><span class="icon fa-regular fa-user fa-fw"></span>02 Comments</li> -->
	                        </ul>
	                        <h4 class="news-block_one-title"><a href="{{ url('/service-detail/'.$lservice->slug)}}">{{ $lservice->title }}</a></h4>
	                        <div class="news-block_one-button">
	                            <a class="news-block_one-more" href="{{ url('/service-detail/'.$lservice->slug)}}">{{__('site/home.readMore')}}</a>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            @endforeach
	        </div>
	    </div>
	</section>