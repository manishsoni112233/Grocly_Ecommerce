@extends('layouts.app')

@section('title', 'Wishlist - Grocly')

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 40px;">
    <h1 style="font-size:28px;margin-bottom:24px;">My Wishlist</h1>

@if(count($wishlists) > 0)
    <div style="background: white; border-radius: 12px; border: 1px solid var(--border); overflow: hidden;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="border-bottom:2px solid var(--border); background: #F9FAFB;">
                    <th style="text-align:left;padding:16px;font-weight:700;">Product</th>
                    <th style="text-align:center;padding:16px;font-weight:700;">Price</th>
                    <th style="text-align:center;padding:16px;font-weight:700;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($wishlists as $item)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:12px 16px;">
                            <div style="display:flex;align-items:center;gap:16px;">
                                @if($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->product_name }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                                @else
                                    <div style="width:64px;height:64px;background:#ECF0F1;border-radius:8px;"></div>
                                @endif
                                <div>
                                    <strong style="font-size:15px;">{{ $item->product->product_name }}</strong><br>
                                    <span style="font-size:12px;color:#666;">{{ $item->product->shop->shop_name }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="text-align:center;padding:12px 16px;font-weight:700;color:#27AE60;">£{{ number_format($item->product->price, 2) }}</td>
                        <td style="text-align:center;padding:12px 16px;">
                            <div style="display:flex;gap:8px;justify-content:center;">
                                <a href="{{ route('products.show', $item->product->product_id) }}" class="btn-primary" style="font-size:12px;padding:8px 16px;text-decoration:none;">View</a>
                                <form method="POST" action="{{ route('wishlist.remove', $item->product_id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="font-size:12px;padding:8px 16px;background:#EF4444;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:600;">Remove</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div style="text-align:center;padding:48px;">
        <p style="font-size:18px;margin-bottom:16px;">Your wishlist is empty</p>
        <a href="{{ route('products.index') }}" class="btn-primary" style="display:inline-block;text-decoration:none;">Start Shopping</a>
    </div>
@endif
</div>
@endsection
