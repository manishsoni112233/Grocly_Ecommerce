@extends('layouts.app')

@section('title', 'Add Product - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:24px;margin-bottom:16px;">Add Product</h1>

            @if($errors->any())
                <div style="background:#FEF2F2;border:1px solid #FECACA;padding:12px;border-radius:10px;margin-bottom:16px;">
                    <ul style="margin:0;padding-left:20px;font-size:13px;color:#991B1B;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('trader.products.store') }}" enctype="multipart/form-data" style="display:grid;gap:16px;">
                @csrf

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Product Name</label>
                    <input type="text" name="product_name" required value="{{ old('product_name') }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Category</label>
                    <select name="category_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ old('category_id') == $cat->category_id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-grid-3" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Price</label>
                        <input type="number" step="0.01" name="price" required value="{{ old('price') }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Qty per item</label>
                        <input type="number" name="quantity_per_item" required value="{{ old('quantity_per_item', 1) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Stock</label>
                        <input type="number" name="stock_available" required value="{{ old('stock_available', 0) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                </div>

                <div class="form-grid-2" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Minimum Order</label>
                        <input type="number" name="minimum_order" required value="{{ old('minimum_order', 1) }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Maximum Order</label>
                        <input type="number" name="maximum_order" value="{{ old('maximum_order') }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Description</label>
                    <textarea name="product_description" rows="3" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">{{ old('product_description') }}</textarea>
                </div>

                <div class="form-grid-2" style="gap:12px;">
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Allergens</label>
                        <input type="text" name="allergens" value="{{ old('allergens') }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:var(--text-light);">Image</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <div style="font-size:11px;color:var(--text-light);margin-top:4px;">JPEG, PNG, WebP up to 2MB</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" name="is_available" value="1" checked>
                    <label style="font-size:12px;color:var(--text-light);">Available for sale</label>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn-primary">Save Product</button>
                    <a href="{{ route('trader.products.index') }}" class="btn-primary" style="background:#6B7280;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
