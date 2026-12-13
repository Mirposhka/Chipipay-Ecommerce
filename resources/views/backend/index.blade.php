@extends('backend.layouts.master')
@section('title', config('app.name') . ' | Admin Dashboard')
@section('main-content')
@php
    $totalOrders = (int) ($stats['total_orders'] ?? 0);
    $newOrders = (int) ($stats['new_orders'] ?? 0);
    $processingOrders = (int) ($stats['processing_orders'] ?? 0);
    $deliveredOrders = (int) ($stats['delivered_orders'] ?? 0);
    $cancelledOrders = (int) ($stats['cancelled_orders'] ?? 0);
    $openPipelineCount = $newOrders + $processingOrders;
    $firstName = strtok(Auth()->user()->name ?? 'Admin', ' ');
@endphp
<div class="container-fluid pb-2">
    @include('backend.layouts.notification')

    <!-- Executive Page Header -->
    <div class="d-flex flex-wrap align-items-end justify-content-between mb-4 pt-2" style="gap: 16px;">
      <div>
        <div class="d-flex align-items-center mb-1" style="gap: 8px;">
          <span class="small font-weight-bold text-uppercase" style="color: var(--brand); letter-spacing: 0.08em;">Store Operations</span>
          <span style="color: var(--border-strong);">&bull;</span>
          <span class="small text-muted">{{ now()->format('D, M j, Y') }}</span>
        </div>
        <h1 class="h3 mb-1 font-weight-bold text-gray-800" style="letter-spacing: -0.025em;">Overview</h1>
        <p class="text-muted mb-0" style="font-size: 13.5px;">Welcome back, {{ $firstName }} &mdash; track revenue, order fulfillment, and catalog inventory in real time.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
        <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add Product</a>
        <a href="{{ route('order.index') }}" class="btn btn-outline-neutral btn-sm">
          <i class="fas fa-shopping-bag mr-1"></i> Orders
          @if($openPipelineCount > 0)
            <span class="badge badge-primary ml-1" style="padding: 2px 7px; font-size: 10.5px;">{{ $openPipelineCount }}</span>
          @endif
        </a>
        <a href="{{ route('coupon.index') }}" class="btn btn-outline-neutral btn-sm"><i class="fas fa-ticket-alt mr-1"></i> Coupons</a>
        <a href="{{ route('settings') }}" class="btn btn-outline-neutral btn-sm"><i class="fas fa-sliders-h mr-1"></i> Store Settings</a>
      </div>
    </div>

    <!-- Row 1: 4 Executive Commerce KPI Cards -->
    <div class="row">
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card">
          <div class="kpi-top">
            <div>
              <div class="kpi-label">Delivered Revenue</div>
              <div class="kpi-value">₱{{ number_format($stats['delivered_revenue'] ?? 0, 2) }}</div>
            </div>
            <span class="kpi-icon is-success font-weight-bold" style="font-size: 17px;">₱</span>
          </div>
          <div class="kpi-sub">
            <span><strong>{{ $deliveredOrders }}</strong> fulfilled</span>
            @if(($stats['avg_order_value'] ?? 0) > 0)
              <span>&bull; Avg ₱{{ number_format($stats['avg_order_value'], 2) }}</span>
            @elseif(($stats['pipeline_revenue'] ?? 0) > 0)
              <span>&bull; ₱{{ number_format($stats['pipeline_revenue'], 2) }} open</span>
            @endif
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card">
          <div class="kpi-top">
            <div>
              <div class="kpi-label">Total Orders</div>
              <div class="kpi-value">{{ $totalOrders }}</div>
            </div>
            <span class="kpi-icon"><i class="fas fa-shopping-bag"></i></span>
          </div>
          <div class="kpi-sub">
            <span class="badge badge-primary">{{ $newOrders }} New</span>
            <span class="badge badge-warning">{{ $processingOrders }} In Progress</span>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card">
          <div class="kpi-top">
            <div>
              <div class="kpi-label">Active Catalog</div>
              <div class="kpi-value">{{ $stats['active_products'] ?? 0 }}</div>
            </div>
            <span class="kpi-icon"><i class="fas fa-cubes"></i></span>
          </div>
          <div class="kpi-sub">
            <span>{{ $stats['active_categories'] ?? 0 }} categories</span>
            @if(($stats['low_stock_products'] ?? 0) > 0)
              <span class="badge badge-warning">{{ $stats['low_stock_products'] }} low stock</span>
            @else
              <span class="badge badge-success">Stock healthy</span>
            @endif
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card">
          <div class="kpi-top">
            <div>
              <div class="kpi-label">Customers &amp; Content</div>
              <div class="kpi-value">{{ $stats['total_customers'] ?? 0 }}</div>
            </div>
            <span class="kpi-icon"><i class="fas fa-users"></i></span>
          </div>
          <div class="kpi-sub">
            <span>{{ $stats['active_coupons'] ?? 0 }} {{ \Illuminate\Support\Str::plural('coupon', $stats['active_coupons'] ?? 0) }}</span>
            <span>&bull; {{ $stats['active_posts'] ?? 0 }} journal {{ \Illuminate\Support\Str::plural('post', $stats['active_posts'] ?? 0) }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 2: Unified Analytics (Revenue Line Chart + Order Fulfillment Doughnut) -->
    <div class="row">
      <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h6 class="m-0">Monthly Revenue Performance</h6>
              <span class="small text-muted font-weight-normal">Delivered sales volume in Philippine Peso (₱)</span>
            </div>
            <span class="badge badge-primary">{{ date('Y') }}</span>
          </div>
          <div class="card-body">
            <div class="chart-area" style="height: 285px; position: relative;">
              <canvas id="myAreaChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h6 class="m-0">Fulfillment Pipeline</h6>
              <span class="small text-muted font-weight-normal">Order lifecycle mix</span>
            </div>
            <a href="{{ route('order.index') }}" class="small font-weight-bold" style="color: var(--brand);">Manage &rarr;</a>
          </div>
          <div class="card-body d-flex flex-column justify-content-between">
            <div style="height: 158px; position: relative;" class="mb-3">
              <canvas id="orderStatusChart"></canvas>
              <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                <span style="font-size: 23px; font-weight: 700; color: var(--ink); line-height: 1.05; letter-spacing: -0.03em;">{{ $totalOrders }}</span>
                <span style="font-size: 11px; font-weight: 600; color: var(--subtle); text-transform: uppercase; letter-spacing: 0.05em;">Orders</span>
              </div>
            </div>

            @php
                $pipelineRows = [
                    ['label' => 'New', 'count' => $newOrders, 'color' => '#1E40AF'],
                    ['label' => 'Processing', 'count' => $processingOrders, 'color' => '#D97706'],
                    ['label' => 'Delivered', 'count' => $deliveredOrders, 'color' => '#15803D'],
                    ['label' => 'Cancelled', 'count' => $cancelledOrders, 'color' => '#DC2626'],
                ];
            @endphp
            <div>
              @foreach($pipelineRows as $row)
                @php
                    $pct = $totalOrders > 0 ? round(($row['count'] / $totalOrders) * 100) : 0;
                @endphp
                <div class="d-flex align-items-center justify-content-between py-1" style="{{ !$loop->last ? 'border-bottom: 1px dashed var(--border);' : '' }}">
                  <div class="d-flex align-items-center" style="gap: 8px;">
                    <span style="width: 9px; height: 9px; border-radius: 50%; background: {{ $row['color'] }}; display: inline-block;"></span>
                    <span style="font-size: 13px; font-weight: 500; color: var(--ink);">{{ $row['label'] }}</span>
                  </div>
                  <div class="d-flex align-items-center" style="gap: 10px; font-variant-numeric: tabular-nums;">
                    <strong style="font-size: 13px; color: var(--ink);">{{ $row['count'] }}</strong>
                    <span style="font-size: 11.5px; color: var(--subtle); min-width: 34px; text-align: right;">{{ $pct }}%</span>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 3: Operations Split (Recent Orders + Inventory Watchlist) -->
    <div class="row">
      <div class="col-xl-8 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h6 class="m-0">Recent Orders</h6>
              <span class="small text-muted font-weight-normal">Latest customer checkouts &amp; payment states</span>
            </div>
            <a href="{{ route('order.index') }}" class="small font-weight-bold" style="color: var(--brand);">View all &rarr;</a>
          </div>
          <div class="card-body p-0">
            @if(isset($recentOrders) && $recentOrders->isNotEmpty())
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr>
                      <th>Order</th>
                      <th>Customer</th>
                      <th>Payment</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Placed</th>
                      <th class="text-right">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($recentOrders as $ro)
                      @php
                          $initials = strtoupper(substr($ro->first_name ?? 'C', 0, 1) . substr($ro->last_name ?? '', 0, 1));
                      @endphp
                      <tr>
                        <td class="font-weight-bold" style="font-variant-numeric: tabular-nums;">{{ $ro->order_number }}</td>
                        <td>
                          <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="avatar-initials">{{ $initials }}</span>
                            <div>
                              <div class="font-weight-bold" style="line-height: 1.2;">{{ $ro->first_name }} {{ $ro->last_name }}</div>
                              <div class="small text-muted">{{ $ro->email }}</div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <span class="text-uppercase small font-weight-bold">{{ $ro->payment_method }}</span>
                          @if(strtolower($ro->payment_status) === 'paid')
                            <span class="badge badge-success ml-1">Paid</span>
                          @else
                            <span class="badge badge-warning ml-1">Unpaid</span>
                          @endif
                        </td>
                        <td class="font-weight-bold" style="font-variant-numeric: tabular-nums;">₱{{ number_format($ro->total_amount, 2) }}</td>
                        <td>
                          @if($ro->status === 'new')
                            <span class="badge badge-primary">New</span>
                          @elseif($ro->status === 'process')
                            <span class="badge badge-warning">Processing</span>
                          @elseif($ro->status === 'delivered')
                            <span class="badge badge-success">Delivered</span>
                          @else
                            <span class="badge badge-danger">Cancelled</span>
                          @endif
                        </td>
                        <td class="small text-muted">{{ $ro->created_at ? $ro->created_at->diffForHumans() : '—' }}</td>
                        <td class="text-right">
                          <a href="{{ route('order.show', $ro->id) }}" class="btn btn-outline-neutral btn-sm">Inspect</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <div class="text-center py-5 px-3">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 14px; background: var(--surface); border: 1px solid var(--border); color: var(--muted);">
                  <i class="fas fa-shopping-bag"></i>
                </div>
                <h6 class="font-weight-bold mb-1">No customer orders yet</h6>
                <p class="text-muted small mb-3">Completed checkouts from the storefront will appear here automatically.</p>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-neutral btn-sm">Open Storefront <i class="fas fa-external-link-alt ml-1" style="font-size: 11px;"></i></a>
              </div>
            @endif
          </div>
        </div>
      </div>

      <div class="col-xl-4 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h6 class="m-0">Inventory Watchlist</h6>
              <span class="small text-muted font-weight-normal">Lowest stock active SKUs</span>
            </div>
            <a href="{{ route('product.index') }}" class="small font-weight-bold" style="color: var(--brand);">All products &rarr;</a>
          </div>
          <div class="card-body py-2 px-3">
            @if(isset($lowStockProducts) && $lowStockProducts->isNotEmpty())
              @foreach($lowStockProducts as $item)
                @php
                    $thumb = !empty($item->photo) ? trim(explode(',', $item->photo)[0]) : '';
                @endphp
                <div class="d-flex align-items-center justify-content-between py-2" style="gap: 10px; {{ !$loop->last ? 'border-bottom: 1px solid var(--border);' : '' }}">
                  <div class="d-flex align-items-center" style="gap: 11px; min-width: 0;">
                    @if($thumb)
                      <img src="{{ $thumb }}" alt="{{ $item->title }}" style="width: 40px; height: 40px; border-radius: 9px; object-fit: cover; border: 1px solid var(--border); background: var(--surface); flex-shrink: 0;">
                    @else
                      <span style="width: 40px; height: 40px; border-radius: 9px; background: var(--surface); border: 1px solid var(--border); display: inline-flex; align-items: center; justify-content: center; color: var(--subtle); flex-shrink: 0;"><i class="fas fa-box"></i></span>
                    @endif
                    <div style="min-width: 0;">
                      <div class="font-weight-bold text-truncate" style="font-size: 13.5px; color: var(--ink); max-width: 175px;" title="{{ $item->title }}">{{ $item->title }}</div>
                      <div class="small text-muted">{{ $item->cat_info->title ?? 'Uncategorized' }} &bull; ₱{{ number_format($item->price, 2) }}</div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center" style="gap: 8px; flex-shrink: 0;">
                    @if($item->stock <= 0)
                      <span class="badge badge-danger">Out</span>
                    @elseif($item->stock <= 5)
                      <span class="badge badge-warning">{{ $item->stock }} left</span>
                    @else
                      <span class="badge badge-success">{{ $item->stock }} in stock</span>
                    @endif
                    <a href="{{ route('product.edit', $item->id) }}" class="action-icon-btn is-view" title="Edit product">
                      <i class="fas fa-pen" style="font-size: 11px;"></i>
                    </a>
                  </div>
                </div>
              @endforeach
            @else
              <div class="text-center py-5 px-2">
                <p class="text-muted small mb-2">No active products in catalog yet.</p>
                <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add First Product</a>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
  Chart.defaults.global.defaultFontFamily = "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif";
  Chart.defaults.global.defaultFontColor = '#57534E';

  function formatPesoNumber(number) {
    var n = !isFinite(+number) ? 0 : +number;
    return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }

  // 1. Order Fulfillment Doughnut Chart
  (function initPipelineChart() {
    var statusEl = document.getElementById('orderStatusChart');
    if (!statusEl) return;
    var counts = [{{ $newOrders }}, {{ $processingOrders }}, {{ $deliveredOrders }}, {{ $cancelledOrders }}];
    var hasOrders = ({{ $totalOrders }}) > 0;

    new Chart(statusEl, {
      type: 'doughnut',
      data: {
        labels: hasOrders ? ['New', 'Processing', 'Delivered', 'Cancelled'] : ['No Orders Yet'],
        datasets: [{
          data: hasOrders ? counts : [1],
          backgroundColor: hasOrders ? ['#1E40AF', '#D97706', '#15803D', '#DC2626'] : ['#EAE4DC'],
          borderColor: '#FFFFFF',
          borderWidth: 2,
          hoverBorderColor: '#FFFFFF'
        }]
      },
      options: {
        maintainAspectRatio: false,
        cutoutPercentage: 74,
        legend: { display: false },
        tooltips: {
          enabled: hasOrders,
          backgroundColor: '#1C1917',
          bodyFontColor: '#FAF8F5',
          xPadding: 12,
          yPadding: 9
        }
      }
    });
  })();

  // 2. Monthly Revenue Area Chart
  (function initRevenueChart() {
    var ctx = document.getElementById("myAreaChart");
    if (!ctx) return;
    var incomeUrl = "{{ route('product.order.income') }}";

    fetch(incomeUrl, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function(res) { return res.json(); })
      .then(function(payload) {
        var labels = Object.keys(payload || {});
        var values = Object.values(payload || {});
        new Chart(ctx, {
          type: 'line',
          data: {
            labels: labels,
            datasets: [{
              label: "Revenue",
              lineTension: 0.32,
              backgroundColor: "rgba(30, 64, 175, 0.08)",
              borderColor: "#1E40AF",
              borderWidth: 2.5,
              pointRadius: 3.5,
              pointBackgroundColor: "#FFFFFF",
              pointBorderColor: "#1E40AF",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBackgroundColor: "#1E40AF",
              pointHoverBorderColor: "#FFFFFF",
              pointHitRadius: 12,
              data: values
            }]
          },
          options: {
            maintainAspectRatio: false,
            layout: { padding: { left: 6, right: 16, top: 14, bottom: 0 } },
            scales: {
              xAxes: [{
                gridLines: { display: false, drawBorder: false },
                ticks: { maxTicksLimit: 12, padding: 8 }
              }],
              yAxes: [{
                ticks: {
                  beginAtZero: true,
                  maxTicksLimit: 5,
                  padding: 10,
                  callback: function(v) { return '₱' + formatPesoNumber(v); }
                },
                gridLines: {
                  color: "#EAE4DC",
                  zeroLineColor: "#EAE4DC",
                  drawBorder: false,
                  borderDash: [3],
                  zeroLineBorderDash: [3]
                }
              }]
            },
            legend: { display: false },
            tooltips: {
              backgroundColor: "#1C1917",
              bodyFontColor: "#FAF8F5",
              titleMarginBottom: 6,
              titleFontColor: "#93C5FD",
              titleFontSize: 12,
              borderColor: "#292524",
              borderWidth: 1,
              xPadding: 14,
              yPadding: 10,
              displayColors: false,
              intersect: false,
              mode: 'index',
              caretPadding: 10,
              callbacks: {
                label: function(tooltipItem, chart) {
                  var label = chart.datasets[tooltipItem.datasetIndex].label || 'Revenue';
                  return label + ': ₱' + formatPesoNumber(tooltipItem.yLabel);
                }
              }
            }
          }
        });
      })
      .catch(function() {});
  })();
</script>
@endpush
