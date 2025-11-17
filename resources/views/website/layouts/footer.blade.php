<footer class="main-footer footer-style-one overflow-hidden">
    <!-- Widgets Section -->
    <div class="widgets-section">
        <div class="anim-icons">
            <div class="image-1 bounce-x"><img src="{{asset('front')}}/images/icons/shape-style53.png" alt="" /></div>
            <div class="image-2 bounce-y"><img src="{{asset('front')}}/images/icons/shape-style53.png" alt="" /></div>
        </div>
        <div class="footer-middle">
            <div class="container">
                <div class="row">
                    <!-- Footer Column -->
                    <div class="footer-column col-lg-5">
                        <div class="footer-widget about-widget wow fadeInLeft">
                            <h1 class="title">{{__('site/home.let')}}</h1>
                            <div class="widget-content">
                                <div class="text">
                                   {{__('site/home.words')}}
                                </div>
                                <div class="social-widget">
                                    <ul class="social-icon-list1">
                                        <li>
                                            <a rel="nofollow" target="_blank" href="{{ $contactDetails->twitter }}"><i class="fab fa-twitter"></i></a>
                                        </li>
                                        <li>
                                            <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                        <li>
                                            <a rel="nofollow" target="_blank" href="{{ $contactDetails->linkdn }}"><i class="fab fa-linkedin"></i></a>
                                        </li>
                                        <li>
                                            <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}"><i class="fab fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- footer column -->
                    <div class="footer-column col-lg-2">
                        <div class="footer-widget links-widget col wow fadeInLeft" data-wow-delay="100ms">
                            <h5 class="widget-title">{{__('site/home.links')}}</h5>
                            <div class="widget-content">
                                <ul class="user-links">
                                    <li><a href="{{ route('about-us') }}">{{__('site/home.about us')}}</a></li>
                                    <li><a href="{{ route('team') }}">{{__('site/home.team')}}</a></li>
                                    <li><a href="{{ route('sections') }}">{{__('site/home.categories')}}</a></li>
                                    <li><a href="{{ route('projects') }}">{{__('site/home.our projects')}}</a></li>
                                    <li><a href="{{ route('contactUS') }}">{{__('site/home.contact-us')}}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="footer-column col-lg-5">
                        <div class="footer-widget subscribe-widget wow fadeInLeft" data-wow-delay="200ms">
                            <h5 class="text">{{__('site/home.be-with-us')}}</h5>
                            <div class="subscribe-form-one">
                                <form method="post" action="#">
                                    <div class="form-group" style="position: relative">
                                        <label for="email" class="sr-only">{{__('site/home.your Email')}}</label>
                                        <input type="email" id="email" name="email" class="email" value=""
                                            placeholder="Email Address" required />
                                        <button type="submit" class="theme-btn" aria-label="Submit email">
                                            <i class="icon flaticon-paper-plane"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="row">
                            <div class="footer-widget col wow fadeInLeft" data-wow-delay="400ms">
                                <h5 class="widget-title">{{__('site/home.address')}}</h5>
                                <div class="widget-content">
                                    <div class="text">{{ $contactDetails->address }}
                                    </div>
                                </div>
                            </div>
                            <div class="footer-widget col wow fadeInLeft" data-wow-delay="400ms">
                                <h5 class="widget-title">{{__('site/home.abc2')}}</h5>
                                <div class="widget-content">
                                    <div class="text">
                                        {{ $contactDetails->email }} <br class="d-none d-lg-block" />
                                        {{ $contactDetails->mobile }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="inner-container justify-content-center">
                    <div class="copyright-text"> {{__('admin/footer.Copyright')}} &copy; {{__('admin/footer.year')}} - {{__('admin/footer.all rights reserved')}} by Digitaal.com</div>
                </div>
                <div class="inner-container justify-content-center">
                    <div class="copyright-text"><a href="https://www.sitecode-eg.com" rel="nofollow" target="_blank">{{__('admin/footer.DBY')}} {{__('admin/footer.name')}}</a></div>
                </div>
            </div>
        </div>
    </div>
</footer>