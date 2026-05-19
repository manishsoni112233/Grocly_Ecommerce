{{-- Admin login page -- different from customer/trader login --}}
@extends('layouts.app')

@section('title', 'Admin Login - Grocly')

@section('content')
<div style="background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); width: 100%; max-width: 420px; padding: 48px 36px;">
        <div style="text-align: center; margin-bottom: 32px;">
            <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 28px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Admin Login</h1>
            <p style="color: #64748b; font-size: 14px;">Authorized personnel only</p>
        </div>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px;">Email Address</label>
                <div style="position: relative;">
                    <input type="email" name="email" placeholder="admin@grocly.com" value="{{ old('email') }}" required style="width: 100%; padding: 12px 12px 12px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; transition: border-color 0.2s;">
                </div>
                @error('email')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
            </div>

            <div style="margin-bottom: 28px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px;">Password</label>
                <div style="position: relative;">
                    <input type="password" name="password" placeholder="••••••••" required style="width: 100%; padding: 12px 12px 12px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; transition: border-color 0.2s;">
                </div>
            </div>

            <button type="submit" style="width: 100%; background: #0f172a; color: white; padding: 14px; border: none; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: background 0.2s; margin-bottom: 20px;">
                Sign In →
            </button>
        </form>

        <div style="text-align: center;">
            <p style="font-size: 13px; color: #94a3b8;">
                <a href="{{ route('login') }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">← Back to customer login</a>
            </p>
        </div>
    </div>
</div>

<style>
    input:focus {
        border-color: #0f172a !important;
    }
</style>
@endsection
