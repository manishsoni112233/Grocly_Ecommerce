<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: Customer model for fetching customer record
use App\Models\Customer;
// Import: Product model for product queries
use App\Models\Product;
// Import: Wishlist model for wishlist queries
use App\Models\Wishlist;
// Import: WishlistProduct model for wishlist items
use App\Models\WishlistProduct;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;
// Import: Auth facade for authenticated user
use Illuminate\Support\Facades\Auth;

// Definition: WishlistController extends base Controller
class WishlistController extends Controller
{
// Begin: class body
    // Comment: Describe the index method
    // Show the wishlist page — loads from DB for logged-in users, session for guests
    // Method: Display the wishlist page for logged-in users or guests
    public function index()
    {
// Begin: index method
        // Check: Block traders from accessing customer wishlist
        $this->forbidTrader();

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If user is authenticated (logged in)
        if ($user) {
// Begin: authenticated user block
            // Query: Find customer record matching the user
            $customer = Customer::where('customer_id', $user->user_id)->first();
            // Set: Initialize wishlists as empty collection
            $wishlists = collect();

            // Check: If customer record exists
            if ($customer) {
// Begin: customer exists block
                // Query: Find wishlist for this customer
                $wishlist = Wishlist::where('customer_id', $customer->customer_id)->first();
                // Check: If wishlist exists
                if ($wishlist) {
// Begin: wishlist exists block
                    // Query: Fetch all wishlist products with product, shop, and category
                    $wishlists = WishlistProduct::where('wishlist_id', $wishlist->wishlist_id)
                        ->with('product.shop', 'product.category')
                        ->get();
// End: wishlist exists block
                }
// End: customer exists block
            }
// End: authenticated user block
        } else {
// Begin: guest user block
            // Get: Retrieve wishlist from session (or empty array)
            $sessionWishlist = session()->get('wishlist', []);
            // Set: Initialize wishlists as empty array
            $wishlists = [];
            // Loop: Iterate through session wishlist entries
            foreach ($sessionWishlist as $entry) {
// Begin: session entry loop
                // Set: Strip 'guest_' prefix if present to get product ID
                $productId = str_starts_with((string) $entry, 'guest_') ? substr((string) $entry, 6) : $entry;
                // Query: Find product with shop and category relations
                $product = Product::with('shop', 'category')->find($productId);
                // Check: If product exists
                if ($product) {
// Begin: product found block
                    // Set: Build wishlist item object with product data
                    $wishlists[] = (object) [
// Begin: wishlist item object
                        'product_id' => $productId,
                        'product' => $product,
                        'id' => $entry,
                        'custom_session' => true,
// End: wishlist item object
                    ];
// End: product found block
                }
// End: session entry loop
            }
// End: guest user block
        }

        // Render view: wishlist.index with wishlists data
        return view('wishlist.index', ['wishlists' => $wishlists]);
// End: index method
    }

    // Comment: Describe the add method
    // Add a product to the wishlist
    // Method: Add a product to the wishlist
    public function add(Request $request)
    {
// Begin: add method
        // Check: Block traders from adding to wishlist
        $this->forbidTrader($request);

        // Get: Currently authenticated user
        $user = Auth::user();
        // Validate input: Validate product_id field
        $validated = $request->validate([
// Begin: validation rules
            'product_id' => 'required|exists:PRODUCT,product_id',
// End: validation rules
        ]);

        // Query: Find the product by ID
        $product = Product::find($validated['product_id']);

        // Check: If user is authenticated (logged in)
        if ($user) {
// Begin: authenticated user block
            // Query: Find customer record matching the user
            $customer = Customer::where('customer_id', $user->user_id)->first();
            // Check: If customer record exists
            if ($customer) {
// Begin: customer exists block
                // Query: Find or create a wishlist for this customer
                $wishlist = Wishlist::firstOrCreate(['customer_id' => $customer->customer_id]);
                // Query: Find or create a wishlist product entry
                WishlistProduct::firstOrCreate([
// Begin: wishlist product attributes
                    'wishlist_id' => $wishlist->wishlist_id,
                    'product_id' => $validated['product_id'],
// End: wishlist product attributes
                ], [
// Begin: additional attributes
                    'added_at' => now(),
// End: additional attributes
                ]);
// End: customer exists block
            }
// End: authenticated user block
        } else {
// Begin: guest user block
            // Get: Retrieve wishlist from session (or empty array)
            $wishlist = session()->get('wishlist', []);
            // Set: Create guest key prefix with product ID
            $guestKey = 'guest_'.$validated['product_id'];
            // Check: If guest key is not already in wishlist
            if (! in_array($guestKey, $wishlist)) {
// Begin: add to session block
                // Set: Append guest key to wishlist array
                $wishlist[] = $guestKey;
                // Set: Save updated wishlist back to session
                session()->put('wishlist', $wishlist);
// End: add to session block
            }
// End: guest user block
        }

        // Check: If request expects a JSON response (AJAX)
        if ($request->expectsJson()) {
// Begin: JSON response block
            // Return: JSON response with success message
            return response()->json([
// Begin: JSON payload
                'success' => true,
                'message' => ($product->product_name ?? 'Product').' added to wishlist',
                'product_name' => $product->product_name ?? 'Product',
// End: JSON payload
            ]);
// End: JSON response block
        }

        // Redirect: Back to previous page with success flash message
        return back()->with('success', 'Product added to wishlist');
// End: add method
    }

    // Comment: Describe the toggle method
    // Toggle a product in/out of the wishlist (returns JSON for AJAX)
    // Method: Toggle a product in or out of the wishlist
    public function toggle(Request $request)
    {
// Begin: toggle method
        // Check: Block traders from using wishlist toggle
        $this->forbidTrader($request);

        // Get: Currently authenticated user
        $user = Auth::user();
        // Validate input: Validate product_id field
        $validated = $request->validate([
// Begin: validation rules
            'product_id' => 'required|exists:PRODUCT,product_id',
// End: validation rules
        ]);

        // Query: Find the product by ID
        $product = Product::find($validated['product_id']);
        // Set: Initialize added flag to false
        $added = false;

        // Check: If user is authenticated (logged in)
        if ($user) {
// Begin: authenticated user block
            // Query: Find customer record matching the user
            $customer = Customer::where('customer_id', $user->user_id)->first();
            // Check: If customer record exists
            if ($customer) {
// Begin: customer exists block
                // Query: Find or create a wishlist for this customer
                $wishlist = Wishlist::firstOrCreate(['customer_id' => $customer->customer_id]);
                // Query: Find existing wishlist product entry
                $existing = WishlistProduct::where('wishlist_id', $wishlist->wishlist_id)
                    ->where('product_id', $validated['product_id'])
                    ->first();

                // Check: If wishlist product already exists
                if ($existing) {
// Begin: remove existing block
                    // Query: Delete the existing wishlist product
                    $existing->delete();
                    // Set: Set added flag to false
                    $added = false;
// End: remove existing block
                } else {
// Begin: create new block
                    // Query: Create new wishlist product entry
                    WishlistProduct::create([
// Begin: creation fields
                        'wishlist_id' => $wishlist->wishlist_id,
                        'product_id' => $validated['product_id'],
                        'added_at' => now(),
// End: creation fields
                    ]);
                    // Set: Set added flag to true
                    $added = true;
// End: create new block
                }
// End: customer exists block
            }
// End: authenticated user block
        } else {
// Begin: guest user block
            // Get: Retrieve wishlist from session (or empty array)
            $wishlist = session()->get('wishlist', []);
            // Set: Create guest key prefix with product ID
            $guestKey = 'guest_'.$validated['product_id'];
            // Set: Search for guest key in wishlist array
            $key = array_search($guestKey, $wishlist);
            // Check: If guest key is found in wishlist
            if ($key !== false) {
// Begin: remove from session block
                // Set: Remove the entry from wishlist array
                unset($wishlist[$key]);
                // Set: Set added flag to false
                $added = false;
// End: remove from session block
            } else {
// Begin: add to session block
                // Set: Append guest key to wishlist array
                $wishlist[] = $guestKey;
                // Set: Set added flag to true
                $added = true;
// End: add to session block
            }
            // Set: Save re-indexed wishlist back to session
            session()->put('wishlist', array_values($wishlist));
// End: guest user block
        }

        // Return: JSON response with success status, added flag, and product name
        return response()->json([
// Begin: JSON payload
            'success' => true,
            'added' => $added,
            'product_name' => $product->product_name ?? 'Product',
// End: JSON payload
        ]);
// End: toggle method
    }

    // Comment: Describe the remove method
    // Remove a product from the wishlist
    // Method: Remove a product from the wishlist
    public function remove($productId)
    {
// Begin: remove method
        // Check: Block traders from removing from wishlist
        $this->forbidTrader();

        // Get: Currently authenticated user
        $user = Auth::user();

        // Check: If user is authenticated (logged in)
        if ($user) {
// Begin: authenticated user block
            // Query: Find customer record matching the user
            $customer = Customer::where('customer_id', $user->user_id)->first();
            // Check: If customer record exists
            if ($customer) {
// Begin: customer exists block
                // Query: Find wishlist for this customer
                $wishlist = Wishlist::where('customer_id', $customer->customer_id)->first();
                // Check: If wishlist exists
                if ($wishlist) {
// Begin: wishlist exists block
                    // Query: Delete wishlist product matching the given product ID
                    WishlistProduct::where('wishlist_id', $wishlist->wishlist_id)
                        ->where('product_id', $productId)
                        ->delete();
// End: wishlist exists block
                }
// End: customer exists block
            }
// End: authenticated user block
        } else {
// Begin: guest user block
            // Get: Retrieve wishlist from session (or empty array)
            $wishlist = session()->get('wishlist', []);
            // Set: Create guest key with product ID prefix
            $guestId = 'guest_'.$productId;
            // Check: If guest key exists in wishlist
            if (($key = array_search($guestId, $wishlist)) !== false) {
// Begin: remove guest entry block
                // Set: Remove the entry from wishlist array
                unset($wishlist[$key]);
                // Set: Save re-indexed wishlist back to session
                session()->put('wishlist', array_values($wishlist));
// End: remove guest entry block
            // Check: If plain product ID exists in wishlist (fallback)
            } elseif (($key = array_search($productId, $wishlist)) !== false) {
// Begin: remove plain ID entry block
                // Set: Remove the entry from wishlist array
                unset($wishlist[$key]);
                // Set: Save re-indexed wishlist back to session
                session()->put('wishlist', array_values($wishlist));
// End: remove plain ID entry block
            }
// End: guest user block
        }

        // Redirect: Back to previous page with success flash message
        return back()->with('success', 'Product removed from wishlist');
// End: remove method
    }
// End: class body
}
