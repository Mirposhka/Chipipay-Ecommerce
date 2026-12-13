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
	<section class="about-us section" style="background: var(--bg);">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 col-12 mb-4 mb-lg-0">
					<div class="about-content p-4 p-lg-5" style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-xs);">
						<span class="d-inline-block mb-2 small font-weight-bold text-uppercase" style="color: var(--brand); letter-spacing: 0.08em;">Our Story</span>
						<h3 style="font-weight: 700; letter-spacing: -0.02em;">About <span style="color: var(--brand);">{{ config('app.name') }}</span></h3>
						<p style="color: var(--muted);">{{ optional($settings)->description ?: 'We curate dependable everyday essentials with transparent pricing, real-time inventory, and straightforward doorstep delivery.' }}</p>
						<div class="button d-flex flex-wrap mt-4" style="gap: 10px;">
							<a href="{{route('product-grids')}}" class="btn btn-brand">Explore Catalog</a>
							<a href="{{route('contact')}}" class="btn btn-outline-neutral">Contact Support</a>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-12">
					<div class="about-img" style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border);">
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
	<section class="shop-services section" style="background: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-rocket"></i>
						<h4>Flat-Rate Shipping</h4>
						<p>Standard from ₱85</p>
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
