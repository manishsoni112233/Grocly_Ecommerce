<!DOCTYPE html>
<html lang="en">
{{-- Main layout template -- wraps all pages with nav, alerts, and footer --}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Grocly')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-copy.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --primary: #122744;
            --primary-dark: #0f1c32;
            --primary-light: #eff6ff;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
            --shadow: 0 1px 3px rgba(0,0,0,0.1);
            --nav-bg: #122744;
            --topbar-bg: #0f172a;
        }
        
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
            background: #FFFFFF;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        main {
            flex: 1;
            width: 100%;
        }

        /* Toast Notification Styles */
        #toast-container {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            pointer-events: none;
        }

        .toast {
            background: #1F2937;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            transform: translateY(-20px);
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
            font-size: 14px;
            font-weight: 500;
            pointer-events: auto;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-success { border-left: 4px solid #10B981; }
        .toast-error { border-left: 4px solid #EF4444; }

        .container {
            width: 100%;
            max-width: 100%;
            padding: 0 40px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
        }
        
        .grid-responsive-sm {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            @media (max-width: 768px) {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 16px;
            }
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: white;
            padding: 100px 40px;
            margin-bottom: 40px;
            border-radius: 0;
            width: 100%;
        }
        
        .hero-content {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        /* Topbar */
        .topbar {
            background: var(--topbar-bg);
            color: #d1d5db;
            font-size: 12px;
            padding: 8px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar a {
            color: #d1d5db;
            text-decoration: none;
            transition: color 0.15s;
        }

        .topbar a:hover {
            color: white;
        }

        .topbar-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Navbar Styles */
        .navbar {
            background: var(--nav-bg);
            padding: 12px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-size: 14px;
            transition: opacity 0.2s;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        .nav-icons {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-icon-btn {
            position: relative;
            background: rgba(255,255,255,0.1);
            border: none;
            cursor: pointer;
            color: white;
            padding: 8px;
            border-radius: 50%;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .nav-icon-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #EF4444;
            color: white;
            font-size: 11px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 2px solid var(--nav-bg);
            padding: 0 4px;
        }

        .nav-btn {
            background: white;
            color: var(--nav-bg);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .nav-btn:hover {
            opacity: 0.9;
        }

        .search-wrap {
            display: flex;
            border-radius: 9999px;
            flex: 1;
            max-width: none;
            margin: 0 20px;
            background: white;
            padding: 2px 2px 2px 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            border: 2px solid transparent;
        }

        .search-wrap:focus-within {
            border-color: #122744;
            box-shadow: 0 0 0 4px rgba(18, 39, 68, 0.2);
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 14px;
            padding: 0;
            height: 36px;
            background: transparent;
            color: #1e293b;
        }

        .search-input::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        .search-btn {
            background: #122744;
            border: none;
            color: white;
            padding: 0 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            border-radius: 9999px;
            transition: all 0.2s;
        }

        .search-btn:hover {
            background: #0f1c32;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(18, 39, 68, 0.3);
        }

        /* Responsive Utilities */
        .trader-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
            padding: 24px;
        }

        .stats-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stats-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .responsive-stack {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-wrapper table {
            min-width: 600px;
            width: 100%;
        }

        @media (max-width: 900px) {
            .trader-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                display: none;
            }
            .navbar {
                padding: 12px 20px;
                flex-wrap: wrap;
                gap: 12px;
            }
            .nav-links {
                display: none;
            }
            .nav-icons {
                gap: 12px;
            }
            .nav-icon-btn svg {
                width: 20px;
                height: 20px;
            }
            .search-wrap {
                display: none !important;
            }
            .stats-grid-3,
            .stats-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .form-grid-2,
            .form-grid-3 {
                grid-template-columns: 1fr;
            }
            .responsive-stack {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 12px !important;
            }
            .stats-grid-3,
            .stats-grid-4 {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>

@if (!request()->is('trader/*'))
<!-- Remove original topbar to match new design -->

{{-- Navbar with logo, cart, wishlist, and login/profile links --}}
<nav class="navbar" style="gap: 16px;">
    <div style="display: flex; align-items: center; gap: 8px;">
        <!-- Mobile Menu Toggle -->
        <button class="nav-icon-btn mobile-only" onclick="toggleMobileMenu()" style="display: none;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <a href="{{ route('home') }}" style="display: flex; align-items: center; text-decoration: none; color: white;">
            <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:32px; width:auto; margin-right: 8px;">
        </a>
    </div>

    <!-- Links -->
    <div class="nav-links" style="gap: 20px;">
        <a href="{{ route('home') }}" class="nav-link" style="font-size: 15px;">Home</a>
        <a href="{{ route('products.index') }}" class="nav-link" style="font-size: 15px;">Shop</a>
        <a href="{{ route('supplier-center') }}" class="nav-link" style="font-size: 15px;">Suppliers</a>
        <a href="{{ route('contact') }}" class="nav-link" style="font-size: 15px;">Contact Us</a>
        @auth
            @if(strtolower(auth()->user()->urole) === 'trader')
                <a href="{{ route('trader.dashboard') }}" class="nav-link" style="font-size: 15px;">Trader Dashboard</a>
            @endif
            @if(strtolower(auth()->user()->urole) === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link" style="font-size: 15px;">Admin Dashboard</a>
            @endif
        @endauth
    </div>

    <!-- Search Bar -->
    <div class="search-wrap" style="flex: 1; max-width: 490px; border-radius: 9999px; background: white; margin: 0 auto; border: 1px solid white;">
        <input class="search-input" placeholder="Search for fresh vegetables, fruits, dairy..." type="text" id="searchInput" onkeyup="if(event.key==='Enter') window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(this.value)" style="flex: 1; border-radius: 9999px 0 0 9999px;">
        <button class="search-btn" onclick="window.location.href='{{ route('products.index') }}?search='+encodeURIComponent(document.getElementById('searchInput').value)" style="background: white; color: var(--nav-bg); border-radius: 0 9999px 9999px 0;">
            <span class="material-symbols-outlined" style="font-size:20px;">search</span>
        </button>
    </div>

    <div class="nav-icons" style="gap: 24px; margin-right: 8px;">
        <!-- Profile / Sign In -->
        @auth
            @php
                $profileRoute = strtolower(auth()->user()->urole) === 'trader'
                    ? route('trader.profile.edit')
                    : route('profile.show');
            @endphp
            <a href="{{ $profileRoute }}" class="nav-link" style="display: flex; align-items: center; gap: 6px; font-size: 15px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Profile
            </a>
        @else
            <a href="{{ route('login') }}" class="nav-link" style="display: flex; align-items: center; gap: 6px; font-size: 15px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Sign In
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
            </a>
        @endauth
        
        <!-- Wishlist -->
        @php
            $wishlistHasItems = auth()->check()
                ? \App\Models\Wishlist::where('customer_id', auth()->id())->exists()
                : !empty(session('wishlist', []));
        @endphp
        <a href="{{ route('wishlist.index') }}" class="nav-icon-btn" style="background: transparent; padding: 0;" title="Wishlist">
            <span class="material-symbols-outlined nav-wishlist-icon" style="font-size:26px; font-variation-settings:'FILL' {{ $wishlistHasItems ? '1' : '0' }}; {{ $wishlistHasItems ? 'color:#E0245E;' : '' }}">favorite</span>
        </a>
        <!-- Cart -->
        <a href="{{ route('cart.index') }}" class="nav-icon-btn" style="background: transparent; padding: 0;" title="Shopping Cart">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
        </a>
    </div>
</nav>

<!-- Sub Navigation -->
<div style="background: white; border-bottom: 1px solid var(--border); padding: 8px 40px; display: flex; justify-content: flex-end; align-items: center; font-size: 13px;">
    <div style="display: flex; gap: 20px;" class="subnav-links">
        @auth
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none;border:none;color:#007ac2;cursor:pointer;font-size:13px;padding:0;text-decoration:none;">Logout</button>
            </form>
        @endauth
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .subnav-links {
            display: none !important;
        }
    }
</style>

    <!-- Mobile Navigation Overlay (Hidden by Default) -->
    <div id="mobile-menu" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:white; z-index:2000; padding:40px 20px;">
        <button onclick="toggleMobileMenu()" style="position:absolute; top:20px; right:20px; border:none; background:none; font-size:32px;">×</button>
        <div style="display:flex; flex-direction:column; gap:24px; margin-top:40px;">
            <a href="{{ route('home') }}" style="font-size:24px; text-decoration:none; color:var(--text-dark); font-weight:700;">Home</a>
            <a href="{{ route('products.index') }}" style="font-size:24px; text-decoration:none; color:var(--text-dark); font-weight:700;">Shop</a>
            <a href="{{ route('supplier-center') }}" style="font-size:24px; text-decoration:none; color:var(--text-dark); font-weight:700;">Suppliers</a>
            <a href="{{ route('rfq') }}" style="font-size:24px; text-decoration:none; color:var(--text-dark); font-weight:700;">Request Quote</a>
            <hr style="border:0; border-top:1px solid var(--border);">
            @auth
                <a href="{{ route('profile.show') }}" style="font-size:20px; text-decoration:none; color:var(--text-dark);">My Profile</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" style="background:none; border:none; color:var(--text-dark); font-size:20px; font-weight:700; cursor:pointer; padding:0;">Logout</button></form>
            @else
                <a href="{{ route('login') }}" style="font-size:24px; text-decoration:none; color:var(--primary); font-weight:700;">Login</a>
            @endauth
        </div>
    </div>
@else
<!-- Trader Dashboard Navbar -->
<nav class="navbar" style="gap: 16px;">
    <div style="display: flex; align-items: center; gap: 8px;">
        <a href="{{ route('home') }}" style="display: flex; align-items: center; text-decoration: none; color: white;">
            <img src="{{ asset('images/Logo-copy.png') }}" alt="Grocly" style="height:32px; width:auto; margin-right: 8px;">
        </a>
    </div>

    <div class="nav-links" style="gap: 20px;">
        <a href="{{ route('trader.dashboard') }}" class="nav-link" style="font-size: 15px;">Dashboard</a>
        <a href="{{ route('trader.orders.index') }}" class="nav-link" style="font-size: 15px;">Orders</a>
        <a href="{{ route('trader.products.index') }}" class="nav-link" style="font-size: 15px;">Products</a>
        <a href="{{ route('trader.reviews.index') }}" class="nav-link" style="font-size: 15px;">Reviews</a>
    </div>

    <div class="nav-icons" style="gap: 24px; margin-right: 8px;">
        <a href="{{ route('trader.profile.edit') }}" class="nav-link" style="display: flex; align-items: center; gap: 6px; font-size: 15px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            Profile
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="nav-link" style="background: none; border: none; padding: 0; font-size: 15px; font-weight: 600; cursor: pointer; color: white;">
                Logout
            </button>
        </form>
    </div>
</nav>
@endif

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }
        
        // Show menu toggle on mobile
        if (window.innerWidth <= 768) {
            document.querySelector('.mobile-only').style.display = 'flex';
        }
    </script>

    {{-- Flash messages (success/error/status) displayed as toasts --}}
    <!-- Toast Container -->
    <div id="toast-container"></div>

    <main>
        @yield('content')
    </main>
    
    {{-- Footer --}}
    <footer style="background:#F3F4F6;border-top:1px solid var(--border);padding:40px 20px;margin-top:60px;">
        <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;margin-bottom:30px;">
            <div>
                <h4 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-weight:700;margin-bottom:15px;">About Grocly</h4>
                <p style="color:var(--text-light);font-size:13px;line-height:1.8;">Supporting local traders by connecting them directly to customers. Fresh, local, quality products delivered to your door.</p>
            </div>
            <div>
                <h4 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-weight:700;margin-bottom:15px;">Quick Links</h4>
                <ul style="list-style:none;">
                    <li><a href="{{ route('home') }}" style="color:var(--text-light);text-decoration:none;font-size:13px;">Home</a></li>
                    <li><a href="{{ route('supplier-center') }}" style="color:var(--text-light);text-decoration:none;font-size:13px;">For Suppliers</a></li>
                    <li><a href="{{ route('rfq') }}" style="color:var(--text-light);text-decoration:none;font-size:13px;">Request Quotes</a></li>
                    <li><a href="{{ route('contact') }}" style="color:var(--text-light);text-decoration:none;font-size:13px;">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-weight:700;margin-bottom:15px;">Contact</h4>
                <p style="color:var(--text-light);font-size:13px;">info@grocly.com</p>
                <p style="color:var(--text-light);font-size:13px;">+1 (555) 123-4567</p>
            </div>
        </div>
        <div style="text-align:center;border-top:1px solid var(--border);padding-top:20px;color:var(--text-light);font-size:12px;">
            <p>&copy; 2026 Grocly. All rights reserved. | <a href="#" style="color:var(--text-light);text-decoration:none;">Privacy Policy</a> | <a href="#" style="color:var(--text-light);text-decoration:none;">Terms</a></p>
        </div>
    </footer>
    
    <script>
        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('toast-container');
            var toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            toast.innerHTML = message;
            container.appendChild(toast);
            setTimeout(function() { toast.classList.add('show'); }, 50);
            setTimeout(function() {
                toast.classList.remove('show');
                setTimeout(function() { toast.remove(); }, 400);
            }, 4000);
        }

        @if(session('status'))
            showToast(@json(session('status')), 'success');
        @endif
        @if(session('error'))
            showToast(@json(session('error')), 'error');
        @endif
    </script>
    @stack('scripts')
</body>
</html>
