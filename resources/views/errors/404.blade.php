<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Pharaoh</title>
<!-- Stylesheets -->
<link href="{{asset('front')}}/assets/css/bootstrap.css" rel="stylesheet">
<link href="{{asset('front')}}/assets/css/style.css" rel="stylesheet">
<link href="{{asset('front')}}/assets/css/meanmenu.min.css" rel="stylesheet">
<link href="{{asset('front')}}/assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Color Switcher Mockup -->
<link href="{{asset('front')}}/assets/css/color-switcher-design.css" rel="stylesheet">

<!-- Color Themes -->
<link id="theme-color-file" href="{{asset('front')}}/assets/css/color-themes/default-color.css" rel="stylesheet">

<link rel="shortcut icon" href="{{asset('front')}}/assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="{{asset('front')}}/assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
</head>

<body>

<div class="page-wrapper">
	
	<!-- Cursor -->
	<div class="cursor"></div>
	<div class="cursor-follower"></div>
	<!-- Cursor End -->
 	
	<!-- Preloader -->
	<div class="preloader">
		<div class="loader">
			<div class="outer-circle"></div>
			<div class="inner-circle"></div>
			<div class="dot"></div>
		</div>
	</div>
	<!-- End Preloader -->
	


	<!-- Page Title -->
    <section class="page-title" style="background-image:url(assets/images/background/4.jpg)">
        <div class="auto-container">
			<div class="inner-container">
				<h2>Not Found</h2>
				<ul class="bread-crumb clearfix">
					<li><a href="{{ route('home') }}">{{__('site/home.main')}}</a></li>
					<li>Not Found</li>
				</ul>
				<!-- Page Title Options -->
				<div class="page-title_options">
					
				</div>
				<!-- End Page Title Options -->
			</div>
        </div>
    </section>
    <!-- End Page Title -->

	<!-- Error Section -->
    <div class="error-section">
    	<div class="auto-container">
        	<div class="content">
				<h1>404</h1>
				<h2>Oops... It looks like you ‘re lost !</h2>
				<div class="text">Oops! The page you are looking for does not exist. It might have been moved or deleted.</div>
				<!-- Button Box -->
				<div class="button-box text-center">
					<a href="{{ route('home') }}" class="theme-btn btn-style-two">
						<span class="btn-wrap">
							<span class="text-one">{{__('site/home.main')}}</span>
							<span class="text-two">{{__('site/home.main')}}</span>
						</span>
					</a>
				</div>
			</div>
		</div>
	</div>
	<!-- End Error Section -->
	
	
	
	<!-- Search Popup -->
	<div class="search-popup">
		<div class="color-layer"></div>
		<button class="close-search"><span class="fa-xmark"></span></button>
		<form method="post" action="blog.html">
			<div class="form-group">
				<input type="search" name="search-field" value="" placeholder="Search Here" required="">
				<button class="fa fa-solid fa-magnifying-glass fa-fw" type="submit"></button>
			</div>
		</form>
	</div>
	<!-- End Search Popup -->
	
	<!-- Color Palate / Color Switcher -->
	<div class="color-palate">
		<div class="color-trigger">
			<i class="fa fa-solid fa-gear fa-fw"></i>
		</div>
		<div class="color-palate-inner">
			<div class="color-palate-head">
				<h6>Choose Options</h6>
			</div>
			
			<!-- Colors -->
			<div class="various-color clearfix">
				<div class="colors-list">
					<span class="palate default-color active" data-theme-file="assets/css/color-themes/default-color.css"></span>
					<span class="palate blue-color" data-theme-file="assets/css/color-themes/blue-color.css"></span>
					<span class="palate olive-color" data-theme-file="assets/css/color-themes/olive-color.css"></span>
					<span class="palate orange-color" data-theme-file="assets/css/color-themes/orange-color.css"></span>
					<span class="palate purple-color" data-theme-file="assets/css/color-themes/purple-color.css"></span>
					<span class="palate green-color" data-theme-file="assets/css/color-themes/green-color.css"></span>
					<span class="palate brown-color" data-theme-file="assets/css/color-themes/brown-color.css"></span>
					<span class="palate yellow-color" data-theme-file="assets/css/color-themes/yellow-color.css"></span>
				</div>
			</div>
					
			<h6>RTL Version</h6>
			<ul class="rtl-version option-box"> <li class="rtl">RTL Version</li> <li>LTR Version</li> </ul>
			<h6>Want Sticky Header</h6>
			<ul class="header-version option-box"> <li class="box">No</li> <li>Yes</li></ul>
			<h6>Dark Verion</h6>
			<ul class="dark-version option-box"> <li class="box">Yes</li> <li>No</li></ul>
			
			<div class="purchase-box">
				You will find much more options for colors and styling in admin panel. This color picker is used only for demonstation purposes.
				<a href="#" class="theme-btn btn-style-one">
					<span class="btn-wrap">
						<span class="text-one">buy now</span>
						<span class="text-two">buy now</span>
					</span>
				</a>
			</div>
			
		</div>
	</div>
	<!-- End Color Palate / Color Switcher -->
	
</div>
<!-- End PageWrapper -->

<div class="progress-wrap">
	<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
		<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
	</svg>
</div>

<script src="{{asset('front')}}/assets/js/jquery.js"></script>
<script src="{{asset('front')}}/assets/js/popper.min.js"></script>
<script src="{{asset('front')}}/assets/js/bootstrap.min.js"></script>
<script src="{{asset('front')}}/assets/js/appear.js"></script>
<script src="{{asset('front')}}/assets/js/parallax.min.js"></script>
<script src="{{asset('front')}}/assets/js/tilt.jquery.min.js"></script>
<script src="{{asset('front')}}/assets/js/jquery.paroller.min.js"></script>
<script src="{{asset('front')}}/assets/js/wow.js"></script>
<script src="{{asset('front')}}/assets/js/swiper.min.js"></script>
<script src="{{asset('front')}}/assets/js/backtotop.js"></script>
<script src="{{asset('front')}}/assets/js/odometer.js"></script>
<script src="{{asset('front')}}/assets/js/parallax-scroll.js"></script>

<script src="{{asset('front')}}/assets/js/gsap.min.js"></script>
<script src="{{asset('front')}}/assets/js/SplitText.min.js"></script>
<script src="{{asset('front')}}/assets/js/ScrollTrigger.min.js"></script>
<script src="{{asset('front')}}/assets/js/ScrollToPlugin.min.js"></script>
<script src="{{asset('front')}}/assets/js/ScrollSmoother.min.js"></script>

<script src="{{asset('front')}}/assets/js/isotope.js"></script>
<script src="{{asset('front')}}/assets/js/jquery.marquee.min.js"></script>
<script src="{{asset('front')}}/assets/js/validate.js"></script>
<script src="{{asset('front')}}/assets/js/typeit.js"></script>
<script src="{{asset('front')}}/assets/js/jquery.marquee.min.js"></script>
<script src="{{asset('front')}}/assets/js/magnific-popup.min.js"></script>
<script src="{{asset('front')}}/assets/js/nav-tool.js"></script>
<script src="{{asset('front')}}/assets/js/jquery-ui.js"></script>
<script src="{{asset('front')}}/assets/js/element-in-view.js"></script>
<script src="{{asset('front')}}/assets/js/color-settings.js"></script>
<script src="{{asset('front')}}/assets/js/script.js"></script>

</body>
</html>