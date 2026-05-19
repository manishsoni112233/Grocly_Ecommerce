@extends('layouts.app')

@section('title', 'Manage Products - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h1 style="font-size:24px;">Products</h1>
                <a href="{{ route('trader.products.create') }}" class="btn-primary" style="text-decoration:none;">Add Product</a>
            </div>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background:#FEF2F2;border:1px solid #FECACA;padding:12px;border-radius:10px;margin-bottom:16px;">
                    <ul style="margin:0;padding-left:20px;font-size:13px;color:#991B1B;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($products->isEmpty())
                <div style="color:var(--text-light);">No products yet.</div>
            @else
                <div style="display:grid;gap:12px;">
                    @foreach($products as $product)
                        <div style="border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
                            <div style="display:flex;gap:16px;align-items:center;">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                                @else
                                    <div style="width:48px;height:48px;background:#F3F4F6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-light);font-size:10px;">No IMG</div>
                                @endif
                                <div>
                                    <div style="font-weight:700;">{{ $product->product_name }}</div>
                                    <div style="font-size:12px;color:var(--text-light);">Stock: {{ $product->stock_available }} | Price: {{ formatCurrency($product->price) }}</div>
                                </div>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <a href="{{ route('trader.products.edit', $product->product_id) }}" class="btn-primary btn-sm" style="text-decoration:none;">Edit</a>
                                <form method="POST" action="{{ route('trader.products.destroy', $product->product_id) }}" onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-primary btn-sm" style="background:#EF4444;">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
