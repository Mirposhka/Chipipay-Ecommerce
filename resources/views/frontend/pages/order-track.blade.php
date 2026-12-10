@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Track Order')

@section('main-content')
    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bread-inner">
                        <ul class="bread-list">
                            <li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
                            <li class="active"><a href="javascript:void(0);">Track Order</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->
<section class="tracking_box_area section_gap py-5">
    <div class="container">
        <div class="tracking_box_inner">
            <h3 class="mb-2">Track Your Order</h3>
            <p class="text-muted">Enter your order number from your receipt or account dashboard to check its current status.</p>
            <form class="row tracking_form my-4" action="{{route('product.track.order')}}" method="post">
                @csrf
                <div class="col-md-5 form-group">
                    <label for="order_number">Order Number <span class="text-danger">*</span></label>
                    <input id="order_number" type="text" class="form-control" name="order_number" value="{{ old('order_number', isset($order) ? $order->order_number : '') }}" placeholder="e.g. ORD-XXXXXXXXXX" required>
                    @error('order_number')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                @guest
                <div class="col-md-5 form-group">
                    <label for="track_email">Order Email <span class="text-danger">*</span></label>
                    <input id="track_email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Email used at checkout" required>
                    @error('email')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                @endguest
                <div class="col-12 form-group">
                    <button type="submit" class="btn submit_btn">Track Order</button>
                </div>
            </form>

            @isset($order)
                <div class="card border mt-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <h5 class="mb-1">Order {{ $order->order_number }}</h5>
                                <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}</small>
                            </div>
                            <div>
                                @if($order->status === 'new')
                                    <span class="badge badge-primary px-3 py-2">Order Placed</span>
                                @elseif($order->status === 'process')
                                    <span class="badge badge-warning px-3 py-2">Processing</span>
                                @elseif($order->status === 'delivered')
                                    <span class="badge badge-success px-3 py-2">Delivered</span>
                                @else
                                    <span class="badge badge-danger px-3 py-2">Cancelled</span>
                                @endif
                            </div>
                        </div>

                        @if($order->cart_info->isNotEmpty())
                            <table class="table table-sm mb-3">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->cart_info as $item)
                                        <tr>
                                            <td>{{ optional($item->product)->title ?? 'Product' }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-right">${{ number_format($item->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        <div class="d-flex justify-content-between font-weight-bold pt-2 border-top">
                            <span>Order Total</span>
                            <span>${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endisset
        </div>
    </div>
</section>
@endsection