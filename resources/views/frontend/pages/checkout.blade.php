@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Checkout')

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li><a href="{{ route('cart') }}">Shopping Bag<i class="ti-arrow-right"></i></a></li>
                    <li class="active">Checkout</li>
                </ul>
            </div>
        </div>
    </div>

    @php
        $countries = [
            'PH' => 'Philippines',
            'US' => 'United States',
            'SG' => 'Singapore',
            'MY' => 'Malaysia',
            'JP' => 'Japan',
            'KR' => 'South Korea',
            'AU' => 'Australia',
            'CA' => 'Canada',
            'GB' => 'United Kingdom',
            'HK' => 'Hong Kong',
            'TW' => 'Taiwan',
            'TH' => 'Thailand',
            'VN' => 'Vietnam',
            'ID' => 'Indonesia',
            'AE' => 'United Arab Emirates',
            'DE' => 'Germany',
            'FR' => 'France',
            'NZ' => 'New Zealand',
        ];
        $selectedCountry = old('country', 'PH');
        $checkoutItems = Helper::getAllProductFromCart();
        $shippings = Helper::shipping();
        $subtotal = Helper::totalCartPrice();
        $couponDiscount = Helper::couponDiscount($subtotal);
        $totalAmount = max(0, $subtotal - $couponDiscount);
        $nameParts = auth()->check() ? explode(' ', trim((string) auth()->user()->name), 2) : [];
    @endphp

    <section class="shop checkout section">
        <div class="container">
            <div class="checkout-steps" aria-label="Checkout progress">
                <a href="{{ route('cart') }}" class="checkout-step is-done"><span class="checkout-step-num"><i class="fa fa-check"></i></span> Shopping Bag</a>
                <span class="checkout-step-sep"></span>
                <span class="checkout-step is-current"><span class="checkout-step-num">2</span> Shipping &amp; Payment</span>
                <span class="checkout-step-sep"></span>
                <span class="checkout-step"><span class="checkout-step-num">3</span> Confirmation</span>
            </div>

            <form class="form" id="checkoutForm" method="POST" action="{{ route('cart.order') }}">
                @csrf
                <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey ?? session('checkout_idempotency_key') ?? \Illuminate\Support\Str::uuid() }}">
                <div class="row">
                    <div class="col-lg-8 col-12 mb-4 mb-lg-0">
                        <div class="checkout-form">
                            <h2>Delivery Address</h2>
                            <p class="text-muted mb-4">Enter where you would like your order delivered.</p>
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="first_name">First Name<span>*</span></label>
                                        <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $nameParts[0] ?? '') }}" required>
                                        @error('first_name')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="last_name">Last Name<span>*</span></label>
                                        <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $nameParts[1] ?? '') }}" required>
                                        @error('last_name')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="email">Email Address<span>*</span></label>
                                        <input id="email" type="email" name="email" value="{{ old('email', optional(auth()->user())->email) }}" required>
                                        @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="phone">Phone Number<span>*</span></label>
                                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required>
                                        @error('phone')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="country">Country<span>*</span></label>
                                        <select name="country" id="country" class="no-nice-select" required>
                                            @foreach($countries as $code => $label)
                                                <option value="{{ $code }}" {{ $selectedCountry === $code ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('country')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label for="post_code">Postal Code</label>
                                        <input id="post_code" type="text" name="post_code" value="{{ old('post_code') }}">
                                        @error('post_code')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="address1">Street Address<span>*</span></label>
                                        <input id="address1" type="text" name="address1" value="{{ old('address1') }}" required>
                                        @error('address1')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="address2">Apartment, Suite, Barangay (optional)</label>
                                        <input id="address2" type="text" name="address2" value="{{ old('address2') }}">
                                        @error('address2')<span class="text-danger small">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="order-details">
                            @if($checkoutItems->isNotEmpty())
                                <div class="single-widget">
                                    <h2>ITEMS ({{ $checkoutItems->sum('quantity') }})</h2>
                                    <div class="content">
                                        <ul class="checkout-mini-items">
                                            @foreach($checkoutItems as $cItem)
                                                @php
                                                    $cPhoto = $cItem->product ? explode(',', $cItem->product->photo)[0] : '';
                                                    $cTitle = optional($cItem->product)->title ?? 'Item';
                                                @endphp
                                                <li>
                                                    <img src="{{ $cPhoto }}" alt="{{ $cTitle }}">
                                                    <div class="checkout-mini-meta">
                                                        <strong>{{ $cTitle }}</strong>
                                                        <span>Qty {{ $cItem->quantity }} &times; ₱{{ number_format($cItem->price, 2) }}</span>
                                                    </div>
                                                    <span class="checkout-mini-amount">₱{{ number_format($cItem->amount, 2) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <div class="single-widget">
                                <h2>ORDER SUMMARY</h2>
                                <div class="content">
                                    <ul>
                                        <li class="order_subtotal" data-price="{{ $subtotal }}">Subtotal<span>₱{{ number_format($subtotal, 2) }}</span></li>
                                        <li class="shipping">
                                            <span>Shipping Method</span>
                                            @if(count($shippings) > 0 && Helper::cartCount() > 0)
                                                <select name="shipping" class="form-control no-nice-select" required>
                                                    <option value="">Select shipping method</option>
                                                    @foreach($shippings as $shipping)
                                                        @php $effShipCost = Helper::shippingCost($shipping, $subtotal); @endphp
                                                        <option value="{{ $shipping->id }}" class="shippingOption" data-price="{{ $effShipCost }}" {{ old('shipping') == $shipping->id ? 'selected' : '' }}>
                                                            {{ $shipping->type }} &mdash; {{ $effShipCost > 0 ? '₱' . number_format($effShipCost, 2) : 'Free' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span>Free</span>
                                            @endif
                                        </li>
                                        @if($couponDiscount > 0)
                                            <li class="coupon_price" data-price="{{ $couponDiscount }}">Discount ({{ session('coupon')['code'] ?? 'PROMO' }})<span>-₱{{ number_format($couponDiscount, 2) }}</span></li>
                                        @endif
                                        <li class="last" id="order_total_price">Total<span>₱{{ number_format($totalAmount, 2) }}</span></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="single-widget">
                                <h2>PAYMENT METHOD</h2>
                                <div class="content px-3">
                                    <div class="payment-options">
                                        <label class="payment-option-card" for="pm_cod">
                                            <input id="pm_cod" name="payment_method" type="radio" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                                            <div>
                                                <strong>Cash on Delivery</strong>
                                                <span>Pay with cash upon delivery.</span>
                                            </div>
                                        </label>
                                        <label class="payment-option-card" for="pm_paypal">
                                            <input id="pm_paypal" name="payment_method" type="radio" value="paypal" {{ old('payment_method') === 'paypal' ? 'checked' : '' }} required>
                                            <div>
                                                <strong>PayPal / Card</strong>
                                                <span>Pay securely via PayPal checkout.</span>
                                            </div>
                                        </label>
                                        @error('payment_method')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="single-widget get-button">
                                <div class="content">
                                    <div class="button">
                                        <button type="submit" id="checkoutSubmitBtn" class="btn btn-brand">Place Order</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(function() {
        $('.shipping select[name=shipping]').on('change', function() {
            var cost = parseFloat($(this).find('option:selected').data('price')) || 0;
            var subtotal = parseFloat($('.order_subtotal').data('price')) || 0;
            var coupon = parseFloat($('.coupon_price').data('price')) || 0;
            var total = Math.max(0, subtotal + cost - coupon);
            $('#order_total_price span').text('₱' + total.toFixed(2));
        });

        $('#checkoutForm').on('submit', function() {
            var isPaypal = $('input[name="payment_method"]:checked').val() === 'paypal';
            $('#checkoutSubmitBtn').prop('disabled', true).text(isPaypal ? 'Redirecting to PayPal...' : 'Placing order...');
        });
    });
</script>
@endpush
