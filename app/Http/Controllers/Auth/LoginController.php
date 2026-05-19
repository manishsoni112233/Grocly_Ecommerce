<?php
// ──────────────────────────────────────────


// Declare namespace
namespace App\Http\Controllers\Auth;


// Import: base Controller class
use App\Http\Controllers\Controller;
// Import: Cart model
use App\Models\Cart;
// Import: CartProduct pivot model
use App\Models\CartProduct;
// Import: Customer model
use App\Models\Customer;
// Import: User model
use App\Models\User;
// Import: Wishlist model
use App\Models\Wishlist;
// Import: WishlistProduct pivot model
use App\Models\WishlistProduct;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Auth facade
use Illuminate\Support\Facades\Auth;
// Import: Hash facade
use Illuminate\Support\Facades\Hash;


// Definition: LoginController handles customer and trader login
class LoginController extends Controller
{
// Begin: class body

    // Show the customer/trader login form
    public function show()
// Method: display the login form view
    {
// Begin: show method body
        // Render view: auth login form
        return view('auth.login');
    }
// End: show method

    // Handle login — validates role, checks active/verified status,
    // merges any guest cart/wishlist items into the user's account
    public function store(Request $request)
// Method: process login form submission
    {
// Begin: store method body
        // Validate input: extract credentials with role selection
        $credentials = $request->validate([
            // Validation: email must be present and valid
            'email' => 'required|email',
            // Validation: password is required
            'password' => 'required',
            // Validation: login role must be customer or trader
            'login_role' => 'required|in:customer,trader',
        ]);
// End: validation rules array

        // Set: query user by email from credentials
        $user = User::where('email', $credentials['email'])->first();

        // Check: if user not found or password does not match hash
        if (! $user || ! Hash::check($credentials['password'], $user->passwrd)) {
            // Return: redirect back with invalid credentials error
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
// End: credentials check block

        // Set: extract the selected login role from credentials
        $selectedRole = $credentials['login_role'];
        // Set: get the user's actual role, defaulting to customer
        $userRole = $user->urole ?? 'customer';
        // Check: if trying to log in as trader but user is not a trader
        if ($selectedRole === 'trader' && strtolower($userRole) !== 'trader') {
            // Return: redirect back with not-a-trader error
            return back()->withErrors(['email' => 'This account is not registered as a trader']);
        }
// End: trader role mismatch check

        // Check: if trying to log in as customer but user has a different non-null role
        if ($selectedRole === 'customer' && strtolower($userRole) !== 'customer' && $userRole !== null) {
            // Check: if role is explicitly not customer
            if (strtolower($userRole) !== 'customer') {
                // Return: redirect back with not-a-customer error
                return back()->withErrors(['email' => 'This account is not a customer account']);
            }
// End: nested customer role mismatch check
        }
// End: customer role mismatch block

        // Check: if account is suspended (not active)
        if (! $user->isactive) {
            // Return: redirect back with account suspended error
            return back()->withErrors(['email' => 'Your account is suspended']);
        }
// End: active status check block

        // Check: if trader account is not yet approved by admin
        if ($selectedRole === 'trader' && ! $user->isverified) {
            // Return: redirect back with pending approval message
            return back()->withErrors(['email' => 'Your trader account is pending admin approval']);
        }
// End: trader verification check block

        // Auth: log in the user
        Auth::login($user);

        // Set: find the customer record associated with this user
        $customer = Customer::where('customer_id', $user->user_id)->first();

        // Merge guest cart into user's cart
        $sessionCart = session()->pull('cart', []);
        // Check: if customer record exists
        if ($customer) {
            // Set: find existing cart or create a new one for this customer
            $cart = Cart::firstOrCreate(['customer_id' => $customer->customer_id]);

            // Loop: iterate over each item in the guest session cart
            foreach ($sessionCart as $key => $details) {
                // Set: strip guest_ prefix from session keys to get actual product ID
                $productId = str_starts_with((string) $key, 'guest_') ? substr((string) $key, 6) : $key;
                // Set: check if this product already exists in the user's cart
                $existing = CartProduct::where('cart_id', $cart->cart_id)
                    // Filter: matching product ID
                    ->where('product_id', $productId)
                    // Execute: get first match
                    ->first();
                // Check: if product already in cart
                if ($existing) {
                    // Set: increment the existing quantity by guest quantity
                    $existing->increment('quantity', $details['quantity']);
                } else {
                    // Create: new cart product entry for this item
                    CartProduct::create([
                        // Field: associated cart ID
                        'cart_id' => $cart->cart_id,
                        // Field: product ID
                        'product_id' => $productId,
                        // Field: quantity from guest session
                        'quantity' => $details['quantity'],
                        // Field: timestamp of when it was added
                        'addedat' => now(),
                    ]);
// End: cart product creation array
                }
// End: if-else product existence check
            }
// End: session cart items loop
        }
// End: customer exists check block

        // Merge guest wishlist into user's wishlist
        $sessionWishlist = session()->pull('wishlist', []);
        // Check: if customer record exists
        if ($customer) {
            // Set: find existing wishlist or create a new one for this customer
            $wishlist = Wishlist::firstOrCreate(['customer_id' => $customer->customer_id]);

            // Loop: iterate over each entry in the guest session wishlist
            foreach ($sessionWishlist as $entry) {
                // Set: strip guest_ prefix to get actual product ID
                $productId = str_starts_with((string) $entry, 'guest_') ? substr((string) $entry, 6) : $entry;
                // Create: wishlist product entry if not already present
                WishlistProduct::firstOrCreate([
                    // Field: associated wishlist ID
                    'wishlist_id' => $wishlist->wishlist_id,
                    // Field: product ID
                    'product_id' => $productId,
                ], [
                    // Field: timestamp of when it was added
                    'added_at' => now(),
                ]);
// End: firstOrCreate attributes array
            }
// End: session wishlist items loop
        }
// End: customer exists check block for wishlist

        // Check: if user logged in as a trader
        if ($selectedRole === 'trader') {
            // Redirect: go to trader dashboard
            return redirect()->route('trader.dashboard');
        }
// End: trader redirect check

        // Redirect: go to customer profile page
        return redirect()->route('profile.show');
    }
// End: store method

    // Log the user out, invalidate session, redirect to home
    public function logout(Request $request)
// Method: log the user out and clear session
    {
// Begin: logout method body
        // Auth: log out the current user
        Auth::logout();

        // Session: invalidate the entire session
        $request->session()->invalidate();
        // Session: regenerate CSRF token for security
        $request->session()->regenerateToken();

        // Redirect: go to home page after logout
        return redirect()->route('home');
    }
// End: logout method
}
// End: LoginController class
