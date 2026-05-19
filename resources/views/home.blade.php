@extends('layouts.app')

@section('title', 'Home - Grocly')

@section('content')
<div style="text-align:center;margin-bottom:48px;">
    <h1 style="font-size:32px;margin-bottom:16px;color:#27AE60;">Welcome to Grocly</h1>
    <p style="font-size:16px;color:#666;margin-bottom:24px;">Fresh groceries from local farms, delivered to your doorstep</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary" style="font-size:16px;padding:12px 24px;">Start Shopping</a>
</div>

@if($categories->count())
<h2 style="font-size:24px;margin-bottom:24px;">Shop by Category</h2>
<div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));">
    @foreach($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->category_id]) }}" style="padding:20px;border:1px solid var(--border);border-radius:8px;text-align:center;text-decoration:none;color:inherit;transition:all 0.3s;">
            <strong>{{ $category->category_name }}</strong>
            <p style="font-size:12px;color:#666;margin-top:4px;">{{ $category->category_description ? substr($category->category_description, 0, 50) . '...' : '' }}</p>
        </a>
    @endforeach
</div>
@endif

@if($shops->count())
<h2 style="font-size:24px;margin-bottom:24px;margin-top:48px;">Featured Shops</h2>
<div class="grid">
    @foreach($shops->take(4) as $shop)
        <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;transition:all 0.3s;padding:16px;">
            <h3 style="margin-bottom:8px;">{{ $shop->shop_name }}</h3>
            <p style="font-size:12px;color:#666;margin-bottom:8px;">{{ $shop->shop_type }}</p>
            <a href="{{ route('products.index', ['shop' => $shop->shop_id]) }}" class="btn btn-primary" style="font-size:12px;padding:8px 12px;">View Shop</a>
        </div>
    @endforeach
</div>
@endif

@if($featuredProducts->count())
<h2 style="font-size:24px;margin-bottom:24px;margin-top:48px;">Featured Products</h2>
<div class="grid">
    @foreach($featuredProducts as $product)
        <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;transition:all 0.3s;">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" style="width:100%;height:200px;object-fit:cover;">
            @else
                <div style="width:100%;height:200px;background:#ECF0F1;display:flex;align-items:center;justify-content:center;font-size:48px;"></div>
            @endif
            <div style="padding:16px;">
                <h3 style="margin-bottom:4px;font-size:16px;height:2.4em;overflow:hidden;">{{ $product->product_name }}</h3>
                <p style="font-size:12px;color:#666;margin-bottom:8px;">{{ $product->shop->shop_name }}</p>
                <p style="font-size:14px;font-weight:700;color:#27AE60;margin-bottom:12px;">£{{ number_format($product->price, 2) }}</p>
                <a href="{{ route('products.show', $product) }}" class="btn btn-primary" style="font-size:12px;padding:8px 12px;width:100%;text-align:center;">View Details</a>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection
