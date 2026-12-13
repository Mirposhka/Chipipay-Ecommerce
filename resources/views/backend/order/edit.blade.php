@extends('backend.layouts.master')

@section('title', config('app.name') . ' | Update Order ' . $order->order_number)

@section('main-content')
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-lg-7 col-12">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="m-0">Update Order {{ $order->order_number }}</h5>
          <a href="{{ route('order.show', $order->id) }}" class="btn btn-outline-neutral btn-sm">&larr; Order Details</a>
        </div>
        <div class="card-body">
          <div class="p-3 mb-4" style="background: var(--surface); border: 1px solid var(--border); border-radius: 10px;">
            <div class="d-flex justify-content-between small mb-1">
              <span class="text-muted">Customer</span>
              <strong>{{ $order->first_name }} {{ $order->last_name }} ({{ $order->email }})</strong>
            </div>
            <div class="d-flex justify-content-between small">
              <span class="text-muted">Order Total &amp; Method</span>
              <strong>₱{{ number_format($order->total_amount, 2) }} &middot; {{ strtoupper($order->payment_method) }}</strong>
            </div>
          </div>

          <form action="{{route('order.update',$order->id)}}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
              <label for="status">Fulfillment Status</label>
              <select name="status" id="status" class="form-control">
                <option value="new" {{($order->status=='delivered' || $order->status=="process" || $order->status=="cancel") ? 'disabled' : ''}} {{($order->status=='new') ? 'selected' : ''}}>New</option>
                <option value="process" {{($order->status=='delivered' || $order->status=="cancel") ? 'disabled' : ''}} {{($order->status=='process') ? 'selected' : ''}}>Processing</option>
                <option value="delivered" {{($order->status=="cancel") ? 'disabled' : ''}} {{($order->status=='delivered') ? 'selected' : ''}}>Delivered</option>
                <option value="cancel" {{($order->status=='delivered') ? 'disabled' : ''}} {{($order->status=='cancel') ? 'selected' : ''}}>Cancelled (restores stock)</option>
              </select>
            </div>
            <div class="form-group">
              <label for="payment_status">Payment Status</label>
              <select name="payment_status" id="payment_status" class="form-control">
                <option value="unpaid" {{ strtolower($order->payment_status) === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ strtolower($order->payment_status) === 'paid' ? 'selected' : '' }}>Paid</option>
              </select>
            </div>
            <div class="form-group">
              <label for="note">Audit Note <span class="text-muted font-weight-normal">(optional, shown on order timeline)</span></label>
              <input type="text" name="note" id="note" class="form-control" maxlength="255" placeholder="e.g. Dispatched via local courier, tracking #12345">
            </div>
            <div class="d-flex justify-content-end mt-4" style="gap: 8px;">
              <a href="{{ route('order.index') }}" class="btn btn-outline-neutral">Cancel</a>
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
