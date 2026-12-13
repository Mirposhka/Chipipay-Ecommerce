@extends('backend.layouts.master')

@section('title', config('app.name') . ' | Order ' . $order->order_number)

@section('main-content')
<div class="container-fluid pb-4">
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
      <div class="d-flex align-items-center" style="gap: 10px;">
        <a href="{{ route('order.index') }}" class="btn btn-outline-neutral btn-sm">&larr; Orders</a>
        <h5 class="m-0">Order {{ $order->order_number }}</h5>
      </div>
      <div class="d-flex flex-wrap" style="gap: 8px;">
        <a href="{{ route('order.edit', $order->id) }}" class="btn btn-outline-neutral btn-sm"><i class="fas fa-edit mr-1"></i> Update Status</a>
        <a href="{{ route('order.pdf', $order->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-download mr-1"></i> Download PDF</a>
      </div>
    </div>
    <div class="card-body">
      @if($order)
        @php $stepRank = ['new' => 1, 'process' => 2, 'delivered' => 3][$order->status] ?? 0; @endphp
        @if($order->status === 'cancel')
          <div class="alert alert-danger mb-4">This order is <strong>Cancelled</strong>. Reserved inventory has been returned to stock.</div>
        @else
          <div class="portal-order-stepper mb-4">
            <div class="portal-step {{ $stepRank >= 1 ? 'is-active' : '' }}">
              <span class="portal-step-dot">1</span>
              <strong>Order Placed</strong>
              <small>{{ $order->created_at->format('M d, Y') }}</small>
            </div>
            <div class="portal-step-bar {{ $stepRank >= 2 ? 'is-active' : '' }}"></div>
            <div class="portal-step {{ $stepRank >= 2 ? 'is-active' : '' }}">
              <span class="portal-step-dot">2</span>
              <strong>Processing</strong>
              <small>Preparing shipment</small>
            </div>
            <div class="portal-step-bar {{ $stepRank >= 3 ? 'is-active' : '' }}"></div>
            <div class="portal-step {{ $stepRank >= 3 ? 'is-active' : '' }}">
              <span class="portal-step-dot">3</span>
              <strong>Delivered</strong>
              <small>Fulfilled</small>
            </div>
          </div>
        @endif

        <div class="row">
          <div class="col-lg-6 mb-4">
            <div class="order-info h-100">
              <h4 class="pb-3 mb-3 border-bottom">ORDER &amp; PAYMENT SUMMARY</h4>
              <table class="table table-borderless table-sm mb-0">
                <tr><td class="text-muted">Order Number</td><td class="font-weight-bold">{{ $order->order_number }}</td></tr>
                <tr><td class="text-muted">Placed On</td><td>{{ $order->created_at->format('M d, Y \a\t g:i A') }}</td></tr>
                <tr><td class="text-muted">Total Quantity</td><td>{{ $order->quantity }} {{ \Illuminate\Support\Str::plural('item', $order->quantity) }}</td></tr>
                <tr>
                  <td class="text-muted">Fulfillment Status</td>
                  <td>
                    @if($order->status=='new')
                      <span class="badge badge-primary">New</span>
                    @elseif($order->status=='process')
                      <span class="badge badge-warning">Processing</span>
                    @elseif($order->status=='delivered')
                      <span class="badge badge-success">Delivered</span>
                    @else
                      <span class="badge badge-danger">Cancelled</span>
                    @endif
                  </td>
                </tr>
                @php $chargedShipping = max(0, round((float) $order->total_amount - max(0, (float) $order->sub_total - (float) ($order->coupon ?? 0)), 2)); @endphp
                <tr><td class="text-muted">Shipping</td><td>{{ $chargedShipping > 0 ? '₱' . number_format($chargedShipping, 2) : 'Free' }} ({{ optional($order->shipping)->type ?? 'Standard' }})</td></tr>
                <tr><td class="text-muted">Coupon Discount</td><td>-₱{{ number_format((float) $order->coupon, 2) }}</td></tr>
                <tr><td class="text-muted font-weight-bold">Total Amount</td><td class="font-weight-bold" style="color: var(--brand); font-size: 16px;">₱{{ number_format($order->total_amount, 2) }}</td></tr>
                <tr>
                  <td class="text-muted">Payment Method</td>
                  <td>
                    @if($order->payment_method == 'cod') Cash on Delivery
                    @elseif($order->payment_method == 'paypal') PayPal Express
                    @else {{ ucfirst($order->payment_method) }}
                    @endif
                  </td>
                </tr>
                <tr>
                  <td class="text-muted">Payment Status</td>
                  <td>
                    @if(strtolower($order->payment_status) == 'paid')
                      <span class="badge badge-success">Paid</span>
                    @else
                      <span class="badge badge-warning">Unpaid</span>
                    @endif
                  </td>
                </tr>
                @if($order->payment_reference)
                <tr>
                  <td class="text-muted">Transaction Ref</td>
                  <td><code>{{ $order->payment_reference }}</code></td>
                </tr>
                @endif
              </table>
            </div>
          </div>

          <div class="col-lg-6 mb-4">
            <div class="shipping-info h-100">
              <h4 class="pb-3 mb-3 border-bottom">CUSTOMER &amp; DELIVERY DETAILS</h4>
              <table class="table table-borderless table-sm mb-0">
                <tr><td class="text-muted">Recipient</td><td class="font-weight-bold">{{ $order->first_name }} {{ $order->last_name }}</td></tr>
                <tr><td class="text-muted">Email</td><td><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></td></tr>
                <tr><td class="text-muted">Phone</td><td>{{ $order->phone }}</td></tr>
                <tr><td class="text-muted">Address</td><td>{{ implode(', ', array_filter([$order->address1, $order->address2])) }}</td></tr>
                <tr><td class="text-muted">Country</td><td>{{ $order->country }}</td></tr>
                <tr><td class="text-muted">Postal Code</td><td>{{ $order->post_code ?: '—' }}</td></tr>
              </table>
            </div>
          </div>
        </div>

        @php $lineItems = ($order->items && $order->items->isNotEmpty()) ? $order->items : $order->cart_info; @endphp
        @if($lineItems->isNotEmpty())
        <div class="mt-2">
          <h6 class="font-weight-bold mb-3">Line Items (Immutable Snapshot)</h6>
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Product / SKU</th>
                  <th class="text-right">Unit Price</th>
                  <th class="text-center">Qty</th>
                  <th class="text-right">Line Total</th>
                </tr>
              </thead>
              <tbody>
                @foreach($lineItems as $item)
                <tr>
                  <td>
                    <div class="font-weight-bold">{{ $item->product_title ?? optional($item->product)->title ?? 'Product #' . $item->product_id }}</div>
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
        </div>
        @endif

        @if($order->statusHistories && $order->statusHistories->isNotEmpty())
        <div class="mt-4 pt-3 border-top">
          <h6 class="font-weight-bold mb-3">Order Audit Timeline</h6>
          <ul class="list-unstyled mb-0">
            @foreach($order->statusHistories as $entry)
              <li class="d-flex align-items-start mb-3">
                <span class="badge badge-primary mr-3 mt-1 text-uppercase">{{ $entry->to_status }}</span>
                <div>
                  <div class="font-weight-bold small">{{ $entry->note ?: 'Status changed to ' . ucfirst($entry->to_status) }}</div>
                  <div class="small text-muted">
                    {{ $entry->created_at->format('M d, Y \a\t g:i A') }}
                    @if($entry->actor) &middot; by {{ $entry->actor->name }} @else &middot; System @endif
                  </div>
                </div>
              </li>
            @endforeach
          </ul>
        </div>
        @endif
      @endif
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
    .order-info, .shipping-info {
        background: var(--surface, #F3EFEA);
        border: 1px solid var(--border, #E6E0D6);
        border-radius: 12px;
        padding: 22px;
    }
    .order-info h4, .shipping-info h4 {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: var(--ink, #1C1917);
        text-decoration: none;
    }
</style>
@endpush
