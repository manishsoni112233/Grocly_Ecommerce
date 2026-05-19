@extends('layouts.app')

@section('title', 'Checkout - Grocly')

@section('content')
<div class="checkout-topbar" style="background:white;border-bottom:1px solid var(--border);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;">
    <div class="checkout-links" style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
        <a href="{{ route('cart.index') }}" style="font-size:20px;text-decoration:none;color:var(--text-dark);font-weight:600;">← Back</a>
        <a href="{{ route('home') }}" style="text-decoration:none;color:var(--text-dark);font-size:14px;font-weight:500;">Home</a>
        <a href="{{ route('products.index') }}" style="text-decoration:none;color:var(--text-dark);font-size:14px;font-weight:500;">Shop</a>
        <a href="{{ route('orders.history') }}" style="text-decoration:none;color:var(--text-dark);font-size:14px;font-weight:500;">Orders</a>
    </div>
    <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;font-weight:700;margin:0;">Checkout</h1>
</div>

<div style="Padding:20px;max-width:980px;margin:0 auto;">
    @if(session('error'))
        <div style="background:#FEE;border:1px solid #F88;border-radius:8px;padding:12px;margin-bottom:16px;color:#C33;">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#FEE;border:1px solid #F88;border-radius:8px;padding:12px;margin-bottom:16px;color:#C33;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($loyaltyEligible)
        <div style="background:#EBF5FB;border:2px solid #2E86C1;border-radius:12px;padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;gap:12px;">
            <span style="font-size:28px;">🎉</span>
            <div>
                <strong style="font-size:15px;color:#1A5276;">Loyalty Discount Applied!</strong>
                <p style="margin:2px 0 0;font-size:13px;color:#2E86C1;">You've placed more than 3 orders this week — you get {{ $discountRate * 100 }}% off this order!</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div class="checkout-grid" style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
            <!-- Slot selection -->
            <section style="background:white;border:1px solid var(--border);border-radius:12px;padding:16px;">
                <h2 style="font-size:16px;margin:0 0 12px;font-weight:700;">Choose Collection Slot</h2>

                @php
                    $groupedSlots = ($collectionSlots ?? collect())->groupBy(fn($s) => $s->slot_date instanceof \Carbon\Carbon ? $s->slot_date->format('Y-m-d') : $s->slot_date);
                @endphp

                @if($groupedSlots->isNotEmpty())
                    @foreach($groupedSlots as $slotDate => $slots)
                        <div style="margin-bottom:12px;">
                            <h3 style="margin:0 0 8px;font-size:14px;font-weight:700;">{{ \Carbon\Carbon::parse($slotDate)->format('D, M d') }}</h3>

                            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                @foreach($slots as $slot)
                                    @php
                                        $slotCap = min($slot->max_orders ?? 20, 20);
                                        $disabled = !$slot->is_available || ($slot->current_order_count ?? 0) >= $slotCap;
                                        $label = $slot->time_range === '10-13' ? '10:00–13:00' : ($slot->time_range === '13-16' ? '13:00–16:00' : ($slot->time_range === '16-19' ? '16:00–19:00' : $slot->time_range));
                                    @endphp

                                    <label style="display:inline-block;border-radius:10px;padding:10px 12px;border:1px solid var(--border);cursor:pointer;min-width:150px;background:{{ $disabled ? '#f5f5f5' : 'white' }};opacity:{{ $disabled ? '0.6' : '1' }};">
                                        <input type="radio" name="slot" value="{{ $slotDate }}|{{ $slot->time_range }}" style="margin-right:8px;" {{ $disabled ? 'disabled' : '' }}>
                                        <strong style="font-size:13px;">{{ $label }}</strong>
                                        <div style="font-size:12px;color:var(--text-mid);">{{ $slot->current_order_count ?? 0 }} / {{ $slotCap }} booked</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    <div style="padding:20px;text-align:center;color:var(--text-mid);font-size:14px;">
                        No collection slots available for the upcoming days.
                    </div>
                @endif

                <div style="margin-top:18px;">
                    <h3 style="font-size:14px;margin-bottom:8px;font-weight:700;">Notes</h3>
                    <textarea name="notes" placeholder="Add collection notes (optional)" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;min-height:80px;font-family:inherit;"></textarea>
                </div>

                <div style="margin-top:14px;">
                    <h3 style="font-size:14px;margin-bottom:8px;font-weight:700;">Payment</h3>
                    <p style="font-size:14px;color:var(--text-mid);">PayPal</p>
                    <input type="hidden" name="payment_method" value="paypal">
                </div>
            </section>

            <!-- Order Summary -->
            <aside style="background:#F8F9FA;padding:16px;border-radius:12px;">
                <h2 style="font-size:16px;margin:0 0 12px;font-weight:700;">Order Summary</h2>

                @if(empty($cartItems) || $cartItems->count() === 0)
                    <p style="color:var(--text-mid);">Your cart is empty.</p>
                @else
                    <div style="max-height:380px;overflow:auto;margin-bottom:12px;">
                        @foreach($cartItems as $item)
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px dashed #eee;">
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:700;">{{ $item->product->product_name }}</div>
                                    <div style="font-size:12px;color:var(--text-mid);">{{ $item->product->shop->shop_name ?? 'Shop' }}</div>
                                    <div style="font-size:12px;color:var(--text-mid);">Qty: {{ $item->quantity }}</div>
                                </div>
                                <div style="text-align:right;min-width:90px;">
                                    <div style="font-weight:700;">£{{ number_format($item->product->price * $item->quantity, 2) }}</div>
                                    <div style="font-size:12px;color:var(--text-mid);">£{{ number_format($item->product->price, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="border-top:1px solid var(--border);padding-top:12px;margin-top:12px;">
                        @php
                            $traderTotals = [];
                            foreach($cartItems as $item) {
                                $shopName = $item->product->shop->shop_name ?? 'Shop';
                                $subtotal = $item->product->price * $item->quantity;
                                $traderTotals[$shopName] = ($traderTotals[$shopName] ?? 0) + $subtotal;
                            }
                        @endphp

                        <div style="font-size:11px;font-weight:600;color:var(--text-light);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Per Trader</div>
                        @foreach($traderTotals as $name => $amount)
                            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;">
                                <span>{{ $name }}</span>
                                <strong>£{{ number_format($amount, 2) }}</strong>
                            </div>
                        @endforeach
                        <div style="border-top:1px dashed #ddd;margin:8px 0;"></div>

                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <span>Subtotal</span>
                            <strong>£{{ number_format($subtotal, 2) }}</strong>
                        </div>
                        @if($discount > 0)
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <span style="color:#2E86C1;">Loyalty Discount ({{ $discountRate * 100 }}%)</span>
                                <strong style="color:#2E86C1;">-£{{ number_format($discount, 2) }}</strong>
                            </div>
                        @endif
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <span>Delivery</span>
                            <strong>£0.00</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:16px;font-weight:700;margin-top:8px;">
                            <span>Total</span>
                            <span>£{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <div style="margin-top:14px;">
                        <button type="submit" class="btn-primary" style="width:100%;padding:14px;font-size:16px;">Place Order →</button>
                    </div>
                @endif
            </aside>
        </div>
    </form>
</div>


<style>
    @media (max-width: 768px) {
        .checkout-grid { grid-template-columns: 1fr !important; }
        .checkout-links { gap: 12px !important; }
        .checkout-links a { font-size: 13px !important; }
    }
</style>
@endsection
