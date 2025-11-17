@extends('website.layouts.app')
@section('title')
{{__('site/home.contact-us')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.videos')}}</h2>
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
<!-- News One -->
<section class="news-one">
    <div class="auto-container">
        <div class="row clearfix">
            @if($videos->count())
            <!-- News Block -->
            @foreach($videos as $key => $video)
            <div class="news-block_one col-lg-4 col-md-6 col-sm-12">
                <div class="news-block_one-inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="news-block_one-image_outer">
                        <div class="news-block_one-date"><span
                                class="fa-classic fa-solid fa-calendar-days"></span> {!! $video->created_at->format('d , M') !!}</div>
                        <div class="news-block_one-image">
                            @if($video->image!= null || $video->image!= '')
                            @if(File::exists(public_path($video->image)))
                            <a href="javascript:;"><img src="{{ url($video->image) }}" alt="{{ $video->image }}" title="{{ $video->image }}"></a>
                            <img src="{{ url($video->image) }}" alt="" />
                            @else
                            <a href="javascript:;"><img src="{{asset('front')}}/assets/images/resource/news-1.jpg" alt="{{ $video->image }}"></a>
                            <img src="{{asset('front')}}/assets/images/resource/news-1.jpg" alt="" />
                            @endif
                            @endif
                        </div>
                    </div>
                    <div class="news-block_one-content">
                        <ul class="news-block_one-meta">
                            <li><span class="icon fa-regular fa-comments fa-fw"></span>{!! html_entity_decode ($video->admin->name) !!}</li>
                        </ul>
                        <h4 class="news-block_one-title"><a href="javascript:;">{{ $video->title }}</a></h4>
                        <div class="news-block_one-button ">
                            <div class="about-one_video" style="background-image:url({{ url('front/assets/images/resource/video-bg.jpg') }})">
                                @if(!empty($video->link))
                                <a href="{{ $video->link }}" class="lightbox-video play-box"><span class="fa fa-play "></span></a>
                                <span>{{__('site/home.watch now')}}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Styled Pagination -->
        {{ $videos->links('pagination::bootstrap-5') }}
       
        <!-- <ul class="styled-pagination text-center">
            <li class="prev"><a href="#"><i class="fa-solid fa-angle-left fa-fw"></i></a></li>
            <li><a href="#" class="active">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li class="next"><a href="#"><i class="fa-solid fa-angle-right fa-fw"></i></a></li>
        </ul> -->
        <!-- End Styled Pagination -->
        @else
        <div class="error-section">
            <div class="auto-container">
                <div class="content">
                    <!-- <h1>404</h1> -->
                    <h2>{{__('admin/table.Sorry')}}</h2>
                    <div class="text">{{__('admin/table.nothing')}} {{__('site/home.videos')}} {{__('admin/table.now')}}</div>
                    <!-- Button Box -->
                    <div class="button-box text-center">
                        <a href="{{ route('home') }}" class="theme-btn btn-style-two">
                            <span class="btn-wrap">
                                <span class="text-one">{{__('site/home.main')}}</span>
                                <span class="text-two">{{__('site/home.main')}}</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
<!-- End News One -->
@endsection