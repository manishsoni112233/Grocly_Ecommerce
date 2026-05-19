@extends('layouts.app')

@section('title', 'My Shops - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $activeShop])

        <div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h1 style="font-size:24px;">My Shops</h1>
                @if($shops->count() < 2)
                    <a href="{{ route('trader.shops.create') }}" style="background:var(--primary);color:white;border:none;padding:10px 20px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;text-decoration:none;">+ Add New Shop</a>
                @endif
            </div>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
                    {{ session('status') }}
                </div>
            @endif

            <div style="display:grid;gap:16px;">
                @foreach($shops as $s)
                    <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:18px;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                <span style="font-size:24px;">🏪</span>
                                <h3 style="font-size:16px;font-weight:700;margin:0;">{{ $s->shop_name }}</h3>
                                @if($s->shop_id === $activeShop->shop_id)
                                    <span style="background:var(--primary-light);color:var(--primary);font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;">ACTIVE</span>
                                @endif
                            </div>
                            <div style="font-size:13px;color:var(--text-light);">{{ $s->shop_type }}</div>
                            <div style="font-size:12px;color:var(--text-mid);margin-top:4px;">
                                Products: {{ $s->products()->count() }} 
                                @if($s->shop_id === $activeShop->shop_id)
                                    &middot; Currently managing
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;">
                            @if($s->shop_id !== $activeShop->shop_id)
                                <form method="POST" action="{{ route('trader.shops.switch', $s) }}">
                                    @csrf
                                    <button type="submit" style="background:var(--primary);color:white;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;">
                                        Switch to Shop
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('trader.shops.edit', $s) }}" style="background:#EFF6FF;color:#2563EB;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;text-decoration:none;">Edit</a>
                            <form method="POST" action="{{ route('trader.shops.destroy', $s) }}" onsubmit="return confirm('Delete &quot;{{ $s->shop_name }}&quot;? This cannot be undone if the shop has no orders.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:#FEE2E2;color:#DC2626;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:13px;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <p style="color:var(--text-light);font-size:13px;margin-top:16px;">
                Your products, orders, earnings, and reports are scoped to the currently active shop. Switch shops to manage each one.
            </p>
        </div>
    </div>
</div>
@endsection
