@extends('layouts.app')

@section('title', 'Edit Shop - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $activeShop])

        <div>
            <h1 style="font-size:24px;margin-bottom:6px;">Edit Shop</h1>
            <p style="color:var(--text-light);font-size:13px;margin-bottom:24px;">
                Update the details for "{{ $shop->shop_name }}".
            </p>

            @if($errors->any())
                <div style="background:#FEF2F2;border:1px solid #FECACA;padding:12px;border-radius:10px;margin-bottom:16px;color:#DC2626;font-size:13px;">
                    {{ $errors->first() ?? 'Please correct the errors below.' }}
                </div>
            @endif

            <form method="POST" action="{{ route('trader.shops.update', $shop) }}" style="max-width:600px;">
                @csrf
                @method('PATCH')

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Shop Name <span style="color:#DC2626;">*</span></label>
                    <input type="text" name="shop_name" value="{{ old('shop_name', $shop->shop_name) }}" required maxlength="150" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;">
                    @error('shop_name') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Shop Type</label>
                    <input type="text" name="shop_type" value="{{ old('shop_type', $shop->shop_type) }}" maxlength="100" placeholder="e.g. Groceries, Bakery, Seafood" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;">
                    @error('shop_type') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Description</label>
                    <textarea name="shop_description" maxlength="1000" rows="3" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;resize:vertical;">{{ old('shop_description', $shop->shop_description) }}</textarea>
                    @error('shop_description') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Address</label>
                    <input type="text" name="shop_address" value="{{ old('shop_address', $shop->shop_address) }}" maxlength="255" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;">
                    @error('shop_address') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Phone</label>
                    <input type="text" name="shop_phone" value="{{ old('shop_phone', $shop->shop_phone_number) }}" maxlength="20" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;">
                    @error('shop_phone') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;font-size:13px;margin-bottom:4px;">Email</label>
                    <input type="email" name="shop_email" value="{{ old('shop_email', $shop->shop_email) }}" maxlength="255" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;">
                    @error('shop_email') <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" style="background:var(--primary);color:white;border:none;padding:12px 24px;border-radius:8px;font-weight:600;cursor:pointer;font-size:14px;">Update Shop</button>
                    <a href="{{ route('trader.shops.index') }}" style="padding:12px 24px;border-radius:8px;font-weight:600;font-size:14px;color:var(--text-dark);text-decoration:none;border:1px solid var(--border);">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
