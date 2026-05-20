<?php
// ─────────────────────────────────────────────────────────────
// Web Routes — maps every URL the app responds to
// Each route tells Laravel "when someone visits this URL,
// run this controller method (or closure) and return a view."
// Frontend pages are linked from here → views;
// data flows from here → controllers → models → database
// ─────────────────────────────────────────────────────────────

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\TraderApprovalController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Trader\TraderDashboardController;
use App\Http\Controllers\Trader\TraderOrderController;
use App\Http\Controllers\Trader\TraderProductController;
use App\Http\Controllers\Trader\TraderProfileController;
use App\Http\Controllers\Trader\TraderReviewController;
use App\Http\Controllers\Trader\TraderShopController;
use App\Http\Controllers\Trader\TraderSlotController;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

// ── Public (no login required) ─────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('landing');
Route::get('/home', [HomeController::class, 'index'])->name('home');

// ── Guest-only (login, register, password reset) ──────────
// Only accessible when the user is NOT logged in,
// middleware kicks unauthenticated folks out automatically.
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:3,1');

    Route::get('/trader-register', [RegisterController::class, 'showTraderRegister'])->name('auth.trader-register');
    Route::post('/trader-register', [RegisterController::class, 'storeTraderRegister'])->middleware('throttle:3,1');

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:3,1');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:3,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ── Products & shopping ───────────────────────────────────
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// ── Cart (guest + logged-in users) ────────────────────────
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// ── Wishlist (guest + logged-in users) ────────────────────
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::delete('/wishlist/{productId}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// ── Authenticated users (must be logged in) ──────────────
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    Route::prefix('trader')->name('trader.')->group(function () {
        Route::get('/dashboard', [TraderDashboardController::class, 'index'])->name('dashboard');

        Route::get('/products', [TraderProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [TraderProductController::class, 'create'])->name('products.create');
        Route::post('/products', [TraderProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [TraderProductController::class, 'edit'])->name('products.edit');
        Route::patch('/products/{product}', [TraderProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [TraderProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/orders', [TraderOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}', [TraderOrderController::class, 'update'])->name('orders.update');
        Route::get('/shops', [TraderShopController::class, 'index'])->name('shops.index');
        Route::get('/shops/create', [TraderShopController::class, 'create'])->name('shops.create');
        Route::post('/shops', [TraderShopController::class, 'store'])->name('shops.store');
        Route::post('/shops/{shop}/switch', [TraderShopController::class, 'switch'])->name('shops.switch');
        Route::get('/shops/{shop}/edit', [TraderShopController::class, 'edit'])->name('shops.edit');
        Route::patch('/shops/{shop}', [TraderShopController::class, 'update'])->name('shops.update');
        Route::delete('/shops/{shop}', [TraderShopController::class, 'destroy'])->name('shops.destroy');

        Route::get('/reviews', [TraderReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/toggle-hidden', [TraderReviewController::class, 'toggleHidden'])->name('reviews.toggle-hidden');

        Route::get('/slots', [TraderSlotController::class, 'index'])->name('slots.index');
        Route::get('/slots/create', [TraderSlotController::class, 'create'])->name('slots.create');
        Route::post('/slots', [TraderSlotController::class, 'store'])->name('slots.store');
        Route::get('/slots/{slot}/edit', [TraderSlotController::class, 'edit'])->name('slots.edit');
        Route::patch('/slots/{slot}', [TraderSlotController::class, 'update'])->name('slots.update');
        Route::delete('/slots/{slot}', [TraderSlotController::class, 'destroy'])->name('slots.destroy');

        Route::get('/profile', [TraderProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [TraderProfileController::class, 'update'])->name('profile.update');

        Route::get('/report', function () {
            $user = Auth::user();

            if (! $user) {
                return redirect()->route('trader.dashboard')->withErrors(['status' => 'You must be logged in.']);
            }

            $url = env('TRADER_REPORT_URL');
            if (empty($url)) {
                return redirect()->route('trader.dashboard')->withErrors(['status' => 'Report URL is not configured.']);
            }

            return redirect()->away($url);
        })->name('report');
    });

    // ── Admin-only (auth + admin middleware) ───────────────
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/admin/login-as-trader/{user}', [AdminDashboardController::class, 'loginAsTrader'])->name('admin.login-as-trader');
        Route::post('/admin/traders', [AdminDashboardController::class, 'store'])->name('admin.traders.store');
        Route::get('/admin/trader-approvals', [TraderApprovalController::class, 'index'])->name('admin.trader-approvals');
        Route::post('/admin/trader-approvals/{user}/approve', [TraderApprovalController::class, 'approve'])->name('admin.trader-approvals.approve');
        Route::get('/admin/customers', [AdminDashboardController::class, 'customerManagement'])->name('admin.customers');
        Route::patch('/admin/customers/{user}/toggle-status', [AdminDashboardController::class, 'toggleCustomerStatus'])->name('admin.customers.toggle-status');
    });
});

// ── Static / info pages ────────────────────────────────────
Route::get('/supplier-center', function () {
    return view('supplier-center');
})->name('supplier-center');

Route::get('/rfq', function () {
    return view('rfq');
})->name('rfq');

Route::get('/help', function () {
    return view('help');
})->name('help');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/traders/{user}', [ShopController::class, 'traderShops'])->name('traders.shops');
Route::get('/shops/{shop}', [ShopController::class, 'show'])->name('shops.show');

Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:120',
        'email' => 'required|email|max:200',
        'subject' => 'required|string|max:200',
        'message' => 'required|string|max:2000',
    ]);

    Mail::to($data['email'])->send(new \App\Mail\ContactMail($data));

    return back()->with('success', 'Thanks — your message has been received.');
});

Route::get('paypal/payment', [PayPalController::class, 'payment'])->name('payment.paypal');

Route::get('paypal/success', [PayPalController::class, 'success'])->name('payment.success');
Route::get('paypal/cancel', [PayPalController::class, 'cancel'])->name('payment.cancel');
