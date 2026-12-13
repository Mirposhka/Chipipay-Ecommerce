<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order ? $order->order_number : '' }}</title>
    <style>
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; color: #1C1917; font-size: 12px; line-height: 1.5; margin: 0; padding: 24px; }
        .header-table, .meta-table, .items-table, .totals-table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 22px; font-weight: bold; color: #1E40AF; }
        .muted { color: #57534E; font-size: 11px; }
        .box { background: #F8F7F4; border: 1px solid #E6E0D6; padding: 12px 14px; border-radius: 6px; }
        .items-table { margin-top: 18px; }
        .items-table th { background: #1C1917; color: #FFFFFF; text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; }
        .items-table td { padding: 8px 10px; border-bottom: 1px solid #E6E0D6; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-table { margin-top: 14px; width: 260px; margin-left: auto; }
        .totals-table td { padding: 4px 6px; }
        .totals-final td { border-top: 2px solid #1C1917; font-weight: bold; font-size: 13px; padding-top: 8px; }
        .footer-note { margin-top: 32px; padding-top: 12px; border-top: 1px solid #E6E0D6; text-align: center; color: #57534E; font-size: 11px; }
    </style>
</head>
<body>
@if($order)
    @php
        $settings = Helper::settings();
        $pdfLogoRel = ltrim(optional($settings)->logo ?: 'images/logo.png', '/');
        $pdfLogoFile = file_exists(public_path($pdfLogoRel)) ? public_path($pdfLogoRel) : (file_exists(public_path('images/logo.png')) ? public_path('images/logo.png') : null);
        $pdfLogoDataUri = $pdfLogoFile ? ('data:image/png;base64,' . base64_encode(file_get_contents($pdfLogoFile))) : null;
        $lineItems = ($order->items && $order->items->isNotEmpty()) ? $order->items : $order->cart_info;
        $discount = (float) ($order->coupon ?? 0);
        $netItems = max(0, (float) $order->sub_total - $discount);
        $chargedShipping = max(0, round((float) $order->total_amount - $netItems, 2));
    @endphp

    <table class="header-table" style="margin-bottom: 18px; border-bottom: 2px solid #1E40AF; padding-bottom: 12px;">
        <tr>
            <td>
                <div class="brand">
                    @if($pdfLogoDataUri)
                        <img src="{{ $pdfLogoDataUri }}" alt="" style="width: 28px; height: 28px; vertical-align: middle; margin-right: 6px;">
                    @endif
                    <span style="vertical-align: middle;">{{ config('app.name') }}</span>
                </div>
                @if(optional($settings)->address)<div class="muted">{{ $settings->address }}</div>@endif
                @if(optional($settings)->email || optional($settings)->phone)
                    <div class="muted">{{ implode(' · ', array_filter([optional($settings)->email, optional($settings)->phone])) }}</div>
                @endif
            </td>
            <td class="text-right">
                <div style="font-size: 16px; font-weight: bold;">INVOICE #{{ $order->order_number }}</div>
                <div class="muted">Date: {{ $order->created_at->format('M d, Y g:i A') }}</div>
                <div class="muted">Payment: {{ strtoupper($order->payment_method) }} ({{ ucfirst(strtolower($order->payment_status)) }})</div>
                @if($order->payment_reference)
                    <div class="muted">Ref: {{ $order->payment_reference }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td style="width: 55%; padding-right: 10px;">
                <div class="box">
                    <div class="muted" style="text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Billed &amp; Shipped To</div>
                    <div><strong>{{ $order->first_name }} {{ $order->last_name }}</strong></div>
                    <div>{{ implode(', ', array_filter([$order->address1, $order->address2])) }}</div>
                    <div>{{ $order->country }} {{ $order->post_code }}</div>
                    <div class="muted">{{ $order->email }} &middot; {{ $order->phone }}</div>
                </div>
            </td>
            <td style="width: 45%; padding-left: 10px;">
                <div class="box">
                    <div class="muted" style="text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Order Summary</div>
                    <div>Status: <strong>{{ ucfirst($order->status) }}</strong></div>
                    <div>Items: <strong>{{ $order->quantity }}</strong></div>
                    <div>Shipping: <strong>{{ optional($order->shipping)->type ?? 'Standard' }}</strong></div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Unit Price</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lineItems as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_title ?? optional($item->product)->title ?? 'Product #' . $item->product_id }}</strong>
                        @if(!empty($item->variant_label) || !empty($item->sku))
                            <div class="muted">
                                {{ implode(' · ', array_filter([$item->variant_label ?? null, $item->sku ?? null])) }}
                            </div>
                        @endif
                    </td>
                    <td class="text-right">PHP {{ number_format((float) ($item->unit_price ?? $item->price), 2) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">PHP {{ number_format((float) ($item->line_total ?? $item->amount), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="muted">Subtotal</td>
            <td class="text-right">PHP {{ number_format((float) $order->sub_total, 2) }}</td>
        </tr>
        @if($discount > 0)
            <tr>
                <td class="muted">Promo Discount</td>
                <td class="text-right">-PHP {{ number_format($discount, 2) }}</td>
            </tr>
        @endif
        <tr>
            <td class="muted">Shipping</td>
            <td class="text-right">{{ $chargedShipping > 0 ? 'PHP ' . number_format($chargedShipping, 2) : 'Free' }}</td>
        </tr>
        <tr class="totals-final">
            <td>Total</td>
            <td class="text-right">PHP {{ number_format((float) $order->total_amount, 2) }}</td>
        </tr>
    </table>

    <div class="footer-note">
        Thank you for shopping with {{ config('app.name') }}.
    </div>
@endif
</body>
</html>
