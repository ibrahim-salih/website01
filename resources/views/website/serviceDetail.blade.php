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
                        <li>{{ $details->title }}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->
        <!--Start Services Details-->
        <section class="services-details pt-120 pb-90">
            <div class="container">
                <div class="row">
                    <!--Start Services Details Sidebar-->
                    <div class="col-xl-4 col-lg-4">
                        <div class="service-sidebar">
                            <!--Start Services Details Sidebar Single-->
                            <div class="sidebar-widget service-sidebar-single">

                                <div class="sidebar-service-list">
                                    <ul>
                                        @foreach($sectionsCount as $val => $section)
                                        <li @if($section->id == $contactDetails->section_id ) class="current" @endif ><a href="{{ url('/section/'.$section->slug)}}"><i class="fas fa-angle-right"></i><span>{{ $section->title }}</span></a></li>
                                        @endforeach
                        
                                    </ul>
                                </div>

                                <div class="service-details-help">
                                    <div class="help-shape-1"></div>
                                    <div class="help-shape-2"></div>
                                    <h2 class="help-title">{{__('site/home.ask')}}</h2>
                                    <div class="help-icon">
                                        <span class=" lnr-icon-phone-handset"></span>
                                    </div>
                                    <div class="help-contact">
                                        <p>{{__('site/home.respo')}}</p>
                                        <a href="javascript:;">{{ $contactDetails->mobile }}</a>
                                    </div>
                                </div>

                                <!--Start Services Details Sidebar Single-->
                                
                            </div>
                            <!--End Services Details Sidebar-->
                        </div>
                    </div>

                    <!--Start Services Details Content-->
                    <div class="col-xl-8 col-lg-8">
                        <div class="services-details__content">
                            <div class="service-details-image">
                                @if($details->image!= null || $details->image!= '')
                                @if(File::exists(public_path($details->image)))
                                <img src="{{ url($details->image) }}" alt="{{ $details->title }}" title="{{ $details->title }}" />
                                @else
                                <img src="{{asset('front')}}/images/resource/service-details.jpg" alt="{{ $details->title }}" title="{{ $details->title }}" />
                                @endif
                                @endif
                            </div>
                            <h3 class="mt-4">{{ $details->title }}</h3>
                            <p class="text">{!! $details->description !!} </p>
                        </div>
                    </div>
                    <!--End Services Details Content-->
                </div>
            </div>
        </section>
        <!--End Services Details-->
        <!-- Main Footer -->
        @include('website.layouts.footer')
        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')