@extends('user.layouts.master')
@section('title', config('app.name') . ' | My Account')

@section('account-content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
        <div>
            <span class="section-eyebrow">Customer Hub</span>
            <h1 class="h4 font-weight-bold mb-0">Hello, {{ Auth::user()->name }}</h1>
        </div>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('order.track') }}" class="btn btn-outline-neutral btn-sm"><i class="fa fa-truck mr-1"></i> Track Order</a>
            <a href="{{ route('product-grids') }}" class="btn btn-brand btn-sm">Continue Shopping</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-sm-6 col-md-3 mb-3 mb-md-0">
            <div class="account-stat-card">
                <div class="account-stat-label">Orders</div>
                <div class="account-stat-value">{{ $accountStats['total_orders'] ?? $orders->total() }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 mb-3 mb-md-0">
            <div class="account-stat-card">
                <div class="account-stat-label">In Progress</div>
                <div class="account-stat-value">{{ $accountStats['active_orders'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 mb-3 mb-sm-0">
            <div class="account-stat-card">
                <div class="account-stat-label">Delivered</div>
                <div class="account-stat-value">{{ $accountStats['delivered_orders'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="account-stat-card">
                <div class="account-stat-label">Total Spent</div>
                <div class="account-stat-value">₱{{ number_format($accountStats['total_spent'] ?? 0, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="account-card">
        <div class="account-card-header">
            <h6>Recent Orders</h6>
            <a href="{{ route('user.order.index') }}" class="small font-weight-bold" style="color: var(--brand);">View all &rarr;</a>
        </div>
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover account-table mb-0">
                    <thead>
                        <tr>
                            <th>Order No.</th>
                            <th>Date</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="font-weight-bold">{{ $order->order_number }}</td>
                                <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="text-uppercase small font-weight-bold">{{ $order->payment_method }}</span>
                                    <span class="badge {{ strtolower($order->payment_status) === 'paid' ? 'badge-success' : 'badge-warning' }} ml-1">
                                        {{ strtolower($order->payment_status) === 'paid' ? 'Paid' : 'Unpaid' }}
                                    </span>
                                </td>
                                <td class="font-weight-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    @if($order->status === 'new')
                                        <span class="badge badge-primary">New</span>
                                    @elseif($order->status === 'process')
                                        <span class="badge badge-warning">Processing</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="badge badge-success">Delivered</span>
                                    @else
                                        <span class="badge badge-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('user.order.show', $order->id) }}" class="btn btn-outline-neutral btn-sm">View</a>
                                    @if($order->status === 'new' && strtolower($order->payment_status) !== 'paid')
                                        <form method="POST" action="{{ route('user.order.delete', [$order->id]) }}" class="d-inline" onsubmit="return confirm('Cancel this pending order?');">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger-soft btn-sm ml-1" type="submit" aria-label="Cancel order"><i class="fa fa-trash-o"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="p-3 d-flex justify-content-end">{{ $orders->links() }}</div>
            @endif
        @else
            <div class="account-card-body text-center py-5">
                <h6 class="font-weight-bold mb-2">No orders yet</h6>
                <p class="text-muted small mb-3">Your orders, tracking updates, and PDF receipts will appear here.</p>
                <a href="{{ route('product-grids') }}" class="btn btn-brand btn-sm">Browse Products</a>
            </div>
        @endif
    </div>
@endsection
