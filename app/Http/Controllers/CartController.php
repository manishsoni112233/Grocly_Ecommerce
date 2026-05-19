<?php
// ──────────────────────────────────────────────────────────────
// Declare namespace
namespace App\Http\Controllers;
// Import: Cart model for database cart operations
use App\Models\Cart;
// Import: CartProduct model for cart item line operations
use App\Models\CartProduct;
// Import: Customer model for customer lookups
use App\Models\Customer;
// Import: Product model for product lookups
use App\Models\Product;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;
// Import: Auth facade for user authentication
use Illuminate\Support\Facades\Auth;
// Cart controller — calls forbidTrader() on every action; uses DB cart for logged-in users, session cart for guests
// Definition: CartController — extends base Controller
class CartController extends Controller
// Begin: CartController class
{
    // Show the cart page — loads DB cart for logged-in users, session cart for guests
// Method: Display the cart index page
    public function index()
// Begin: index method
    {
// Check: forbid traders from accessing cart
        $this->forbidTrader();
// Set: get the currently authenticated user
        $user = Auth::user();
// Set: initialize empty cart items collection
        $cartItems = [];
// Check: if user is authenticated
        if ($user) {
// Begin: authenticated user block
// Set: lookup customer record matching this user
            $customer = Customer::where('customer_id', $user->user_id)->first();
// Check: if customer record exists
            if ($customer) {
// Begin: customer found block
// Set: lookup cart for this customer
                $cart = Cart::where('customer_id', $customer->customer_id)->first();
// Check: if cart exists
                if ($cart) {
// Begin: cart found block
// Set: fetch all cart products with product and shop relations
                    $cartItems = CartProduct::where('cart_id', $cart->cart_id)
                        ->with('product.shop')
                        ->get();
// End: cart found block
                }
// End: cart existence check
            }
// End: customer existence check
        } else {
// Begin: guest user block
// Set: retrieve session cart array
            $sessionCart = session()->get('cart', []);
// Loop: iterate over each item in session cart
            foreach ($sessionCart as $productId => $details) {
// Begin: foreach loop body
// Set: strip guest_ prefix to get real product ID if present
                $realProductId = str_starts_with((string) $productId, 'guest_') ? substr((string) $productId, 6) : $productId;
// Set: fetch product with shop relationship
                $product = Product::with('shop')->find($realProductId);
// Check: if product exists
                if ($product) {
// Begin: product found block
// Set: build cart item object from session data
                    $cartItems[] = (object) [
// Begin: anonymous object properties
                        'product_id' => $realProductId,
                        'product' => $product,
                        'quantity' => $details['quantity'],
                        'custom_session' => true,
// End: anonymous object properties
                    ];
// End: product found block
                }
// End: product existence check
            }
// End: foreach loop
        }
// Render view: cart index page with cart items
        return view('cart.index', ['cartItems' => $cartItems]);
// End: index method
    }
    // Add a product to the cart (DB for logged-in users, session for guests)
// Method: Add a product to the cart
    public function add(Request $request)
// Begin: add method
    {
// Check: forbid traders from adding to cart
        $this->forbidTrader($request);
// Set: get authenticated user
        $user = Auth::user();
// Validate input: validate product_id and quantity
        $validated = $request->validate([
// Begin: validation rules array
            'product_id' => 'required|exists:PRODUCT,product_id',
            'quantity' => 'required|integer|min:1',
// End: validation rules array
        ]);
// Set: find the product being added
        $product = Product::find($validated['product_id']);
// Check: if user is logged in
        if ($user) {
// Begin: authenticated user block
// Set: lookup customer record
            $customer = Customer::where('customer_id', $user->user_id)->first();
// Check: if customer not found
            if (! $customer) {
// Begin: customer not found block
// Redirect: back with error flash message
                return back()->with('error', 'Customer profile not found.');
// End: error return
            }
// Set: find or create cart for this customer
            $cart = Cart::firstOrCreate(['customer_id' => $customer->customer_id]);
// Set: check if product already in cart
            $cartProduct = CartProduct::where('cart_id', $cart->cart_id)
                ->where('product_id', $validated['product_id'])
                ->first();
// Check: if product already exists in cart
            if ($cartProduct) {
// Begin: existing cart product block
// Set: increment quantity
                $cartProduct->increment('quantity', $validated['quantity']);
// End: increment
            } else {
// Begin: new cart product block
// Set: create new cart product record
                CartProduct::create([
// Begin: cart product attributes
                    'cart_id' => $cart->cart_id,
                    'product_id' => $validated['product_id'],
                    'quantity' => $validated['quantity'],
                    'unitprice' => $product?->price ?? 0,
                    'addedat' => now(),
// End: cart product attributes
                ]);
// End: create
            }
// End: product existence check
        } else {
// Begin: guest user block
// Set: get session cart
            $cart = session()->get('cart', []);
// Set: build guest key prefixed with product ID
            $guestKey = 'guest_'.$validated['product_id'];
// Check: if guest key already exists in cart
            if (isset($cart[$guestKey])) {
// Begin: existing guest item
// Set: increment quantity
                $cart[$guestKey]['quantity'] += $validated['quantity'];
// End: increment
            } else {
// Begin: new guest item
// Set: add new entry to session cart
                $cart[$guestKey] = [
// Begin: guest item data
                    'quantity' => $validated['quantity'],
// End: guest item data
                ];
// End: new entry
            }
// Set: persist updated cart to session
            session()->put('cart', $cart);
// End: guest user block
        }
// Check: if request expects JSON response (AJAX)
        if ($request->expectsJson()) {
// Begin: JSON response block
// Return: JSON response with success
            return response()->json([
// Begin: JSON payload
                'success' => true,
                'message' => ($product->product_name ?? 'Product').' added to cart',
                'product_name' => $product->product_name ?? 'Product',
// End: JSON payload
            ]);
// End: JSON response
        }
// Redirect: back with success flash message
        return back()->with('success', 'Product added to cart');
// End: add method
    }
    // Update quantity of a cart item
// Method: Update cart item quantity
    public function update(Request $request, $productId)
// Begin: update method
    {
// Check: forbid traders from updating cart
        $this->forbidTrader($request);
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is logged in
        if ($user) {
// Begin: authenticated user block
// Set: lookup customer record
            $customer = Customer::where('customer_id', $user->user_id)->first();
// Check: if customer exists
            if ($customer) {
// Begin: customer found block
// Set: fetch cart for this customer
                $cart = Cart::where('customer_id', $customer->customer_id)->first();
// Check: if cart exists
                if ($cart) {
// Begin: cart found block
// Set: find the cart product to update
                    $cartProduct = CartProduct::where('cart_id', $cart->cart_id)
                        ->where('product_id', $productId)
                        ->first();
// Check: if cart product exists
                                        if ($cartProduct) {
// Begin: existing cart product
// Validate input: quantity must be integer >= 1
                        $validated = $request->validate([
// Begin: validation rules
                            'quantity' => 'required|integer|min:1',
// End: validation rules
                        ]);
// Set: update quantity using explicit keys (composite PK)
                                                CartProduct::where('cart_id', $cart->cart_id)
                                                        ->where('product_id', $productId)
                                                        ->update(['quantity' => $validated['quantity']]);
// End: update
                    }
// End: cart product existence check
                }
// End: cart existence check
            }
// End: customer existence check
        } else {
// Begin: guest user block
// Set: retrieve session cart
            $cart = session()->get('cart', []);
// Set: build guest key with product ID
            $guestKey = 'guest_'.$productId;
// Check: if guest key exists in session cart
            if (isset($cart[$guestKey])) {
// Begin: guest key found
// Set: update quantity
                $cart[$guestKey]['quantity'] = $request->quantity;
// Set: persist cart to session
                session()->put('cart', $cart);
// End: update
            } elseif (isset($cart[$productId])) {
// Check: if bare product ID key exists (legacy format)
// Begin: product ID key found
                $cart[$productId]['quantity'] = $request->quantity;
// Set: persist cart to session
                session()->put('cart', $cart);
// End: update
            }
// End: key existence checks
        }
// Redirect: back with success flash message
        return back()->with('success', 'Cart updated');
// End: update method
    }
    // Remove a product from the cart
// Method: Remove a product from the cart
    public function remove($productId)
// Begin: remove method
    {
// Check: forbid traders from removing items
        $this->forbidTrader();
// Set: get authenticated user
        $user = Auth::user();
// Check: if user is logged in
        if ($user) {
// Begin: authenticated user block
// Set: lookup customer record
            $customer = Customer::where('customer_id', $user->user_id)->first();
// Check: if customer exists
            if ($customer) {
// Begin: customer found
// Set: fetch cart for this customer
                $cart = Cart::where('customer_id', $customer->customer_id)->first();
// Check: if cart exists
                if ($cart) {
// Begin: cart found
// Set: delete matching cart product entries
                    CartProduct::where('cart_id', $cart->cart_id)
                        ->where('product_id', $productId)
                        ->delete();
// End: delete
                }
// End: cart existence check
            }
// End: customer existence check
        } else {
// Begin: guest user block
// Set: retrieve session cart
            $cart = session()->get('cart', []);
// Set: build guest key with product ID
            $guestKey = 'guest_'.$productId;
// Check: if guest key exists in session cart
            if (isset($cart[$guestKey])) {
// Begin: guest key found
// Set: remove item from session cart
                unset($cart[$guestKey]);
// Set: persist updated cart to session
                session()->put('cart', $cart);
// End: remove
            } elseif (isset($cart[$productId])) {
// Check: if bare product ID key exists
// Begin: product ID key found
// Set: remove item from session cart
                unset($cart[$productId]);
// Set: persist updated cart to session
                session()->put('cart', $cart);
// End: remove
            }
// End: key existence checks
        }
// Redirect: back with success flash message
        return back()->with('success', 'Product removed from cart');
// End: remove method
    }
// End: CartController class
}
