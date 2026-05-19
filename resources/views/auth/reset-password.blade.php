@extends('layouts.app')

@section('title', 'Reset Password - Grocly')

@section('content')
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;">
    <div style="width:100%;max-width:440px;">
        <div style="text-align:center;margin-bottom:32px;">
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:28px;margin-bottom:8px;">Reset Password</h1>
            <p style="color:var(--text-light);">Choose a new password for your account.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label style="font-size:14px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:8px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;outline:none;">
                @error('email')<span style="color:#EF4444;font-size:13px;margin-top:4px;display:block;">{{ $message }}</span>@enderror
            </div>

            <div>
                <label style="font-size:14px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:8px;">New Password</label>
                <input type="password" name="password" required
                       style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;outline:none;">
                @error('password')<span style="color:#EF4444;font-size:13px;margin-top:4px;display:block;">{{ $message }}</span>@enderror
            </div>

            <div>
                <label style="font-size:14px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:8px;">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       style="width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:12px;font-size:15px;outline:none;">
            </div>

            <button type="submit" class="btn-primary" style="padding:14px;font-size:16px;">Reset Password</button>
        </form>
    </div>
</div>

<style>
    input:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px var(--primary-light) !important; }
</style>
@endsection
