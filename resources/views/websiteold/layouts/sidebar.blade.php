<div class="about-sidebar">
    <div class="gradient-layer"></div>
    <!-- Close Button -->
    <div class="close-sidebar-widget close-button">
        <span class="fa-solid fa-xmark fa-fw"></span>
    </div>
    <div class="sidebar-inner">
        <div class="upper-box">
            <div class="image">
                @if(!empty($aboutDetails->image))
                @if(File::exists(public_path($aboutDetails->image)))
                <img src="{{ asset($aboutDetails->image) }}" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                @else
                <img src="{{asset('front')}}/assets/images/resource/about.jpg" alt="{{ $aboutDetails->about_title }}" title="{{ $aboutDetails->about_title }}" />
                @endif
                @endif
                <!-- <img src="{{asset('front')}}/assets/images/resource/about-1.jpg" alt="" /> -->
            </div>
            <div class="content-box">
                <h3>{{__('site/home.us')}} <span>{{ $webDetails->siteName }}</span></h3>
                <div class="text">{!! $aboutDetails->about_description !!}</div>
                <ul class="about-sidebar_list">
                    <li>{{__('site/home.testimonials')}}</li>
                    <li>{{__('site/home.team')}}</li>
                    <li>{{__('site/home.projects')}}</li>
                </ul>
            </div>
        </div>
        <!-- Social Box -->
        <div class="social-box">
            <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}"><i class="fa-brands fa-facebook-f"></i></a>
            <a rel="nofollow" target="_blank" href="{{ $contactDetails->twitter }}"><i class="fa-brands fa-twitter"></i></a>
            <a rel="nofollow" target="_blank" href="{{ $contactDetails->youtube }}"><i class="fa-brands fa-youtube"></i></a>
            <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}"><i class="fa-brands fa-instagram"></i></a>
        </div>
    </div>
</div>