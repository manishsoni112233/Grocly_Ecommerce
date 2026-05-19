<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Grocly | Freshness Delivered to Your Door</title>
<link rel="icon" type="image/png" href="{{ asset('images/Logo-copy.png') }}">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
  :root {
    --primary: #122744;
    --primary-dark: #0f1c32;
    --primary-light: #eff6ff;
    --accent: #059669;
    --accent2: #2563eb;
    --nav-bg: #122744;
    --topbar-bg: #0f172a;
  }
  html, body { width: 100%; overflow-x: hidden; }
  body { font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f1f3f6; }

  .max-w-7xl {
    max-width: 100% !important;
    width: 100% !important;
  }
  .font-headline { font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
  .font-banner { font-family: 'Bricolage Grotesque', sans-serif; }
  .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; vertical-align: middle; }

  .topbar { background: var(--topbar-bg); color: #fff; font-size: 12px; }
  .main-nav { background: var(--nav-bg); }

  .search-wrap { display: flex; border-radius: 9999px; flex: 1; max-width: none; background: white; padding: 2px 2px 2px 16px; margin: 0 16px; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 2px solid transparent; }
  .search-wrap:focus-within { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(18, 39, 68, 0.2); }
  .search-category { display: none; }
  .search-input { flex: 1; border: none; outline: none; font-size: 14px; padding: 0; height: 36px; background: transparent; color: #1e293b; }
  .search-input::placeholder { color: #94a3b8; font-weight: 500; }
  .search-btn { background: var(--primary); border: none; color: white; padding: 0 20px; cursor: pointer; display: flex; align-items: center; border-radius: 9999px; transition: all 0.2s; }
  .search-btn:hover { background: var(--primary-dark); transform: scale(1.02); box-shadow: 0 4px 12px rgba(18, 39, 68, 0.3); }

  .slider-track { display: flex; transition: transform 0.5s cubic-bezier(.4,0,.2,1); }
  .slide { min-width: 100%; position: relative; }
  .slider-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.35); color: #fff; border: none; border-radius: 50%; width: 38px; height: 38px; cursor: pointer; font-size: 20px; z-index: 10; display: flex; align-items: center; justify-content: center; transition: background .2s; }
  .slider-btn:hover { background: rgba(0,0,0,0.6); }
  .dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; transition: background .2s, transform .2s; }
  .dot.active { background: #fff; transform: scale(1.3); }

  .cat-pill { display: flex; flex-direction: column; align-items: center; gap: 6px; cursor: pointer; }
  .cat-pill:hover .cat-icon-wrap { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
  .cat-icon-wrap { width: 64px; height: 64px; border-radius: 50%; background: #fff; border: 2px solid #e5e7eb; display: flex; align-items: center; justify-content: center; font-size: 28px; transition: all .2s; }

  .flash-tag { background: var(--accent2); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 3px; display: inline-block; }
  .badge-new { background: #059669; color: #fff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 3px; }
  .badge-hot { background: var(--accent2); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 3px; }

  .product-card { background: #fff; border-radius: 8px; overflow: hidden; transition: box-shadow .2s, transform .15s; cursor: pointer; }
  .product-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.13); transform: translateY(-3px); }
  .wishlist-btn { position: absolute; top: 8px; right: 8px; background: #fff; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.15); opacity: 0; transition: opacity .2s; cursor: pointer; }
  .product-card:hover .wishlist-btn { opacity: 1; }
  .add-to-cart { background: var(--primary); color: #fff; border: none; border-radius: 4px; padding: 8px 0; width: 100%; font-weight: 600; font-size: 13px; cursor: pointer; transition: background .2s; }
  .add-to-cart:hover { background: var(--primary-dark); }
  .old-price { text-decoration: line-through; color: #9ca3af; font-size: 12px; }
  .discount-badge { background: #dbeafe; color: #1e3a8a; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 3px; }

  .countdown-box { background: #1a1a1a; color: #fff; border-radius: 4px; padding: 4px 10px; font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 20px; font-weight: 900; min-width: 48px; text-align: center; }
  .countdown-label { font-size: 10px; color: #6b7280; margin-top: 2px; text-align: center; }

  @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
  .marquee-inner { display: flex; animation: marquee 22s linear infinite; width: max-content; }

  .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .section-title { font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 20px; font-weight: 800; color: #111; display: flex; align-items: center; gap: 8px; }
  .view-all-link { color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 2px; }
  .view-all-link:hover { text-decoration: underline; }

  .collection-strip { background: linear-gradient(90deg, #059669 0%, #047857 100%); }

  .promo-card { border-radius: 8px; overflow: hidden; position: relative; cursor: pointer; }
  .promo-card img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s; }
  .promo-card:hover img { transform: scale(1.04); }

  footer { background: #232f3e; color: #fff; }
  .footer-link { color: #d1d5db; font-size: 13px; display: block; padding: 3px 0; transition: color .15s; }
  .footer-link:hover { color: #93c5fd; }

  .mob-nav { display: none; }
  @media (max-width: 768px) {
    .mob-nav { display: flex; position: fixed; bottom: 0; left: 0; right: 0; background: #fff; box-shadow: 0 -2px 12px rgba(0,0,0,0.1); z-index: 100; }
    .mob-nav-item { flex: 1; display: flex; flex-direction: column; align-items: center; padding: 8px 4px 10px; font-size: 10px; color: #6b7280; cursor: pointer; }
    .mob-nav-item.active, .mob-nav-item:hover { color: var(--primary); }
    body { padding-bottom: 60px; }
    .topbar-links { display: none; }
    .desktop-nav-links { display: none; }
  }

  @keyframes shimmer { 0% { background-position: -800px 0; } 100% { background-position: 800px 0; } }
  .shimmer { background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 800px 100%; animation: shimmer 1.5s infinite; }

  .scroll-x { overflow-x: auto; scrollbar-width: none; }
  .scroll-x::-webkit-scrollbar { display: none; }

  .tab-btn { padding: 6px 18px; border-radius: 20px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1.5px solid #e5e7eb; background: #fff; color: #6b7280; transition: all .2s; }
  .tab-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

  .stars { color: #3b82f6; font-size: 12px; }

  @media (max-width: 1100px) {
    .main-nav > div {
      flex-wrap: wrap;
      row-gap: 10px;
    }
    .search-wrap {
      order: 3;
      width: 100%;
      max-width: none !important;
    }
  }

  @media (max-width: 1024px) {
    main > .flex {
      flex-direction: column;
    }
  }

  @media (max-width: 640px) {
    .topbar {
      padding-left: 10px !important;
      padding-right: 10px !important;
    }
    .main-nav > div,
    .desktop-nav-links > div,
    main {
      padding-left: 10px !important;
      padding-right: 10px !important;
    }
    .section-title {
      font-size: 18px;
    }
  }
</style>
</head>
<body>

<!-- TOP ANNOUNCEMENT BAR -->
<div class="topbar py-2 overflow-hidden w-full">
  <div class="marquee-outer">
    <div class="marquee-inner flex gap-12 text-gray-300 text-xs">
      <span>Flash Sale — Up to 40% Off Today!</span>
      <span>Timely collection available</span>
      <span>Trusted by thousands</span>
      <span>Flash Sale — Up to 40% Off Today!</span>
      <span>Timely collection available</span>
      <span>Trusted by thousands</span>
      <span>Flash Sale — Up to 40% Off Today!</span>
      <span>Timely collection available</span>
      <span>Trusted by thousands</span>
    </div>
  </div>
</div>

<!-- MAIN NAVIGATION -->
<nav class="main-nav sticky top-0 z-50 shadow-md">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
    <!-- LOGO -->
    <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
      <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:32px; width:auto; margin-right: 8px;">
    </a>

    <!-- MAIN LINKS -->
    <div class="hidden lg:flex items-center gap-5 mr-2">
      <a href="{{ route('home') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Home</a>
      <a href="{{ route('products.index') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Shop</a>
      <a href="{{ route('supplier-center') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Suppliers</a>
      <a href="{{ route('contact') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Contact Us</a>
      @auth
        @if(strtolower(auth()->user()->urole) === 'trader')
            <a href="{{ route('trader.dashboard') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Trader Dashboard</a>
        @endif
        @if(strtolower(auth()->user()->urole) === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="text-white hover:opacity-80 font-semibold" style="font-size: 15px;">Admin Dashboard</a>
        @endif
      @endauth
    </div>

    <!-- SEARCH BAR -->
    <div class="search-wrap flex-[0.6] max-w-[490px] mx-auto">
      <input class="search-input text-gray-900" placeholder="Search for fresh vegetables, fruits, dairy..." type="text" id="searchInput" onkeyup="if(event.key==='Enter') window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(this.value)"/>
      <button class="search-btn" onclick="window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(document.getElementById('searchInput').value)">
        <span class="material-symbols-outlined">search</span>
      </button>
    </div>

    <!-- RIGHT ICONS -->
    <div class="flex items-center gap-5 ml-auto shrink-0">
      @if (Auth::check())
        <a href="{{ route('profile.show') }}" class="text-white flex items-center gap-1.5 hover:opacity-80 transition-colors hidden md:flex" style="font-size: 15px;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          Profile
        </a>
      @else
        <a href="{{ route('login') }}" class="text-white flex items-center gap-1.5 hover:opacity-80 transition-colors hidden md:flex" style="font-size: 15px;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          Sign In
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
        </a>
      @endif

      @php
        $wishlistHasItems = auth()->check()
          ? \App\Models\Wishlist::where('customer_id', auth()->id())->exists()
          : !empty(session('wishlist', []));
      @endphp
      <a href="{{ route('wishlist.index') }}" class="text-white hover:opacity-80 transition-colors" title="Wishlist">
        <span class="material-symbols-outlined" style="font-size:26px;font-variation-settings:'FILL' {{ $wishlistHasItems ? '1' : '0' }};{{ $wishlistHasItems ? 'color:#E0245E;' : '' }}">favorite</span>
      </a>
      
      <a href="{{ route('cart.index') }}" class="text-white hover:opacity-80 relative transition-colors" title="Shopping Cart">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
      </a>
    </div>
  </div>

</nav>

<!-- MAIN CONTENT -->
<main class="max-w-7xl mx-auto px-3 sm:px-4 py-4">

  <!-- HERO + SIDEBAR LAYOUT -->
  <div class="flex gap-4">

    <!-- LEFT SIDEBAR CATEGORIES (desktop) -->
    <div class="hidden lg:block w-52 shrink-0 bg-white rounded-lg shadow-sm overflow-hidden" style="max-height: 380px;">
      <div class="bg-gray-50 px-4 py-3 border-b font-headline font-bold text-sm text-gray-700">Shop by Category</div>
      <nav class="py-1">
        @foreach ($categories->take(10) as $cat)
          <a href="{{ route('products.index', ['cat' => $cat->category_id]) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 hover:translate-x-1 transition-all group">
              <span class="font-medium">{{ $cat->category_name }}</span>
            <span class="material-symbols-outlined ml-auto text-gray-300 group-hover:text-blue-500" style="font-size:15px;">chevron_right</span>
          </a>
        @endforeach
      </nav>
    </div>

    <!-- HERO BANNER SLIDER -->
    <div class="flex-1 relative overflow-hidden rounded-lg shadow-sm" style="max-height:380px; min-height:220px;">
      <div id="sliderTrack" class="slider-track h-full">
        <!-- SLIDE 1 -->
        <div class="slide h-full" style="min-height:220px;">
          <div class="w-full h-full flex items-center" style="background: #122744; min-height:220px; padding: 32px 48px;">
            <div class="flex-1 text-white">
              <span class="inline-block bg-blue-200 text-blue-900 text-xs font-black px-3 py-1 rounded-full mb-4 uppercase tracking-widest">Fresh Today</span>
              <h2 class="font-banner font-black text-3xl sm:text-5xl leading-tight mb-3">Fresh<br><span class="text-blue-200">Vegetables</span></h2>
              <p class="text-blue-100 text-sm sm:text-base mb-6 max-w-xs">Harvested today. Delivered on time. Pure quality.</p>
              <a href="{{ route('products.index') }}" class="inline-block bg-white text-blue-800 font-bold text-sm px-6 py-3 rounded-full hover:bg-gray-100 transition-colors shadow-lg">Shop Now →</a>
            </div>
            <div class="hidden sm:flex items-center justify-center w-56 h-56 shrink-0">
              <span style="font-size: 120px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.25));"></span>
            </div>
          </div>
        </div>

        <!-- SLIDE 2 -->
        <div class="slide h-full" style="min-height:220px;">
          <div class="w-full h-full flex items-center" style="background: #122744; min-height:220px; padding: 32px 48px;">
            <div class="flex-1 text-white">
              <span class="inline-block bg-white text-blue-700 text-xs font-black px-3 py-1 rounded-full mb-4 uppercase tracking-widest">Flash Sale</span>
              <h2 class="font-banner font-black text-3xl sm:text-5xl leading-tight mb-3">Up to <span class="text-blue-200">40% Off</span><br>This Week!</h2>
              <p class="text-blue-100 text-sm sm:text-base mb-6 max-w-xs">Limited-time deals on seasonal produce. Don't miss out!</p>
              <a href="{{ route('rfq') }}" class="inline-block bg-white text-blue-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-gray-100 transition-colors shadow-lg">Grab the Deal →</a>
            </div>
            <div class="hidden sm:flex items-center justify-center w-56 h-56 shrink-0">
              <span style="font-size: 110px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.25));"></span>
            </div>
          </div>
        </div>

        <!-- SLIDE 3 -->
        <div class="slide h-full" style="min-height:220px;">
          <div class="w-full h-full flex items-center" style="background: #122744; min-height:220px; padding: 32px 48px;">
            <div class="flex-1 text-white">
              <span class="inline-block bg-blue-300 text-blue-900 text-xs font-black px-3 py-1 rounded-full mb-4 uppercase tracking-widest">New Arrivals</span>
              <h2 class="font-banner font-black text-3xl sm:text-5xl leading-tight mb-3">Premium<br><span class="text-blue-200">Dairy & Eggs</span></h2>
              <p class="text-blue-100 text-sm sm:text-base mb-6 max-w-xs">Fresh dairy products and organic eggs delivered fresh daily.</p>
              <a href="{{ route('products.index') }}" class="inline-block bg-white text-blue-800 font-bold text-sm px-6 py-3 rounded-full hover:bg-gray-100 transition-colors shadow-lg">Shop Dairy →</a>
            </div>
            <div class="hidden sm:flex items-center justify-center w-56 h-56 shrink-0">
              <span style="font-size: 110px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.25));"></span>
            </div>
          </div>
        </div>

        <!-- SLIDE 4 -->
        <div class="slide h-full" style="min-height:220px;">
          <div class="w-full h-full flex items-center" style="background: #122744; min-height:220px; padding: 32px 48px;">
            <div class="flex-1 text-white">
              <span class="inline-block bg-purple-200 text-purple-900 text-xs font-black px-3 py-1 rounded-full mb-4 uppercase tracking-widest">Freshly Baked</span>
              <h2 class="font-banner font-black text-3xl sm:text-5xl leading-tight mb-3">Artisan<br><span class="text-purple-200">Bakery</span></h2>
              <p class="text-blue-100 text-sm sm:text-base mb-6 max-w-xs">Fresh bakes crafted by local bakers every morning.</p>
              <a href="{{ route('products.index') }}" class="inline-block bg-white text-purple-800 font-bold text-sm px-6 py-3 rounded-full hover:bg-gray-100 transition-colors shadow-lg">Shop Bakery →</a>
            </div>
            <div class="hidden sm:flex items-center justify-center w-56 h-56 shrink-0">
              <span style="font-size: 110px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.25));"></span>
            </div>
          </div>
        </div>
      </div>

      <!-- SLIDER CONTROLS -->
      <button class="slider-btn" id="prevBtn" style="left:12px;" onclick="changeSlide(-1)">
        <span class="material-symbols-outlined" style="font-size:20px;">chevron_left</span>
      </button>
      <button class="slider-btn" id="nextBtn" style="right:12px;" onclick="changeSlide(1)">
        <span class="material-symbols-outlined" style="font-size:20px;">chevron_right</span>
      </button>

      <!-- DOTS -->
      <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2" id="sliderDots">
        <div class="dot active" onclick="goToSlide(0)"></div>
        <div class="dot" onclick="goToSlide(1)"></div>
        <div class="dot" onclick="goToSlide(2)"></div>
        <div class="dot" onclick="goToSlide(3)"></div>
      </div>
    </div>

    <!-- RIGHT PROMO CARDS (desktop) -->
    <div class="hidden xl:flex flex-col gap-3 w-44 shrink-0">
      <a href="{{ route('rfq') }}" class="promo-card rounded-lg overflow-hidden block" style="height:118px; background: #122744; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <span class="text-xs font-black text-white uppercase tracking-wider">Today's Deal</span>
          <div class="font-banner font-black text-lg text-blue-200 leading-tight mt-1">Up to<br>40% OFF</div>
        </div>
      </a>
      @if (!Auth::check())
        <a href="{{ route('register') }}" class="promo-card rounded-lg overflow-hidden block" style="height:118px; background: #122744; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
          <div>
            <span class="text-xs font-black text-white uppercase tracking-wider">New User</span>
            <div class="font-banner font-black text-base text-blue-200 leading-tight mt-1">Special<br>Welcome<br>Offer</div>
          </div>
        </a>
      @endif
      <a href="{{ route('supplier-center') }}" class="promo-card rounded-lg overflow-hidden block" style="height:118px; background: #122744; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <span class="text-xs font-black text-white uppercase tracking-wider">Suppliers</span>
          <div class="font-banner font-black text-base text-blue-200 leading-tight mt-1">Sell on<br>Grocly</div>
        </div>
      </a>
    </div>
  </div>

  <!-- COLLECTION FEATURES STRIP -->
  <div class="collection-strip mt-4 rounded-lg text-white px-4 py-3" style="background: #122744;">
    <div class="flex flex-wrap justify-around gap-4 text-center">
      <div class="flex items-center gap-2">
        <div class="text-left">
          <div class="font-bold text-sm">Free Collection</div>
          <div class="text-green-200 text-xs">On qualifying orders</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="text-left">
          <div class="font-bold text-sm">Collection</div>
          <div class="text-green-200 text-xs">Available Wed-Fri</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="text-left">
          <div class="font-bold text-sm">100% Fresh</div>
          <div class="text-green-200 text-xs">Quality guaranteed</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="text-left">
          <div class="font-bold text-sm">Easy Returns</div>
          <div class="text-green-200 text-xs">Satisfaction guaranteed</div>
        </div>
      </div>
    </div>
  </div>

  <!-- SHOP BY TRADER -->
  <div class="mt-5 bg-white rounded-lg shadow-sm p-4">
    <div class="section-header mb-3">
      <div class="section-title">Shop by Trader</div>
      <a href="{{ route('products.index') }}" class="view-all-link text-blue-600 hover:underline text-sm font-semibold flex items-center gap-1">View All <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span></a>
    </div>
    <div class="scroll-x">
      <div class="flex gap-6 pb-1" style="min-width:max-content;">
        @foreach ($traders as $trader)
          <a href="{{ route('traders.shops', $trader) }}" class="cat-pill">
            <div class="cat-icon-wrap">
              <span style="font-size:24px;">🏪</span>
            </div>
            <span class="text-xs text-gray-600 font-semibold text-center" style="max-width:70px;">{{ substr($trader->firstname, 0, 14) }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </div>

  <!-- BEST SELLERS -->
  <div class="mt-5 bg-white rounded-lg shadow-sm p-4">
    <div class="section-header mb-4">
      <div class="section-title">Featured Products</div>
      <a href="{{ route('products.index') }}" class="view-all-link text-blue-600 hover:underline text-sm font-semibold flex items-center gap-1">See All <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span></a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
      @forelse ($featuredProducts->take(12) as $product)
        <div class="product-card relative" onclick="window.location.href='{{ route('products.show', $product->product_id) }}'">
          <div class="wishlist-btn" onclick="event.stopPropagation(); toggleWishlist({{ $product->product_id }})">
            <span class="material-symbols-outlined" style="font-size:16px; color:#ef4444;">favorite</span>
          </div>
          <div class="flex items-center justify-center bg-gray-50" style="height:130px;">
            <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=400&q=80' }}" alt="{{ $product->product_name }}" style="height:130px; object-fit:cover; width:100%;"/>
          </div>
            <div class="p-3">
            <div class="text-xs text-gray-700 font-semibold leading-tight mb-1 h-8 line-clamp-2">{{ $product->product_name }}</div>
            <div class="text-xs text-gray-400 mb-1">{{ $product->shop->shop_name ?? '' }}</div>
            <div class="stars mb-1"></div>
            <div class="flex items-center gap-2 mb-2">
              <span class="font-black text-gray-900">{{ formatCurrency($product->price) }}</span>
            </div>
            <button class="add-to-cart flex items-center justify-center gap-1" onclick="event.stopPropagation(); addToCart({{ $product->product_id }}, this)">
              <span class="material-symbols-outlined" style="font-size:14px;">add_shopping_cart</span> Add to Cart
            </button>
          </div>
        </div>
      @empty
        <p class="text-gray-500 col-span-full text-center py-8">No products available</p>
      @endforelse
    </div>
  </div>

  <!-- PROMO BANNERS ROW -->
  <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
    <a href="{{ route('products.index') }}" class="promo-card rounded-lg block" style="height:120px; background: #122744; display:flex; align-items:center; gap:16px; padding:20px 24px;">
      <div class="text-white">
        <div class="font-banner font-black text-lg leading-tight">Fresh Store</div>
        <div class="text-blue-100 text-xs mt-1">Quality guaranteed</div>
        <div class="mt-2 text-xs font-bold text-white">Shop Now →</div>
      </div>
    </a>
    <a href="{{ route('rfq') }}" class="promo-card rounded-lg block" style="height:120px; background: #122744; display:flex; align-items:center; gap:16px; padding:20px 24px;">
      <div class="text-white">
        <div class="font-banner font-black text-lg leading-tight">Flash Sale</div>
        <div class="text-blue-100 text-xs mt-1">Limited time offers</div>
        <div class="mt-2 text-xs font-bold text-white">See Deals →</div>
      </div>
    </a>
    @if (!Auth::check())
      <a href="{{ route('register') }}" class="promo-card rounded-lg block" style="height:120px; background: #122744; display:flex; align-items:center; gap:16px; padding:20px 24px;">
        <div class="text-white">
          <div class="font-banner font-black text-lg leading-tight">Sign Up</div>
          <div class="text-blue-100 text-xs mt-1">Get special offers</div>
          <div class="mt-2 text-xs font-bold text-white">Register Now →</div>
        </div>
      </a>
    @endif
  </div>

  <!-- RECOMMENDED FOR YOU -->
  <div class="mt-5 bg-white rounded-lg shadow-sm p-4">
    <div class="section-header mb-4">
      <div class="section-title">Recommended For You</div>
      <a href="{{ route('products.index') }}" class="view-all-link text-blue-600 hover:underline text-sm font-semibold flex items-center gap-1">See All <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span></a>
    </div>
    <div class="scroll-x">
      <div class="flex gap-3 pb-2" style="min-width: max-content;">
        @forelse ($allProducts->take(8) as $product)
          <div class="product-card relative" style="width:160px; flex-shrink:0;" onclick="window.location.href='{{ route('products.show', $product->product_id) }}'">
            <div class="wishlist-btn" onclick="event.stopPropagation(); toggleWishlist({{ $product->product_id }})">
              <span class="material-symbols-outlined" style="font-size:16px; color:#ef4444;">favorite</span>
            </div>
            <div class="flex items-center justify-center bg-gray-50" style="height:110px;">
              <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1488459716781-6818f2af3490?w=400&q=80' }}" alt="{{ $product->product_name }}" style="height:110px; object-fit:cover; width:100%;"/>
            </div>
            <div class="p-3">
              <div class="text-xs text-gray-700 font-semibold leading-tight mb-1 h-8 line-clamp-2">{{ $product->product_name }}</div>
              <div class="text-xs text-gray-400 mb-1">{{ $product->shop->shop_name ?? '' }}</div>
              <div class="stars mb-1"></div>
              <div class="flex items-center gap-2 mb-2">
                <span class="font-black text-gray-900 text-sm">{{ formatCurrency($product->price) }}</span>
              </div>
              <button class="add-to-cart flex items-center justify-center gap-1 text-xs" onclick="event.stopPropagation(); addToCart({{ $product->product_id }}, this)">
                <span class="material-symbols-outlined" style="font-size:13px;">add_shopping_cart</span> Add
              </button>
            </div>
          </div>
        @empty
          <p class="text-gray-500">No products available</p>
        @endforelse
      </div>
    </div>
  </div>



</main>

<!-- FOOTER -->
<footer class="mt-8">
  <div style="background:#37475a;" class="py-5">
    <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-center sm:justify-around gap-6 text-white text-center">
      <div class="flex items-center gap-2">
        <div>
          <div class="font-bold text-sm">100% Fresh</div>
          <div class="text-gray-300 text-xs">Quality produce</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div>
          <div class="font-bold text-sm">Collection</div>
          <div class="text-gray-300 text-xs">Available Wed-Fri</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div>
          <div class="font-bold text-sm">Secure Payments</div>
          <div class="text-gray-300 text-xs">100% safe checkout</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div>
          <div class="font-bold text-sm">Easy Returns</div>
          <div class="text-gray-300 text-xs">Satisfaction guaranteed</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div>
          <div class="font-bold text-sm">Trusted</div>
          <div class="text-gray-300 text-xs">By our customers</div>
        </div>
      </div>
    </div>
  </div>

  <div class="bg-[#232f3e] py-10">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 sm:grid-cols-4 gap-8">
      <div>
        <div class="text-white font-bold mb-4">GET TO KNOW US</div>
        <a href="{{ route('supplier-center') }}" class="footer-link">About Grocly</a>
        <a href="{{ route('rfq') }}" class="footer-link">Sustainability</a>
        <a href="{{ route('home') }}" class="footer-link">Careers</a>
        <a href="{{ route('supplier-center') }}" class="footer-link">Press & Media</a>
      </div>
      <div>
        <div class="text-white font-bold mb-4">MAKE MONEY WITH US</div>
        <a href="{{ route('supplier-center') }}" class="footer-link">Sell on Grocly</a>
        <a href="{{ route('rfq') }}" class="footer-link">Submit an RFQ</a>
        <a href="{{ route('products.index') }}" class="footer-link">View All Products</a>
      </div>
      <div>
        <div class="text-white font-bold mb-4">LET US HELP YOU</div>
        @if (Auth::check())
          <a href="{{ route('profile.show') }}" class="footer-link">Your Account</a>
          <a href="{{ route('orders.history') }}" class="footer-link">Your Orders</a>
        @endif
        <a href="{{ route('cart.index') }}" class="footer-link">Your Cart</a>
        <a href="{{ route('rfq') }}" class="footer-link">Delivery Information</a>
      </div>
      <div>
        <div class="text-white font-bold mb-4">QUICK LINKS</div>
        <a href="{{ route('products.index') }}" class="footer-link">All Products</a>
        <a href="{{ route('rfq') }}" class="footer-link">Flash Sale</a>
        <a href="{{ route('supplier-center') }}" class="footer-link">Become Supplier</a>
        <a href="{{ route('home') }}" class="footer-link">Help & Support</a>
      </div>
    </div>
  </div>

  <div class="bg-[#131a22] py-5 text-center">
    <a href="{{ route('home') }}" class="mb-3 inline-flex items-center justify-center">
      <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:54px; width:auto;">
    </a>
    <p class="text-gray-500 text-xs">© 2026 Grocly. All rights reserved.</p>
    <div class="flex justify-center gap-4 mt-3">
      <a href="{{ route('home') }}" class="text-gray-500 text-xs hover:text-gray-300">Privacy Notice</a>
      <span class="text-gray-600">|</span>
      <a href="{{ route('home') }}" class="text-gray-500 text-xs hover:text-gray-300">Terms of Use</a>
      <span class="text-gray-600">|</span>
      <a href="{{ route('rfq') }}" class="text-gray-500 text-xs hover:text-gray-300">Contact Us</a>
    </div>
  </div>
</footer>

<!-- MOBILE BOTTOM NAV -->
<nav class="mob-nav">
  <a href="{{ route('home') }}" class="mob-nav-item active">
    <span class="material-symbols-outlined" style="font-size:22px;">home</span>
    <span>Home</span>
  </a>
  <a href="{{ route('products.index') }}" class="mob-nav-item">
    <span class="material-symbols-outlined" style="font-size:22px;">grid_view</span>
    <span>Products</span>
  </a>
  <a href="{{ route('rfq') }}" class="mob-nav-item">
    <span class="material-symbols-outlined" style="font-size:22px;">local_offer</span>
    <span>Deals</span>
  </a>
  <a href="{{ route('wishlist.index') }}" class="mob-nav-item">
    <span class="material-symbols-outlined" style="font-size:22px;">favorite</span>
    <span>Wishlist</span>
  </a>
  <a href="{{ route('cart.index') }}" class="mob-nav-item" style="position:relative;">
    <span class="material-symbols-outlined" style="font-size:22px;">shopping_cart</span>
    <span>Cart</span>
  </a>
  @if (Auth::check())
    <a href="{{ route('profile.show') }}" class="mob-nav-item">
      <span class="material-symbols-outlined" style="font-size:22px;">person</span>
      <span>Account</span>
    </a>
  @else
    <a href="{{ route('login') }}" class="mob-nav-item">
      <span class="material-symbols-outlined" style="font-size:22px;">person</span>
      <span>Login</span>
    </a>
  @endif
</nav>

<!-- FLOATING CART (DESKTOP) -->
<a href="{{ route('cart.index') }}" class="fixed bottom-6 right-6 hidden sm:flex items-center gap-2 text-white font-bold text-sm px-5 py-3 rounded-full shadow-2xl z-50 hover:scale-105 active:scale-95 transition-transform" style="background: var(--primary);">
  <span class="material-symbols-outlined" style="font-size:20px;">shopping_cart</span>
  View Cart
</a>

<div id="toastContainer" style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:9999;display:flex;flex-direction:column;gap:8px;align-items:center;pointer-events:none;"></div>

<script>
// BANNER SLIDER
let currentSlide = 0;
const totalSlides = 4;
let autoSlide;

function goToSlide(n) {
  currentSlide = n;
  document.getElementById('sliderTrack').style.transform = `translateX(-${n * 100}%)`;
  document.querySelectorAll('.dot').forEach((d, i) => d.classList.toggle('active', i === n));
}
function changeSlide(dir) {
  currentSlide = (currentSlide + dir + totalSlides) % totalSlides;
  goToSlide(currentSlide);
  resetAuto();
}
function resetAuto() {
  clearInterval(autoSlide);
  autoSlide = setInterval(() => changeSlide(1), 4500);
}
resetAuto();

// ADD TO CART feedback
function addToCart(pid, btn) {
  const qty = 1;
  btn.innerText = 'Adding...';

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
  }).catch(e => {
    console.error(e);
    btn.textContent='ADDED';
    btn.style.background='#16A34A';
    btn.style.color='white';
  });
}

// TOAST NOTIFICATION
function showToast(msg) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.textContent = msg;
  Object.assign(toast.style, {
    background:'#1f2937', color:'#fff', padding:'12px 20px', borderRadius:'8px',
    fontSize:'14px', fontWeight:'600', boxShadow:'0 4px 16px rgba(0,0,0,0.2)',
    opacity:'0', transform:'translateY(-20px)', transition:'all .3s ease', pointerEvents:'auto'
  });
  container.appendChild(toast);
  requestAnimationFrame(() => { toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; });
  setTimeout(() => {
    toast.style.opacity = '0'; toast.style.transform = 'translateY(-20px)';
    setTimeout(() => toast.remove(), 300);
  }, 2500);
}

// TOGGLE WISHLIST
function toggleWishlist(pid) {
  const btn = event.currentTarget;
  const icon = btn.querySelector('.material-symbols-outlined');

  fetch('{{ route("wishlist.toggle") }}', {
    method:'POST',
    headers:{
      'Content-Type':'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({product_id: pid})
  }).then(r=>r.json()).then(d => {
    if (d.success) {
      if (d.added) {
        icon.style.fontVariationSettings = '"FILL" 1, "wght" 400';
        icon.style.color = '#ef4444';
        showToast(`"${d.product_name || 'Item'}" added to wishlist!`);
      } else {
        icon.style.fontVariationSettings = '"FILL" 0, "wght" 400';
        icon.style.color = '';
        showToast(`"${d.product_name || 'Item'}" removed from wishlist`);
      }

      const navWishlist = document.querySelector('a[href*="wishlist"] .material-symbols-outlined');
      if (navWishlist) {
        navWishlist.style.fontVariationSettings = '"FILL" 1, "wght" 400';
        navWishlist.style.transition = 'transform .2s';
        navWishlist.style.transform = 'scale(1.3)';
        setTimeout(() => { navWishlist.style.transform = 'scale(1)'; }, 300);
      }
    }
  }).catch(e => {
    if(e.message.includes('401')) window.location.href='{{ route('login') }}';
  });
}
</script>
</body>
</html>
