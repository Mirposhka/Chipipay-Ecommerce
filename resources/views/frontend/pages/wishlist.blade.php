@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Wishlist')
@section('main-content')
	<!-- Breadcrumbs -->
	<div class="breadcrumbs">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="bread-inner">
						<ul class="bread-list">
							<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
							<li class="active"><a href="javascript:void(0);">Wishlist</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Breadcrumbs -->

	@php $wishlistItems = Helper::getAllProductFromWishlist(); @endphp

	<!-- Shopping Cart -->
	<div class="shopping-cart section">
		<div class="container">
			<div class="row">
				<div class="col-12">
					@if($wishlistItems->isNotEmpty())
						<table class="table shopping-summery">
							<thead>
								<tr class="main-hading">
									<th>PRODUCT</th>
									<th>NAME</th>
									<th class="text-center">PRICE</th>
									<th class="text-center">ADD TO CART</th>
									<th class="text-center" aria-label="Remove"><i class="ti-trash remove-icon"></i></th>
								</tr>
							</thead>
							<tbody>
								@foreach($wishlistItems as $wishlist)
									@php
										$photo = $wishlist->product ? explode(',', $wishlist->product->photo) : [''];
										$title = optional($wishlist->product)->title ?? 'Product unavailable';
										$slug = optional($wishlist->product)->slug;
										$summary = optional($wishlist->product)->summary;
									@endphp
									<tr>
										<td class="image" data-title="Product"><img src="{{$photo[0]}}" alt="{{$title}}"></td>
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
										<td class="total-amount" data-title="Price"><span>${{number_format($wishlist->amount, 2)}}</span></td>
										<td class="text-center">
											@if($slug)
												<a href="{{route('add-to-cart', $slug)}}" class="btn text-white">Add to Cart</a>
											@endif
										</td>
										<td class="action" data-title="Remove">
											<a href="{{route('wishlist-delete', $wishlist->id)}}" title="Remove {{$title}}" aria-label="Remove {{$title}}"><i class="ti-trash remove-icon"></i></a>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					@else
						<div class="empty-state-box text-center py-5">
							<h4 class="mb-2">Your wishlist is empty</h4>
							<p class="text-muted mb-4">Save items you want to revisit later.</p>
							<a href="{{route('product-grids')}}" class="btn">Browse Products</a>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
	<!--/ End Shopping Cart -->

	@include('frontend.layouts.newsletter')
@endsection