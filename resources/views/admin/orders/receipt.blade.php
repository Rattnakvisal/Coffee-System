<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt · {{ $order->order_number }}</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Kantumruy Pro', system-ui, sans-serif; background: #f6f1eb; color: #231b17; margin: 0; padding: 24px 16px; }
        .receipt { max-width: 340px; margin: 0 auto; background: #fff; border: 1px solid #e7dad0; border-radius: 16px; padding: 22px 20px; box-shadow: 0 12px 30px -18px rgba(35,27,23,.25); }
        .center { text-align: center; }
        .shop { font-size: 18px; font-weight: 800; margin: 0; }
        .sub { font-size: 11px; color: #7c6457; margin: 4px 0 0; }
        .divider { border: 0; border-top: 1px dashed #d8c6b8; margin: 14px 0; }
        .meta { font-size: 11px; color: #5c4438; display: grid; gap: 4px; }
        .row { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; }
        .items { display: grid; gap: 8px; }
        .item-name { font-weight: 700; }
        .item-meta { font-size: 10px; color: #7c6457; }
        .total-row { font-size: 15px; font-weight: 800; margin-top: 4px; }
        .khr { font-size: 12px; font-weight: 700; color: #b45309; }
        .void-banner { margin-bottom: 12px; padding: 6px 10px; border-radius: 8px; background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; text-align: center; font-size: 11px; font-weight: 800; }
        .actions { max-width: 340px; margin: 16px auto 0; display: flex; gap: 8px; }
        .btn { flex: 1; padding: 10px 14px; border-radius: 10px; border: 1px solid #e3d4c8; background: #fff; color: #231b17; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; text-align: center; }
        .btn-primary { background: #231b17; border-color: #231b17; color: #fff; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; border: 0; border-radius: 0; max-width: 100%; padding: 8px; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    @php
        $details = is_array($order->payment_details) ? $order->payment_details : [];
        $isVoided = strtolower((string) ($order->status ?? 'completed')) === 'voided';
        $totalKhr = (int) ceil(round(((float) $order->total) * 100) * $exchangeRate / 100);
        $placedAt = $order->placed_at ?? $order->created_at;
    @endphp

    <article class="receipt">
        @if ($isVoided)
            <div class="void-banner">VOIDED / REFUNDED</div>
        @endif

        <div class="center">
            <h1 class="shop">{{ $shopName }}</h1>
            <p class="sub">Official POS Receipt</p>
        </div>

        <hr class="divider">

        <div class="meta">
            <div class="row"><span>Order #</span><strong>{{ $order->order_number }}</strong></div>
            <div class="row"><span>Date</span><span>{{ $placedAt?->format('d/m/Y h:i A') ?? '-' }}</span></div>
            <div class="row"><span>Payment</span><strong>{{ strtoupper((string) ($order->payment_method ?? 'CASH')) }}</strong></div>
            @if (!empty($details['reference']))
                <div class="row"><span>Ref</span><span style="word-break:break-all;text-align:right">{{ $details['reference'] }}</span></div>
            @endif
        </div>

        <hr class="divider">

        <div class="items">
            @foreach ($order->items as $item)
                <div>
                    <div class="row">
                        <span class="item-name">{{ $item->qty }}× {{ $item->product_name }}</span>
                        <strong>${{ number_format((float) $item->line_total, 2) }}</strong>
                    </div>
                    <div class="item-meta">{{ ucfirst((string) $item->size) }} · Sugar {{ (int) $item->sugar }}% · ${{ number_format((float) $item->unit_price, 2) }} ea</div>
                </div>
            @endforeach
        </div>

        <hr class="divider">

        <div class="meta">
            <div class="row"><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
            @if ((float) $order->discount > 0)
                <div class="row"><span>Discount</span><span>-${{ number_format((float) $order->discount, 2) }}</span></div>
            @endif
            <div class="row total-row"><span>Total</span><span>${{ number_format((float) $order->total, 2) }}</span></div>
            <div class="row khr"><span>សរុបជារៀល (Rate ៛{{ number_format($exchangeRate) }})</span><span>៛{{ number_format($totalKhr) }}</span></div>
        </div>

        <hr class="divider">

        <div class="center">
            <p class="sub">សូមអរគុណ! Thank you for visiting {{ $shopName }}.</p>
        </div>
    </article>

    <div class="actions">
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Receipt</button>
        <a href="{{ route('admin.orders.index') }}" class="btn">Back</a>
    </div>
</body>
</html>
