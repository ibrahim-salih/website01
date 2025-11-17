@extends('website.layouts.app')
@section('title')
{{__('site/home.project-details')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.project-details')}}</h2>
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
<!-- Project Detail -->
<section class="project-detail">
    <div class="auto-container">
        <div class="sec-title">
            <div class="sec-title_title">{{ $detail->cltname }}</div>
            <h2 class="sec-title_heading">{{ $detail->title }}</h2>
            <div class="sec-title_text">{!! $detail->description !!}</div>
        </div>
        <div class="project-detail_image">
            <?php $image_path = 'uploads/projects/thumbnail/' . $detail->image; ?>
            @if(!empty($image_path))
            @if(File::exists(public_path($image_path)))
            <img  src="{{ asset($image_path) }}" alt="{{ $detail->cltname }}" title="{{ $detail->cltname }}" />
            @else
            <img  src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $detail->cltname }}" title="{{ $detail->cltname }}" />
            @endif
            @endif
        </div>
        <ul class="project-detail_info">
            <li>{{__('site/home.Name')}}:<span>{{ $detail->cltname }}</span></li>
            <li>{{__('site/home.Section')}}:<span>{{ $detail->section->title }}</span></li>
            <li>{{__('site/home.Location')}}:<span>{{ $detail->country }}</span></li>
            <!-- <li>{{__('site/home.Status')}}:<span>100% Satisfied</span></li>
            <li>{{__('site/home.Duration')}}:<span>03 Months</span></li>
            <li>{{__('site/home.Date')}}:<span>{!! $detail->created_at->format('d , Y, M') !!}</span></li> -->
        </ul>
        <!-- <div class="row clearfix">
            <div class="column col-lg-5 col-md-12 col-sm-12">
                <div class="sec-title">
                    <div class="sec-title_title">Working Process</div>
                    <h2 class="sec-title_heading">Challenge of this Case</h2>
                </div>
            </div>
            <div class="column col-lg-7 col-md-12 col-sm-12">
                <div class="sec-title_text">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit Ut et massa Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis l consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna Pellentesque commodo lacus at sodales sodales. Quisque sagitt condimentum.<br>
                    Lorem ipsum dolor sit amet consectetur adipiscing elit Ut et massa Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis l consectetur, ultrices mauris. Maecenas vitae mattis
                </div>
                
            </div>
        </div> -->
        
        
    </div>
</section>
<!-- End Project Detail -->
@endsection