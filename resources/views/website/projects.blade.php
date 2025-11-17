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
                        <li>{{__('site/home.projects')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->

        <!-- Services Section -->
        <section class="services-section-seven pb-90">
            <div class="inner-section">
                <div class="anim-icons"><img class="images-shape1" src="{{asset('front')}}/images/icons/shape-style45.png" alt=""></div>
                <div class="container">
                    <div class="sec-title">
                        <div class="row">
                            <div class="col-lg-7">
                                <span class="sub-title wow fadeInUp"><img class="icon-img" src="{{asset('front')}}/images/icons/sub-title-shape.png" alt=""> {{__('site/home.projects')}}</span>
                                <h2 class="title mb-lg-0 wow fadeInUp">{{__('site/home.our service2')}} <br>{{__('site/home.projects')}} <span></span></h2>
                            </div>
                            <div class="col-lg-5">
                                <!-- <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</div> -->
                                <a href="{{ route('projects') }}" class="theme-btn btn-style-four">
                                    <span class="btn-title">{{__('site/home.projects')}}</span>
                                    <span class="dot-box"><span class="dot-item"></span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="outer-box">
                        <!-- Service Block -->
                        @if($projects->count())
                        @foreach($projects as $val => $project)
                        <div class="service-block-seven">
                            <div class="inner-box @if($val == 0) active @endif">
                                <div class="title-box">
                                    <div class="number">{<span>{{ $projects->firstItem()+$loop->index }}</span>}</div>
                                    <div class="title">{{ $project->title }}</div>
                                </div>
                                <div class="content-box">
                                    <div class="image-column">
                                        <div class="inner-column">
                                            <figure class="image">
                                                <?php $image_path = 'uploads/projects/thumbnail/' . $project->image; ?>
                                                @if(!empty($image_path))
                                                @if(File::exists(public_path($image_path)))
                                                <img src="{{ asset($image_path) }}" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
                                                @else
                                                <img src="{{asset('front')}}/assets/images/gallery/1.jpg" alt="{{ $project->cltname }}" title="{{ $project->cltname }}" />
                                                @endif
                                                @endif
                                            </figure>
                                            <div class="icon-box">
                                                <div class="inner">
                                                    <a href="{{ url('/project-detail/'.$project->slug)}}"><i class="icon flaticon-right-down"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="content-column">
                                        <div class="inner-column">
                                            <div class="info-list">
                                                <div class="list-item"><span>Branding identity</span> UI/UX Design</div>
                                                <div class="list-item"><span>Strategy and planning</span> Wireframe & prototype</div>
                                                <div class="list-item"><span>rebrand</span> motion</div>
                                                <div class="list-item"><span>pitchdesk</span></div>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        @endforeach
                        {{ $projects->links('pagination::bootstrap-5') }}
                        @else
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!--End Services Section -->

        <!-- Main Footer -->
        @include('website.layouts.footer')
        <!--End Main Footer -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')