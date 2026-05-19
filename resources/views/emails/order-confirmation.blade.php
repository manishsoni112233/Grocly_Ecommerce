<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:'Segoe UI',Arial,sans-serif;padding:0;margin:0;background:#f4f4f4;">
  <div style="max-width:600px;margin:30px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

    <!-- Header -->
    <div style="background:#1d4ed8;padding:30px 40px;text-align:center;">
      <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:36px;">
      <h1 style="color:#fff;margin:12px 0 0;font-size:22px;">Invoice</h1>
    </div>

    <div style="padding:30px 40px;">

      <!-- Order Info -->
      <div style="display:flex;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <div>
          <p style="margin:0;color:#6b7280;font-size:12px;">Customer</p>
          <p style="margin:4px 0 0;font-weight:700;font-size:15px;">{{ $order->customer->firstname }} {{ $order->customer->lastname ?? '' }}</p>
          <p style="margin:2px 0 0;color:#6b7280;font-size:13px;">{{ $order->customer->email }}</p>
        </div>
        <div style="text-align:right;">
          <p style="margin:0;color:#6b7280;font-size:12px;">Order #</p>
          <p style="margin:4px 0 0;font-weight:700;font-size:15px;">{{ $order->order_id }}</p>
          <p style="margin:2px 0 0;color:#6b7280;font-size:13px;">{{ $order->order_date?->format('M d, Y') }}</p>
        </div>
      </div>

      <!-- Items Table -->
      <table style="width:100%;border-collapse:collapse;margin:16px 0;">
        <tr style="background:#f8fafc;">
          <th style="text-align:left;padding:10px 12px;border:1px solid #e2e8f0;font-size:12px;text-transform:uppercase;color:#6b7280;">Item</th>
          <th style="text-align:left;padding:10px 12px;border:1px solid #e2e8f0;font-size:12px;text-transform:uppercase;color:#6b7280;">Trader</th>
          <th style="text-align:center;padding:10px 12px;border:1px solid #e2e8f0;font-size:12px;text-transform:uppercase;color:#6b7280;">Qty</th>
          <th style="text-align:right;padding:10px 12px;border:1px solid #e2e8f0;font-size:12px;text-transform:uppercase;color:#6b7280;">Price</th>
          <th style="text-align:right;padding:10px 12px;border:1px solid #e2e8f0;font-size:12px;text-transform:uppercase;color:#6b7280;">Subtotal</th>
        </tr>
        @foreach($order->items as $item)
        <tr>
          <td style="padding:10px 12px;border:1px solid #e2e8f0;font-weight:600;font-size:14px;">{{ $item->product->product_name ?? 'Item' }}</td>
          <td style="padding:10px 12px;border:1px solid #e2e8f0;font-size:13px;color:#1d4ed8;font-weight:600;">{{ $item->shop->shop_name ?? $item->product->shop->shop_name ?? '-' }}</td>
          <td style="text-align:center;padding:10px 12px;border:1px solid #e2e8f0;font-size:14px;">{{ $item->quantity }}</td>
          <td style="text-align:right;padding:10px 12px;border:1px solid #e2e8f0;font-size:14px;">{{ formatCurrency($item->unitprice) }}</td>
          <td style="text-align:right;padding:10px 12px;border:1px solid #e2e8f0;font-size:14px;font-weight:700;">{{ formatCurrency($item->unitprice * $item->quantity) }}</td>
        </tr>
        @endforeach
      </table>

      <!-- Total -->
      <div style="text-align:right;margin:16px 0 24px;padding-top:12px;border-top:2px solid #e2e8f0;">
        <span style="font-size:18px;font-weight:800;color:#111;">Total: {{ formatCurrency($order->totalamount) }}</span>
      </div>

      <!-- Collection & Payment -->
      <div style="background:#f8fafc;border-radius:8px;padding:16px;margin:16px 0;">
        @if($order->collectionSlot)
        <p style="margin:4px 0;font-size:13px;color:#374151;"><strong>Collection:</strong> {{ $order->collectionSlot->day_of_week }}, {{ $order->collectionSlot->slot_date?->format('M d, Y') }} ({{ $order->collectionSlot->time_range }})</p>
        @endif
        <p style="margin:4px 0;font-size:13px;color:#374151;"><strong>Payment:</strong> PayPal</p>
        <p style="margin:4px 0;font-size:13px;color:#374151;"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
      </div>

      <p style="font-size:12px;color:#6b7280;margin-top:24px;text-align:center;">
        Thank you for shopping with Grocly!<br>
        If you have any questions, contact our support team.
      </p>

    </div>

    <div style="background:#0f172a;padding:20px;text-align:center;">
      <p style="margin:0;font-size:11px;color:#94a3b8;">&copy; {{ date('Y') }} Grocly. All rights reserved.</p>
    </div>

  </div>
</body>
</html>
