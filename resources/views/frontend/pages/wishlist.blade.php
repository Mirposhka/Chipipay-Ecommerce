@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Wishlist')
@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li class="active">Wishlist</li>
                </ul>
            </div>
        </div>
    </div>

    @php $wishlistItems = Helper::getAllProductFromWishlist(); @endphp

    <div class="shopping-cart section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @if($wishlistItems->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table shopping-summery">
                                <thead>
                                    <tr class="main-hading">
                                        <th>PRODUCT</th>
                                        <th>NAME</th>
                                        <th class="text-center">PRICE</th>
                                        <th class="text-center">BAG</th>
                                        <th class="text-center" aria-label="Remove"><i class="ti-trash remove-icon"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($wishlistItems as $wishlist)
                                        @php
                                            $product = $wishlist->product;
                                            $photo = $product ? explode(',', $product->photo) : [''];
                                            $title = optional($product)->title ?? 'Product unavailable';
                                            $slug = optional($product)->slug;
                                            $summary = optional($product)->summary;
                                            $inStock = $product && $product->status === 'active' && $product->stock > 0;
                                            $livePrice = $product
                                                ? round((float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100), 2)
                                                : (float) $wishlist->amount;
                                        @endphp
                                        <tr>
                                            <td class="image" data-title="Product"><img src="{{ $photo[0] }}" alt="{{ $title }}"></td>
                                            <td class="product-des" data-title="Name">
                                                <p class="product-name">
                                                    @if($slug)
                                                        <a href="{{ route('product-detail', $slug) }}">{{ $title }}</a>
                                                    @else
                                                        {{ $title }}
                                                    @endif
                                                </p>
                                                @if($summary)
                                                    <p class="product-des">{{ \Illuminate\Support\Str::limit(strip_tags($summary), 90) }}</p>
                                                @endif
                                            </td>
                                            <td class="total-amount text-center" data-title="Price"><span>₱{{ number_format($livePrice, 2) }}</span></td>
                                            <td class="text-center">
                                                @if($slug && $inStock)
                                                    <a href="{{ route('add-to-cart', $slug) }}" class="btn btn-brand btn-sm text-white">Move to Bag</a>
                                                @else
                                                    <button type="button" class="btn btn-outline-neutral btn-sm" disabled>Sold Out</button>
                                                @endif
                                            </td>
                                            <td class="action text-center" data-title="Remove">
                                                <a href="{{ route('wishlist-delete', $wishlist->id) }}" title="Remove {{ $title }}" aria-label="Remove {{ $title }}"><i class="ti-trash remove-icon"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state-box text-center py-5">
                            <h4 class="mb-2">Your wishlist is empty</h4>
                            <p class="text-muted mb-4">Save items you love so you can revisit them anytime.</p>
                            <a href="{{ route('product-grids') }}" class="btn btn-brand">Shop Products</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
