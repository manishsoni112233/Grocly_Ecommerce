@extends('layouts.app')

@section('title', 'Admin Dashboard - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <h1 style="font-size:28px;margin:0;">Admin Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" style="background:#DC2626;color:white;border:none;padding:10px 20px;border-radius:10px;font-weight:600;cursor:pointer;font-size:14px;">Logout</button>
        </form>
    </div>

    @if(session('status'))
        <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:32px;">
        <div style="background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:16px;">
            <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">Traders</div>
            <div style="font-size:24px;font-weight:700;">{{ $stats['total_traders'] }}</div>
            <div style="font-size:12px;color:var(--text-light);">{{ $stats['verified_traders'] }} verified</div>
        </div>
        <div style="background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:16px;">
            <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">Shops</div>
            <div style="font-size:24px;font-weight:700;">{{ $stats['total_shops'] }}</div>
        </div>
        <div style="background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:16px;">
            <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">Products</div>
            <div style="font-size:24px;font-weight:700;">{{ $stats['total_products'] }}</div>
        </div>
        <div style="background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:16px;">
            <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">Customers</div>
            <div style="font-size:24px;font-weight:700;">{{ $stats['total_customers'] }}</div>
        </div>
        <div style="background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:16px;">
            <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">Orders</div>
            <div style="font-size:24px;font-weight:700;">{{ $stats['total_orders'] }}</div>
            <div style="font-size:12px;color:var(--text-light);">{{ $stats['pending_orders'] }} pending</div>
        </div>
    </div>

    <div style="display:flex;gap:16px;align-items:center;margin-bottom:16px;">
        <h2 style="font-size:20px;margin:0;">Traders</h2>
        <button onclick="document.getElementById('addTraderForm').style.display = document.getElementById('addTraderForm').style.display === 'none' ? 'block' : 'none'" style="background:var(--primary);color:white;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;">+ Add Trader</button>
    </div>

    <div id="addTraderForm" style="display:none;background:#F8F9FA;border:1px solid var(--border);border-radius:12px;padding:20px;margin-bottom:20px;">
        <h3 style="font-size:16px;margin:0 0 16px;">Register New Trader</h3>
        <form method="POST" action="{{ route('admin.traders.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">First Name</label>
                    <input type="text" name="firstname" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Last Name</label>
                    <input type="text" name="lastname" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Email</label>
                    <input type="email" name="email" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Password</label>
                    <input type="password" name="password" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Phone</label>
                    <input type="text" name="phone" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Business Name</label>
                    <input type="text" name="business_name" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Business Contact</label>
                    <input type="text" name="business_contact" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Shop Name</label>
                    <input type="text" name="shop_name" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Shop Type</label>
                    <input type="text" name="shop_type" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Shop Address</label>
                    <input type="text" name="shop_address" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;">
                </div>
            </div>
            <button type="submit" class="btn-primary" style="padding:10px 24px;border:none;border-radius:8px;cursor:pointer;font-weight:600;">Create Trader</button>
        </form>
    </div>

    <div style="display:grid;gap:10px;">
        @foreach($traders as $trader)
            <div style="border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
                <div>
                    <div style="font-weight:700;">
                        {{ $trader->firstname }} {{ $trader->lastname }}
                        @if(!$trader->isverified)
                            <span style="font-size:11px;color:#E65100;font-weight:400;">(Pending)</span>
                        @endif
                    </div>
                    <div style="font-size:12px;color:var(--text-light);">
                        {{ $trader->email }}
                        @if($trader->shop)
                            · {{ $trader->shop->shop_name }}
                        @endif
                    </div>
                </div>
                <div style="display:flex;gap:8px;">
                    @if($trader->isverified)
                        <form method="POST" action="{{ route('admin.login-as-trader', $trader->user_id) }}">
                            @csrf
                            <button type="submit" class="btn-primary btn-sm" style="text-decoration:none;">Login as</button>
                        </form>
                    @endif
                    @if(!$trader->isverified)
                        <form method="POST" action="{{ route('admin.trader-approvals.approve', $trader->user_id) }}">
                            @csrf
                            <button type="submit" class="btn-primary btn-sm" style="background:#16A34A;">Approve</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <h2 style="font-size:20px;margin:32px 0 16px;">Customers</h2>

    <div style="display:grid;gap:10px;">
        @foreach($customers as $customer)
            <div style="border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
                <div>
                    <div style="font-weight:700;">
                        {{ $customer->firstname }} {{ $customer->lastname }}
                    </div>
                    <div style="font-size:12px;color:var(--text-light);">
                        {{ $customer->email }}
                        @if($customer->phone)
                            · {{ $customer->phone }}
                        @endif
                        · Status:
                        <span style="color:{{ $customer->isactive ? '#16A34A' : '#DC2626' }};font-weight:600;">
                            {{ $customer->isactive ? 'Active' : 'Disabled' }}
                        </span>
                    </div>
                </div>
                <div style="display:flex;gap:8px;">
                    <form method="POST" action="{{ route('admin.customers.toggle-status', $customer->user_id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-primary btn-sm" style="background:{{ $customer->isactive ? '#DC2626' : '#16A34A' }};">
                            {{ $customer->isactive ? 'Disable' : 'Enable' }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
