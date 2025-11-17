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
                    <h1 class="title" data-wow-delay=".5s">{{__('site/home.contact-us')}}</h1>
                    <ul class="page-breadcrumb" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
                        <li>{{__('site/home.contact')}}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Breadcrumb area end here -->
        <!--Contact Details Start-->
        <section class="contact-details">
            <div class="container pt-110 pb-70">
                <div class="row">
                    <div class="col-xl-7 col-lg-6">
                        <div class="sec-title">
                            <h2>{{__('site/home.send mail')}}</h2>
                        </div>
                        <!-- Contact Form -->
                        <div class="row">
                            <div class="col-sm-12">
                                <small id="contact-success"></small>
                                <small id="res"></small>
                            </div>
                        </div>
                        <form id="contactFormH" action="javascript:;" name="contact_form">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="name" id="name" class="form-control" type="text" placeholder="{{__('site/home.y-name')}}">
                                    </div>
                                    <small id="contact-name"></small>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="email" id="email" class="form-control required email" type="email" placeholder="{{__('site/home.y-mail')}}">
                                    </div>
                                    <small id="contact-email"></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="subject" id="subject" class="form-control required" type="text" placeholder="{{__('site/home.y-sub')}}">
                                    </div>
                                    <small id="contact-subject"></small>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="phone" id="phone" class="form-control" type="text" placeholder="{{__('site/home.y-phone')}}">
                                    </div>
                                    <small id="contact-phone"></small>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" id="message" class="form-control required" rows="7" placeholder="{{__('site/home.y-msg')}}"></textarea>
                                <small id="contact-message"></small>
                            </div>
                            <div class="mb-5">
                                <input name="form_botcheck" class="form-control" type="hidden" value="" />
                                <button type="submit" class="theme-btn btn-style-one" data-loading-text="Please wait..."><span class="btn-title">{{__('site/home.y-send')}}</span></button>
                                <!-- <button type="reset" class="theme-btn btn-style-one"><span class="btn-title">Reset</span></button> -->
                            </div>
                        </form>

                        <!-- Contact Form Validation-->
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="contact-details__right">
                            <div class="sec-title">
                                <h2>{{__('site/home.g-i-n')}}</h2>
                                <div class="text">{{__('site/home.g-p')}}</div>
                            </div>
                            <ul class="list-unstyled contact-details__info">
                                <li>
                                    <div class="icon">
                                        <span class="fa-classic fa-light fa-phone-plus"></span>
                                    </div>
                                    <div class="text">
                                        <h6 class="mb-1">{{__('site/home.y-q')}}</h6>
                                        <a href="javascript:;"><span></span> {{ $contactDetails->mobile }}</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fal fa-envelope"></span>
                                    </div>
                                    <div class="text">
                                        <h6 class="mb-1">{{__('site/home.email')}}</h6>
                                        <a href="javascript:;">{{ $contactDetails->email }}</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fal fa-location-arrow"></span>
                                    </div>
                                    <div class="text">
                                        <h6 class="mb-1">{{__('site/home.v-t')}}</h6>
                                        <span>{{ $contactDetails->address }}</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Contact Details End-->

        <!-- Map Section-->
        <section class="map-section">
            <iframe class="map w-100" src="{{ $contactDetails->location }}"></iframe>
        </section>
        <!--End Map Section-->
        <!-- Main Footer -->
        @include('website.layouts.footer')

        <!--End Main Footer -->


    </div>
    <!-- End Page Wrapper -->
    @include('website.layouts.scripts')

</body>

</html>