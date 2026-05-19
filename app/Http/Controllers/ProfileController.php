<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: WelcomeMail mailable for sending welcome emails
use App\Mail\WelcomeMail;
// Import: Cart model for fetching customer cart
use App\Models\Cart;
// Import: CartProduct model for fetching cart items
use App\Models\CartProduct;
// Import: Customer model for customer data
use App\Models\Customer;
// Import: Order model for fetching order history
use App\Models\Order;
// Import: Wishlist model for fetching wishlist
use App\Models\Wishlist;
// Import: WishlistProduct model for fetching wishlist items
use App\Models\WishlistProduct;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;
// Import: Auth facade for authenticated user
use Illuminate\Support\Facades\Auth;
// Import: Mail facade for sending emails
use Illuminate\Support\Facades\Mail;

// Definition: ProfileController extends base Controller
class ProfileController extends Controller
{
// Begin: class body
    // Comment: Describe the show method
    // Show customer profile page with recent orders, cart/wishlist counts
    // Method: Display profile page with orders, cart, and wishlist counts
    public function show()
    {
// Begin: show method
        // Check: Block traders from accessing customer profile
        $this->forbidTrader();

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If no user is authenticated
        if (! $user) {
// Begin: unauthenticated check
            // Redirect: Send to login page
            return redirect()->route('login');
// End: unauthenticated check
        }

        // Query: Find customer record matching the authenticated user
        $customer = Customer::where('customer_id', $user->user_id)->first();

        // Query: Fetch recent 5 orders for the customer with collection slot relation
        $orders = Order::where('customer_id', $customer?->customer_id)
            ->with('collectionSlot')
            ->orderBy('createdat', 'desc')
            ->take(5)
            ->get();

        // Query: Count total orders for the customer
        $orderCount = Order::where('customer_id', $customer?->customer_id)->count();

        // Set: Initialize cart count to 0
        $cartCount = 0;
        // Set: Initialize wishlist count to 0
        $wishlistCount = 0;
        // Check: If customer record exists
        if ($customer) {
// Begin: customer exists block
            // Query: Find cart for the customer
            $cart = Cart::where('customer_id', $customer->customer_id)->first();
            // Set: Sum product quantities in cart, or 0 if no cart exists
            $cartCount = $cart ? CartProduct::where('cart_id', $cart->cart_id)->sum('quantity') : 0;

            // Query: Find wishlist for the customer
            $wishlist = Wishlist::where('customer_id', $customer->customer_id)->first();
            // Set: Count wishlist products, or 0 if no wishlist exists
            $wishlistCount = $wishlist ? WishlistProduct::where('wishlist_id', $wishlist->wishlist_id)->count() : 0;
// End: customer exists block
        }

        // Render view: profile.show with user, orders, and counts
        return view('profile.show', compact('user', 'orders', 'orderCount', 'cartCount', 'wishlistCount'));
// End: show method
    }

    // Comment: Describe the edit method
    // Show the profile edit form
    // Method: Display the profile edit form
    public function edit()
    {
// Begin: edit method
        // Check: Block traders from accessing customer profile edit
        $this->forbidTrader();

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If no user is authenticated
        if (! $user) {
// Begin: unauthenticated check
            // Redirect: Send to login page
            return redirect()->route('login');
// End: unauthenticated check
        }

        // Render view: profile.edit with user data
        return view('profile.edit', ['user' => $user]);
// End: edit method
    }

    // Comment: Describe the update method
    // Update customer profile fields (firstname, lastname, phone) and send welcome email
    // Method: Update customer profile and send welcome email
    public function update(Request $request)
    {
// Begin: update method
        // Check: Block traders from accessing customer profile update
        $this->forbidTrader($request);

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If no user is authenticated
        if (! $user) {
// Begin: unauthenticated check
            // Redirect: Send to login page
            return redirect()->route('login');
// End: unauthenticated check
        }

        // Validate input: Validate firstname, lastname, and phone fields
        $validated = $request->validate([
// Begin: validation rules
            'firstname' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
// End: validation rules
        ]);

        // Set: Update user record with validated data
        $user->update([
// Begin: update fields
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'phone' => $validated['phone'],
// End: update fields
        ]);

        // Attempt: Send welcome email to the user
        try {
// Begin: email attempt
            // Set: Send WelcomeMail to user email
            Mail::to($user->email)->send(new WelcomeMail($user, false));
// End: email attempt
        // Handle error: Silently catch any email sending failure
        } catch (\Throwable $e) {
// Begin: email failure catch block
// End: email failure catch block
        }

        // Redirect: Back to profile show page with success flash message
        return redirect()->route('profile.show')->with('success', 'Profile updated successfully');
// End: update method
    }
// End: class body
}
