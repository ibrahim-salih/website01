@extends('website.layouts.app')
@section('title')
{{__('site/home.allcategories')}}
@endsection
@section('content')

<!-- Page Title -->
<section class="page-title" style="background-image:url({{ url('front/assets/images/background/4.jpg') }})">
    <div class="auto-container">
        <div class="inner-container">
            <h2>{{__('site/home.allcategories')}}</h2>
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
            <div class="content-side shop-products col-lg-12 col-md-12 col-sm-12">
                <!-- Shop Single -->
                <div class="shop-section">

                    <!-- Sort By -->
                    <!-- <div class="items-sorting">
                        <div class="total-items">Showing <span>1-6 of 26</span></div>
                    </div> -->

                    <div class="row clearfix">
                        @if($sections->count())
                        <!-- Shop Item -->
                        @foreach($sections as $val => $section)
                        <div class="shop-item col-lg-6 col-md-6 col-sm-12">
                            <div class="inner-box">
                                <div class="image">
                                    <a class="overlay-link" href="{{ url('/section/'.$section->slug)}}"></a>
                                    @if($section->image!= null || $section->image!= '')
                                    @if(File::exists(public_path($section->image)))
                                    <img src="{{ url($section->image) }}" alt="{{ $section->title }}" title="{{ $section->title }}" />
                                    @else
                                    <img src="{{asset('front')}}/assets/images/resource/products/1.png" alt="{{ $section->title }}" title="{{ $section->title }}" />
                                    @endif
                                    @endif
                                    <!-- <img src="{{asset('front')}}/assets/images/resource/products/1.png" alt="" /> -->
                                    <div class="overlay-box">
                                        <ul class="cart-option">
                                            <li><a href="{{ url('/section/'.$section->slug)}}"><span><img src="{{asset('front')}}/assets/images/icons/right-arrow.svg" alt="" /></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ url('/section/'.$section->slug)}}">{{ $section->title }}</a></h3>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <!-- <div class="price">$96.90</div> -->
                                        <!-- Rating -->
                                        <a href="{{ url('/section/'.$section->slug)}}" class="cart"><span class="icon"><img src="assets/images/icons/shopping-basket.svg" alt="" /></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        {{ $sections->links('pagination::bootstrap-5') }}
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
                        <!--  -->

                    </div>

                    <!-- Lower Text -->
                    <!-- <div class="lower-text text-center">
                        <a href="#" class="products">MORE PRODUCTS</a>
                    </div> -->

                </div>
            </div>
        </div>
    </div>
</div>
@endsection