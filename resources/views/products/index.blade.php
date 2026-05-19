@extends('layouts.app')

@section('title', 'Browse Products - Grocly')

@section('content')
<style>
    .shop-header {
        background: white;
        padding: 40px 0;
        border-bottom: 1px solid var(--border);
    }

    .filter-pills {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 20px 0;
        scrollbar-width: none;
    }

    .filter-pills::-webkit-scrollbar {
        display: none;
    }

    .pill {
        padding: 10px 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 100px;
        text-decoration: none;
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .pill:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .pill.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .product-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
        border-color: var(--primary-light);
    }

    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #F9FAFB;
    }

    @media (max-width: 768px) {
        .shop-header { padding: 20px 0; }
        .product-image { height: 160px; }
    }

    .product-info {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .add-to-cart-btn {
        background: var(--primary-light);
        color: var(--primary);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .add-to-cart-btn:hover {
        background: var(--primary);
        color: white;
    }

    .search-container {
        position: relative;
        max-width: 500px;
        width: 100%;
    }

    .search-input {
        width: 100%;
        padding: 14px 20px 14px 48px;
        border: 1px solid var(--border);
        border-radius: 14px;
        font-size: 15px;
        background: #F9FAFB;
        outline: none;
        transition: all 0.2s;
    }

    .search-input:focus {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }
</style>

<div class="shop-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 24px;">
            <div style="flex: 1; min-width: 250px;">
                <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: clamp(24px, 4vw, 32px); margin-bottom: 8px;">
                    @if(isset($category) && $category) {{ $category->category_name }} @else Fresh Selection @endif
                </h1>
                <p style="color: var(--text-light);">Directly from our trusted local partners</p>
            </div>

        </div>

        <div class="filter-pills">
            <a href="{{ route('products.index') }}" class="pill {{ !request('cat') && !request('shop') ? 'active' : '' }}">All Products</a>
            @foreach($shops ?? [] as $s)
                <a href="{{ route('products.index', ['shop' => $s->shop_id]) }}"
                   class="pill {{ request('shop') == $s->shop_id ? 'active' : '' }}">
                    {{ $s->shop_name }}
                </a>
            @endforeach
            @foreach($categories as $c)
                <a href="{{ route('products.index', ['cat' => $c->category_id]) }}" 
                   class="pill {{ request('cat') == $c->category_id ? 'active' : '' }}">
                    {{ $c->category_name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="container" style="padding: 60px 0;">
    @if($products->isEmpty())
        <div style="text-align: center; padding: 100px 20px;">
            <h2 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 28px; margin-bottom: 12px;">No matches found</h2>
            <p style="color: var(--text-light); margin-bottom: 32px;">We couldn't find any products matching your current selection.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Clear all filters</a>
        </div>
    @else
        <div class="grid-responsive-sm">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->product_id) }}" class="product-card" style="position:relative;">
                    <div style="position:absolute;top:10px;right:10px;z-index:2;">
                        <button onclick="event.preventDefault();event.stopPropagation();toggleWishlist({{ $product->product_id }})" style="background:white;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.15);">
                            <span class="material-symbols-outlined" style="font-size:20px;font-variation-settings:'FILL' 0">favorite</span>
                        </button>
                    </div>
                    <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=400&q=80' }}" class="product-image" alt="{{ $product->product_name }}">
                    <div class="product-info">
                        <div style="color: var(--text-light); font-size: 12px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                            {{ $product->category->category_name ?? 'Local' }} · {{ $product->shop->shop_name ?? 'Shop' }}
                        </div>
                        <h3 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 18px; margin-bottom: 12px; flex: 1;">
                            {{ $product->product_name }}
                        </h3>
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <span style="font-size: 20px; font-weight: 700; color: var(--primary);">£{{ number_format($product->price, 2) }}</span>
                                <span style="font-size: 13px; color: var(--text-light);">/ unit</span>
                            </div>
                            <button onclick="event.preventDefault(); addToCart({{ $product->product_id }}, this)" class="add-to-cart-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

<script>
function addToCart(pid, btn) {
    btn.innerHTML = '...';
    btn.disabled = true;

    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: pid, quantity: 1 })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            btn.style.background = '#16A34A';
            btn.style.color = 'white';
            btn.textContent = 'ADDED';
            
            if (typeof showToast === 'function') {
                showToast(`"${d.product_name || 'Item'}" added to cart!`);
            }
        }
        btn.disabled = false;
    })
    .catch(e => {
        console.error(e);
        btn.textContent = '+';
        btn.disabled = false;
    });
}

function toggleWishlist(pid) {
    const btn = event.currentTarget;
    const icon = btn.querySelector('.material-symbols-outlined');
    const isAdding = icon.style.getPropertyValue('font-variation-settings') !== '"FILL" 1';

    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: pid })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            if (d.added) {
                icon.style.setProperty('font-variation-settings', '"FILL" 1');
                icon.style.color = '#E0245E';
                if (typeof showToast === 'function') {
                    showToast(`"${d.product_name || 'Item'}" added to wishlist!`);
                }
            } else {
                icon.style.setProperty('font-variation-settings', '"FILL" 0');
                icon.style.color = '';
                if (typeof showToast === 'function') {
                    showToast(`"${d.product_name || 'Item'}" removed from wishlist`);
                }
            }
            const navIcon = document.querySelector('.nav-wishlist-icon');
            if (navIcon) {
                navIcon.style.setProperty('font-variation-settings', '"FILL" 1');
                navIcon.style.transform = 'scale(1.3)';
                setTimeout(() => { navIcon.style.transform = ''; }, 300);
            }
        }
    })
    .catch(e => console.error(e));
}
</script>
@endsection
