@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Contact')

@section('main-content')
	<!-- Breadcrumbs -->
	<div class="breadcrumbs">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="bread-inner">
						<ul class="bread-list">
							<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
							<li class="active"><a href="javascript:void(0);">Contact</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Breadcrumbs -->

	@php $settings = Helper::settings(); @endphp

	<!-- Start Contact -->
	<section id="contact-us" class="contact-us section">
		<div class="container">
			<div class="contact-head">
				<div class="row">
					<div class="col-lg-8 col-12">
						<div class="form-main">
							<div class="title">
								<h4>Contact Support</h4>
								<h3>Send us a message</h3>
							</div>
							<form class="form-contact form contact_form" method="post" action="{{route('contact.store')}}" id="contactForm" novalidate="novalidate">
								@csrf
								<div class="row">
									<div class="col-lg-6 col-12">
										<div class="form-group">
											<label for="name">Your Name<span>*</span></label>
											<input name="name" id="name" type="text" value="{{ old('name', optional(auth()->user())->name) }}" placeholder="Full name" required>
										</div>
									</div>
									<div class="col-lg-6 col-12">
										<div class="form-group">
											<label for="subject">Subject<span>*</span></label>
											<input name="subject" type="text" id="subject" value="{{ old('subject') }}" placeholder="How can we help?" required>
										</div>
									</div>
									<div class="col-lg-6 col-12">
										<div class="form-group">
											<label for="email">Email Address<span>*</span></label>
											<input name="email" type="email" id="email" value="{{ old('email', optional(auth()->user())->email) }}" placeholder="you@example.com" required>
										</div>
									</div>
									<div class="col-lg-6 col-12">
										<div class="form-group">
											<label for="phone">Phone Number<span>*</span></label>
											<input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="Phone number" required>
										</div>
									</div>
									<div class="col-12">
										<div class="form-group message">
											<label for="message">Message<span>*</span></label>
											<textarea name="message" id="message" cols="30" rows="7" placeholder="Write your message..." required>{{ old('message') }}</textarea>
										</div>
									</div>
									<div class="col-12">
										<div id="contactFeedback" class="mb-3" role="status" aria-live="polite"></div>
										<div class="form-group button">
											<button type="submit" id="contactSubmitBtn" class="btn btn-brand">Send Message</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="col-lg-4 col-12">
						<div class="single-head">
							@if(optional($settings)->phone)
							<div class="single-info">
								<i class="fa fa-phone"></i>
								<h4 class="title">Call Us</h4>
								<ul>
									<li><a href="tel:{{$settings->phone}}">{{$settings->phone}}</a></li>
								</ul>
							</div>
							@endif
							@if(optional($settings)->email)
							<div class="single-info">
								<i class="fa fa-envelope-open"></i>
								<h4 class="title">Email</h4>
								<ul>
									<li><a href="mailto:{{$settings->email}}">{{$settings->email}}</a></li>
								</ul>
							</div>
							@endif
							@if(optional($settings)->address)
							<div class="single-info">
								<i class="fa fa-location-arrow"></i>
								<h4 class="title">Address</h4>
								<ul>
									<li>{{$settings->address}}</li>
								</ul>
							</div>
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--/ End Contact -->

	@include('frontend.layouts.newsletter')
@endsection

@push('scripts')
<script src="{{ asset('frontend/js/jquery.form.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('frontend/js/contact.js') }}"></script>
@endpush