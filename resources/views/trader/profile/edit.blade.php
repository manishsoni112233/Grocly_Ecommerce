@extends('layouts.app')

@section('title', 'Trader Profile - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:24px;margin-bottom:16px;">Profile</h1>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('trader.profile.update') }}" enctype="multipart/form-data" style="display:grid;gap:16px;">
                @csrf
                @method('PATCH')

                <div style="display:flex;align-items:center;gap:24px;padding:24px;background:#F9FAFB;border-radius:16px;">
                    <div style="position:relative;flex-shrink:0;">
                        <div style="width:96px;height:96px;border-radius:50%;overflow:hidden;background:#E5E7EB;display:flex;align-items:center;justify-content:center;border:4px solid white;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            <span style="font-size:32px;color:#9CA3AF;">👤</span>
                        </div>
                    </div>
                    <div>
                        <label style="display:inline-block;background:var(--primary);color:white;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;">
                            Change Photo
                            <input type="file" name="image_url" accept="image/jpeg,image/png,image/jpg,image/webp" style="display:none;" onchange="this.closest('label').nextElementSibling.textContent=this.files[0]?.name||'No file chosen'">
                        </label>
                        <span style="font-size:12px;color:var(--text-light);margin-left:12px;">No file chosen</span>
                        <p style="font-size:11px;color:var(--text-light);margin-top:6px;">JPEG, PNG, WebP up to 2MB</p>
                    </div>
                </div>

                <div class="form-grid-2" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">First Name</label>
                        <input type="text" name="firstname" value="{{ old('firstname', $user->firstname) }}" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Last Name</label>
                        <input type="text" name="lastname" value="{{ old('lastname', $user->lastname) }}" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>

                <div style="border-top:1px solid var(--border);padding-top:12px;">
                    <h3 style="font-size:16px;margin-bottom:10px;">Shop Details</h3>
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Shop Name</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name', $shop->shop_name) }}" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>

                <div class="form-grid-2" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Shop Type</label>
                        <input type="text" name="shop_type" value="{{ old('shop_type', $shop->shop_type) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Shop Email</label>
                        <input type="email" name="shop_email" value="{{ old('shop_email', $shop->shop_email) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                </div>

                <div class="form-grid-2" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Shop Phone</label>
                        <input type="text" name="shop_phone" value="{{ old('shop_phone', $shop->shop_phone_number) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Shop Address</label>
                        <input type="text" name="shop_address" value="{{ old('shop_address', $shop->shop_address) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Shop Description</label>
                    <textarea name="shop_description" rows="3" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">{{ old('shop_description', $shop->shop_description) }}</textarea>
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
