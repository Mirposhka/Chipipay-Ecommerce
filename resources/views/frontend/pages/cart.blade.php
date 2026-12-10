@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Cart')
@section('main-content')
	<!-- Breadcrumbs -->
	<div class="breadcrumbs">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="bread-inner">
						<ul class="bread-list">
							<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
							<li class="active"><a href="javascript:void(0);">Cart</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Breadcrumbs -->

	@php
		$cartItems = Helper::getAllProductFromCart();
		$cartSubtotal = (float) $cartItems->sum('amount');
		$couponDiscount = session()->has('coupon') ? (float) session('coupon')['value'] : 0.0;
		$cartTotal = max(0, $cartSubtotal - $couponDiscount);
	@endphp

	<!-- Shopping Cart -->
	<div class="shopping-cart section">
		<div class="container">
			@if($cartItems->isNotEmpty())
				<div class="row">
					<div class="col-12">
						<form action="{{route('cart.update')}}" method="POST">
							@csrf
							<table class="table shopping-summery">
								<thead>
									<tr class="main-hading">
										<th>PRODUCT</th>
										<th>NAME</th>
										<th class="text-center">UNIT PRICE</th>
										<th class="text-center">QUANTITY</th>
										<th class="text-center">TOTAL</th>
										<th class="text-center" aria-label="Remove"><i class="ti-trash remove-icon"></i></th>
									</tr>
								</thead>
								<tbody id="cart_item_list">
									@foreach($cartItems as $key => $cart)
										@php
											$photo = $cart->product ? explode(',', $cart->product->photo) : [''];
											$title = optional($cart->product)->title ?? 'Product unavailable';
											$slug = optional($cart->product)->slug;
											$summary = optional($cart->product)->summary;
										@endphp
										<tr>
											<td class="image" data-title="Product">
												<img src="{{$photo[0]}}" alt="{{$title}}">
											</td>
											<td class="product-des" data-title="Name">
												<p class="product-name">
													@if($slug)
														<a href="{{route('product-detail', $slug)}}">{{$title}}</a>
													@else
														{{$title}}
													@endif
												</p>
												@if($summary)
													<p class="product-des">{{ \Illuminate\Support\Str::limit(strip_tags($summary), 90) }}</p>
												@endif
											</td>
											<td class="price" data-title="Unit Price"><span>${{number_format($cart->price, 2)}}</span></td>
											<td class="qty" data-title="Qty">
												<div class="input-group">
													<div class="button minus">
														<button type="button" class="btn btn-primary btn-number" @if($cart->quantity <= 1) disabled="disabled" @endif data-type="minus" data-field="quant[{{$key}}]" aria-label="Decrease quantity">
															<i class="ti-minus"></i>
														</button>
													</div>
													<input type="text" name="quant[{{$key}}]" class="input-number" data-min="1" data-max="100" value="{{$cart->quantity}}" aria-label="Quantity for {{$title}}">
													<input type="hidden" name="qty_id[]" value="{{$cart->id}}">
													<div class="button plus">
														<button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[{{$key}}]" aria-label="Increase quantity">
															<i class="ti-plus"></i>
														</button>
													</div>
												</div>
											</td>
											<td class="total-amount cart_single_price" data-title="Total"><span class="money">${{number_format($cart->amount, 2)}}</span></td>
											<td class="action" data-title="Remove">
												<a href="{{route('cart-delete', $cart->id)}}" title="Remove {{$title}}" aria-label="Remove {{$title}}"><i class="ti-trash remove-icon"></i></a>
											</td>
										</tr>
									@endforeach
									<tr>
										<td colspan="6" class="text-right">
											<button class="btn" type="submit">Update Cart</button>
										</td>
									</tr>
								</tbody>
							</table>
						</form>
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						<div class="total-amount">
							<div class="row">
								<div class="col-lg-8 col-md-5 col-12">
									<div class="left">
										<div class="coupon">
											<form action="{{route('coupon-store')}}" method="POST">
												@csrf
												<input name="code" placeholder="Enter coupon code" value="{{ session('coupon')['code'] ?? '' }}" required>
												<button class="btn" type="submit">Apply Coupon</button>
											</form>
										</div>
									</div>
								</div>
								<div class="col-lg-4 col-md-7 col-12">
									<div class="right">
										<ul>
											<li class="order_subtotal" data-price="{{$cartSubtotal}}">Cart Subtotal<span>${{number_format($cartSubtotal, 2)}}</span></li>
											@if($couponDiscount > 0)
												<li class="coupon_price" data-price="{{$couponDiscount}}">You Save<span>-${{number_format($couponDiscount, 2)}}</span></li>
											@endif
											<li class="last" id="order_total_price">You Pay<span>${{number_format($cartTotal, 2)}}</span></li>
										</ul>
										<div class="button5">
											<a href="{{route('checkout')}}" class="btn">Proceed to Checkout</a>
											<a href="{{route('product-grids')}}" class="btn btn-outline-neutral">Continue Shopping</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@else
				<div class="row">
					<div class="col-12">
						<div class="empty-state-box text-center py-5">
							<h4 class="mb-2">Your cart is empty</h4>
							<p class="text-muted mb-4">Browse products and add items to your cart to get started.</p>
							<a href="{{route('product-grids')}}" class="btn">Browse Products</a>
						</div>
					</div>
				</div>
			@endif
		</div>
	</div>
	<!--/ End Shopping Cart -->

	@include('frontend.layouts.newsletter')
@endsection
@push('scripts')
	<script src="{{asset('frontend/js/nice-select/js/jquery.nice-select.min.js')}}"></script>
	<script src="{{ asset('frontend/js/select2/js/select2.min.js') }}"></script>
	<script>
		$(document).ready(function() {
			if ($.fn.select2) { $("select.select2").select2(); }
			if ($.fn.niceSelect) { $('select.nice-select').niceSelect(); }
		});
	</script>
@endpush
