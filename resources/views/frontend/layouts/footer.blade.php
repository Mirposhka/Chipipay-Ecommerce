
	@php $settings = Helper::settings(); @endphp
	<!-- Start Footer Area -->
	<footer class="footer">
		<!-- Footer Top -->
		<div class="footer-top section">
			<div class="container">
				<div class="row">
					<div class="col-lg-5 col-md-6 col-12">
						<div class="single-footer about">
							<div class="logo">
								<a href="{{route('home')}}" style="color:#fff;font-size:20px;font-weight:700;letter-spacing:-0.03em;display:inline-flex;align-items:center;gap:8px;">
									@php
										$logoPath = optional($settings)->logo;
										$hasRealLogo = $logoPath && file_exists(public_path(ltrim($logoPath, '/')));
									@endphp
									@if($hasRealLogo)
										<img src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}" style="max-height:36px;">
									@else
										<span style="width:9px;height:9px;border-radius:999px;background:#14b8a6;display:inline-block;"></span>
										<span>{{ config('app.name') }}</span>
									@endif
								</a>
							</div>
							<p class="text">{{ \Illuminate\Support\Str::contains(strtolower((string) optional($settings)->short_des), 'praesent dapibus') ? 'Curated everyday essentials delivered fast with transparent pricing and easy returns.' : optional($settings)->short_des }}</p>
							@if(optional($settings)->phone)
								<p class="call">Questions? Call us<span><a href="tel:{{$settings->phone}}">{{$settings->phone}}</a></span></p>
							@endif
						</div>
					</div>
					<div class="col-lg-2 col-md-6 col-12">
						<div class="single-footer links">
							<h4>Store</h4>
							<ul>
								<li><a href="{{route('product-grids')}}">Products</a></li>
								<li><a href="{{route('about-us')}}">About Us</a></li>
								<li><a href="{{route('blog')}}">Blog</a></li>
								<li><a href="{{route('contact')}}">Contact</a></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-2 col-md-6 col-12">
						<div class="single-footer links">
							<h4>Customer Care</h4>
							<ul>
								<li><a href="{{route('order.track')}}">Track Order</a></li>
								<li><a href="{{route('cart')}}">Shopping Cart</a></li>
								<li><a href="{{route('wishlist')}}">Wishlist</a></li>
								@auth
									<li><a href="{{ Auth::user()->role === 'admin' ? route('admin') : route('user') }}">My Account</a></li>
								@else
									<li><a href="{{route('login.form')}}">Sign In</a></li>
								@endauth
							</ul>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<div class="single-footer social">
							<h4>Contact</h4>
							<div class="contact">
								<ul>
									@if(optional($settings)->address)<li>{{$settings->address}}</li>@endif
									@if(optional($settings)->email)<li><a href="mailto:{{$settings->email}}">{{$settings->email}}</a></li>@endif
									@if(optional($settings)->phone)<li><a href="tel:{{$settings->phone}}">{{$settings->phone}}</a></li>@endif
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Footer Top -->
		<div class="copyright">
			<div class="container">
				<div class="inner">
					<div class="row align-items-center">
						<div class="col-lg-6 col-12">
							<div class="left">
								<p>&copy; {{date('Y')}} {{ config('app.name') }}. All rights reserved.</p>
							</div>
						</div>
						<div class="col-lg-6 col-12">
							<div class="right">
								<img src="{{asset('backend/img/payments.png')}}" alt="Accepted payment methods">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- /End Footer Area -->

	<!-- Scripts -->
	<script src="{{asset('frontend/js/jquery.min.js')}}"></script>
	<script src="{{asset('frontend/js/jquery-migrate-3.0.0.js')}}"></script>
	<script src="{{asset('frontend/js/jquery-ui.min.js')}}"></script>
	<script src="{{asset('frontend/js/popper.min.js')}}"></script>
	<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
	<script src="{{asset('frontend/js/slicknav.min.js')}}"></script>
	<script src="{{asset('frontend/js/owl-carousel.js')}}"></script>
	<script src="{{asset('frontend/js/magnific-popup.js')}}"></script>
	<script src="{{asset('frontend/js/waypoints.min.js')}}"></script>
	<script src="{{asset('frontend/js/finalcountdown.min.js')}}"></script>
	<script src="{{asset('frontend/js/nicesellect.js')}}"></script>
	<script src="{{asset('frontend/js/flex-slider.js')}}"></script>
	<script src="{{asset('frontend/js/scrollup.js')}}"></script>
	<script src="{{asset('frontend/js/onepage-nav.min.js')}}"></script>
	<script src="{{asset('frontend/js/isotope/isotope.pkgd.min.js')}}"></script>
	<script src="{{asset('frontend/js/easing.js')}}"></script>
	<script src="{{asset('frontend/js/active.js')}}"></script>

	@stack('scripts')
	<script>
		setTimeout(function() {
			$('.alert-success').slideUp();
		}, 5000);
		$(function() {
			$("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
				event.preventDefault();
				event.stopPropagation();
				$(this).siblings().toggleClass("show");
				if (!$(this).next().hasClass('show')) {
					$(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
				}
				$(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function() {
					$('.dropdown-submenu .show').removeClass("show");
				});
			});
		});
	</script>