@extends('layouts.app')

@section('title', 'My Account - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    @if(session('success'))
        <div style="background:#ECFDF5;border:1px solid #BBF7D0;color:#065F46;padding:14px;border-radius:12px;margin-bottom:20px;font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-layout">
        <!-- Sidebar -->
        <div class="profile-sidebar" style="background:#F8F9FA;border:1px solid var(--border);border-radius:14px;padding:24px;position:sticky;top:90px;">
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:64px;height:64px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:28px;">{{ substr($user->firstname, 0, 1) }}{{ substr($user->lastname, 0, 1) }}</div>
                <div style="font-weight:700;font-size:16px;">{{ $user->firstname }} {{ $user->lastname }}</div>
                <div style="color:var(--text-light);font-size:13px;">{{ $user->email }}</div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('profile.show') }}" style="display:block;padding:10px 14px;background:var(--primary-light);color:var(--primary);border-radius:10px;font-weight:700;text-decoration:none;">Dashboard</a>
                <a href="{{ route('orders.history') }}" style="display:block;padding:10px 14px;border-radius:10px;font-weight:600;text-decoration:none;color:var(--text-dark);">My Orders</a>
                <a href="{{ route('payments.index') }}" style="display:block;padding:10px 14px;border-radius:10px;font-weight:600;text-decoration:none;color:var(--text-dark);">Payments</a>
                <a href="{{ route('profile.edit') }}" style="display:block;padding:10px 14px;border-radius:10px;font-weight:600;text-decoration:none;color:var(--text-dark);">Edit Profile</a>
                <a href="{{ route('wishlist.index') }}" style="display:block;padding:10px 14px;border-radius:10px;font-weight:600;text-decoration:none;color:var(--text-dark);">Wishlist</a>
                <hr style="border:0;border-top:1px solid var(--border);margin:8px 0;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="width:100%;padding:10px 14px;border-radius:10px;font-weight:600;background:none;border:none;cursor:pointer;text-align:left;color:#EF4444;font-size:15px;">Logout</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div>
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:28px;margin-bottom:24px;">Dashboard</h1>

            <!-- Stats -->
            <div class="profile-stats" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:32px;">
                <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;">
                    <div style="font-size:32px;font-weight:700;color:var(--primary);margin-bottom:4px;">{{ $orderCount }}</div>
                    <div style="font-size:13px;color:var(--text-light);">Total Orders</div>
                </div>
                <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;">
                    <div style="font-size:32px;font-weight:700;color:#16A34A;margin-bottom:4px;">{{ $cartCount }}</div>
                    <div style="font-size:13px;color:var(--text-light);">Cart Items</div>
                </div>
                <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;">
                    <div style="font-size:32px;font-weight:700;color:#EF4444;margin-bottom:4px;">{{ $wishlistCount }}</div>
                    <div style="font-size:13px;color:var(--text-light);">Wishlist Items</div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div style="background:white;border:1px solid var(--border);border-radius:16px;overflow:hidden;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:20px;border-bottom:1px solid var(--border);">
                    <h2 style="font-size:18px;font-weight:700;">Recent Orders</h2>
                    <a href="{{ route('orders.history') }}" style="color:var(--primary);font-weight:600;font-size:14px;text-decoration:none;">View All →</a>
                </div>

                @php
                    $statusColors = [
                        'confirmed' => ['#1B5E20', '#E8F5E9'],
                        'pending' => ['#E65100', '#FFF3E0'],
                        'cancelled' => ['#B71C1C', '#FFEBEE'],
                        'delivered' => ['#1B5E20', '#E8F5E9'],
                    ];
                @endphp

                @if($orders->isEmpty())
                    <div style="padding:40px;text-align:center;">
                        <p style="color:var(--text-light);margin-bottom:16px;">You haven't placed any orders yet.</p>
                        <a href="{{ route('products.index') }}" class="btn-primary" style="text-decoration:none;">Start Shopping</a>
                    </div>
                @else
                    @foreach($orders as $order)
                        @php $sc = $statusColors[$order->status] ?? ['#666','#eee']; @endphp
                        <a href="{{ route('orders.show', $order->order_id) }}" style="display:block;padding:16px 20px;border-bottom:1px solid var(--border);text-decoration:none;color:inherit;transition:background 0.2s;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="font-weight:700;">Order #{{ $order->order_id }}</div>
                                    <div style="font-size:13px;color:var(--text-light);margin-top:2px;">{{ $order->createdat->format('M d, Y') }}</div>
                                </div>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <span style="background:{{ $sc[1] }};color:{{ $sc[0] }};padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;">{{ ucfirst($order->status) }}</span>
                                    <span style="font-weight:700;color:var(--primary);">£{{ number_format($order->totalamount, 2) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="profile-actions" style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-top:24px;">
                <a href="{{ route('products.index') }}" style="background:var(--primary-light);border-radius:14px;padding:20px;text-decoration:none;color:var(--primary);font-weight:700;display:flex;align-items:center;gap:12px;">
                    Browse Products
                </a>
                <a href="{{ route('cart.index') }}" style="background:#F0FDF4;border-radius:14px;padding:20px;text-decoration:none;color:#16A34A;font-weight:700;display:flex;align-items:center;gap:12px;">
                    View Cart
                </a>
            </div>
        </div>
    </div>
</div>
<style>
    .profile-layout { display: grid; grid-template-columns: 280px 1fr; gap: 32px; }
    @media (max-width: 768px) {
        .profile-layout { grid-template-columns: 1fr; }
        .profile-sidebar { position: static !important; }
        .profile-stats { grid-template-columns: repeat(2,1fr) !important; }
        .profile-actions { grid-template-columns: 1fr !important; }
    }
    @media (max-width: 480px) {
        .profile-stats { grid-template-columns: 1fr !important; }
    }
</style>
@endsection
