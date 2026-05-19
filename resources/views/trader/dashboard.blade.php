@extends('layouts.app')

@section('title', 'Trader Dashboard - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:28px;margin-bottom:8px;">Trader Dashboard</h1>
            <p style="color:var(--text-light);margin-bottom:24px;">Welcome back, {{ $user->firstname }}.</p>

            <div class="stats-grid-3" style="margin-bottom:24px;">
                <div style="background:white;border:none;border-radius:12px;padding:24px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);transition:transform 0.2s;">
                    <div style="font-size:13px;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Products</div>
                    <div style="font-size:32px;font-weight:800;color:var(--primary);">{{ $productCount }}</div>
                </div>
                <div style="background:white;border:none;border-radius:12px;padding:24px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);transition:transform 0.2s;">
                    <div style="font-size:13px;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Orders</div>
                    <div style="font-size:32px;font-weight:800;color:var(--primary);">{{ $orderCount }}</div>
                </div>
                <div style="background:white;border:none;border-radius:12px;padding:24px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);transition:transform 0.2s;">
                    <div style="font-size:13px;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Reviews</div>
                    <div style="font-size:32px;font-weight:800;color:var(--primary);">{{ $reviewCount }}</div>
                </div>
            </div>

            <div style="background:white;border:none;border-radius:16px;padding:28px;box-shadow:0 10px 30px -10px rgba(0,0,0,0.1);margin-bottom:24px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h2 style="font-size:18px;">Revenue</h2>
                    <div style="font-size:22px;font-weight:700;color:var(--primary);">{{ formatCurrency($totalRevenue) }}</div>
                </div>
                @if($monthlySales->isEmpty())
                    <div style="color:var(--text-light);font-size:13px;">No sales yet.</div>
                @else
                    <div style="display:grid;gap:8px;">
                        @foreach($monthlySales as $ms)
                            <div style="display:flex;justify-content:space-between;font-size:13px;padding:6px 0;border-bottom:1px solid var(--border);">
                                <span>{{ $ms->month }}</span>
                                <span style="display:flex;gap:16px;">
                                    <span style="color:var(--text-light);">{{ $ms->order_count }} order{{ $ms->order_count !== 1 ? 's' : '' }}</span>
                                    <span style="font-weight:600;">{{ formatCurrency($ms->revenue) }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($lowStockProducts->isNotEmpty())
                <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:12px;padding:16px;margin-bottom:24px;">
                    <div style="font-weight:700;font-size:14px;margin-bottom:8px;">Low Stock Alert</div>
                    <div style="font-size:13px;color:var(--text-mid);margin-bottom:10px;">
                        {{ $lowStockProducts->count() }} product(s) running low
                        @if($outOfStock > 0) &middot; {{ $outOfStock }} out of stock @endif
                    </div>
                    <div style="display:grid;gap:6px;">
                        @foreach($lowStockProducts as $p)
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;padding:4px 0;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    @if($p->image_url)
                                        <img src="{{ $p->image_url }}" alt="{{ $p->product_name }}" style="width:32px;height:32px;object-fit:cover;border-radius:4px;">
                                    @else
                                        <div style="width:32px;height:32px;background:#F3F4F6;border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--text-light);font-size:8px;">No IMG</div>
                                    @endif
                                    <span>{{ $p->product_name }}</span>
                                </div>
                                <span style="font-weight:600;color:{{ $p->stock_available <= 2 ? '#DC2626' : '#D97706' }};">
                                    {{ $p->stock_available }} left
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('trader.products.index') }}" style="display:inline-block;margin-top:10px;font-size:12px;color:var(--primary);font-weight:600;text-decoration:none;">Manage stock →</a>
                </div>
            @endif

            <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h2 style="font-size:18px;">Recent Orders</h2>
                    <a href="{{ route('trader.orders.index') }}" style="text-decoration:none;color:var(--primary);font-weight:600;font-size:13px;">View all</a>
                </div>

                @if($recentOrders->isEmpty())
                    <div style="color:var(--text-light);font-size:14px;">No orders yet.</div>
                @else
                    <div style="display:grid;gap:12px;">
                        @foreach($recentOrders as $order)
                            <div style="border:1px solid var(--border);border-radius:10px;padding:12px;display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="font-weight:700;">Order #{{ $order->order_id }}</div>
                                    <div style="font-size:12px;color:var(--text-light);">{{ $order->customer->firstname ?? 'Customer' }} | {{ $order->order_date?->format('M d, Y') }}</div>
                                </div>
                                <div style="font-size:12px;color:var(--text-light);">{{ $order->status }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
