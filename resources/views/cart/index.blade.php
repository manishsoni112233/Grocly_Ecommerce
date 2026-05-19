@extends('layouts.app')

@section('title', 'Shopping Cart - Grocly')

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 40px;">
    <h1 style="font-size:28px;margin-bottom:24px;">Shopping Cart</h1>

@if(count($cartItems) > 0)
    <div style="display:grid;grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));gap:32px;margin-bottom:32px;">
        <!-- Cart Items -->
        <div>
            <div class="table-wrapper" style="background: white; border-radius: 12px; border: 1px solid var(--border);">
                <table style="width:100%;border-collapse:collapse; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom:2px solid var(--border); background: #F9FAFB;">
                            <th style="text-align:left;padding:16px;font-weight:700;">Product</th>
                            <th style="text-align:center;padding:16px;font-weight:700;">Quantity</th>
                            <th style="text-align:right;padding:16px;font-weight:700;">Price</th>
                            <th style="text-align:right;padding:16px;font-weight:700;">Subtotal</th>
                            <th style="padding:16px;"></th>
                        </tr>
                    </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:12px;">
                                <strong>{{ $item->product->product_name }}</strong><br>
                                <span style="font-size:12px;color:#666;">{{ $item->product->shop->shop_name }}</span>
                            </td>
                            <td style="text-align:center;padding:12px;">
                                <form method="POST" action="{{ route('cart.update', $item->product_id) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->maximum_order }}" style="width:60px;padding:6px;">
                                    <button type="submit" style="background:none;border:none;color:#27AE60;cursor:pointer;font-size:12px;">Update</button>
                                </form>
                            </td>
                            <td style="text-align:right;padding:12px;">£{{ number_format($item->product->price, 2) }}</td>
                            <td style="text-align:right;padding:12px;font-weight:700;">£{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                            <td style="padding:12px;">
                                <form method="POST" action="{{ route('cart.remove', $item->product_id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#E74C3C;cursor:pointer;font-size:12px;">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Cart Summary -->
        <div style="background:#F8F9FA;padding:24px;border-radius:8px;height:fit-content;">
            <h2 style="margin-bottom:16px;">Order Summary</h2>

            @php
                $totalPrice = 0;
                $traderTotals = [];
                foreach($cartItems as $item) {
                    $shopName = $item->product->shop->shop_name ?? 'Shop';
                    $subtotal = $item->product->price * $item->quantity;
                    $totalPrice += $subtotal;
                    $traderTotals[$shopName] = ($traderTotals[$shopName] ?? 0) + $subtotal;
                }
            @endphp

            <div style="border-bottom:1px solid var(--border);padding-bottom:12px;margin-bottom:12px;">
                <div style="font-size:12px;font-weight:600;color:var(--text-light);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Per Trader</div>
                @foreach($traderTotals as $name => $amount)
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;">
                        <span>{{ $name }}</span>
                        <strong>£{{ number_format($amount, 2) }}</strong>
                    </div>
                @endforeach
            </div>

            <div style="border-bottom:1px solid var(--border);padding-bottom:12px;margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Subtotal</span>
                    <strong>£{{ number_format($totalPrice, 2) }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Delivery</span>
                    <strong>£0.00</strong>
                </div>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:24px;font-size:18px;font-weight:700;">
                <span>Total</span>
                <span>£{{ number_format($totalPrice, 2) }}</span>
            </div>
            <a href="{{ route('checkout.show') }}" class="btn-primary" style="display:block;width:100%;text-align:center;padding:12px;text-decoration:none;">Proceed to Checkout</a>
        </div>
    </div>
@else
    <div style="text-align:center;padding:48px;">
        <p style="font-size:18px;margin-bottom:16px;">Your cart is empty</p>
        <a href="{{ route('products.index') }}" class="btn-primary" style="display:inline-block;text-decoration:none;">Continue Shopping</a>
    </div>
@endif
</div>
@endsection
