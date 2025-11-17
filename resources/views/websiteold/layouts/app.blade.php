@include('website.layouts.head')

<body>

	<div class="page-wrapper {{ app() -> getLocale() === 'ar' ? 'rtl' : ''}}">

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

		<!-- Main Header -->
		@include('website.layouts.header')
		<!-- End Main Header -->

		<!-- About Sidebar -->
		@include('website.layouts.sidebar')
		<!-- End About Sidebar -->

		@yield('content')


		<!-- Footer Two -->
		@include('website.layouts.footer')
		<!-- End Main Footer -->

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

		<!-- End Color Palate / Color Switcher -->

	</div>
	<!-- End PageWrapper -->

	<div class="progress-wrap">
		<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
			<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
		</svg>
	</div>

	@include('website.layouts.scripts')

</body>

</html>