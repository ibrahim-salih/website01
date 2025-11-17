@extends('website.layouts.app')
@section('title')
{{ $section->title }}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{ $section->title }}</h2>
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
<section class="news-one">
    <div class="auto-container">
        <div class="row clearfix">
            @if($services->count())
            <!-- Shop Item -->
            @foreach($services as $val => $service)
            <!-- News Block -->
            <div class="news-block_one col-lg-4 col-md-6 col-sm-12">
                <div class="news-block_one-inner wow fadeInUp" data-wow-delay="150ms"
                    data-wow-duration="1500ms">
                    <div class="news-block_one-image_outer">
                        <div class="news-block_one-date"><span
                                class="fa-classic fa-solid fa-calendar-days"></span> {!! $service->created_at->format('d , M') !!}</div>
                        <div class="news-block_one-image">
                            @if($service->image!= null || $service->image!= '')
                            @if(File::exists(public_path($service->image)))
                             <a href="{{ url('/service-detail/'.$service->slug)}}"><img src="{{ url($service->image) }}"
                                    alt="{{ $service->title }}" /></a>
                            <img src="{{ url($service->image) }}" alt="{{ $service->title }}" title="{{ $service->title }}" />
                            @else
                            <a href="{{ url('/service-detail/'.$service->slug)}}"><img src="{{asset('front')}}/assets/images/resource/news-2.jpg"
                                    alt="{{ $service->title }}" title="{{ $service->title }}" /></a>
                            <img src="{{asset('front')}}/assets/images/resource/news-2.jpg" alt="{{ $service->title }}" title="{{ $service->title }}" />
                            @endif
                            @endif
                        </div>
                    </div>
                    <div class="news-block_one-content">
                        <ul class="news-block_one-meta">
                            <li><span class="icon fa-regular fa-comments fa-fw"></span>{!! html_entity_decode ($service->admin->name) !!}</li>
                            
                        </ul>
                        <h4 class="news-block_one-title"><a href="{{ url('/service-detail/'.$service->slug)}}">{{ $service->title }}</a></h4>
                        <div class="news-block_one-button">
                            <a class="news-block_one-more" href="{{ url('/service-detail/'.$service->slug)}}">{{__('site/home.readMore')}}</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            {{ $services->links('pagination::bootstrap-5') }}
            @else
            <div class="error-section">
                <div class="auto-container">
                    <div class="content">
                        <!-- <h1>404</h1> -->
                        <h2>{{__('admin/table.Sorry')}}</h2>
                        <div class="text">{{__('admin/table.nothing')}} {{__('site/home.services')}} {{__('admin/table.now')}}</div>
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

        <!-- Styled Pagination -->

        <!-- End Styled Pagination -->

    </div>
</section>
@endsection