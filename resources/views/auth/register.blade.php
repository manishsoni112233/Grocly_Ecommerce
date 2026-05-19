@extends('layouts.app')

@section('title', 'Join Grocly - Create Account')

@section('content')
<div class="auth-page" style="min-height: 100vh; background: #f8fafc; display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div class="responsive-stack" style="width: 100%; max-width: 1000px; background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);">
        
        <!-- Left Side: Visual/Welcome -->
        <div style="background: linear-gradient(135deg, #122744 0%, #0f1c32 100%); padding: 3rem; color: white; display: flex; flex-direction: column; justify-content: space-between; position: relative;">
            <div style="position: relative; z-index: 2;">
                <a href="/" style="text-decoration: none; display: flex; align-items: center; margin-bottom: 3rem;">
                    <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:54px; width:auto;">
                </a>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; line-height: 1.1;">Freshness is just a click away.</h1>
                <p style="font-size: 1.1rem; opacity: 0.9; line-height: 1.6;">Join our community of over 10,000+ happy customers getting fresh groceries delivered daily.</p>
            </div>

            <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(8px); padding: 1.5rem; border-radius: 16px; position: relative; z-index: 2;">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <span style="color: #fbbf24;">★★★★★</span>
                </div>
                <p style="font-style: italic; font-size: 0.9rem; opacity: 0.9;">"Grocly has completely changed how I shop for my family. The quality is always top-notch!"</p>
                <p style="margin-top: 0.75rem; font-weight: 700; font-size: 0.8rem;">— Sarah Jenkins</p>
            </div>

            <!-- Decorative Circles -->
            <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: 10%; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
        </div>

        <!-- Right Side: Form -->
        <div style="padding: 3.5rem;">
            <div style="margin-bottom: 2.5rem;">
                <h2 style="font-size: 1.875rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem;">Create Account</h2>
                <p style="color: #64748b;">Start your fresh journey with us today.</p>
            </div>
            
            <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
                @csrf
                
                <div class="form-grid-2" style="gap: 1rem;">
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="firstname" style="font-size: 0.875rem; font-weight: 600; color: #475569;">First Name</label>
                        <input type="text" id="firstname" name="firstname" value="{{ old('firstname') }}" placeholder="John" required 
                               style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                        @error('firstname')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="lastname" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Last Name</label>
                        <input type="text" id="lastname" name="lastname" value="{{ old('lastname') }}" placeholder="Doe" required 
                               style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                        @error('lastname')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="email" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required 
                           style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                    @error('email')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="password" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required 
                           style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                    @error('password')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="password_confirmation" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required 
                           style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="phone" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="07700 900000"
                           style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                    @error('phone')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                </div>

                <div style="border-top: 1px solid #e2e8f0; padding-top: 1rem;">
                    <p style="font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 1rem;">Delivery Address</p>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem;">
                        <label for="address_line" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Address Line</label>
                        <input type="text" id="address_line" name="address_line" value="{{ old('address_line') }}" placeholder="14 Bradford Road"
                               style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                        @error('address_line')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-grid-2" style="gap: 1rem;">
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <label for="city" style="font-size: 0.875rem; font-weight: 600; color: #475569;">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Cleckheaton"
                                   style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                            @error('city')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <label for="post_code" style="font-size: 0.875rem; font-weight: 600; color: #475569;">Post Code</label>
                            <input type="text" id="post_code" name="post_code" value="{{ old('post_code') }}" placeholder="BD19 3HX"
                                   style="padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;">
                            @error('post_code')<span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <button type="submit" style="margin-top: 1rem; background: #122744; color: white; padding: 1rem; border: none; border-radius: 14px; font-size: 1.1rem; font-weight: 700; cursor: pointer; transition: background 0.2s; box-shadow: 0 4px 6px -1px rgba(18, 39, 68, 0.2);">
                    Create My Account
                </button>
            </form>
            
            <div style="margin-top: 2rem; text-align: center; color: #64748b; font-size: 0.9rem;">
                Already have an account? <a href="{{ route('login') }}" style="color: #122744; font-weight: 700; text-decoration: none;">Log in</a>
            </div>

            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; text-align: center;">
                <p style="font-size: 0.8rem; color: #94a3b8;">Want to sell on Grocly? <a href="{{ route('auth.trader-register') }}" style="color: #1e293b; font-weight: 600; text-decoration: none;">Register as a Trader</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus { border-color: #122744 !important; box-shadow: 0 0 0 4px rgba(18, 39, 68, 0.1) !important; }
    button:hover { background: #0f1c32 !important; transform: translateY(-1px); }
    button:active { transform: translateY(0); }
    @media (max-width: 768px) {
        .auth-page { padding: 1rem; }
    }
</style>
@endsection
