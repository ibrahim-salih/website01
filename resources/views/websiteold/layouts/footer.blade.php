<footer class="main-footer">
    <div class="main-footer_bg" style="background-image:url({{ url('front/assets/images/background/2.jpg') }})"></div>
    <div class="auto-container">
        <!-- Widgets Section -->
        <div class="widgets-section wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
            <div class="row clearfix">

                <!-- Big Column -->
                <div class="big-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                    <div class="row clearfix">

                        <!-- Footer Column -->
                        <div class="main-footer_column col-lg-6 col-md-6 col-sm-12">
                            <div class="logo-widget">
                                @if(!empty($webDetails->logo))
                                @if(File::exists(public_path($webDetails->logo)))
                                <div class="main-footer_logo"><a href="{{ route('home') }}"><img src="{{ asset($webDetails->logo) }}" alt="" title="{{ $webDetails->siteName }}"></a></div>
                                @else
                                <div class="main-footer_logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                                @endif
                                @else
                                <div class="main-footer_logo"><a href="{{ route('home') }}"><img src="{{asset('front')}}/assets/images/logo.svg" alt="" title="{{ $webDetails->siteName }}"></a></div>
                                @endif
                                <!-- <div class="main-footer_logo"><a href="index.html"><img src="{{asset('front')}}/assets/images/logo-2.svg" alt="" title=""></a></div> -->
                                <div class="main-footer_text">{{__('site/home.words')}}</div>
                            </div>
                        </div>

                        <!-- Footer Column -->
                        <div class="main-footer_column col-lg-6 col-md-6 col-sm-12">
                            <div class="links-widget ">
                                <h4 class="main-footer_widget-title">{{__('site/home.Browse Categories')}}</h4>
                                <ul class="main-footer_links">
                                    @foreach($footerSections as $fSection)
                                    <li><a href="{{ url('/section/'.$fSection->slug)}}">{!! html_entity_decode ($fSection->title) !!}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Big Column -->
                <div class="big-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                    <div class="row clearfix">

                        <!-- Footer Column -->
                        <div class="main-footer_column col-lg-7 col-md-7 col-sm-12">
                            <div class="links-widget">
                                <h4 class="main-footer_widget-title">{{__('site/home.links')}}</h4>
                                <div class="row clearfix">
                                    <!-- Column -->
                                    <div class="column col-lg-6 col-md-6 col-sm-6">
                                        <ul class="main-footer_links">
                                            <li><a href="{{ route('about-us') }}">{{__('site/home.about us')}}</a></li>
                                            <li><a href="{{ route('ourTeam') }}">{{__('site/home.team')}}</a></li>
                                            <li><a href="{{ route('projects') }}">{{__('site/home.our projects')}}</a></li>
                                            <li><a href="{{ route('contactUS') }}">{{__('site/home.contact-us')}}</a></li>
                                        </ul>
                                    </div>
                                    <!-- Column -->
                                    <div class="column col-lg-6 col-md-6 col-sm-6">
                                        <!-- <ul class="main-footer_links">
                                            <li><a href="#">Why Choose Us</a></li>
                                            <li><a href="#">Core Values</a></li>
                                            <li><a href="#">Our Projects</a></li>
                                            <li><a href="#">News & Updates</a></li>
                                        </ul> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Column -->
                        <div class="main-footer_column col-lg-5 col-md-5 col-sm-12">
                            <div class="info-widget">
                                <h4 class="main-footer_widget-title">{{__('site/home.contact-us')}}</h4>
                                <ul class="footer-contact_list">
                                    <li><span class="icon fas fa-map-marker-alt fa-fw"></span>{{ $contactDetails->address }}</li>
                                    <li><span class="icon fas fa-phone fa-fw"></span>{{ $contactDetails->mobile }}</li>
                                    <li><span class="icon fas fa-envelope fa-fw"></span>{{ $contactDetails->email }} </li>
                                </ul>
                                <!-- Social Box -->
                                <div class="main-footer_socials">
                                    <span>{{__('site/home.follow-us')}} : </span>
                                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}"><i class="fa-brands fa-instagram"></i></a>
                                    <a rel="nofollow"  target="_blank" href="{{ $contactDetails->twitter }}"><i class="fa-brands fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="main-footer_bottom">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <!-- Copyright -->
                    <div class="main-footer_copyright">{{__('admin/footer.Copyright')}} &copy; {{__('admin/footer.year')}} - {{__('admin/footer.all rights reserved')}}</div>
                    <ul class="main-footer_navs">
                        <li><a href="https://www.sitecode-eg.com" rel="nofollow" target="_blank">{{__('admin/footer.DBY')}} {{__('admin/footer.name')}}</a></li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</footer>