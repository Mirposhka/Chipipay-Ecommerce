@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | About Us')

@section('main-content')

	<!-- Breadcrumbs -->
	<div class="breadcrumbs">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="bread-inner">
						<ul class="bread-list">
							<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
							<li class="active"><a href="javascript:void(0);">About Us</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Breadcrumbs -->

	@php $settings = Helper::settings(); @endphp

	<!-- About Us -->
	<section class="about-us section">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 col-12">
					<div class="about-content">
						<h3>About <span>{{ config('app.name') }}</span></h3>
						<p>{{ optional($settings)->description }}</p>
						<div class="button">
							<a href="{{route('blog')}}" class="btn">Our Blog</a>
							<a href="{{route('contact')}}" class="btn primary">Contact Us</a>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-12">
					<div class="about-img">
						@if(optional($settings)->photo)
							<img src="{{$settings->photo}}" alt="{{ config('app.name') }}">
						@endif
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End About Us -->

	<!-- Start Shop Services Area -->
	<section class="shop-services section">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-rocket"></i>
						<h4>Free Shipping</h4>
						<p>On orders over $100</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-reload"></i>
						<h4>Easy Returns</h4>
						<p>30-day return policy</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-lock"></i>
						<h4>Secure Checkout</h4>
						<p>Protected transactions</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-tag"></i>
						<h4>Best Value</h4>
						<p>Transparent pricing</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Shop Services Area -->

	@include('frontend.layouts.newsletter')
@endsection
