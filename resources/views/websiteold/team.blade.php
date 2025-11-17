@extends('website.layouts.app')
@section('title')
{{__('site/home.team')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.team')}}</h2>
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
<!-- Team Two -->
<section class="team-two">
    <div class="auto-container">
        <!-- Sec Title -->
        <div class="sec-title">
            <div class="sec-title_title">
               {{__('site/home.team')}} 
            </div>
            <h2 class="sec-title_heading">{{__('site/home.team2')}} </h2>
        </div>
        @if($teams->count())
        <div class="row clearfix">

            <!-- Team Block One -->
            @foreach($teams as $val => $team)
            <div class="team-block_one col-lg-4 col-md-6 col-sm-12">
                <div class="team-block_one-inner">
                    <div class="team-block_one-image overlay-anim">
                        @if($team->image!= null || $team->image!= '')
                        @if(File::exists(public_path($team->image)))
                        <img src="{{ url($team->image) }}" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                        @else
                        <img src="{{asset('front')}}/assets/images/resource/team-1.jpg" alt="{{ $team->fullname }}" title="{{ $team->fullname }}" />
                        @endif
                        @endif
                        <div class="share-box">
                            <i class="share flaticon-share"></i>
                            <!-- Social Box -->
                            <div class="social-box trans-500">
                                <a href="{{ $team->faceLink }}" rel="nofollow" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="{{ $team->twLink }}" rel="nofollow" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                                <a href="{{ $team->linLink }}" rel="nofollow" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="team-block_one-content">
                        <div class="team-block_one-designation">{{ $team->job }}</div>
                        <h3 class="team-block_one-title"><a href="javascript:;" rel="nofollow">{{ $team->fullname }}</a></h3>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <!-- Styled Pagination -->
        {{ $teams->links('pagination::bootstrap-5') }}
        <!-- End Styled Pagination -->
        @else
        <div class="row clearfix">

            <div class="error-section">
                <div class="auto-container">
                    <div class="content">
                        <!-- <h1>404</h1> -->
                        <h2>{{__('admin/table.Sorry')}}</h2>
                        <div class="text">{{__('admin/table.nothing')}} {{__('site/home.team')}} {{__('admin/table.now')}}</div>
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
<!-- End Team Two -->
@endsection