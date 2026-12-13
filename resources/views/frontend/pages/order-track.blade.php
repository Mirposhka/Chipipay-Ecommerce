@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Track Order')

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li class="active">Track Order</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="tracking_box_area py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-12">
                    <div class="track-shell-card">
                        <span class="track-kicker">Order Lookup</span>
                        <h3 class="mb-2 font-weight-bold">Track Your Order</h3>
                        <p class="text-muted mb-4">Enter your order number to check live fulfillment progress.</p>

                        <form class="row tracking_form" action="{{ route('product.track.order') }}" method="post">
                            @csrf
                            <div class="@guest col-md-6 @else col-md-8 @endguest form-group mb-3">
                                <label for="order_number" class="small font-weight-bold">Order Number <span class="text-danger">*</span></label>
                                <input id="order_number" type="text" class="form-control track-input" name="order_number" value="{{ old('order_number', isset($order) ? $order->order_number : '') }}" placeholder="e.g. ORD-XXXXXXXXXX" required>
                                @error('order_number')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            @guest
                                <div class="col-md-6 form-group mb-3">
                                    <label for="track_email" class="small font-weight-bold">Order Email <span class="text-danger">*</span></label>
                                    <input id="track_email" type="email" class="form-control track-input" name="email" value="{{ old('email') }}" placeholder="Email used at checkout" required>
                                    @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                                </div>
                            @endguest
                            <div class="@guest col-12 @else col-md-4 d-flex align-items-end @endguest form-group mb-3">
                                <button type="submit" class="btn btn-brand @auth w-100 @endauth" style="height: 44px;">Track Order</button>
                            </div>
                        </form>

                        @isset($order)
                            @php
                                $stepRank = ['new' => 1, 'process' => 2, 'delivered' => 3][$order->status] ?? 0;
                                $lineItems = ($order->items && $order->items->isNotEmpty()) ? $order->items : $order->cart_info;
                            @endphp
                            <div class="track-result-card mt-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom" style="gap: 10px;">
                                    <div>
                                        <h5 class="mb-1 font-weight-bold">Order {{ $order->order_number }}</h5>
                                        <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}</small>
                                    </div>
                                    <div>
                                        @if($order->status === 'new')
                                            <span class="badge badge-primary">Order Placed</span>
                                        @elseif($order->status === 'process')
                                            <span class="badge badge-warning">Processing</span>
                                        @elseif($order->status === 'delivered')
                                            <span class="badge badge-success">Delivered</span>
                                        @else
                                            <span class="badge badge-danger">Cancelled</span>
                                        @endif
                                    </div>
                                </div>

                                @if($order->status === 'cancel')
                                    <div class="alert alert-danger mb-4">This order was cancelled.</div>
                                @else
                                    <div class="order-stepper mb-4" aria-label="Fulfillment status">
                                        <div class="order-step {{ $stepRank >= 1 ? 'is-active' : '' }}">
                                            <span class="order-step-dot">1</span>
                                            <strong>Order Placed</strong>
                                            <small>Received</small>
                                        </div>
                                        <div class="order-step-bar {{ $stepRank >= 2 ? 'is-active' : '' }}"></div>
                                        <div class="order-step {{ $stepRank >= 2 ? 'is-active' : '' }}">
                                            <span class="order-step-dot">2</span>
                                            <strong>Processing</strong>
                                            <small>Preparing</small>
                                        </div>
                                        <div class="order-step-bar {{ $stepRank >= 3 ? 'is-active' : '' }}"></div>
                                        <div class="order-step {{ $stepRank >= 3 ? 'is-active' : '' }}">
                                            <span class="order-step-dot">3</span>
                                            <strong>Delivered</strong>
                                            <small>Completed</small>
                                        </div>
                                    </div>
                                @endif

                                @if($lineItems->isNotEmpty())
                                    <table class="table table-sm mb-3">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lineItems as $item)
                                                <tr>
                                                    <td>{{ $item->product_title ?? optional($item->product)->title ?? 'Product' }}</td>
                                                    <td class="text-center">{{ $item->quantity }}</td>
                                                    <td class="text-right">₱{{ number_format($item->line_total ?? $item->amount, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif

                                <div class="d-flex justify-content-between font-weight-bold pt-2 border-top">
                                    <span>Order Total</span>
                                    <span style="color: var(--brand); font-size: 16px;">₱{{ number_format($order->total_amount, 2) }}</span>
                                </div>

                                @if($order->statusHistories && $order->statusHistories->isNotEmpty())
                                    <div class="mt-4 pt-3 border-top">
                                        <h6 class="font-weight-bold mb-3 small text-uppercase" style="letter-spacing: 0.06em; color: var(--muted);">Activity Timeline</h6>
                                        <ul class="list-unstyled mb-0">
                                            @foreach($order->statusHistories as $entry)
                                                <li class="d-flex align-items-start mb-2">
                                                    <span class="badge badge-light border mr-3 mt-1 text-uppercase">{{ $entry->to_status }}</span>
                                                    <div>
                                                        <div class="small font-weight-bold">{{ $entry->note ?: 'Status updated to ' . ucfirst($entry->to_status) }}</div>
                                                        <div class="small text-muted">{{ $entry->created_at->format('M d, Y \a\t g:i A') }}</div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
