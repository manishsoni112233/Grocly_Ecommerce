@extends('layouts.app')

@section('title', 'Help & FAQ - Grocly')

@section('content')
<div class="container" style="padding:60px 0;">
    <div style="max-width:860px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:48px;">
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:36px;margin-bottom:12px;">Help & FAQ</h1>
            <p style="color:var(--text-light);font-size:16px;">Find answers to common questions about ordering, delivery, and more.</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <details style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;">How do I place an order?</summary>
                <p style="color:var(--text-light);margin-top:12px;line-height:1.7;">Browse our products, add items to your cart, then proceed to checkout. Choose a collection slot and confirm your order. You'll receive a confirmation with your order number.</p>
            </details>

            <details style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;">Which days do you deliver?</summary>
                <p style="color:var(--text-light);margin-top:12px;line-height:1.7;">Collections are available on select days. Check the available collection slots during checkout for the most up-to-date schedule.</p>
            </details>

            <details style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;">What payment methods are accepted?</summary>
                <p style="color:var(--text-light);margin-top:12px;line-height:1.7;">We currently support Cash on Collection. Card payments will be available soon.</p>
            </details>

            <details style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;">How do I register as a trader?</summary>
                <p style="color:var(--text-light);margin-top:12px;line-height:1.7;">Visit the <a href="{{ route('auth.trader-register') }}" style="color:var(--primary);">Trader Registration</a> page and fill out the application form. An admin will review and approve your account.</p>
            </details>

            <details style="background:white;border:1px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;">How can I reset my password?</summary>
                <p style="color:var(--text-light);margin-top:12px;line-height:1.7;">Go to the <a href="{{ route('password.request') }}" style="color:var(--primary);">Forgot Password</a> page, enter your email, and we'll send you a reset link.</p>
            </details>
        </div>

        <div style="text-align:center;margin-top:48px;padding:40px;background:#F8F9FA;border-radius:16px;">
            <p style="color:var(--text-light);margin-bottom:12px;">Still need help?</p>
            <a href="{{ route('contact') }}" class="btn-primary" style="text-decoration:none;">Contact Us</a>
        </div>
    </div>
</div>
@endsection
