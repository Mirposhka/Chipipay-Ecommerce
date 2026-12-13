@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Shopping Bag')
@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li class="active">Shopping Bag</li>
                </ul>
            </div>
        </div>
    </div>

    @php
        $cartItems = Helper::getAllProductFromCart();
        $cartSubtotal = (float) $cartItems->sum('amount');
        $couponDiscount = Helper::couponDiscount($cartSubtotal);
        $cartTotal = max(0, $cartSubtotal - $couponDiscount);
        $freeShipThreshold = 1500;
        $freeShipRemaining = max(0, $freeShipThreshold - $cartSubtotal);
        $freeShipPercent = min(100, round(($cartSubtotal / $freeShipThreshold) * 100));
    @endphp

    <div class="shopping-cart section">
        <div class="container">
            @if($cartItems->isNotEmpty())
                <div class="checkout-steps" aria-label="Checkout progress">
                    <span class="checkout-step is-current"><span class="checkout-step-num">1</span> Shopping Bag</span>
                    <span class="checkout-step-sep"></span>
                    <span class="checkout-step"><span class="checkout-step-num">2</span> Shipping &amp; Payment</span>
                    <span class="checkout-step-sep"></span>
                    <span class="checkout-step"><span class="checkout-step-num">3</span> Confirmation</span>
                </div>

                <div class="row">
                    <div class="col-lg-8 col-12 mb-4 mb-lg-0">
                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <div class="table-responsive">
                                <table class="table shopping-summery mb-3">
                                    <thead>
                                        <tr class="main-hading">
                                            <th>ITEM</th>
                                            <th>DETAILS</th>
                                            <th class="text-center">PRICE</th>
                                            <th class="text-center">QTY</th>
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
                                                    <img src="{{ $photo[0] }}" alt="{{ $title }}" style="border-radius: 8px; border: 1px solid var(--border);">
                                                </td>
                                                <td class="product-des" data-title="Details">
                                                    <p class="product-name mb-1">
                                                        @if($slug)
                                                            <a href="{{ route('product-detail', $slug) }}" style="font-weight: 700; color: var(--ink);">{{ $title }}</a>
                                                        @else
                                                            {{ $title }}
                                                        @endif
                                                    </p>
                                                    @if(isset($cart->variant) && $cart->variant)
                                                        <span class="badge badge-light border mb-1" style="font-size: 11px;">Option: {{ $cart->variant->label }} &middot; {{ $cart->variant->sku }}</span>
                                                    @endif
                                                    @if($summary)
                                                        <p class="product-des mb-0 text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($summary), 80) }}</p>
                                                    @endif
                                                </td>
                                                <td class="price text-center" data-title="Unit Price"><span>₱{{ number_format($cart->price, 2) }}</span></td>
                                                <td class="qty text-center" data-title="Qty">
                                                    <div class="input-group">
                                                        <div class="button minus">
                                                            <button type="button" class="btn btn-primary btn-number" @if($cart->quantity <= 1) disabled="disabled" @endif data-type="minus" data-field="quant[{{ $key }}]" aria-label="Decrease quantity">
                                                                <i class="ti-minus"></i>
                                                            </button>
                                                        </div>
                                                        <input type="text" name="quant[{{ $key }}]" class="input-number" data-min="1" data-max="100" value="{{ $cart->quantity }}" aria-label="Quantity for {{ $title }}">
                                                        <input type="hidden" name="qty_id[]" value="{{ $cart->id }}">
                                                        <div class="button plus">
                                                            <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[{{ $key }}]" aria-label="Increase quantity">
                                                                <i class="ti-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="total-amount cart_single_price text-center" data-title="Total"><span class="money font-weight-bold">₱{{ number_format($cart->amount, 2) }}</span></td>
                                                <td class="action text-center" data-title="Remove">
                                                    <a href="{{ route('cart-delete', $cart->id) }}" title="Remove {{ $title }}" aria-label="Remove {{ $title }}"><i class="ti-trash remove-icon"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                <a href="{{ route('product-grids') }}" class="btn btn-outline-neutral"><i class="fa fa-arrow-left mr-2"></i>Continue Shopping</a>
                                <button class="btn" type="submit">Update Quantities</button>
                            </div>
                        </form>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="cart-summary-card">
                            <h4 class="cart-summary-title">Order Summary</h4>

                            <div class="bag-shipping-meter mb-3">
                                @if($freeShipRemaining > 0)
                                    Add <strong>₱{{ number_format($freeShipRemaining, 2) }}</strong> more to unlock <strong>free standard shipping</strong>.
                                @else
                                    <strong style="color: var(--success);">You unlocked free standard shipping!</strong>
                                @endif
                                <div class="bag-meter-track">
                                    <div class="bag-meter-fill" style="width: {{ $freeShipPercent }}%;"></div>
                                </div>
                            </div>

                            @if($couponDiscount > 0 && session('coupon'))
                                <div class="d-flex align-items-center justify-content-between mb-3 px-3 py-2" style="background: #ECFDF5; border: 1px solid #BBF7D0; border-radius: var(--radius-sm); font-size: 13px;">
                                    <span style="color: #15803D;">Code <strong>{{ session('coupon')['code'] }}</strong> applied</span>
                                    <form action="{{ route('coupon-remove') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-link p-0 small font-weight-bold" style="color: var(--danger); background: none; border: none;">Remove</button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('coupon-store') }}" method="POST" class="cart-coupon-form mb-3">
                                    @csrf
                                    <input name="code" placeholder="Promo or coupon code" required aria-label="Promo or coupon code">
                                    <button class="btn btn-outline-neutral" type="submit">Apply</button>
                                </form>
                            @endif

                            <ul class="cart-totals-list">
                                <li class="order_subtotal" data-price="{{ $cartSubtotal }}">
                                    <span>Subtotal ({{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }})</span>
                                    <strong>₱{{ number_format($cartSubtotal, 2) }}</strong>
                                </li>
                                @if($couponDiscount > 0)
                                    <li class="coupon_price" data-price="{{ $couponDiscount }}" style="color: var(--success);">
                                        <span>Promo Discount ({{ session('coupon')['code'] ?? 'APPLIED' }})</span>
                                        <strong>-₱{{ number_format($couponDiscount, 2) }}</strong>
                                    </li>
                                @endif
                                <li>
                                    <span>Shipping</span>
                                    <span class="text-muted">Calculated next step</span>
                                </li>
                                <li class="cart-totals-final" id="order_total_price">
                                    <span>Estimated Total</span>
                                    <strong>₱{{ number_format($cartTotal, 2) }}</strong>
                                </li>
                            </ul>

                            <a href="{{ route('checkout') }}" class="btn btn-brand btn-block mt-3">Proceed to Checkout <i class="fa fa-arrow-right ml-2"></i></a>
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-state-box text-center py-5">
                    <h4 class="mb-2">Your shopping bag is empty</h4>
                    <p class="text-muted mb-4">Add items from the store to get started.</p>
                    <a href="{{ route('product-grids') }}" class="btn btn-brand">Shop Products</a>
                </div>
            @endif
        </div>
    </div>
@endsection
