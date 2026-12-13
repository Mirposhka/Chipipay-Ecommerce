@extends('user.layouts.master')
@section('title', config('app.name') . ' | Order ' . $order->order_number)

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <a href="{{ route('user.order.index') }}" class="btn btn-outline-neutral btn-sm">&larr; Orders</a>
                <h5>Order {{ $order->order_number }}</h5>
            </div>
            <div class="d-flex flex-wrap" style="gap: 8px;">
                @if($order->status === 'new' && strtolower($order->payment_status) !== 'paid')
                    <form method="POST" action="{{ route('user.order.delete', [$order->id]) }}" onsubmit="return confirm('Cancel this pending order?');">
                        @csrf
                        @method('delete')
                        <button class="btn btn-danger-soft btn-sm" type="submit"><i class="fa fa-trash-o mr-1"></i> Cancel Order</button>
                    </form>
                @endif
                <a href="{{ route('order.pdf', $order->id) }}" class="btn btn-brand btn-sm"><i class="fa fa-download mr-1"></i> PDF Receipt</a>
            </div>
        </div>

        <div class="account-card-body">
            @php
                $stepRank = ['new' => 1, 'process' => 2, 'delivered' => 3][$order->status] ?? 0;
                $lineItems = ($order->items && $order->items->isNotEmpty()) ? $order->items : $order->cart_info;
                $chargedShipping = max(0, round((float) $order->total_amount - max(0, (float) $order->sub_total - (float) ($order->coupon ?? 0)), 2));
            @endphp

            @if($order->status === 'cancel')
                <div class="alert alert-danger mb-4">This order was <strong>Cancelled</strong>.</div>
            @else
                <div class="order-stepper mb-4 p-3" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px;">
                    <div class="order-step {{ $stepRank >= 1 ? 'is-active' : '' }}">
                        <span class="order-step-dot">1</span>
                        <strong>Order Placed</strong>
                        <small>{{ $order->created_at->format('M d, Y') }}</small>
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

            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="order-info-box">
                        <h6>Order &amp; Payment</h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted">Order No.</td><td class="font-weight-bold">{{ $order->order_number }}</td></tr>
                            <tr><td class="text-muted">Placed On</td><td>{{ $order->created_at->format('M d, Y \a\t g:i A') }}</td></tr>
                            <tr><td class="text-muted">Payment</td><td>{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'PayPal' }} ({{ ucfirst($order->payment_status) }})</td></tr>
                            <tr><td class="text-muted">Shipping</td><td>{{ $chargedShipping > 0 ? '₱' . number_format($chargedShipping, 2) : 'Free' }} ({{ optional($order->shipping)->type ?? 'Standard' }})</td></tr>
                            @if($order->coupon > 0)
                                <tr><td class="text-muted">Discount</td><td>-₱{{ number_format((float) $order->coupon, 2) }}</td></tr>
                            @endif
                            <tr><td class="text-muted font-weight-bold">Total</td><td class="font-weight-bold" style="color: var(--brand);">₱{{ number_format($order->total_amount, 2) }}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="order-info-box">
                        <h6>Delivery Address</h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted">Recipient</td><td class="font-weight-bold">{{ $order->first_name }} {{ $order->last_name }}</td></tr>
                            <tr><td class="text-muted">Email</td><td>{{ $order->email }}</td></tr>
                            <tr><td class="text-muted">Phone</td><td>{{ $order->phone }}</td></tr>
                            <tr><td class="text-muted">Address</td><td>{{ implode(', ', array_filter([$order->address1, $order->address2])) }}</td></tr>
                            <tr><td class="text-muted">Country</td><td>{{ $order->country }} {{ $order->post_code ? '· ' . $order->post_code : '' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            @if($lineItems->isNotEmpty())
                <h6 class="font-weight-bold mb-2">Items</h6>
                <div class="table-responsive">
                    <table class="table account-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lineItems as $item)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">
                                            @if(optional($item->product)->slug)
                                                <a href="{{ route('product-detail', $item->product->slug) }}">{{ $item->product_title ?? $item->product->title }}</a>
                                            @else
                                                {{ $item->product_title ?? optional($item->product)->title ?? 'Product #' . $item->product_id }}
                                            @endif
                                        </div>
                                        @if(!empty($item->variant_label) || !empty($item->sku))
                                            <div class="small text-muted">
                                                @if(!empty($item->variant_label)) Option: {{ $item->variant_label }} @endif
                                                @if(!empty($item->sku)) &middot; <code>{{ $item->sku }}</code> @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-right">₱{{ number_format($item->unit_price ?? $item->price, 2) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right font-weight-bold">₱{{ number_format($item->line_total ?? $item->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($order->statusHistories && $order->statusHistories->isNotEmpty())
                <div class="mt-4 pt-3 border-top">
                    <h6 class="font-weight-bold mb-3">Activity Timeline</h6>
                    <ul class="list-unstyled mb-0">
                        @foreach($order->statusHistories as $entry)
                            <li class="d-flex align-items-start mb-2">
                                <span class="badge badge-primary mr-3 mt-1 text-uppercase">{{ $entry->to_status }}</span>
                                <div>
                                    <div class="font-weight-bold small">{{ $entry->note ?: 'Status updated to ' . ucfirst($entry->to_status) }}</div>
                                    <div class="small text-muted">{{ $entry->created_at->format('M d, Y \a\t g:i A') }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endsection
