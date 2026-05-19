@extends('layouts.app')

@php
  $statusColors = [
    'Pending'    => ['#E65100', '#FFF3E0'],
    'Processing' => ['#1565C0', '#E3F2FD'],
    'Ready'      => ['#2E7D32', '#E8F5E9'],
    'Collected'  => ['#1B5E20', '#E8F5E9'],
    'Cancelled'  => ['#B71C1C', '#FFEBEE'],
  ];
@endphp

@section('title', 'Orders - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:24px;margin-bottom:16px;">Orders</h1>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
                    {{ session('status') }}
                </div>
            @endif

            @if($orders->isEmpty())
                <div style="color:var(--text-light);">No orders yet.</div>
            @else
                <div style="display:grid;gap:16px;">
                    @foreach($orders as $order)
                        @php $sc = $statusColors[$order->status] ?? ['#666', '#eee']; @endphp
                        <div style="border:1px solid var(--border);border-radius:12px;padding:16px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                                <div>
                                    <div style="font-weight:700;">Order #{{ $order->order_id }}</div>
                                    <div style="font-size:12px;color:var(--text-light);">{{ $order->customer->firstname ?? 'Customer' }} | {{ $order->order_date?->format('M d, Y') }}</div>
                                </div>
                                <div style="background:{{ $sc[1] }};color:{{ $sc[0] }};padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;">{{ ucfirst($order->status) }}</div>
                            </div>

                            <div style="display:grid;gap:8px;">
                                @foreach($order->items as $item)
                                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                                        <div>{{ $item->product->product_name ?? 'Product' }} x {{ $item->quantity }}</div>
                                        <div>{{ formatCurrency($item->unitprice) }}</div>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->status !== 'Collected' && $order->status !== 'Cancelled')
                                <form method="POST" action="{{ route('trader.orders.update', $order) }}" style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);display:flex;gap:8px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="flex:1;padding:8px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                                        @foreach(['Processing', 'Ready', 'Collected', 'Cancelled'] as $s)
                                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary btn-sm" style="white-space:nowrap;">Update</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
