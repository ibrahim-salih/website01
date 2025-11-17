@extends('website.layouts.app')
@section('title')
{{__('site/home.testimonials')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.testimonials')}}</h2>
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
<!-- Testimonial Two -->
<section class="testimonial-two">
    <div class="auto-container">
        @if($testimonials->count())
        <div class="row clearfix">
            @foreach($testimonials as $val => $testimonial)
            <!-- Testimonial Block Two -->
            <div class="testimonial-block_two col-lg-4 col-md-6 col-sm-12">
                <div class="testimonial-block_two-inner">
                    <div class="testimonial-block_two-icon flaticon-chat"></div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="testimonial-block_two-author">
                            @if($testimonial->image!= null || $testimonial->image!= '')
                            @if(File::exists(public_path($testimonial->image)))
                            <img src="{{ url($testimonial->image) }}" alt="{{ $testimonial->fullname }}" title="{{ $testimonial->fullname }}" />
                            @else
                            <img src="{{asset('front')}}/assets/images/resource/author-1" alt="{{ $testimonial->fullname }}" title="{{ $testimonial->fullname }}" />
                            @endif
                            @endif
                        </div>
                        <div class="testimonial-block_two-rating">
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                        </div>
                    </div>
                    <div class="testimonial-block_two-text">{{ $testimonial->description }}</div>
                    <div class="testimonial-block_two-designation">
                        {{ $testimonial->fullname }} <span>{{ $testimonial->job }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Styled Pagination -->
        {{ $testimonials->links('pagination::bootstrap-5') }}
        <!-- End Styled Pagination -->
        @else
        <div class="row clearfix">

            <div class="error-section">
                <div class="auto-container">
                    <div class="content">
                        <!-- <h1>404</h1> -->
                        <h2>{{__('admin/table.Sorry')}}</h2>
                        <div class="text">{{__('admin/table.nothing')}} {{__('site/home.testimonials')}} {{__('admin/table.now')}}</div>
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
        </div>
        @endif

    </div>
</section>
<!-- End Testimonial Two -->
@endsection