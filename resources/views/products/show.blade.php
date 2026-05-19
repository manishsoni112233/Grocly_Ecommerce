@extends('layouts.app')

@section('title', ($product->product_name ?? 'Product') . ' - Grocly')

@section('content')
<style>
    .product-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        padding: 40px 0;
    }

    .product-image-container {
        position: sticky;
        top: 20px;
        background: #F9FAFB;
        border-radius: 24px;
        overflow: hidden;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-image-container:hover img {
        transform: scale(1.05);
    }

    .meta-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 100px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 12px;
        width: fit-content;
        overflow: hidden;
    }

    .qty-btn {
        padding: 12px 18px;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: #F3F4F6;
    }

    .qty-input {
        width: 50px;
        border: none;
        border-left: 1px solid var(--border);
        border-right: 1px solid var(--border);
        text-align: center;
        font-weight: 600;
        font-size: 16px;
        -moz-appearance: textfield;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .review-card {
        padding: 24px 0;
        border-bottom: 1px solid var(--border);
    }

    .review-card:last-child {
        border-bottom: none;
    }

    .sticky-actions {
        display: flex;
        gap: 16px;
        margin-top: 32px;
        flex-wrap: wrap;
    }

    @media (max-width: 480px) {
        .sticky-actions { flex-direction: column; }
        .sticky-actions .btn-primary { width: 100%; }
    }

    @media (max-width: 992px) {
        .product-details-grid { grid-template-columns: 1fr; gap: 32px; }
        .product-image-container { position: static; }
    }

    @media (max-width: 768px) {
        .product-details-grid { padding: 20px 0; gap: 24px; }
    }
</style>

<div class="container">
    <div style="padding: 20px 0;">
        <a href="{{ route('products.index') }}" style="text-decoration: none; color: var(--text-light); font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to Shop
        </a>
    </div>

    <div class="product-details-grid">
        <!-- LEFT: IMAGE -->
        <div class="product-image-container">
            <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=800&q=80' }}" alt="{{ $product->product_name }}">
        </div>

        <!-- RIGHT: DETAILS -->
        <div>
            <div class="meta-badge">
                {{ $product->category->category_name ?? 'Fresh Produce' }}
            </div>

            <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: clamp(28px, 5vw, 48px); line-height: 1.1; margin-bottom: 12px;">
                {{ $product->product_name }}
            </h1>



            <div style="margin-bottom: 32px;">
                <span style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: clamp(24px, 4vw, 36px); font-weight: 700; color: var(--primary);">£{{ number_format($product->price, 2) }}</span>
                @if($product->quantity_per_item > 1)
                    <span style="color: var(--text-light); font-size: 16px; margin-left: 8px;">/ {{ $product->quantity_per_item }} units</span>
                @else
                    <span style="color: var(--text-light); font-size: 16px; margin-left: 8px;">/ unit</span>
                @endif
            </div>

            <p style="font-size: 18px; color: var(--text-light); line-height: 1.6; margin-bottom: 32px;">
                {{ $product->product_description ?? 'Sourced directly from our partner farms, ensuring the highest quality and freshness for your kitchen.' }}
            </p>

            @if($product->allergens && $product->allergens !== 'None')
                <div style="background: #FFFBEB; border-left: 4px solid #FBBF24; padding: 16px; border-radius: 8px; margin-bottom: 32px;">
                    <strong style="color: #92400E; display: block; margin-bottom: 4px;">Allergen Information</strong>
                    <span style="color: #B45309; font-size: 14px;">{{ $product->allergens }}</span>
                </div>
            @endif

            <div class="sticky-actions">
                @if($product->stock_available > 0 && $product->is_available)
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn" onclick="adjustQty(-1)">−</button>
                        <input type="number" id="qty" value="1" min="1" max="{{ $product->maximum_order }}" class="qty-input">
                        <button type="button" class="qty-btn" onclick="adjustQty(1)">+</button>
                    </div>
                    
                    <button onclick="addToCart({{ $product->product_id }})" class="btn-primary" style="flex: 1; height: 52px; font-size: 16px;">
                        Add to Cart
                    </button>
                    
                    <button onclick="toggleWishlist({{ $product->product_id }})" style="background: white; border: 1px solid var(--border); width: 52px; height: 52px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #EF4444;"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78v0z"/></svg>
                    </button>
                @else
                    <div style="flex: 1; background: #F3F4F6; color: #9CA3AF; padding: 16px; border-radius: 12px; text-align: center; font-weight: 600;">
                        Currently Out of Stock
                    </div>
                @endif
            </div>

            <!-- PRODUCT FEATURES -->
            <div style="margin-top: 48px; display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 24px;">
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="background: #F0FDF4; color: #16A34A; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"></div>
                    <div>
                        <h4 style="font-size: 14px; margin-bottom: 2px; font-weight: 700;">Organic</h4>
                        <p style="font-size: 12px; color: var(--text-light);">Directly from farm</p>
                    </div>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="background: #F0F9FF; color: #0284C7; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"></div>
                    <div>
                        <h4 style="font-size: 14px; margin-bottom: 2px; font-weight: 700;">Fastest Collection</h4>
                        <p style="font-size: 12px; color: var(--text-light);">Collect in-store</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TRADER INFO -->
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 24px; padding: 40px; margin: 40px 0; display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
            <div style="width: 72px; height: 72px; background: rgba(255,255,255,0.1); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 36px; flex-shrink: 0;">
                🏪
            </div>
            <div>
                <div style="font-size: 12px; color: rgba(255,255,255,0.5); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Sold by</div>
                <h3 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 22px; color: white; margin: 0 0 4px;">{{ $product->shop->shop_name ?? 'Local Trader' }}</h3>
                <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                    <span style="font-size: 13px; color: rgba(255,255,255,0.6);">{{ $product->shop->shop_type ?? 'Local Shop' }}</span>
                    @if($product->shop->shop_address)
                        <span style="font-size: 13px; color: rgba(255,255,255,0.4);">📍 {{ $product->shop->shop_address }}</span>
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('shops.show', $product->shop_id) }}" style="background: white; color: #0f172a; padding: 14px 32px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 15px; transition: all 0.2s; white-space: nowrap;">
            Visit Store →
        </a>
    </div>

    <!-- REVIEWS SECTION -->
    <div style="border-top: 1px solid var(--border); padding: 80px 0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
            <div>
                <h2 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 32px; margin-bottom: 8px;">Customer Feedback</h2>
                <p style="color: var(--text-light);">What people are saying about this product</p>
            </div>
            @auth
            <button onclick="document.getElementById('review-form').scrollIntoView({behavior: 'smooth'})" style="background: none; border: 1px solid var(--primary); color: var(--primary); padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                Write a Review
            </button>
            @endauth
        </div>

        <!-- PRODUCT REVIEW FORM -->
        @auth
        <div id="review-form" style="background: #F9FAFB; border-radius: 16px; padding: 32px; margin-bottom: 40px; max-width: 800px;">
            <h3 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 20px; margin-bottom: 16px;">Write a Review</h3>
            <form method="post" action="{{ route('reviews.store') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->product_id }}">

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; display: block; margin-bottom: 6px; font-weight: 600;">Rating</label>
                    <div style="display:flex;gap:4px;direction:ltr;" id="star-rating">
                        <input type="hidden" name="rating" id="rating-value" value="5">
                        <span class="star" data-value="1" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
                        <span class="star" data-value="2" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
                        <span class="star" data-value="3" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
                        <span class="star" data-value="4" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
                        <span class="star" data-value="5" style="font-size:28px;cursor:pointer;color:#f59e0b;transition:color 0.2s;">★</span>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; display: block; margin-bottom: 6px; font-weight: 600;">Your Review</label>
                    <textarea name="comments" placeholder="Share your experience with this product..." style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; resize: vertical; min-height: 100px;"></textarea>
                </div>

                <button type="submit" class="btn-primary" style="padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Submit Review</button>

                <script>
                document.querySelectorAll('#star-rating .star').forEach(function(s) {
                    s.addEventListener('click', function() {
                        var val = parseInt(this.dataset.value);
                        document.getElementById('rating-value').value = val;
                        document.querySelectorAll('#star-rating .star').forEach(function(e) {
                            e.style.color = parseInt(e.dataset.value) <= val ? '#f59e0b' : '#ddd';
                        });
                    });
                });
                </script>
            </form>
        </div>
        @endauth

        <div class="grid-responsive-sm" style="display: block; max-width: 800px;">
            @forelse($product->reviews as $review)
                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <div style="font-weight: 700;">{{ $review->customer->firstname ?? 'Anonymous' }}</div>
                        <span style="font-size: 12px; color: var(--text-light);">{{ $review->created_at?->diffForHumans() }}</span>
                    </div>
                    <div style="margin-bottom: 8px;">
                        @for($i = 1; $i <= 5; $i++)
                            <span style="font-size:18px;color:{{ $i <= $review->rating ? '#f59e0b' : '#ddd' }};">★</span>
                        @endfor
                    </div>
                    <p style="color: var(--text-dark); opacity: 0.8;">{{ $review->comments }}</p>
                </div>
            @empty
                <div style="text-align: center; padding: 60px; background: #F9FAFB; border-radius: 16px;">
                    <h3>No reviews yet</h3>
                    <p style="color: var(--text-light);">Be the first to share your thoughts!</p>
                </div>
            @endforelse
        </div>
    </div>


</div>

<script>
function adjustQty(v) {
    const input = document.getElementById('qty');
    let newVal = parseInt(input.value) + v;
    if (newVal >= 1 && newVal <= {{ $product->maximum_order }}) {
        input.value = newVal;
    }
}

function addToCart(pid) {
    const qty = parseInt(document.getElementById('qty').value) || 1;
    
    // Simple visual feedback
    const btn = event.target;
    btn.innerText = 'Adding...';
    btn.disabled = true;

    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ product_id: pid, quantity: qty })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            btn.style.background = '#16A34A';
            btn.innerText = 'ADDED';
            btn.disabled = false;
            
            if (typeof showToast === 'function') {
                showToast(`"${d.product_name || 'Item'}" added to cart!`);
            }
        }
    })
    .catch(e => {
        console.error(e);
        btn.innerHTML = 'ADDED';
        btn.style.background = '#16A34A';
        btn.disabled = false;
    });
}

function toggleWishlist(pid) {
    const btn = event.currentTarget;
    const svg = btn.querySelector('svg');
    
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
                svg.setAttribute('fill', '#EF4444');
                if (typeof showToast === 'function') {
                    showToast(`"${d.product_name || 'Item'}" added to wishlist!`);
                }
            } else {
                svg.setAttribute('fill', 'none');
                if (typeof showToast === 'function') {
                    showToast(`"${d.product_name || 'Item'}" removed from wishlist`);
                }
            }
        }
    })
    .catch(e => console.error(e));
}
</script>
@endsection
