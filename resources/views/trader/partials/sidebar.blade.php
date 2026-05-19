<div style="background:white;border:none;border-radius:16px;padding:24px;position:sticky;top:90px;box-shadow:0 10px 30px -10px rgba(0,0,0,0.1);">
    <div style="margin-bottom:20px;text-align:center;">
        <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;background:#E5E7EB;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;border:3px solid var(--primary-light);">
            <span style="font-size:28px;color:#9CA3AF;">👤</span>
        </div>

        @php
            $allShops = \App\Models\Shop::where('trader_id', auth()->id())->get();
        @endphp

        <div style="margin-bottom:8px;">
            <form method="POST" action="{{ url('trader/shops/'.$shop->shop_id.'/switch') }}" id="shop-switcher">
                @csrf
                <select onchange="this.form.action='{{ url('trader/shops') }}/'+this.value+'/switch';this.form.submit();" style="width:100%;padding:6px 8px;border:1px solid var(--border);border-radius:8px;font-size:13px;font-weight:600;background:white;text-align:center;cursor:pointer;">
                    {{-- Sidebar navigation for traders -- Dashboard, Products, Orders, Analytics, Profile, Shops --}}
                    @foreach($allShops as $s)
                        <option value="{{ $s->shop_id }}" {{ $s->shop_id === $shop->shop_id ? 'selected' : '' }}>
                            {{ $s->shop_name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div style="color:var(--text-light);font-size:12px;">{{ $shop->shop_type }}</div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="{{ route('trader.dashboard') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Dashboard</a>
        <a href="{{ route('trader.shops.index') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Manage Shops</a>
        <a href="{{ route('trader.products.index') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Products</a>
        <a href="{{ route('trader.orders.index') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Orders</a>
        <a href="{{ route('trader.reviews.index') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Reviews</a>
        <a href="{{ route('trader.slots.index') }}" style="text-decoration:none;color:var(--text-dark);font-weight:600;">Slots</a>
        <a href="https://localhost:8443/ords/r/grocly_admin/grocly-app/login?session=12736006311198" target="_blank" rel="noopener" style="text-decoration:none;color:var(--primary);font-weight:700;">Analytics</a>
        <hr style="border:none;border-top:1px solid var(--border);margin:8px 0;">

        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" style="background:none;border:none;color:#DC2626;font-weight:600;cursor:pointer;padding:0;font-size:14px;text-align:left;width:100%;">Logout</button>
        </form>
    </div>
</div>
