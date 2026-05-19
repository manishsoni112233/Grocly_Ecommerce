<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Http\Controllers\Traits;

// Import: Shop model
use App\Models\Shop;
// Import: HTTP Request class
use Illuminate\Http\Request;
// Import: Collection class for returning multiple shops
use Illuminate\Support\Collection;

// Trait: ManagesTraderShop provides shop retrieval and switching logic
trait ManagesTraderShop
// Begin: trait body
{

    // Ensure the authenticated user is a verified trader, otherwise abort
    // Method: Verify the user is an authenticated and verified trader
    private function ensureTraderUser(Request $request): void
// Begin: ensureTraderUser method
    {

        // Set: Get the authenticated user from request
        $user = $request->user();
        // Check: If no user is authenticated
        if (! $user) {
            // Abort: Return 403 Forbidden with not-authenticated message
            abort(403, 'Not authenticated.');
        // End: if block
        }
        // Check: If the user role is not 'trader' (case-insensitive)
        if (strtolower($user->urole) !== 'trader') {
            // Abort: Return 403 Forbidden with not-a-trader message
            abort(403, 'User is not a trader.');
        // End: if block
        }
        // Check: If the trader account is not yet verified
        if (! $user->isverified) {
            // Abort: Return 403 Forbidden with unverified message
            abort(403, 'Trader account not yet verified.');
        // End: if block
        }
// End: method body
    }
// End: ensureTraderUser method

    // Get all shops owned by the trader
    // Method: Retrieve all shops for the authenticated trader
    private function getTraderShops(Request $request): Collection
// Begin: getTraderShops method
    {

        // Set: Get the authenticated user
        $user = $request->user();
        // Call: Verify the user is a valid trader
        $this->ensureTraderUser($request);

        // Query: Fetch all shops owned by the trader
        return Shop::where('trader_id', $user->user_id)->get();
// End: query and return statement
    }
// End: getTraderShops method

    // Get the currently active shop from session, falling back to the trader's first shop
    // Method: Retrieve or determine the active shop
    private function getActiveShop(Request $request): Shop
// Begin: getActiveShop method
    {

        // Call: Verify the user is a valid trader
        $this->ensureTraderUser($request);
        // Set: Get the authenticated user
        $user = $request->user();

        // Set: Get the active shop ID from session
        $shopId = session('trader_active_shop_id');

        // Check: If an active shop ID exists in session
        if ($shopId) {
            // Query: Find the shop by ID and verify ownership
            $shop = Shop::where('shop_id', $shopId)
                // Filter: Ensure the shop belongs to this trader
                ->where('trader_id', $user->user_id)
                // Execute: Get the first matching record
                ->first();
            // Check: If a valid shop was found
            if ($shop) {
                // Return: The active shop
                return $shop;
            // End: if block
            }
        // End: if block
        }

        // Query: Fall back to the trader's first shop
        $shop = Shop::where('trader_id', $user->user_id)->first();
        // Check: If no shop exists for this trader
        if (! $shop) {
            // Abort: Return 403 Forbidden with no-shop message
            abort(403, 'No shop found for this trader account.');
        // End: if block
        }

        // Session: Store the active shop ID in session
        session(['trader_active_shop_id' => $shop->shop_id]);

        // Return: The determined active shop
        return $shop;
// End: return statement
    }
// End: getActiveShop method

    // Switch the active shop in session to the given shop ID
    // Method: Switch the active shop to a different shop
    private function switchActiveShop(Request $request, int $shopId): ?Shop
// Begin: switchActiveShop method
    {

        // Call: Verify the user is a valid trader
        $this->ensureTraderUser($request);
        // Set: Get the authenticated user
        $user = $request->user();

        // Query: Find the target shop by ID and verify ownership
        $shop = Shop::where('shop_id', $shopId)
            // Filter: Ensure the shop belongs to this trader
            ->where('trader_id', $user->user_id)
            // Execute: Get the first matching record
            ->first();

        // Check: If no valid shop was found
        if (! $shop) {
            // Return: Null to indicate failure
            return null;
        // End: if block
        }

        // Session: Update the active shop ID in session
        session(['trader_active_shop_id' => $shop->shop_id]);

        // Return: The switched shop object
        return $shop;
// End: return statement
    }
// End: switchActiveShop method

    // Alias for getActiveShop — returns the trader's currently active shop
    // Method: Alias for getActiveShop
    private function getTraderShop(Request $request): Shop
// Begin: getTraderShop method
    {

        // Return: Delegate to getActiveShop method
        return $this->getActiveShop($request);
// End: return statement
    }
// End: getTraderShop method
}
// End: trait definition
