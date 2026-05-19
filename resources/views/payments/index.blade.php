@extends('layouts.app')

@section('title', 'Payment History - Grocly')

@section('content')
<style>
    .payment-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        transition: all 0.2s;
    }
    .payment-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>

<div class="container" style="padding-top:40px;padding-bottom:60px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;">
        <div>
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:28px;margin:0 0 4px;">Payment History</h1>
            <p style="color:var(--text-light);font-size:14px;margin:0;">View all your past payments and transactions</p>
        </div>
        <a href="{{ route('home') }}" style="color:var(--primary);font-size:14px;font-weight:600;text-decoration:none;">← Back to Home</a>
    </div>

    @if($payments->isEmpty())
        <div style="text-align:center;padding:80px 20px;background:#F9FAFB;border-radius:16px;">
            <div style="font-size:48px;margin-bottom:16px;">💳</div>
            <h3 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:22px;margin-bottom:8px;">No payments yet</h3>
            <p style="color:var(--text-light);">You haven't made any payments yet. Start shopping to see your payment history here.</p>
            <a href="{{ route('products.index') }}" class="btn-primary" style="display:inline-block;margin-top:16px;text-decoration:none;">Browse Products</a>
        </div>
    @else
        <div style="display:grid;gap:16px;">
            @foreach($payments as $payment)
                <div class="payment-card">
                    <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:12px;">
                        <div style="display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;background:var(--primary-light);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <span class="material-symbols-outlined" style="color:var(--primary);font-size:24px;">payments</span>
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:15px;">
                                    @if($payment->order)
                                        Order #{{ $payment->order->order_id }}
                                    @else
                                        Payment #{{ $payment->payment_id }}
                                    @endif
                                </div>
                                <div style="font-size:12px;color:var(--text-light);margin-top:2px;">
                                    {{ $payment->paid_at?->format('M d, Y H:i') ?? $payment->createdat->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:20px;font-weight:700;color:var(--primary);">
                                £{{ number_format($payment->amount, 2) }}
                            </div>
                            <div style="display:flex;align-items:center;gap:6px;margin-top:4px;justify-content:flex-end;">
                                <span style="font-size:11px;background:#E8F5E9;color:#1B5E20;padding:3px 8px;border-radius:4px;font-weight:600;text-transform:uppercase;">
                                    {{ $payment->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @if($payment->paypaltransactionid)
                        <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);font-size:12px;color:var(--text-light);">
                            Transaction: {{ $payment->paypaltransactionid }}
                        </div>
                    @endif
                    @if($payment->order)
                        <div style="margin-top:8px;">
                            <a href="{{ route('orders.show', $payment->order) }}" style="font-size:12px;color:var(--primary);font-weight:600;text-decoration:none;">View Order →</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div style="margin-top:32px;">
            {{ $payments->links() }}
        </div>
    @endif
</div>
@endsection
