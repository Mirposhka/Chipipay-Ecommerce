@extends('user.layouts.master')

@section('main-content')
<div class="container-fluid">
    @include('user.layouts.notification')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">My Orders</h1>
      <a href="{{ route('product-grids') }}" class="btn btn-sm btn-primary">Shop Products</a>
    </div>

    <div class="card shadow mb-4">
      <div class="card-body">
        <div class="table-responsive">
          @if($orders->count() > 0)
            <table class="table table-bordered table-hover mb-0" id="order-dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Order No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Qty.</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($orders as $index => $order)
                  <tr>
                    <td>{{ $orders->firstItem() + $index }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td>
                      @if($order->status == 'new')
                        <span class="badge badge-primary">New</span>
                      @elseif($order->status == 'process')
                        <span class="badge badge-warning">Processing</span>
                      @elseif($order->status == 'delivered')
                        <span class="badge badge-success">Delivered</span>
                      @else
                        <span class="badge badge-danger">{{ ucfirst($order->status) }}</span>
                      @endif
                    </td>
                    <td>
                      <a href="{{ route('user.order.show', $order->id) }}" class="btn btn-warning btn-sm float-left mr-1" style="height:30px; width:30px; border-radius:50%" title="View order" aria-label="View order"><i class="fas fa-eye"></i></a>
                      @if($order->status == 'new')
                        <form method="POST" action="{{ route('user.order.delete', [$order->id]) }}">
                          @csrf
                          @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id="{{ $order->id }}" style="height:30px; width:30px; border-radius:50%" title="Delete order" aria-label="Delete order"><i class="fas fa-trash-alt"></i></button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <div class="mt-3 d-flex justify-content-end">{{ $orders->links() }}</div>
          @else
            <div class="text-center py-5">
              <h5 class="mb-2">No orders yet</h5>
              <p class="text-muted mb-3">Once you place an order, you can track and view it here.</p>
              <a href="{{ route('product-grids') }}" class="btn btn-primary btn-sm">Browse Store</a>
            </div>
          @endif
        </div>
      </div>
    </div>
</div>
@endsection