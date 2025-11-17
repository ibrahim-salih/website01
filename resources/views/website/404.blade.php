@include('website.layouts.head')

<body>
    <div class="page-wrapper">
        <!-- Preloader -->
        <div id="preloader">
            @if (App::getLocale() == 'en')
            <div class="preloader-loaded light">
                <div class="text-preloader-outer">
                    <div class="text-preloading">
                        <span class="text-split" data-text="P">P</span>
                        <span class="text-split" data-text="H">H</span>
                        <span class="text-split" data-text="A">A</span>
                        <span class="text-split" data-text="R">R</span>
                        <span class="text-split" data-text="A">A</span>
                        <span class="text-split" data-text="O">O</span>
                        <span class="text-split" data-text="H">H</span>
                        <span class="text-split" data-text="S">S</span>
                    </div>
                </div>
                <div class="preloader-slide slide-left"></div>
                <div class="preloader-slide slide-right"></div>
            </div>
            @else
            <div class="preloader-loaded light">
                <div class="text-preloader-outer">
                    <div class="text-preloading">
                        <span class="text-split" data-text="P">ا</span>
                        <span class="text-split" data-text="H">لـ</span>
                        <span class="text-split" data-text="A">فـ</span>
                        <span class="text-split" data-text="R">ر</span>
                        <span class="text-split" data-text="A">ا</span>
                        <span class="text-split" data-text="O">عـ</span>
                        <span class="text-split" data-text="H">نـ</span>
                        <span class="text-split" data-text="S">ـه</span>
                    </div>
                </div>
                <div class="preloader-slide slide-left"></div>
                <div class="preloader-slide slide-right"></div>
            </div>
            @endif
        </div>

        <!-- 404 Section -->
        <section class="">
            <div class="auto-container pt-70 pb-100">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="error-page__inner">
                            <div class="error-page__title-box">
                                <img src="{{asset('front')}}/images/resource/404.png" alt="">
                                <h3 class="error-page__sub-title mt-50">Page not found!</h3>
                            </div>
                            <p class="error-page__text">Sorry we can't find that page! The page you are looking <br> for
                                was never existed.</p>
                            <!-- <form class="error-page__form" role="search" aria-label="Search Form">
                                <div class="error-page__form-input">
                                    <label for="error-search" class="visually-hidden">Search</label>
                                    <input type="search" id="error-search" name="s" placeholder="Search here" required aria-required="true">
                                    <button type="submit" aria-label="Submit Search">
                                        <i class="lnr lnr-icon-magnifier" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </form> -->
                            <a href="{{ route('home') }}" class="theme-btn btn-style-one shop-now"><span class="btn-title">Back to Home</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End 404 Section -->
    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')

</body>

</html>