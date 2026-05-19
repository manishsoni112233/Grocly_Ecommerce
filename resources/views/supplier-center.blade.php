@extends('layouts.app')

@section('title', 'Supplier Center - Grocly')

@section('content')
<div class="container" style="padding:80px 20px;text-align:center;">
    <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:36px;margin-bottom:16px;">Supplier Center</h1>
    <p style="font-size:16px;color:var(--text-light);max-width:600px;margin:0 auto 32px;">Connect with our supplier network to grow your business. We're building tools to help local producers reach more customers.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('auth.trader-register') }}" class="btn-primary" style="text-decoration:none;">Register as a Trader</a>
        <a href="{{ route('contact') }}" style="padding:12px 24px;border:1px solid var(--border);border-radius:8px;color:var(--text-dark);text-decoration:none;font-weight:600;">Contact Us</a>
    </div>
</div>
@endsection
