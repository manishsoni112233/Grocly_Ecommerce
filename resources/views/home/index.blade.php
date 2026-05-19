@extends('layouts.app')

@section('title', 'Grocly - Fresh From Local Farmers')

@section('content')
<!-- SEARCH BAR -->
<div class="search-bar" style="padding:20px 0;background:#F9FAFB;border-bottom:1px solid var(--border);">
  <div class="container">
    <div style="display:flex;gap:12px;width:100%;margin:0 auto;flex-wrap:wrap;">
      <input type="text" placeholder="Search for fresh groceries, meat, or bakery..." onkeyup="if(event.key==='Enter')window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(this.value)" style="flex:1;min-width:250px;padding:8px 16px;border:1px solid var(--border);border-radius:12px;font-size:14px;box-shadow:var(--shadow);" id="srch">
      <button onclick="window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(document.getElementById('srch').value)" style="background:var(--primary);color:white;border:none;padding:14px 35px;border-radius:12px;cursor:pointer;font-weight:600;display:flex;align-items:center;gap:8px;font-size:16px;white-space:nowrap;width:auto;flex-shrink:0;">Search</button>
    </div>
  </div>
</div>

<!-- HERO BANNER -->
<div class="hero-banner" style="padding: 60px 40px;">
  <div class="container">
    <div class="hero-content">
      <h1 style="font-family:'Bricolage Grotesque', sans-serif;font-size: clamp(32px, 5vw, 64px);line-height:1.1;margin-bottom:20px;">Support Local Traders,<br>Eat Fresh Daily</h1>
      <p style="font-size: clamp(16px, 2vw, 20px);opacity:0.9;max-width:600px;margin-bottom:40px;">Order the finest local produce from traders in your community. Quality checked and delivered with care.</p>
      <div style="display:flex;gap:16px;flex-wrap:wrap;">
        <a href="{{ route('products.index') }}" class="btn-primary" style="text-decoration:none;padding:16px 32px;background:white;color:var(--primary);font-size:16px;">Browse All Products</a>
        <a href="{{ route('supplier-center') }}" class="btn-secondary" style="text-decoration:none;padding:16px 32px;background:rgba(255,255,255,0.1);color:white;border:1px solid white;border-radius:8px;font-weight:600;font-size:16px;">For Suppliers</a>
      </div>
    </div>
  </div>
</div>

<style>
@media (max-width: 768px) {
    .hero-banner {
        padding: 40px 20px !important;
    }
    .search-container button {
        width: 100% !important;
        justify-content: center;
    }
}
</style>
      <div style="font-size:14px;font-weight:700;letter-spacing:3px;margin-bottom:15px;opacity:0.9;text-transform:uppercase;">DIRECT FROM LOCAL TRADERS</div>
      <h1 style="font-family:'Bricolage Grotesque', sans-serif;font-size:clamp(28px,7vw,54px);font-weight:800;margin-bottom:20px;line-height:1.1;">Fresh From Our Local Market</h1>
      <p style="font-size:18px;margin-bottom:30px;opacity:0.95;line-height:1.6;max-width:800px;">Supporting local traders — get fresh produce collected on Wednesday, Thursday, and Friday delivered directly to your door.</p>
      <div style="display:flex;gap:15px;flex-wrap:wrap;">
        <a href="#shop-section" style="background:white;color:var(--primary);padding:16px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;box-shadow:0 4px 6px rgba(0,0,0,0.1);transition:all 0.3s ease;">Shop Now →</a>
        <a href="{{ route('supplier-center') }}" style="background:rgba(255,255,255,0.1);backdrop-filter:blur(5px);border:2px solid white;color:white;padding:14px 28px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;transition:all 0.3s ease;">Meet Suppliers</a>
        <a href="{{ route('rfq') }}" style="background:#0B5ED7;color:white;padding:16px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;box-shadow:0 4px 6px rgba(0,0,0,0.1);transition:all 0.3s ease;">Get Quotes</a>
      </div>
    </div>
  </div>
</div>

<!-- SHOP BY TRADER -->
<div id="traders-section" class="container" style="padding-bottom:40px;">
  <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:32px;font-weight:800;margin:0 0 10px;">Shop by Trader</h2>
  <p style="color:var(--text-light);font-size:16px;margin:0 0 24px;">Curated selections from local artisans and farmers</p>
  <div style="display:flex;gap:15px;overflow-x:auto;padding-bottom:15px;scrollbar-width: thin;">
    @foreach ($shops as $shop)
      <a href="#shop-{{ $shop->id }}" style="display:flex;flex-direction:column;align-items:center;gap:10px;padding:20px 30px;background:var(--primary-light);border-radius:16px;text-decoration:none;flex-shrink:0;min-width:140px;text-align:center;transition:all 0.3s ease;">
        <span style="font-size:14px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;">{{ $shop->shop_type }}</span>
      </a>
    @endforeach
  </div>
</div>

<!-- POPULAR CATEGORIES -->
<div class="container" style="padding-bottom:40px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:32px;font-weight:800;margin:0;">Popular Categories</h2>
    <a href="{{ route('products.index') }}" style="color:var(--primary);font-size:15px;font-weight:700;text-decoration:none;border-bottom:2px solid var(--primary);">View all categories →</a>
  </div>
  @php
    $catColors = ['#1B5E20','#1A237E','#4A235A','#1B3A3A','#3E2723'];
    $ci = 0;
  @endphp
  <div class="grid-responsive-sm" style="margin-bottom:30px;">
    @foreach ($categories as $cat)
      <a href="{{ route('products.index', ['category' => $cat->category_id]) }}" style="background:linear-gradient(135deg,{{ $catColors[$ci % count($catColors)] }} 0%,{{ $catColors[($ci+1) % count($catColors)] }} 100%);border-radius:18px;padding:30px;color:white;min-height:180px;display:flex;flex-direction:column;justify-content:flex-end;text-decoration:none;transition:all 0.3s ease;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);">
        <h3 style="margin:0 0 6px;font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:20px;font-weight:800;">{{ $cat->category_name }}</h3>
        <p style="font-size:13px;opacity:0.8;font-weight:600;">Explore fresh {{ strtolower($cat->category_name) }}</p>
      </a>
      @php $ci++; @endphp
    @endforeach
  </div>
</div>

<!-- TODAY'S FRESH PICKS -->
<div id="shop-section" class="container" style="padding-bottom:30px;">
  <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:24px;font-weight:700;margin:0 0 6px;">Today's Fresh Picks</h2>
  <p style="color:var(--text-light);font-size:14px;margin:0 0 20px;">Arrived this morning from our partners</p>
  <div class="grid-responsive-sm">
    @foreach ($featuredProducts as $product)
      <div style="background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);border:1px solid var(--border);display:flex;flex-direction:column;">
        <div style="width:100%;aspect-ratio:16/9;overflow:hidden;position:relative;">
          <div style="position:absolute;top:8px;right:8px;z-index:2;">
            <button onclick="event.stopPropagation();toggleWishlist({{ $product->product_id }})" style="background:white;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.15);">
              <span class="material-symbols-outlined" style="font-size:18px;font-variation-settings:'FILL' 0">favorite</span>
            </button>
          </div>
          <img src="{{ $product->image_url ?? 'https://via.placeholder.com/200x120' }}" alt="{{ $product->product_name }}" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div style="padding:12px;display:flex;flex-direction:column;flex:1;">
          <div style="font-size:11px;color:var(--text-light);font-weight:600;margin-bottom:4px;text-transform:uppercase;">{{ $product->shop->shop_type ?? 'Shop' }}</div>
          <div style="font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:6px;">{{ $product->product_name }}</div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;margin-top:auto;">
            <div style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:16px;font-weight:700;color:var(--primary);">{{ formatCurrency($product->price) }}</div>
            <div style="font-size:11px;color:var(--text-light);">{{ $product->quantity_per_item > 1 ? $product->quantity_per_item.' items' : 'each' }}</div>
          </div>
          <div style="display:flex;gap:6px;">
            <input type="number" class="qty-input" value="1" min="{{ $product->minimum_order }}" max="{{ min($product->maximum_order, $product->stock_available) }}" style="width:50px;padding:8px;border:1px solid var(--border);border-radius:6px;font-size:12px;text-align:center;">
            <button class="btn-primary btn-sm" onclick="addToCart({{ $product->product_id }},this)" style="flex:1;padding:8px;font-size:12px;background:var(--primary);color:white;border:none;border-radius:6px;cursor:pointer;font-weight:600;">+ Add</button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- ALL TRADERS WITH PRODUCTS -->
@foreach ($shops as $shop)
  @if (isset($productsByShop[$shop->shop_id]) && count($productsByShop[$shop->shop_id]) > 0)
    <div id="shop-{{ $shop->shop_id }}" class="container" style="padding:30px 20px;border-top:2px solid var(--border);">
      <div style="margin-bottom:16px;">
        <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:22px;font-weight:700;margin:0 0 8px;">{{ $shop->shop_name }}</h2>
        <p style="color:var(--text-light);font-size:13px;margin:0 0 6px;">{{ $shop->shop_description }}</p>
      </div>
      <div class="grid-responsive-sm">
        @foreach ($productsByShop[$shop->shop_id] as $product)
          <div style="background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);border:1px solid var(--border);display:flex;flex-direction:column;">
            <div style="position:relative;width:100%;aspect-ratio:16/9;overflow:hidden;">
              <a href="{{ route('products.show', $product->product_id) }}" style="display:block;width:100%;height:100%;">
                <img src="{{ $product->image_url ?? 'https://via.placeholder.com/150x100' }}" alt="{{ $product->product_name }}" style="width:100%;height:100%;object-fit:cover;">
              </a>
              <div style="position:absolute;top:8px;right:8px;z-index:2;">
                <button onclick="event.stopPropagation();toggleWishlist({{ $product->product_id }})" style="background:white;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.15);">
                  <span class="material-symbols-outlined" style="font-size:18px;font-variation-settings:'FILL' 0">favorite</span>
                </button>
              </div>
            </div>
            <div style="padding:10px;display:flex;flex-direction:column;flex:1;">
              <div style="font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:4px;">{{ $product->product_name }}</div>
              <div style="font-size:12px;font-weight:700;color:var(--primary);margin-bottom:8px;margin-top:auto;">{{ formatCurrency($product->price) }}</div>
              <button onclick="addToCart({{ $product->product_id }},this)" style="width:100%;padding:6px;font-size:11px;background:var(--primary);color:white;border:none;border-radius:6px;cursor:pointer;font-weight:600;">+ Cart</button>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
@endforeach

<script>
function addToCart(pid, btn) {
  const inp = btn.parentElement.querySelector('.qty-input,input[type=number]');
  const qty = inp ? parseInt(inp.value)||1 : 1;
  fetch('{{ route('cart.add') }}', {
    method:'POST',
    headers:{
      'Content-Type':'application/json',
      'Accept':'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({product_id:pid, quantity:qty})
  }).then(r=>r.json()).then(d=>{
    if(d.success){
      btn.textContent='ADDED';
      btn.style.background='#16A34A';
      btn.style.color='white';
      if (typeof showToast === 'function') {
        showToast(`"${d.product_name || 'Item'}" added to cart!`);
      }
    }
  }).catch(e => console.error('Error:', e));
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
