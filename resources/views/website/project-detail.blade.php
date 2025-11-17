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
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.projects')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.project-details')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->

        <!--Project Details-->
        <section class="project-details pt-120 pb-120">
            <div class="container">
                <div class="project-details__top">
                    <div class="project-details__img">
                        <?php $image_path = 'uploads/projects/thumbnail/' . $detail->image; ?>
                        @if(!empty($image_path))
                        @if(File::exists(public_path($image_path)))
                        <img src="{{ asset($image_path) }}" alt="{{ $detail->cltname }}" title="{{ $detail->cltname }}" />
                        @else
                        <img src="{{asset('front')}}/images/resource/project-details.jpg" alt="{{ $detail->cltname }}" title="{{ $detail->cltname }}" />
                        @endif
                        @endif
                    </div>
                    <div class="project-details__details-box">
                        <ul class="list-unstyled project-details__details-list">
                            <li>
                                <p class="project-details__client">{{__('site/home.Name')}}:</p>
                                <h6 class="project-details__name">{{ $detail->cltname }}</h6>
                            </li>
                            <li>
                                <p class="project-details__client">{{__('site/home.Section')}}:</p>
                                <h6 class="project-details__name">{{ $detail->section->title }}</h6>
                            </li>
                            <li>
                                <p class="project-details__client">{{__('site/home.Date2')}}:</p>
                                <h6 class="project-details__name">{!! $detail->created_at->format('d , M ,Y') !!}</h6>
                            </li>
                            <li>
                                <p class="project-details__client">{{__('site/home.Location')}}:</p>
                                <h6 class="project-details__name">{{ $detail->country }}</h6>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="project-details__content">
                    <h3 class="title">{{ $detail->title }}</h3>
                    <p class="text">{!! $detail->description !!}</p>

                </div>
            </div>
        </section>
        <!--Project Details End-->

        <!-- Main Footer -->
        @include('website.layouts.footer')
        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')