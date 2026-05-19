@extends('layouts.app')

@section('title', 'Trader Join - Grocly')

@section('content')
<div style="background: #f8fafc;">
    <div class="responsive-stack" style="max-width: 1200px; margin: 2rem auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);">
        
        <!-- Left Column: Branding / Info -->
        <div style="background: linear-gradient(135deg, var(--primary) 0%, #0f1c32 100%); padding: 3rem; color: white; display: flex; flex-direction: column; justify-content: center; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 2;">
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; line-height: 1.2;">Grow your business with Grocly</h1>
                <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 2rem;">Reach thousands of local customers, manage your inventory easily, and increase your sales today.</p>
                
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 8px;"></div>
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem;">Easy Setup</div>
                            <div style="opacity: 0.8; font-size: 0.9rem;">Register in minutes and list your products instantly.</div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 8px;"></div>
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem;">Sales Analytics</div>
                            <div style="opacity: 0.8; font-size: 0.9rem;">Track your performance with our powerful dashboard.</div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 8px;"></div>
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem;">Flexible Logistics</div>
                            <div style="opacity: 0.8; font-size: 0.9rem;">Choose between our delivery fleet or your own.</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Abstract background shape -->
            <div style="position: absolute; bottom: -50px; right: -50px; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        </div>

        <!-- Right Column: Form -->
        <div style="padding: 3rem; overflow-y: auto; max-height: 85vh;">
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b;">Trader Application</h2>
                <p style="color: #64748b;">Complete the form below. An admin will review and approve your account before you can log in.</p>
            </div>

            @if(session('status'))
                <div style="background: #ecfdf5; border: 1px solid #b794f4; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <ul style="margin:0;padding-left:1.25rem;">
                        @foreach($errors->all() as $error)
                            <li style="font-size:0.875rem;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.trader-register') }}" class="trader-form" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                @csrf

                <!-- Section: Personal Info -->
                <div style="grid-column: span 2; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem; margin-top: 0.5rem;">
                    <h3 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600;">Account Contact</h3>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">First Name</label>
                    <input type="text" name="firstname" value="{{ old('firstname') }}" placeholder="John" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Last Name</label>
                    <input type="text" name="lastname" value="{{ old('lastname') }}" placeholder="Doe" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 1;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 1;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <!-- Section: Shop Info -->
                <div style="grid-column: span 2; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem; margin-top: 1rem;">
                    <h3 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600;">Shop Details</h3>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Shop Name</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name') }}" placeholder="The Fresh Market" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 1;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Product Category</label>
                    <select name="shop_category" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary); background: white;">
                        <option value="">Select Category</option>
                        <option value="Groceries">Groceries</option>
                        <option value="Vegetables">Vegetables & Fruits</option>
                        <option value="Meat">Meat & Poultry</option>
                        <option value="Dairy">Dairy Products</option>
                        <option value="Bakery">Bakery & Snacks</option>
                        
                    </select>
                </div>

                

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Shop Address</label>
                    <textarea name="shop_address" rows="2" placeholder="123 Market St, Suite 4B, City, Country" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary); font-family: inherit;">{{ old('shop_address') }}</textarea>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem; grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Shop Description</label>
                    <textarea name="shop_description" rows="3" placeholder="Tell us about your products and expertise..." style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary); font-family: inherit;">{{ old('shop_description') }}</textarea>
                </div>

                <!-- Section: Security -->
                <div style="grid-column: span 2; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem; margin-top: 1rem;">
                    <h3 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 600;">Security</h3>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Password</label>
                    <input type="password" name="password" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #475569;">Confirm Password</label>
                    <input type="password" name="password_confirmation" required style="padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; outline-color: var(--primary);">
                </div>

                <div style="grid-column: span 2; margin-top: 1rem;">
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                        Apply to Join Grocly
                    </button>
                    <p style="text-align: center; color: #94a3b8; font-size: 0.75rem; margin-top: 1rem;">
                        By clicking "Apply", you agree to our Terms of Service and Privacy Policy.
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    input:focus, select:focus, textarea:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px var(--primary-light) !important; }
    @media (max-width: 768px) {
        .trader-form { grid-template-columns: 1fr !important; }
        .trader-form > div[style*="grid-column: span 2"] { grid-column: span 1 !important; }
    }
</style>
@endsection
