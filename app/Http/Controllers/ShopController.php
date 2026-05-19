<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers;

// Import: Product model for product queries
use App\Models\Product;
// Import: Shop model for shop queries
use App\Models\Shop;
// Import: User model for trader user queries
use App\Models\User;
// Import: Request class for handling HTTP requests
use Illuminate\Http\Request;

// Definition: ShopController extends base Controller
class ShopController extends Controller
{
// Begin: class body
    // Comment: Describe the show method
    // Show a shop's public page with its available products
    // Method: Display a shop's public page with its products
    public function show(Shop $shop, Request $request)
    {
// Begin: show method
        // Check: Block traders from accessing customer shop page
        $this->forbidTrader($request);

        // Check: Shop must belong to an active trader
        $traderUser = $shop->trader?->user;
        if (! $traderUser || ! $traderUser->isactive) {
            abort(404);
        }

        // Query: Eager-load products with category and trader relations
        $shop->load(['products.category', 'trader']);

        // Query: Fetch available products for this shop with category relation
        $products = Product::where('shop_id', $shop->shop_id)
            ->with('category')
            ->where('is_available', true)
            ->paginate(12);

        // Render view: shops.show with shop and products data
        return view('shops.show', compact('shop', 'products'));
// End: show method
    }

    // Comment: Describe the traderShops method
    // Show a specific trader's shops and their products
    // Method: Display a trader's shops and their products
    public function traderShops(User $user, Request $request)
    {
// Begin: traderShops method
        // Check: Block traders from accessing this customer-facing page
        $this->forbidTrader($request);

        // Check: If user role is not trader, not verified, or not active
        if (strtolower($user->urole) !== 'trader' || ! $user->isverified || ! $user->isactive) {
// Begin: invalid trader check
            // Abort: Return 404 Not Found
            abort(404);
// End: invalid trader check
        }

        // Query: Get all shops belonging to this trader
        $shops = Shop::where('trader_id', $user->user_id)->get();

        // Check: If the trader has no shops
        if ($shops->isEmpty()) {
// Begin: no shops check
            // Abort: Return 404 Not Found
            abort(404);
// End: no shops check
        }

        // Set: Extract shop IDs from the shops collection
        $shopIds = $shops->pluck('shop_id');

        // Query: Fetch available products belonging to these shops with relations
        $products = Product::whereIn('shop_id', $shopIds)
            ->with(['shop', 'category'])
            ->where('is_available', true)
            ->paginate(20);

        // Render view: shops.trader with user, shops, and products data
        return view('shops.trader', compact('user', 'shops', 'products'));
// End: traderShops method
    }
// End: class body
}
