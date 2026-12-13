@extends('user.layouts.master')
@section('title', config('app.name') . ' | Order History')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>Order History</h5>
            <a href="{{ route('product-grids') }}" class="btn btn-brand btn-sm">Shop More</a>
        </div>
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover account-table mb-0">
                    <thead>
                        <tr>
                            <th>Order No.</th>
                            <th>Date</th>
                            <th>Payment</th>
                            <th>Items</th>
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
                                <td>{{ $order->quantity }}</td>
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
                                    <a href="{{ route('user.order.show', $order->id) }}" class="btn btn-outline-neutral btn-sm">Details</a>
                                    @if($order->status === 'new' && strtolower($order->payment_status) !== 'paid')
                                        <form method="POST" action="{{ route('user.order.delete', [$order->id]) }}" class="d-inline" onsubmit="return confirm('Cancel this pending order?');">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger-soft btn-sm ml-1" type="submit" title="Cancel pending order" aria-label="Cancel pending order"><i class="fa fa-trash-o"></i></button>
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
                <h6 class="font-weight-bold mb-2">No orders found</h6>
                <p class="text-muted small mb-3">You have not placed any orders yet.</p>
                <a href="{{ route('product-grids') }}" class="btn btn-brand btn-sm">Shop Products</a>
            </div>
        @endif
    </div>
@endsection
