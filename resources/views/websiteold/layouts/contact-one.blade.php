<section class="contact-one" style="background-image:url({{ url('front/assets/images/background/contact-shadow.png') }})">
    <div class="auto-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="contact-one-text">{{__('site/home.callDemo2')}}</div>
            <!-- Social Box -->
            <div class="contact-social_box">
                <a rel="nofollow" target="_blank" href="{{ $contactDetails->facebook }}"><i class="fa-brands fa-facebook-f"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $contactDetails->instagram }}"><i class="fa-brands fa-instagram"></i></a>
                <a rel="nofollow"  target="_blank" href="{{ $contactDetails->twitter }}"><i class="fa-brands fa-twitter"></i></a>
                <a rel="nofollow" target="_blank" href="{{ $contactDetails->youtube }}"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
        <div class="contact-one_discuss"><span class="{{ app() -> getLocale() === 'ar' ? '' : 'up-down_animation'}}">{{__('site/home.let')}}</span></div>
        <ul class="contact-one_list d-flex justify-content-end">
            <li><a href="javascript:;" rel="nofollow">{{ $contactDetails->email }}</a></li>
            <li><a href="javascript:;" rel="nofollow">{{ $contactDetails->mobile }}</a></li>
        </ul>
    </div>
</section>