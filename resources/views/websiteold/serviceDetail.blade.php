@extends('website.layouts.app')
@section('title')
{{ $details->title }}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{ $details->title }}</h2>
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

<div class="sidebar-page-container left-sidebar">
    <div class="auto-container">
        <div class="row clearfix">

            <!-- Content Side -->
            <div class="content-side col-lg-8 col-md-12 col-sm-12">
                <!-- Blog Detail -->
                <div class="blog-detail">
                    <div class="blog-detail_inner-box">
                        <div class="blog-detail_image">
                            @if($details->image!= null || $details->image!= '')
                            @if(File::exists(public_path($details->image)))
                            <img src="{{ url($details->image) }}" alt="{{ $details->title }}" title="{{ $details->title }}" />
                            @else
                            <img src="{{asset('front')}}/assets/images/resource/news-2.jpg" alt="{{ $details->title }}" title="{{ $details->title }}" />
                            @endif
                            @endif
                            <!-- <img src="assets/images/resource/news-10.jpg" alt="" /> -->
                        </div>
                        <div class="blog-detail_content">
                            <ul class="blog-detail_meta">
                                <li><span class="icon fas fa-user fa-fw"></span>{!! html_entity_decode ($details->admin->name) !!}</li>
                            </ul>
                            <h3 class="blog-detail_heading">{{ $details->title }}</h3>
                            <!-- <p>While gardening can be therapeutic, the time to enjoy other activities gives you the balance a healthy, full life needs. Low-maintenance plants will allow you to have a beautiful, vibrant garden and still finish your yard work in time to make it to grdeen on the weekends. </p> -->
                            {!! $details->description !!}
                            
                            <!-- Post Share Options-->
                            <!-- <div class="post-share-options">
                                <div class="post-share-inner d-flex justify-content-between flex-wrap">
                                    <div class="post-tags"><span>Categories:</span> <a href="#">Innovation</a> <a href="#">Business Meeting</a></div>
                                    <div class="post-tags">
                                        <span>Tags:</span>
                                        <a href="#">Technology,</a>
                                        <a href="#">SEO,</a>
                                        <a href="#">IT</a>
                                    </div>
                                </div>
                            </div> -->

                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Side -->
            <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                <aside class="sidebar sticky-top">

                    <!-- Sidebar Widget -->
                    <!-- <div class="sidebar-widget search-box">
                        <div class="sidebar-title">
                            <h4>Search</h4>
                        </div>
                        <div class="widget-content">
                            <form method="post" action="contact.html">
                                <div class="form-group">
                                    <input type="search" name="search-field" value="" placeholder="Search Now" required>
                                    <button type="submit"><span class="icon fa fa-search"></span></button>
                                </div>
                            </form>
                        </div>
                    </div> -->

                    <!-- Category Widget -->
                    <div class="sidebar-widget category-widget">
                        <div class="widget-content">
                            <!-- Sidebar Title -->
                            <div class="sidebar-title">
                                <h4>{{__('site/home.categories')}}</h4>
                            </div>
                            <ul class="category-list_two">
                                @foreach($sectionsCount as $val => $section)
                                <li><a href="{{ url('/section/'.$section->slug)}}">{{ $section->title }} <span>({{ $section->services_count }})</span></a></li>
                                @endforeach
                                <!-- <li><a href="#">Digital <span>(03)</span></a></li>
                                <li><a href="#">Marketing <span>(10)</span></a></li>
                                <li><a href="#">Research <span>(20)</span></a></li>
                                <li><a href="#">Technology <span>(05)</span></a></li> -->
                            </ul>
                        </div>
                    </div>

                    <!-- Tags Widget -->
                    <div class="sidebar-widget popular-tags">
                        <!-- <div class="widget-content">
                            <div class="sidebar-title">
                                <h4>Popular Tags</h4>
                            </div>
                            <div class="content">
                                <a href="#">IT Solution</a>
                                <a href="#">Software</a>
                                <a href="#">Meetup</a>
                                <a href="#">Innovation</a>
                                <a href="#">Business Meeting</a>
                                <a href="#">Product</a>
                                <a href="#">Technology</a>
                            </div>
                        </div> -->
                    </div>

                    <!-- Category Widget -->
                    <div class="sidebar-widget question-widget">
                        <div class="inner-box" style="background-image:url(assets/images/background/client-shadow-1.png)">
                            <div class="question-widget-shadow" style="background-image:url(assets/images/background/client-shadow-2.png)"></div>
                            <div class="icon flaticon-open"></div>
                            <h4 class="title">{{__('site/home.ask')}}</h4>
                            <div class="text">{{__('site/home.respo')}}</div>
                            <a class="phone" href="javascript:;" rel="nofollow"><span class="phone-icon fa-classic fa-solid fa-phone"> </span>{{ $contactDetails->mobile }}</a>
                        </div>
                    </div>

                </aside>
            </div>

        </div>
    </div>
</div>
<!-- Contact One -->
@include('website.layouts.contact-one')
<!-- End Contact One -->
@endsection