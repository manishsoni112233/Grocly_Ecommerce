@extends('layouts.app')

@section('title', ($shop->shop_name ?? 'Shop') . ' - Grocly')

@section('content')
<style>
    .shop-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 60px 0;
        margin-bottom: 40px;
    }

    .shop-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
    }

    .shop-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    .shop-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: #F9FAFB;
    }

    .shop-card-body {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
</style>

<div class="shop-hero">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <a href="{{ route('products.index') }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Shop
            </a>
        </div>
        <div style="display: flex; align-items: center; gap: 28px; flex-wrap: wrap;">
            <div style="width: 96px; height: 96px; background: rgba(255,255,255,0.1); border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 48px; flex-shrink: 0;">
                🏪
            </div>
            <div style="flex: 1;">
                <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: clamp(28px, 4vw, 42px); color: white; margin: 0 0 6px;">{{ $shop->shop_name }}</h1>
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    <span style="font-size: 14px; color: rgba(255,255,255,0.6); font-weight: 600;">{{ $shop->shop_type ?? 'Local Shop' }}</span>
                    <span style="font-size: 13px; color: rgba(255,255,255,0.4);">{{ $shop->reviews->count() }} review{{ $shop->reviews->count() !== 1 ? 's' : '' }}</span>
                    @if($shop->shop_address)
                        <span style="font-size: 13px; color: rgba(255,255,255,0.4);">📍 {{ $shop->shop_address }}</span>
                    @endif
                </div>
                @if($shop->shop_description)
                    <p style="color: rgba(255,255,255,0.65); font-size: 15px; margin-top: 12px; max-width: 600px;">{{ $shop->shop_description }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 60px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 24px; margin: 0;">Products by {{ $shop->shop_name }}</h2>
        <span style="font-size: 14px; color: var(--text-light);">{{ $products->total() }} item{{ $products->total() !== 1 ? 's' : '' }}</span>
    </div>

    @if($products->isEmpty())
        <div style="text-align: center; padding: 80px 20px; background: #F9FAFB; border-radius: 16px;">
            <div style="font-size: 48px; margin-bottom: 16px;">📦</div>
            <h3 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 22px; margin-bottom: 8px;">No products yet</h3>
            <p style="color: var(--text-light);">This shop hasn't listed any products yet. Check back soon!</p>
        </div>
    @else
        <div class="grid-responsive-sm">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->product_id) }}" class="shop-card">
                    <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=400&q=80' }}" alt="{{ $product->product_name }}">
                    <div class="shop-card-body">
                        <div style="font-size: 11px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                            {{ $product->category->category_name ?? 'Local' }}
                        </div>
                        <h3 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 17px; margin: 0 0 8px; flex: 1;">{{ $product->product_name }}</h3>
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 18px; font-weight: 700; color: var(--primary);">£{{ number_format($product->price, 2) }}</span>
                            @if($product->stock_available > 0 && $product->is_available)
                                <span style="font-size: 11px; color: #16A34A; font-weight: 600;">In Stock</span>
                            @else
                                <span style="font-size: 11px; color: #DC2626; font-weight: 600;">Out of Stock</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="margin-top: 40px;">
            {{ $products->links() }}
        </div>
    @endif

    @if($shop->shop_phone_number || $shop->shop_email)
        <div style="margin-top: 60px; padding: 32px; background: #F9FAFB; border-radius: 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
            <div>
                <h4 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 18px; margin: 0 0 6px;">Contact {{ $shop->shop_name }}</h4>
                <p style="color: var(--text-light); font-size: 13px; margin: 0;">
                    @if($shop->shop_phone_number) 📞 {{ $shop->shop_phone_number }}<br>@endif
                    @if($shop->shop_email) ✉️ {{ $shop->shop_email }}@endif
                </p>
            </div>
            <a href="{{ route('products.index', ['shop' => $shop->shop_id]) }}" style="background: var(--primary); color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px;">
                Browse All
            </a>
        </div>
    @endif
</div>
@endsection
