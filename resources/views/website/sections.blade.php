@include('website.layouts.head')

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- Main Header-->
        @include('website.layouts.header2')

        <!-- Breadcrumb area start here -->
        <section class="page-title" style="background-image: url({{asset('front')}}/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="title-outer text-center">
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.our service')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.our service')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->

        <!-- Featured Products -->
        <section class="featured-products">
            <div class="auto-container">
                <!--MixitUp Galery-->
                <div class="mixitup-gallery">
                    <!--Filter-->
                    <div class="filter-list row">
                        <!--Product Block-->
                        @if($sections->count())
                        @foreach($sections as $val => $section)
                        <div class="product-block all mix pantry fruit col-lg-3 col-md-6 col-sm-12">
                            <div class="inner-box">
                                @if($section->image!= null || $section->image!= '')
                                @if(File::exists(public_path($section->image)))
                                <!-- <img src="{{ url($section->image) }}" alt="{{ $section->title }}" title="{{ $section->title }}" /> -->
                                <div class="image"><a href="{{ url('/section/'.$section->slug)}}"><img src="{{ url($section->image) }}" alt="{{ $section->title }}" title="{{ $section->title }}"></a></div>
                                @else
                                <div class="image"><a href="{{ url('/section/'.$section->slug)}}"><img src="{{asset('front')}}/images/resource/products/1.jpg" alt="{{ $section->title }}" title="{{ $section->title }}"></a></div>
                                @endif
                                @endif
                                
                                <div class="content">
                                    <h4><a href="{{ url('/section/'.$section->slug)}}">{{ $section->title }}</a></h4>
                                    <!-- <span class="price">$32.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span> -->
                                </div>
                            </div>
                        </div>
                        @endforeach
                        {{ $sections->links('pagination::bootstrap-5') }}
                        @else

                        @endif

                    </div>
                </div>
            </div>
        </section>
        <!-- End Featured Products -->

        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->


    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')