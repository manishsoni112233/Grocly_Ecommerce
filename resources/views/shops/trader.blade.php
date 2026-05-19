@extends('layouts.app')

@section('title', $user->firstname . ' - Grocly')

@section('content')
<div style="background:linear-gradient(135deg,#122744,#1a3a5c);padding:40px 0;margin-bottom:30px;">
    <div class="container">
        <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:14px;margin-bottom:16px;display:inline-block;">&larr; Back to Home</a>
        <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:28px;color:white;margin:0 0 8px;">{{ $user->firstname }} {{ $user->lastname }}</h1>
        <p style="color:rgba(255,255,255,0.7);margin:0 0 16px;font-size:14px;">
            @foreach($shops as $i => $shop)
                <span style="display:inline-block;background:rgba(255,255,255,0.15);padding:4px 12px;border-radius:20px;margin:2px 4px;font-size:13px;">
                    🏪 {{ $shop->shop_name }}
                </span>
            @endforeach
        </p>
        <p style="color:rgba(255,255,255,0.6);font-size:13px;margin:0;">
            {{ $products->total() }} product{{ $products->total() !== 1 ? 's' : '' }} across {{ $shops->count() }} shop{{ $shops->count() !== 1 ? 's' : '' }}
        </p>
    </div>
</div>

<div class="container" style="padding-bottom:60px;">
    @if($products->isEmpty())
        <div style="text-align:center;padding:60px 20px;">
            <span style="font-size:48px;">📦</span>
            <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:24px;margin:16px 0 8px;">No products yet</h2>
            <p style="color:var(--text-light);">This trader hasn't listed any products yet.</p>
        </div>
    @else
        <div class="grid-responsive-sm">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->product_id) }}" class="product-card" style="position:relative;text-decoration:none;color:inherit;">
                    <div style="position:absolute;top:10px;right:10px;z-index:2;">
                        <button onclick="event.preventDefault();event.stopPropagation();toggleWishlist({{ $product->product_id }})" style="background:white;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.15);">
                            <span class="material-symbols-outlined" style="font-size:20px;font-variation-settings:'FILL' 0">favorite</span>
                        </button>
                    </div>
                    <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=400&q=80' }}" class="product-image" alt="{{ $product->product_name }}" style="width:100%;height:200px;object-fit:cover;background:#F9FAFB;">
                    <div style="padding:20px;flex:1;display:flex;flex-direction:column;">
                        <div style="color:var(--text-light);font-size:12px;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.05em;">
                            {{ $product->category->category_name ?? 'Local' }} 
                            <span style="color:var(--primary);font-weight:600;">{{ $product->shop->shop_name ?? 'Shop' }}</span>
                        </div>
                        <h3 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;margin-bottom:12px;flex:1;">
                            {{ $product->product_name }}
                        </h3>
                        <div style="display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <span style="font-size:20px;font-weight:700;color:var(--primary);">£{{ number_format($product->price, 2) }}</span>
                                <span style="font-size:13px;color:var(--text-light);">/ unit</span>
                            </div>
                            <button onclick="event.preventDefault(); addToCart({{ $product->product_id }}, this)" style="background:var(--primary-light);color:var(--primary);border:none;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="margin-top:30px;">
            {{ $products->links() }}
        </div>
    @endif
</div>

<script>
function addToCart(pid, btn) {
    btn.innerHTML = '...';
    btn.disabled = true;
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({product_id:pid, quantity:1})
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            btn.style.background = '#16A34A';
            btn.style.color = 'white';
            btn.textContent = 'ADDED';
            if (typeof showToast === 'function') showToast('"'+d.product_name+'" added to cart!');
        }
        btn.disabled = false;
    })
    .catch(e => { btn.innerHTML = '+'; btn.disabled = false; });
}

function toggleWishlist(pid) {
    const btn = event.currentTarget;
    const icon = btn.querySelector('.material-symbols-outlined');
    const isAdding = icon.style.getPropertyValue('font-variation-settings') !== '"FILL" 1';
    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({product_id:pid})
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            if (d.added) {
                icon.style.setProperty('font-variation-settings','"FILL" 1');
                icon.style.color = '#E0245E';
            } else {
                icon.style.setProperty('font-variation-settings','"FILL" 0');
                icon.style.color = '';
            }
        }
    })
    .catch(e => console.error(e));
}
</script>
@endsection
