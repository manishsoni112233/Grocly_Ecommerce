<?php
// ──────────────────────────────────────────────────────────────

namespace App\Http\Controllers;
// (blank line)
// Import: Cart model for cart count lookup
use App\Models\Cart;
// Import: CartProduct model for cart product count
use App\Models\CartProduct;
// Import: Category model for category listing
use App\Models\Category;
// Import: Customer model for customer lookups
use App\Models\Customer;
// Import: Product model for product queries
use App\Models\Product;
// Import: User model for trader lookups
use App\Models\User;
// Import: Auth facade for authentication
use Illuminate\Support\Facades\Auth;
// (blank line)
// Definition: HomeController — handles the landing page
class HomeController extends Controller
// Begin: HomeController class
{
// (blank line)
    // Show landing page with categories, featured products, shops, and cart count
// Method: Display the landing page
    public function index()
// Begin: index method
    {
// Set: fetch categories excluding certain ones
        $categories = Category::whereNotIn('category_name', [
// Begin: excluded categories list
            'Snacks', 'Household', 'Personal Care', 'Frozen Foods', 'Beverages',
// End: excluded categories list
        ])->get();
// (blank line)
// Set: fetch all available products from active traders with shop and category relations
        $allProducts = Product::where('is_available', true)
            ->whereHas('shop.trader.user', fn ($q) => $q->where('isactive', true))
            ->with(['shop', 'category'])
            ->get();
// (blank line)
// Set: group products by shop
        $productsByShop = $allProducts->groupBy('shop_id');
// (blank line)
// Set: take first 12 products as featured
        $featuredProducts = $allProducts->take(12);
// (blank line)
// Set: initialize cart count to zero
        $cartCount = 0;
// Check: if user is authenticated
        if (Auth::check()) {
// Begin: authenticated block
// Set: get authenticated user
            $user = Auth::user();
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
// Set: sum quantities of all products in cart
                    $cartCount = CartProduct::where('cart_id', $cart->cart_id)->sum('quantity');
// End: cart found block
                }
// End: cart existence check
            }
// End: customer existence check
        }
// (blank line)
// Set: fetch verified and active traders with shops
        $traders = User::whereRaw('LOWER(urole) = ?', ['trader'])
            ->where('isverified', true)
            ->where('isactive', true)
            ->whereHas('shops')
            ->with('shops')
            ->get();
// (blank line)
// Render view: landing page with all data
        return view('home.landing', [
// Begin: view data array
            'categories' => $categories,
            'allProducts' => $allProducts,
            'productsByShop' => $productsByShop,
            'featuredProducts' => $featuredProducts,
            'cartCount' => $cartCount,
            'traders' => $traders,
// End: view data array
        ]);
// End: index method
    }
// End: HomeController class
}
