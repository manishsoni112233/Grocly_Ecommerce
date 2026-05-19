@extends('layouts.app')

@section('title', 'Login - Grocly')

@section('content')
<div class="auth-page" style="background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
    <div class="auth-card" style="background: white; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); width: 100%; max-width: 1000px; display: flex; overflow: hidden; min-height: 600px;">
        <!-- Left Side: Image -->
        <div class="auth-image" style="flex: 1; position: relative; display: none;">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" alt="Fresh Produce" style="width: 100%; height: 100%; object-fit: cover; border-radius: 24px; padding: 20px;">
        </div>

        <!-- Right Side: Form -->
        <div style="flex: 1; padding: 60px 40px; display: flex; flex-direction: column; justify-content: center;">
            <div style="text-align: center; margin-bottom: 32px;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 16px;">
                    <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:54px; width:auto;">
                </div>
                <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 32px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Welcome Back</h1>
                <p style="color: #64748b; font-size: 15px;">Sign in to continue your fresh shopping journey.</p>
            </div>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;color:#065F46;padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:14px;font-weight:500;text-align:center;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <!-- Role Selector Toggle -->
                <div style="background: #f1f5f9; padding: 4px; border-radius: 12px; display: flex; margin-bottom: 32px;">
                    <label class="toggle-label" style="flex: 1; position: relative; cursor: pointer;">
                        <input type="radio" name="login_role" value="customer" checked style="display: none;" onchange="updateToggle('customer')">
                        <div id="btn-customer" class="toggle-btn active" style="padding: 10px; text-align: center; border-radius: 10px; font-weight: 600; font-size: 14px; transition: all 0.2s; background: white; color: var(--primary); box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            Customer
                        </div>
                    </label>
                    <label class="toggle-label" style="flex: 1; position: relative; cursor: pointer;">
                        <input type="radio" name="login_role" value="trader" style="display: none;" onchange="updateToggle('trader')">
                        <div id="btn-trader" class="toggle-btn" style="padding: 10px; text-align: center; border-radius: 10px; font-weight: 600; font-size: 14px; transition: all 0.2s; color: #64748b;">
                            Trader
                        </div>
                    </label>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px;">Email Address</label>
                    <div style="position: relative;">
                        <input type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required style="width: 100%; padding: 12px 12px 12px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; transition: border-color 0.2s;">
                    </div>
                    @error('email')<span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                </div>

                <div style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-size: 13px; font-weight: 600; color: #334155;">Password</label>
                        <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 600; color: var(--primary); text-decoration: none;">Forgot?</a>
                    </div>
                    <div style="position: relative;">
                        <input type="password" name="password" placeholder="••••••••" required style="width: 100%; padding: 12px 12px 12px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; transition: border-color 0.2s;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: var(--primary); color: white; padding: 14px; border: none; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: background 0.2s; margin-bottom: 24px;">
                    Sign In →
                </button>
            </form>

            <div style="position: relative; text-align: center; margin-bottom: 24px;">
                <hr style="border: none; border-top: 1px solid #e2e8f0;">
                <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 0 12px; color: #94a3b8; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">OR</span>
            </div>

            <div style="text-align: center; display: flex; flex-direction: column; gap: 12px;">
                <p style="font-size: 14px; color: #64748b;">New to Grocly? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">Create account</a></p>
                <p style="font-size: 14px; color: #64748b;">Want to sell? <a href="{{ route('auth.trader-register') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Register as a Trader →</a></p>
                <p style="font-size: 14px; color: #64748b;">Admin? <a href="{{ \App\Services\ApexService::getUrl('login') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Admin Login →</a></p>
            </div>
        </div>
    </div>
</div>

<script>
function updateToggle(role) {
    const custBtn = document.getElementById('btn-customer');
    const tradBtn = document.getElementById('btn-trader');
    
    if (role === 'customer') {
        custBtn.style.background = 'white';
        custBtn.style.color = 'var(--primary)';
        custBtn.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        custBtn.classList.add('active');
        tradBtn.style.background = 'transparent';
        tradBtn.style.color = '#64748b';
        tradBtn.style.boxShadow = 'none';
        tradBtn.classList.remove('active');
    } else {
        tradBtn.style.background = 'white';
        tradBtn.style.color = 'var(--primary)';
        tradBtn.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        tradBtn.classList.add('active');
        custBtn.style.background = 'transparent';
        custBtn.style.color = '#64748b';
        custBtn.style.boxShadow = 'none';
        custBtn.classList.remove('active');
    }
}
</script>

<style>
@media (max-width: 768px) {
    .auth-card {
        flex-direction: column;
        min-height: auto;
    }
    .auth-image {
        display: none !important;
    }
    .auth-page {
        padding: 12px;
    }
}
input:focus {
    border-color: var(--primary) !important;
}
.toggle-label:hover .toggle-btn:not(.active) {
    background: #e2e8f0;
    color: var(--primary) !important;
}
.toggle-label .toggle-btn {
    transition: all 0.2s ease;
}
</style>
@endsection
