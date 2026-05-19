@extends('layouts.app')

@section('title', 'Forgot Password - Grocly')

@section('content')
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;">
    <div style="width:100%;max-width:440px;">
        <div style="text-align:center;margin-bottom:32px;">
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:28px;margin-bottom:8px;">Forgot Password</h1>
            <p style="color:var(--text-light);">Enter your email and we'll send you a reset link.</p>
        </div>

        @if(session('status'))
            <div style="background:#ECFDF5;border:1px solid #BBF7D0;color:#065F46;padding:14px;border-radius:12px;margin-bottom:20px;font-size:14px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf

            <div>
                <label style="font-size:14px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:8px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;outline:none;transition:border-color 0.2s;">
                @error('email')<span style="color:#EF4444;font-size:13px;margin-top:4px;display:block;">{{ $message }}</span>@enderror
            </div>

            <button type="submit" class="btn-primary" style="padding:14px;font-size:16px;">Send Reset Link</button>
        </form>

        <div style="text-align:center;margin-top:24px;">
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600;text-decoration:none;font-size:14px;">← Back to Login</a>
        </div>
    </div>
</div>

<style>
    input:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px var(--primary-light) !important; }
</style>
@endsection
