@extends('layouts.app')

@section('title', 'My Orders - Grocly')

@section('content')
<div class="top-bar" style="background:white;border-bottom:1px solid var(--border);padding:14px 0;">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;padding:0;">
    <a href="{{ route('home') }}" style="font-size:22px;text-decoration:none;color:var(--text-dark);">←</a>
    <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;font-weight:700;margin:0;">My Orders</h1>
    <div style="width:24px;"></div>
  </div>
</div>

<div style="padding:20px;">
  @if($orders->isEmpty())
    <div style="text-align:center;padding:60px 20px;">
      <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:22px;margin-bottom:8px;">No orders yet</h2>
      <p style="color:var(--text-mid);margin-bottom:24px;">Start shopping fresh local produce!</p>
      <a href="{{ route('home') }}" class="btn-primary" style="display:inline-block;min-width:200px;">Shop Now →</a>
    </div>
  @else
    <p style="color:var(--text-mid);font-size:13px;margin:0 0 20px;">{{ $orders->total() }} order{{ $orders->total() !== 1 ? 's' : '' }} placed</p>

    @foreach($orders as $order)
      @php
        $statusColors = [
          'Collected' => ['#1B5E20', '#E8F5E9'],
          'Processing' => ['#1565C0', '#E3F2FD'],
          'Ready' => ['#6A1B9A', '#F3E5F5'],
          'Pending' => ['#E65100', '#FFF3E0'],
          'Cancelled' => ['#B71C1C', '#FFEBEE'],
        ];
        $sc = $statusColors[$order->status] ?? ['#666', '#eee'];
      @endphp

      <a href="{{ route('orders.show', $order->order_id) }}" style="display:block;background:white;border:1px solid var(--border);border-radius:14px;padding:18px;margin-bottom:14px;text-decoration:none;color:inherit;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
          <div>
            <h3 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:14px;margin:0;font-weight:700;">Order #{{ $order->order_id }}</h3>
            <p style="font-size:12px;color:var(--text-mid);margin:4px 0 0;">{{ $order->createdat->format('M d, Y') }}</p>
          </div>
          <div style="background:{{ $sc[1] }};color:{{ $sc[0] }};padding:6px 12px;border-radius:6px;font-size:12px;font-weight:600;">
            {{ ucfirst($order->status) }}
          </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:10px;border-top:1px solid var(--border);">
          <span style="font-size:13px;color:var(--text-mid);">
            {{ $order->items->count() }} item{{ $order->items->count() !== 1 ? 's' : '' }}
          </span>
          <span style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:16px;font-weight:700;color:var(--primary);">
            £{{ number_format($order->totalamount, 2) }}
          </span>
        </div>
      </a>
    @endforeach
  @endif
</div>
@endsection
